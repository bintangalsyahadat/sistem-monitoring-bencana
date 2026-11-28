@extends('layouts.app')

@section('title', 'Analitik & Statistik - SIMBANA')
@section('page-title', 'Analitik & Statistik')
@section('page-subtitle', 'Ringkasan tren kejadian bencana dan performa jaringan node EWS.')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Analitik Sistem EWS</h2>
            <p class="text-xs text-slate-400 mt-0.5">Statistik kejadian, uptime perangkat, dan ringkasan node teratas.</p>
        </div>
        <button onclick="window.location.reload()" class="px-4 py-2 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition">
            <i class="fa-solid fa-rotate"></i> Muat Ulang
        </button>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100">
            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Total Kejadian</span>
            <span class="text-2xl font-black text-slate-800 font-mono mt-1 block">{{ number_format($stats['total_events'] ?? 0) }}</span>
            <span class="text-[11px] text-emerald-600 font-mono mt-1 block">{{ $stats['today_events'] ?? 0 }} hari ini</span>
        </div>
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100">
            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Perangkat Aktif</span>
            <span class="text-2xl font-black text-sage-600 font-mono mt-1 block">{{ $stats['active_devices'] ?? 0 }}/{{ $stats['total_devices'] ?? 0 }}</span>
            <span class="text-[11px] text-slate-400 font-mono mt-1 block">{{ $stats['device_uptime'] ?? 0 }}% uptime</span>
        </div>
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100">
            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Status Warning</span>
            <span class="text-2xl font-black text-amber-500 font-mono mt-1 block">{{ number_format($stats['warning_count'] ?? 0) }}</span>
            <span class="text-[11px] text-amber-600 font-mono mt-1 block">{{ $stats['today_warning'] ?? 0 }} hari ini</span>
        </div>
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100">
            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Status Danger</span>
            <span class="text-2xl font-black text-rose-600 font-mono mt-1 block">{{ number_format($stats['danger_count'] ?? 0) }}</span>
            <span class="text-[11px] text-rose-600 font-mono mt-1 block">{{ $stats['today_danger'] ?? 0 }} hari ini</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
            <h3 class="text-sm font-bold text-slate-800">Kejadian Terbaru</h3>
            <div class="space-y-2.5">
                @forelse($recentEvents ?? [] as $ev)
                <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
                    <div>
                        <span class="font-bold text-slate-800 block">{{ $ev->device->device_name ?? $ev->device->nama_device ?? 'Node EWS' }}</span>
                        <span class="text-[11px] text-slate-400 font-mono">{{ optional($ev->occurred_at)->format('d M Y H:i:s') }}</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full font-mono font-bold text-[11px] {{ $ev->status === 'danger' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ $ev->magnitude }}
                    </span>
                </div>
                @empty
                <p class="text-xs text-slate-400 py-6 text-center">Belum ada kejadian tercatat.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
            <h3 class="text-sm font-bold text-slate-800">Node Paling Aktif</h3>
            <div class="space-y-2.5">
                @forelse($topDevices ?? [] as $dev)
                <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
                    <span class="font-bold text-slate-800">{{ $dev->device_name ?? $dev->nama_device }}</span>
                    <span class="font-mono text-sage-700 font-bold">{{ $dev->earthquake_events_count ?? 0 }} event</span>
                </div>
                @empty
                <p class="text-xs text-slate-400 py-6 text-center">Belum ada data perangkat.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
