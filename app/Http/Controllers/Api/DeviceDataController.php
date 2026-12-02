<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\DeviceLog;
use App\Models\TelemetryLive;
use App\Models\IncidentLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class DeviceDataController extends Controller
{
    /**
     * Menerima kiriman data telemetri 4 sensor dari ESP8266 SIMBANA Node.
     * Endpoint: POST /api/v1/devices/{uuid}/data
     */
    public function receiveData(Request $request, $uuid)
    {
        // 1. Cari perangkat berdasarkan UUID
        $device = Device::where('uuid', $uuid)->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Device ID / UUID tidak ditemukan dalam sistem.'
            ], 404);
        }

        // Jika status perangkat dinonaktifkan oleh owner, tolak data
        if ($device->status === 'nonaktif') {
            return response()->json([
                'success' => false,
                'message' => 'Perangkat ini sedang dalam status nonaktif.'
            ], 403);
        }

        // 2. Validasi payload data JSON dari ESP8266
        $validator = Validator::make($request->all(), [
            'vibration'      => ['required', 'numeric', 'min:0'],
            'api'            => ['required', 'in:0,1'],
            'gas_ppm'        => ['required_without:gas_detected', 'nullable', 'numeric', 'min:0'],
            'gas_detected'   => ['nullable', 'in:0,1'],
            'flood'          => ['required_without:water_level_cm', 'nullable', 'in:0,1'],
            'water_level_cm' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'emergency'      => ['nullable', 'in:0,1'],
            'rssi'           => ['nullable', 'numeric'],
            'sensor_health'  => ['nullable', 'array'],
            'sensor_mpu_ok'  => ['nullable', 'boolean'],
            'sensor_flame_ok'=> ['nullable', 'boolean'],
            'sensor_mq2_ok'  => ['nullable', 'boolean'],
            'sensor_flood_ok'=> ['nullable', 'boolean'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Format data sensor tidak valid.',
                'errors'  => $validator->errors()
            ], 422);
        }

        $vibration = (float) $request->input('vibration');
        $apiDetected = (bool) $request->input('api');

        // Gas: mendukung MQ-2 Digital DO (gas_detected) maupun legacy gas_ppm
        if ($request->has('gas_detected')) {
            $gasDetected = (bool) $request->input('gas_detected');
            $gasPpm = $request->filled('gas_ppm')
                ? (int) $request->input('gas_ppm')
                : ($gasDetected ? 700 : 100);
        } else {
            $gasPpm = (int) $request->input('gas_ppm', 0);
            $gasDetected = ($gasPpm >= 600);
        }

        // Banjir: mendukung Water Level Analog A0 (water_level_cm) maupun legacy flood (0/1)
        if ($request->has('water_level_cm') && $request->input('water_level_cm') !== null) {
            $waterLevelCm = round((float) $request->input('water_level_cm'), 1);
            $floodDetected = $request->has('flood')
                ? ((bool) $request->input('flood') || $waterLevelCm >= 2.5)
                : ($waterLevelCm >= 2.5);
        } else {
            $floodDetected = (bool) $request->input('flood', 0);
            $waterLevelCm = $floodDetected ? 3.2 : 0.0;
        }

        $emergency = (bool) $request->input('emergency', 0);
        $wifiRssi = $request->input('rssi');

        // Status Diagnosa Hardware Sensor (Bisa via object sensor_health atau key langsung)
        $health = $request->input('sensor_health', []);
        $sensorMpuOk   = (bool) ($health['mpu6050'] ?? $request->input('sensor_mpu_ok', true));
        $sensorFlameOk = (bool) ($health['flame']   ?? $request->input('sensor_flame_ok', true));
        $sensorMq2Ok   = (bool) ($health['mq2']     ?? $request->input('sensor_mq2_ok', true));
        $sensorFloodOk = (bool) ($health['flood']   ?? $request->input('sensor_flood_ok', true));

        // Safety Gate: Abaikan data bencana jika sensor terkait dilaporkan OFFLINE / Belum Terpasang
        if (!$sensorFlameOk) {
            $apiDetected = false;
        }
        if (!$sensorMq2Ok) {
            $gasDetected = false;
            $gasPpm = 0;
        }
        if (!$sensorFloodOk) {
            $floodDetected = false;
            $waterLevelCm = 0.0;
        }

        // 3. Evaluasi Ambang Batas (Thresholding Rules)
        // a. Gempa (MPU-6050 Accelerometer): SAFE (< 0.25g), WARNING (0.25 - 0.70g), DANGER (>= 0.70g)
        if ($vibration >= 0.70) {
            $gempaStatus = 'DANGER';
        } elseif ($vibration >= 0.25) {
            $gempaStatus = 'WARNING';
        } else {
            $gempaStatus = 'SAFE';
        }

        // b. Gas / Asap (MQ-2): SAFE (< 300 ppm), WARNING (300 - 600 ppm), DANGER (>= 600 ppm)
        if ($gasPpm >= 600) {
            $gasStatus = 'DANGER';
        } elseif ($gasPpm >= 300) {
            $gasStatus = 'WARNING';
        } else {
            $gasStatus = 'SAFE';
        }

        // c. Status Global: DANGER jika ada api, gempa tinggi, gas pekat, banjir, atau tombol darurat ditekan
        $isGlobalDanger = (
            $gempaStatus === 'DANGER' ||
            $apiDetected ||
            $gasStatus === 'DANGER' ||
            $floodDetected ||
            $emergency
        );
        $globalStatus = $isGlobalDanger ? 'DANGER' : 'NORMAL';

        // 4. Update / Upsert Snapshot Realtime ke Tabel telemetry_live
        $telemetry = TelemetryLive::updateOrCreate(
            ['device_id' => $device->id],
            [
                'gempa_g_force'   => $vibration,
                'gempa_status'    => $gempaStatus,
                'sensor_mpu_ok'   => $sensorMpuOk,
                'api_detected'    => $apiDetected,
                'sensor_flame_ok' => $sensorFlameOk,
                'gas_ppm'         => $gasPpm,
                'gas_status'      => $gasStatus,
                'sensor_mq2_ok'   => $sensorMq2Ok,
                'flood_detected'  => $floodDetected,
                'water_level_cm'  => $waterLevelCm,
                'sensor_flood_ok' => $sensorFloodOk,
                'global_status'   => $globalStatus,
                'wifi_rssi'       => $wifiRssi,
                'updated_at'      => now(),
            ]
        );

        // Update waktu terakhir perangkat terlihat (heartbeat)
        $device->update([
            'last_seen' => now(),
            'status'    => 'aktif'
        ]);

        // 4b. Rekam riwayat ke device_logs (langsung saat bahaya/getaran, atau heartbeat tiap 30 detik)
        $latestDeviceLog = DeviceLog::where('device_id', $device->id)
            ->orderBy('logged_at', 'desc')
            ->first();

        $shouldRecordDeviceLog = $isGlobalDanger
            || $gempaStatus !== 'SAFE'
            || !$latestDeviceLog
            || $latestDeviceLog->logged_at->diffInSeconds(now()) >= 30;

        if ($shouldRecordDeviceLog) {
            DeviceLog::create([
                'device_id' => $device->id,
                'status'    => 'online',
                'magnitude' => round($vibration, 4),
                'logged_at' => now(),
            ]);
        }

        // 5. Pencatatan Otomatis ke incident_logs jika Terjadi Bencana
        $this->recordIncidentsIfNeeded($device, [
            'vibration'      => $vibration,
            'gempa_status'   => $gempaStatus,
            'api_detected'   => $apiDetected,
            'gas_ppm'        => $gasPpm,
            'gas_status'     => $gasStatus,
            'flood_detected' => $floodDetected,
            'emergency'      => $emergency,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data telemetri SIMBANA berhasil diterima.',
            'global_status' => $globalStatus,
            'device_id'     => $device->uuid,
            'telemetry'     => [
                'gempa' => ['value' => $vibration, 'status' => $gempaStatus, 'hardware_ok' => $sensorMpuOk],
                'api'   => ['detected' => $apiDetected, 'hardware_ok' => $sensorFlameOk],
                'gas'   => ['ppm' => $gasPpm, 'status' => $gasStatus, 'hardware_ok' => $sensorMq2Ok],
                'banjir'=> ['detected' => $floodDetected, 'water_level_cm' => $waterLevelCm, 'hardware_ok' => $sensorFloodOk],
            ]
        ], 200);
    }

    /**
     * Endpoint Polling AJAX untuk Browser/Dashboard (Dibaca setiap 1 detik).
     * Endpoint: GET /api/v1/devices/{uuid}/telemetry
     */
    public function getTelemetryLive($uuid)
    {
        $device = Device::where('uuid', $uuid)->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Perangkat tidak ditemukan.'
            ], 404);
        }

        $live = $device->telemetryLive;

        // Cek apakah node dianggap offline (tidak ada data masuk > 15 detik)
        $isOnline = false;
        if ($device->last_seen && $device->last_seen->diffInSeconds(now()) <= 15) {
            $isOnline = true;
        }

        return response()->json([
            'success'       => true,
            'device_uuid'   => $device->uuid,
            'device_name'   => $device->device_name,
            'location'      => $device->location_name . ($device->location_detail ? ' - ' . $device->location_detail : ''),
            'is_online'     => $isOnline,
            'last_seen'     => $device->last_seen ? $device->last_seen->diffForHumans() : 'Belum pernah',
            'last_seen_raw' => $device->last_seen,
            'telemetry'     => $live ? [
                'gempa_g_force'  => (float) $live->gempa_g_force,
                'gempa_status'   => $live->gempa_status,
                'sensor_mpu_ok'  => (bool) $live->sensor_mpu_ok,
                'api_detected'   => (bool) $live->api_detected,
                'sensor_flame_ok'=> (bool) $live->sensor_flame_ok,
                'gas_ppm'        => (int) $live->gas_ppm,
                'gas_status'     => $live->gas_status,
                'sensor_mq2_ok'  => (bool) $live->sensor_mq2_ok,
                'flood_detected' => (bool) $live->flood_detected,
                'sensor_flood_ok'=> (bool) $live->sensor_flood_ok,
                'global_status'  => $live->global_status,
                'wifi_rssi'      => $live->wifi_rssi,
                'updated_at'     => $live->updated_at ? $live->updated_at->diffForHumans() : null,
            ] : null,
        ]);
    }

    /**
     * Endpoint Polling AJAX Real-time untuk seluruh node yang diakses user.
     * Endpoint: GET /telemetry/live-all (atau /api/v1/telemetry/live-all)
     */
    public function getAllTelemetryLive()
    {
        $userId = auth()->id();

        if ($userId) {
            $devices = Device::accessibleBy($userId)->with('telemetryLive')->orderBy('id', 'asc')->get();
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
                'devices' => [],
            ], 401);
        }

        $data = $devices->map(function ($device) use ($userId) {
            $live = $device->telemetryLive;
            // Node dianggap online HANYA jika mengirim data telemetri dalam 30 detik terakhir
            $isOnline = false;
            if ($device->last_seen && $device->last_seen->diffInSeconds(now()) <= 30) {
                $isOnline = true;
            }

            return [
                'id'            => $device->id,
                'uuid'          => $device->uuid,
                'device_name'   => $device->device_name,
                'location_name' => $device->location_name,
                'latitude'      => (float) $device->latitude,
                'longitude'     => (float) $device->longitude,
                'is_owner'      => ($device->owner_id === $userId),
                'is_online'     => $isOnline,
                'last_seen'     => $device->last_seen ? $device->last_seen->diffForHumans() : 'Belum pernah',
                'telemetry'     => ($live && $isOnline) ? [
                    'gempa_g_force'   => (float) $live->gempa_g_force,
                    'gempa_status'    => $live->gempa_status,
                    'sensor_mpu_ok'   => (bool) $live->sensor_mpu_ok,
                    'api_detected'    => (bool) $live->api_detected,
                    'sensor_flame_ok' => (bool) $live->sensor_flame_ok,
                    'gas_ppm'         => (int) $live->gas_ppm,
                    'gas_status'      => $live->gas_status,
                    'sensor_mq2_ok'   => (bool) $live->sensor_mq2_ok,
                    'flood_detected'  => (bool) $live->flood_detected,
                    'flood_depth_cm'  => $live->water_level_cm !== null
                        ? round((float) $live->water_level_cm, 1)
                        : round(((int)$live->flood_detected * 3.2), 1),
                    'sensor_flood_ok' => (bool) $live->sensor_flood_ok,
                    'global_status'   => $live->global_status,
                    'wifi_rssi'       => $live->wifi_rssi,
                    'updated_at'      => $live->updated_at ? $live->updated_at->diffForHumans() : null,
                ] : null,
            ];
        });

        // Danger count HANYA dihitung dari perangkat yang SEDANG ONLINE & AKTIF
        $dangerCount = $devices->filter(function ($d) {
            $isOnline = $d->last_seen && $d->last_seen->diffInSeconds(now()) <= 30;
            return $isOnline && optional($d->telemetryLive)->global_status === 'DANGER';
        })->count();

        return response()->json([
            'success'      => true,
            'timestamp'    => now()->toIso8601String(),
            'danger_count' => $dangerCount,
            'devices'      => $data,
        ]);
    }

    /**
     * Helper: Otomatis mencatat riwayat insiden bencana ke tabel incident_logs
     * jika ada sensor yang mencapai batas BAHAYA (DANGER/WARNING).
     */
    private function recordIncidentsIfNeeded(Device $device, array $data)
    {
        // 1. Gempa
        if ($data['gempa_status'] === 'DANGER' || $data['gempa_status'] === 'WARNING') {
            IncidentLog::create([
                'device_id'      => $device->id,
                'disaster_type'  => 'GEMPA',
                'trigger_value'  => $data['vibration'] . ' g',
                'severity_level' => $data['gempa_status'],
                'description'    => "Getaran gempa terdeteksi sebesar {$data['vibration']} g di {$device->location_name}",
                'is_resolved'    => false,
                'recorded_at'    => now(),
            ]);
        }

        // 2. Api / Kebakaran
        if ($data['api_detected']) {
            IncidentLog::create([
                'device_id'      => $device->id,
                'disaster_type'  => 'API',
                'trigger_value'  => 'Api Terdeteksi (Infrared)',
                'severity_level' => 'DANGER',
                'description'    => "Sensor api mendeteksi nyala api/kebakaran di {$device->location_name}",
                'is_resolved'    => false,
                'recorded_at'    => now(),
            ]);
        }

        // 3. Kebocoran Gas / Asap Pekat
        if ($data['gas_status'] === 'DANGER' || $data['gas_status'] === 'WARNING') {
            IncidentLog::create([
                'device_id'      => $device->id,
                'disaster_type'  => 'GAS',
                'trigger_value'  => $data['gas_ppm'] . ' PPM',
                'severity_level' => $data['gas_status'],
                'description'    => "Konsentrasi gas/asap terdeteksi tinggi sebesar {$data['gas_ppm']} PPM di {$device->location_name}",
                'is_resolved'    => false,
                'recorded_at'    => now(),
            ]);
        }

        // 4. Banjir / Genangan Air
        if ($data['flood_detected']) {
            IncidentLog::create([
                'device_id'      => $device->id,
                'disaster_type'  => 'BANJIR',
                'trigger_value'  => 'Air Terdeteksi (Konduktivitas)',
                'severity_level' => 'DANGER',
                'description'    => "Sensor air mendeteksi luapan genangan/banjir di {$device->location_name}",
                'is_resolved'    => false,
                'recorded_at'    => now(),
            ]);
        }
    }
}
