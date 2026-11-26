@extends('layouts.app')

@section('title', 'Profil Pengguna - SIMBANA')
@section('page-title', 'Profil Akun')
@section('page-subtitle', 'Informasi akun pengguna dan otoritas akses SIMBANA.')

@section('content')
<div class="space-y-6">

    <!-- TOP HEADER -->
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Profil Saya</h2>
            <p class="text-xs text-slate-400 mt-1">Kelola data pribadi, informasi kontak, dan keamanan kredensial akun.</p>
        </div>

        <div class="flex items-center space-x-2.5">
            <a href="{{ route('profile.edit') }}" class="px-4 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition soft-card-shadow">
                <i class="fa-solid fa-pen-to-square text-amber-300"></i> Edit Profil & Sandi
            </a>
        </div>
    </div>

    <!-- MAIN PROFILE GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- LEFT COLUMN (4 COLS): AVATAR & RINGKASAN -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 text-center space-y-4">
                <div class="relative w-24 h-24 mx-auto">
                    @if(Auth::user()->image)
                        <img src="{{ asset('storage/' . Auth::user()->image) }}" alt="{{ Auth::user()->name }}" class="w-24 h-24 rounded-full object-cover border-2 border-sage-500 shadow-sm">
                    @else
                        <div class="w-24 h-24 rounded-full bg-sage-100 text-sage-700 flex items-center justify-center text-3xl font-bold border-2 border-sage-300 mx-auto">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <div>
                    <h3 class="text-base font-bold text-slate-800">{{ Auth::user()->name }}</h3>
                    <p class="text-xs text-slate-400 font-mono mt-0.5">{{ Auth::user()->email }}</p>
                    <div class="mt-2.5">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ Auth::user()->role === 'admin' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-sage-50 text-sage-700 border border-sage-200' }}">
                            <i class="fa-solid fa-shield mr-1"></i> {{ Auth::user()->role ?? 'Staff' }}
                        </span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 text-xs text-left space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Telepon:</span>
                        <span class="font-semibold text-slate-700">{{ Auth::user()->phone ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Status Akun:</span>
                        <span class="text-emerald-600 font-bold flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif Terverifikasi
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Bergabung:</span>
                        <span class="font-semibold text-slate-700">{{ Auth::user()->created_at ? Auth::user()->created_at->format('d M Y') : '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN (8 COLS): DETAIL INFORMASI & OTORITAS -->
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-5">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Detail Informasi Akun</h3>
                    <p class="text-xs text-slate-400">Rincian parameter profil yang terdaftar dalam sistem SIMBANA.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                        <span class="text-slate-400 text-[11px] block">Nama Lengkap</span>
                        <span class="text-slate-800 font-bold block text-sm">{{ Auth::user()->name }}</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                        <span class="text-slate-400 text-[11px] block">Alamat Email</span>
                        <span class="text-slate-800 font-bold block text-sm font-mono">{{ Auth::user()->email }}</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                        <span class="text-slate-400 text-[11px] block">Nomor Telepon</span>
                        <span class="text-slate-800 font-bold block text-sm">{{ Auth::user()->phone ?? 'Belum diatur' }}</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                        <span class="text-slate-400 text-[11px] block">Zona Waktu</span>
                        <span class="text-slate-800 font-bold block text-sm font-mono">{{ Auth::user()->timezone ?? 'Asia/Jakarta (WIB)' }}</span>
                    </div>
                    <div class="md:col-span-2 p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                        <span class="text-slate-400 text-[11px] block">Alamat / Lokasi Tugas</span>
                        <span class="text-slate-800 font-medium block">{{ Auth::user()->full_address ?? 'Universitas Nusantara PGRI Kediri' }}</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-400">Ingin memperbarui kata sandi atau data kontak?</span>
                    <a href="{{ route('profile.edit') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                        Buka Form Pengeditan
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
