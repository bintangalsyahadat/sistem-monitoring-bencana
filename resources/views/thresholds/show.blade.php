@extends('layouts.app')

@section('title', 'Detail Ambang Batas - SIMBANA')
@section('page-title', 'Detail Parameter: ' . ucfirst($threshold->description))
@section('page-subtitle', 'Ringkasan konfigurasi ambang batas dan riwayat kejadian terkait.')

@section('content')
<div class="space-y-6">

    <!-- TOP HEADER -->
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Detail Ambang Batas: {{ ucfirst($threshold->description) }}</h2>
            <p class="text-xs text-slate-400 mt-1">Konfigurasi pemicu status, rentang nilai, dan riwayat kejadian terbaru.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('thresholds.edit', $threshold) }}" class="px-3.5 py-2 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold flex items-center gap-1.5 shadow-sm transition">
                <i class="fa-solid fa-pen-to-square"></i> Edit
            </a>
            <a href="{{ route('thresholds.index') }}" class="px-3.5 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                <i class="fa-solid fa-arrow-left text-slate-400"></i> Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- LEFT (8 COLS) -->
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 text-center space-y-2">
                        <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold font-mono text-white" style="background-color: {{ $threshold->color }};">
                            {{ strtoupper($threshold->description) }}
                        </span>
                        <div class="text-2xl font-black text-slate-800 font-mono">{{ $threshold->formatted_min_value }}</div>
                        <div class="text-[11px] text-slate-400">Nilai Minimum</div>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                        <div class="text-2xl font-black text-slate-800 font-mono">{{ $stats['event_count'] }}</div>
                        <div class="text-[11px] text-slate-500 mt-1">Total Kejadian</div>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                        <div class="text-2xl font-black text-sage-600 font-mono">{{ $stats['recent_count'] }}</div>
                        <div class="text-[11px] text-slate-500 mt-1">30 Hari Terakhir</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100 text-xs">
                    <div class="p-3.5 rounded-2xl bg-slate-50/70">
                        <span class="text-slate-400 block text-[11px]">Prioritas</span>
                        <span class="font-bold font-mono text-slate-800 mt-0.5 block">{{ $threshold->priority }}</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50/70">
                        <span class="text-slate-400 block text-[11px]">Rentang Nilai</span>
                        <span class="font-bold font-mono text-slate-800 mt-0.5 block">{{ number_format($stats['range']['from'], 1) }} - {{ number_format($stats['range']['to'], 1) }}</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50/70">
                        <span class="text-slate-400 block text-[11px]">Status Notifikasi</span>
                        <span class="mt-1 inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold font-mono {{ $threshold->notification_enabled ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                            {{ $threshold->notification_enabled ? 'AKTIF' : 'NONAKTIF' }}
                        </span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50/70">
                        <span class="text-slate-400 block text-[11px]">Mode Peringatan</span>
                        <span class="mt-1 inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold font-mono {{ $threshold->auto_alert ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $threshold->auto_alert ? 'AUTO-ALERT' : 'MANUAL' }}
                        </span>
                    </div>
                </div>

                @if($threshold->notification_message)
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <span class="text-[11px] font-bold text-slate-500 block mb-1">Template Pesan Notifikasi</span>
                    <p class="text-xs text-slate-700">{{ $threshold->notification_message }}</p>
                </div>
                @endif
            </div>

            <!-- Recent Events -->
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
                <h3 class="text-sm font-bold text-slate-800">Kejadian Terbaru dalam Rentang Ini</h3>
                @if($stats['events']->isEmpty())
                    <p class="text-xs text-slate-400 py-4 text-center">Belum ada kejadian tercatat pada rentang ambang batas ini.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-600">
                            <thead class="bg-slate-50 text-[10px] font-bold uppercase text-slate-500">
                                <tr>
                                    <th class="py-2.5 px-3 rounded-l-xl">Waktu</th>
                                    <th class="py-2.5 px-3">Perangkat</th>
                                    <th class="py-2.5 px-3 rounded-r-xl">Nilai</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($stats['events'] as $ev)
                                <tr>
                                    <td class="py-2.5 px-3 font-mono text-[11px]">{{ optional($ev->occurred_at)->format('d M Y H:i:s') }}</td>
                                    <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $ev->device->device_name ?? '-' }}</td>
                                    <td class="py-2.5 px-3 font-mono font-bold">{{ $ev->magnitude }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- RIGHT (4 COLS) -->
        <div class="lg:col-span-4 space-y-5">
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-3">
                <h3 class="text-sm font-bold text-slate-800">Aksi</h3>
                <form action="{{ route('thresholds.destroy', $threshold) }}" method="POST" onsubmit="return confirm('Hapus parameter ambang batas ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-2.5 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold flex items-center justify-center gap-2 border border-rose-200 transition">
                        <i class="fa-solid fa-trash-can"></i> Hapus Parameter
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
