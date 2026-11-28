@extends('layouts.app')

@section('title', 'Detail Kejadian Gempa - SIMBANA')
@section('page-title', 'Detail Kejadian Gempa')
@section('page-subtitle', 'Informasi rinci kejadian seismik.')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Kejadian #{{ $earthquakeEvent->id }}</h2>
            <p class="text-xs text-slate-400 mt-0.5 font-mono">{{ optional($earthquakeEvent->occurred_at)->format('d M Y H:i:s') }} WIB</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('earthquake-events.edit', $earthquakeEvent) }}" class="px-3.5 py-2 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold flex items-center gap-1.5 shadow-sm transition">
                <i class="fa-solid fa-pen-to-square"></i> Edit
            </a>
            <a href="{{ route('earthquake-events.index') }}" class="px-3.5 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                <i class="fa-solid fa-arrow-left text-slate-400"></i> Kembali
            </a>
        </div>
    </div>

    <div class="max-w-3xl bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4 text-xs">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-[11px] text-slate-400 block">Perangkat</span>
                <span class="font-bold text-slate-800 mt-1 block">{{ $earthquakeEvent->device->device_name ?? $earthquakeEvent->device->nama_device ?? '-' }}</span>
            </div>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-[11px] text-slate-400 block">Magnitudo</span>
                <span class="font-mono font-black text-xl text-slate-800 mt-1 block">{{ number_format($earthquakeEvent->magnitude, 2) }}</span>
            </div>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-[11px] text-slate-400 block">Status</span>
                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold font-mono {{ $earthquakeEvent->status === 'danger' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                    {{ strtoupper($earthquakeEvent->status) }}
                </span>
            </div>
        </div>
        @if($earthquakeEvent->description)
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
            <span class="text-[11px] text-slate-400 block mb-1">Deskripsi</span>
            <p class="text-slate-700">{{ $earthquakeEvent->description }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
