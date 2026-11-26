<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\TelemetryLive;
use App\Models\IncidentLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DeviceController extends Controller
{
    /**
     * Menampilkan daftar perangkat yang dimiliki atau dibagikan ke pengguna.
     */
    public function index()
    {
        $userId = Auth::id();

        // Ambil perangkat milik user atau yang di-share kepadanya
        $devices = Device::accessibleBy($userId)
            ->with(['owner', 'telemetryLive'])
            ->withCount('incidentLogs')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('devices.index', compact('devices'));
    }

    /**
     * Tampilkan form untuk mendaftarkan/mengklaim perangkat baru.
     */
    public function create()
    {
        return view('devices.create');
    }

    /**
     * Simpan pendaftaran / klaim perangkat baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'uuid' => ['required', 'string', 'max:255', 'unique:devices,uuid'],
            'device_name' => ['required', 'string', 'max:255'],
            'location_name' => ['required', 'string', 'max:255'],
            'location_detail' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ], [
            'uuid.unique' => 'Device ID / UUID ini sudah terdaftar di sistem. Silakan periksa kembali stiker perangkat Anda.',
        ]);

        DB::transaction(function () use ($request, &$device) {
            $device = Device::create([
                'uuid' => trim($request->uuid),
                'device_name' => $request->device_name,
                'location_name' => $request->location_name,
                'location_detail' => $request->location_detail,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'owner_id' => Auth::id(),
                'status' => $request->status,
                'last_seen' => null,
            ]);

            // Inisialisasi baris snapshot telemetri awal (1-to-1)
            TelemetryLive::create([
                'device_id' => $device->id,
                'gempa_g_force' => 0.00,
                'gempa_status' => 'SAFE',
                'api_detected' => false,
                'gas_ppm' => 0,
                'gas_status' => 'SAFE',
                'flood_detected' => false,
                'global_status' => 'NORMAL',
                'wifi_rssi' => null,
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('devices.index')
            ->with('success', 'Perangkat ' . $device->device_name . ' (' . $device->uuid . ') berhasil didaftarkan.');
    }

    /**
     * Menampilkan detail spesifik perangkat beserta status 4 sensor.
     */
    public function show(Device $device)
    {
        $this->authorizeDeviceAccess($device);

        $device->load(['owner', 'sharedUsers', 'telemetryLive']);

        // Riwayat insiden terakhir
        $recentIncidents = $device->incidentLogs()
            ->orderBy('recorded_at', 'desc')
            ->limit(10)
            ->get();

        $statistics = [
            'total_incidents' => $device->incidentLogs()->count(),
            'gempa_incidents' => $device->incidentLogs()->where('disaster_type', 'GEMPA')->count(),
            'api_incidents' => $device->incidentLogs()->where('disaster_type', 'API')->count(),
            'gas_incidents' => $device->incidentLogs()->where('disaster_type', 'GAS')->count(),
            'banjir_incidents' => $device->incidentLogs()->where('disaster_type', 'BANJIR')->count(),
        ];

        return view('devices.show', compact('device', 'recentIncidents', 'statistics'));
    }

    /**
     * Tampilkan form untuk mengedit perangkat.
     */
    public function edit(Device $device)
    {
        $this->authorizeOwnerOnly($device);

        return view('devices.edit', compact('device'));
    }

    /**
     * Update data perangkat.
     */
    public function update(Request $request, Device $device)
    {
        $this->authorizeOwnerOnly($device);

        $request->validate([
            'device_name' => ['required', 'string', 'max:255'],
            'location_name' => ['required', 'string', 'max:255'],
            'location_detail' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $device->update([
            'device_name' => $request->device_name,
            'location_name' => $request->location_name,
            'location_detail' => $request->location_detail,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status' => $request->status,
        ]);

        return redirect()->route('devices.index')
            ->with('success', 'Data perangkat berhasil diperbarui.');
    }

    /**
     * Hapus perangkat dan telemetri terkait.
     */
    public function destroy(Device $device)
    {
        $this->authorizeOwnerOnly($device);

        $deviceName = $device->device_name;
        $device->delete();

        return redirect()->route('devices.index')
            ->with('success', "Perangkat {$deviceName} berhasil dihapus.");
    }

    /**
     * Quick toggle status aktif/nonaktif via AJAX.
     */
    public function updateStatus(Request $request, Device $device)
    {
        $this->authorizeOwnerOnly($device);

        $request->validate([
            'status' => ['required', 'in:aktif,nonaktif']
        ]);

        $device->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status perangkat berhasil diubah.',
            'status' => $device->status,
        ]);
    }

    /**
     * Membagikan akses pemantauan perangkat ke user lain via email.
     */
    public function share(Request $request, Device $device)
    {
        $this->authorizeOwnerOnly($device);

        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'permission' => ['nullable', 'in:viewer,operator'],
        ], [
            'email.exists' => 'Pengguna dengan email tersebut tidak ditemukan di sistem SIMBANA.',
        ]);

        $targetUser = User::where('email', $request->email)->first();

        // Tidak boleh share ke diri sendiri
        if ($targetUser->id === Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat membagikan perangkat ke akun Anda sendiri.');
        }

        // Cek apakah sudah pernah dibagikan
        if ($device->sharedUsers()->where('user_id', $targetUser->id)->exists()) {
            return redirect()->back()->with('error', "Perangkat ini sudah pernah dibagikan ke {$targetUser->name}.");
        }

        $permission = $request->input('permission', 'viewer');

        $device->sharedUsers()->attach($targetUser->id, [
            'permission' => $permission,
            'created_at' => now(),
        ]);

        return redirect()->back()->with('success', "Akses monitoring berhasil dibagikan kepada {$targetUser->name} ({$targetUser->email}).");
    }

    /**
     * Mencabut hak akses pemantauan yang sebelumnya dibagikan ke user lain.
     */
    public function revokeShare(Device $device, User $user)
    {
        $this->authorizeOwnerOnly($device);

        $device->sharedUsers()->detach($user->id);

        return redirect()->back()->with('success', "Hak akses untuk {$user->name} berhasil dicabut.");
    }

    /**
     * Helper: Validasi akses (Owner atau Shared).
     */
    private function authorizeDeviceAccess(Device $device)
    {
        $userId = Auth::id();
        if ($device->owner_id !== $userId && !$device->sharedUsers()->where('user_id', $userId)->exists()) {
            abort(403, 'Anda tidak memiliki hak akses untuk memantau perangkat ini.');
        }
    }

    /**
     * Helper: Validasi hanya pemilik (Owner) yang boleh edit/hapus.
     */
    private function authorizeOwnerOnly(Device $device)
    {
        if ($device->owner_id !== Auth::id()) {
            abort(403, 'Hanya pemilik utama (Owner) yang diizinkan memodifikasi perangkat ini.');
        }
    }
}
