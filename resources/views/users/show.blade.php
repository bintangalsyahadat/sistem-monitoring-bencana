@extends('layouts.app')

@section('title', 'Profil Pengguna - SIMBANA')
@section('page-title', 'Profil Pengguna: ' . $user->name)
@section('page-subtitle', 'Detail informasi akun dan status otorisasi pengguna.')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">{{ $user->name }}</h2>
            <p class="text-xs text-slate-400 mt-0.5 font-mono">{{ $user->email }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('users.edit', $user) }}" class="px-3.5 py-2 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold flex items-center gap-1.5 shadow-sm transition">
                <i class="fa-solid fa-pen-to-square"></i> Edit Pengguna
            </a>
            <a href="{{ route('users.index') }}" class="px-3.5 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                <i class="fa-solid fa-arrow-left text-slate-400"></i> Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 text-center space-y-4">
            @if($user->image)
                <img src="{{ asset('storage/' . $user->image) }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-full object-cover border-2 border-sage-500 mx-auto">
            @else
                <div class="w-24 h-24 rounded-full bg-sage-100 text-sage-700 flex items-center justify-center text-3xl font-bold mx-auto border-2 border-sage-200">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <h3 class="text-base font-bold text-slate-800">{{ $user->name }}</h3>
                <span class="inline-block mt-1 px-3 py-0.5 rounded-full text-[10px] font-bold uppercase font-mono {{ $user->role === 'admin' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-sage-50 text-sage-700 border border-sage-200' }}">
                    {{ ucfirst($user->role) }}
                </span>
            </div>
            <div class="pt-4 border-t border-slate-100 text-left space-y-2.5 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-400">Email</span>
                    <span class="font-mono text-slate-700">{{ $user->email }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Terdaftar</span>
                    <span class="font-mono text-slate-700">{{ $user->created_at->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Terakhir Diperbarui</span>
                    <span class="font-mono text-slate-700">{{ $user->updated_at->format('d M Y H:i') }}</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-8 bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
            <h3 class="text-sm font-bold text-slate-800">Status & Ringkasan Akun</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-[11px] text-slate-400 block">Status Akun</span>
                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold font-mono bg-emerald-50 text-emerald-700">AKTIF</span>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-[11px] text-slate-400 block">Verifikasi Email</span>
                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold font-mono {{ $user->email_verified_at ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ $user->email_verified_at ? 'TERVERIFIKASI' : 'PENDING' }}
                    </span>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-[11px] text-slate-400 block">Aktivitas Terakhir</span>
                    <span class="text-xs font-mono font-semibold text-slate-700 mt-1 block">{{ $user->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
