@extends('layouts.app')

@section('title', 'Detail Log Perangkat - SIMBANA')
@section('page-title', 'Detail Log Perangkat')
@section('page-subtitle', 'Informasi lengkap catatan telemetri dan status koneksi perangkat.')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Detail Log #{{ str_pad($deviceLog->id, 6, '0', STR_PAD_LEFT) }}</h2>
            <p class="text-xs text-slate-400 mt-1">Rekaman telemetri perangkat {{ $deviceLog->device->device_name ?? $deviceLog->device->nama_device ?? 'Node EWS' }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('device-logs.by-device', $deviceLog->device_id) }}" class="px-3.5 py-2 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold flex items-center gap-1.5 shadow-sm transition">
                <i class="fa-solid fa-list"></i> Log Perangkat Ini
            </a>
            <a href="{{ route('device-logs.index') }}" class="px-3.5 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                <i class="fa-solid fa-arrow-left text-slate-400"></i> Semua Log
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-sage-50 text-sage-600 flex items-center justify-center">
                        <i class="fa-solid fa-microchip"></i>
                    </div>
                    <div>
                        <a href="{{ route('devices.show', $deviceLog->device_id) }}" class="text-sm font-bold text-slate-800 hover:text-sage-600">
                            {{ $deviceLog->device->device_name ?? $deviceLog->device->nama_device ?? 'Node EWS' }}
                        </a>
                        <p class="text-xs text-slate-400">{{ $deviceLog->device->location_name ?? $deviceLog->device->lokasi ?? '-' }}</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-[11px] font-bold font-mono {{ $deviceLog->status === 'online' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                    {{ strtoupper($deviceLog->status) }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-[11px] text-slate-400 block">Log ID</span>
                    <span class="font-mono font-bold text-slate-800 mt-1 block">LOG-{{ str_pad($deviceLog->id, 8, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-[11px] text-slate-400 block">Nilai Getaran / Magnitudo</span>
                    <span class="font-mono font-black text-lg text-slate-800 mt-1 block">
                        {{ $deviceLog->magnitude !== null ? number_format($deviceLog->magnitude, 2) . ' G' : 'N/A' }}
                    </span>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-[11px] text-slate-400 block">Waktu Tercatat</span>
                    <span class="font-mono font-semibold text-slate-800 mt-1 block">{{ optional($deviceLog->logged_at)->format('d M Y H:i:s') }} WIB</span>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-[11px] text-slate-400 block">Status Perangkat</span>
                    <span class="font-mono font-bold text-slate-800 mt-1 block">{{ ucfirst($deviceLog->device->status ?? '-') }}</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-5">
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-3">
                <h3 class="text-sm font-bold text-slate-800">Navigasi Log</h3>
                <div class="flex flex-col gap-2 text-xs">
                    @if(isset($previousLog) && $previousLog)
                        <a href="{{ route('device-logs.show', $previousLog->id) }}" class="px-4 py-2.5 rounded-2xl bg-slate-50 hover:bg-slate-100 text-slate-700 font-semibold flex items-center justify-between transition">
                            <span><i class="fa-solid fa-chevron-left mr-2 text-slate-400"></i>Log Sebelumnya</span>
                            <span class="font-mono text-[10px] text-slate-400">#{{ $previousLog->id }}</span>
                        </a>
                    @endif
                    @if(isset($nextLog) && $nextLog)
                        <a href="{{ route('device-logs.show', $nextLog->id) }}" class="px-4 py-2.5 rounded-2xl bg-slate-50 hover:bg-slate-100 text-slate-700 font-semibold flex items-center justify-between transition">
                            <span>Log Berikutnya<i class="fa-solid fa-chevron-right ml-2 text-slate-400"></i></span>
                            <span class="font-mono text-[10px] text-slate-400">#{{ $nextLog->id }}</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
