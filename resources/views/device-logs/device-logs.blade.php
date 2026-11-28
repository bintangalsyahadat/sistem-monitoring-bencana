@extends('layouts.app')

@section('title', 'Log Perangkat - ' . ($device->device_name ?? $device->nama_device))
@section('page-title', 'Log Perangkat: ' . ($device->device_name ?? $device->nama_device))
@section('page-subtitle', 'Riwayat telemetri dan status koneksi node.')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">{{ $device->device_name ?? $device->nama_device }}</h2>
            <p class="text-xs text-slate-400 mt-0.5 font-mono">{{ $device->uuid }} &bull; {{ $device->location_name ?? $device->lokasi }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('devices.show', $device) }}" class="px-3.5 py-2 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold flex items-center gap-1.5 shadow-sm transition">
                <i class="fa-solid fa-microchip"></i> Detail Perangkat
            </a>
            <a href="{{ route('device-logs.index') }}" class="px-3.5 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                <i class="fa-solid fa-arrow-left text-slate-400"></i> Semua Log
            </a>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100">
            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Total Log</span>
            <span class="text-2xl font-black text-slate-800 font-mono mt-1 block">{{ $stats['total'] ?? 0 }}</span>
        </div>
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100">
            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Hari Ini</span>
            <span class="text-2xl font-black text-sage-600 font-mono mt-1 block">{{ $stats['today'] ?? 0 }}</span>
        </div>
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100">
            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Status</span>
            <span class="text-sm font-bold font-mono text-slate-800 mt-2 block">{{ ucfirst($device->status) }}</span>
        </div>
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100">
            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Terakhir Aktif</span>
            <span class="text-xs font-mono font-semibold text-slate-700 mt-2 block">{{ $device->last_seen ? $device->last_seen->diffForHumans() : 'Belum pernah' }}</span>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[10px] font-bold uppercase text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Magnitudo</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3 px-4 font-mono">{{ optional($log->logged_at)->format('d M Y H:i:s') }} WIB</td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold font-mono {{ $log->status === 'online' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                {{ strtoupper($log->status) }}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-mono font-bold">{{ $log->magnitude !== null ? number_format($log->magnitude, 2) . ' G' : '--' }}</td>
                        <td class="py-3 px-4 text-right">
                            <a href="{{ route('device-logs.show', $log) }}" class="text-sage-600 hover:underline font-semibold">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-slate-400">Belum ada catatan log untuk perangkat ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($logs, 'links'))
            <div class="mt-4">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection
