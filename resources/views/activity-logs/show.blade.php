@extends('layouts.app')

@section('title', 'Detail Log Aktivitas - SIMBANA')
@section('page-title', 'Detail Log Aktivitas')
@section('page-subtitle', 'Informasi rinci aktivitas sistem.')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Detail Log #LOG-{{ str_pad($activityLog->id, 6, '0', STR_PAD_LEFT) }}</h2>
            <p class="text-xs text-slate-400 mt-0.5">{{ $activityLog->created_at->format('d M Y H:i:s') }} WIB</p>
        </div>
        <a href="{{ route('activity-logs.index') }}" class="px-4 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-2 transition">
            <i class="fa-solid fa-arrow-left text-slate-400"></i> Kembali
        </a>
    </div>

    <div class="max-w-3xl bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-[11px] text-slate-400 block">Pengguna</span>
                <span class="font-bold text-slate-800 mt-1 block">{{ $activityLog->user->name ?? 'System' }}</span>
                <span class="text-[11px] text-slate-400 font-mono">{{ $activityLog->user->email ?? '-' }}</span>
            </div>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-[11px] text-slate-400 block">Aksi</span>
                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold font-mono bg-sage-50 text-sage-700">
                    {{ str_replace('_', ' ', ucwords($activityLog->action)) }}
                </span>
            </div>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-[11px] text-slate-400 block">IP Address</span>
                <span class="font-mono text-slate-800 mt-1 block">{{ $activityLog->ip_address }}</span>
            </div>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-[11px] text-slate-400 block">Waktu</span>
                <span class="font-mono text-slate-800 mt-1 block">{{ $activityLog->created_at->format('d M Y H:i:s') }}</span>
            </div>
        </div>

        @if($activityLog->description)
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
            <span class="text-[11px] text-slate-400 block mb-1">Deskripsi</span>
            <p class="text-slate-700">{{ $activityLog->description }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
