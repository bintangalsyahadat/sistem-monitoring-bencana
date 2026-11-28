@extends('layouts.app')

@section('title', 'Kesehatan Perangkat - SIMBANA')
@section('page-title', 'Kesehatan Node: ' . ($device->device_name ?? $device->nama_device))
@section('page-subtitle', 'Ringkasan uptime dan stabilitas koneksi telemetri 24 jam terakhir.')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">{{ $device->device_name ?? $device->nama_device }}</h2>
            <p class="text-xs text-slate-400 mt-0.5 font-mono">{{ $device->uuid }} &bull; {{ $device->location_name ?? $device->lokasi }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('device-logs.by-device', $device) }}" class="px-3.5 py-2 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold flex items-center gap-1.5 shadow-sm transition">
                <i class="fa-solid fa-list"></i> Log Perangkat
            </a>
            <a href="{{ route('devices.show', $device) }}" class="px-3.5 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                <i class="fa-solid fa-microchip text-sage-600"></i> Detail Node
            </a>
        </div>
    </div>

    @php
        $uptimePercentage = $health['uptime_percentage'] ?? 0;
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 text-center">
            <span class="text-xs text-slate-400 font-semibold block">Uptime 24 Jam</span>
            <span class="text-3xl font-black font-mono mt-2 block {{ $uptimePercentage >= 90 ? 'text-emerald-600' : ($uptimePercentage >= 70 ? 'text-amber-500' : 'text-rose-600') }}">
                {{ number_format($uptimePercentage, 1) }}%
            </span>
        </div>
        <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 text-center">
            <span class="text-xs text-slate-400 font-semibold block">Total Log (24j)</span>
            <span class="text-3xl font-black text-slate-800 font-mono mt-2 block">{{ $health['total_logs_24h'] ?? 0 }}</span>
        </div>
        <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 text-center">
            <span class="text-xs text-slate-400 font-semibold block">Online</span>
            <span class="text-3xl font-black text-emerald-600 font-mono mt-2 block">{{ $health['online_logs'] ?? 0 }}</span>
        </div>
        <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 text-center">
            <span class="text-xs text-slate-400 font-semibold block">Offline</span>
            <span class="text-3xl font-black text-rose-600 font-mono mt-2 block">{{ $health['offline_logs'] ?? 0 }}</span>
        </div>
    </div>
</div>
@endsection
