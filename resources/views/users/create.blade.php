@extends('layouts.app')

@section('title', 'Tambah Pengguna - SIMBANA')
@section('page-title', 'Tambah Pengguna Baru')
@section('page-subtitle', 'Buat akun staf atau teknisi pemantau baru.')

@section('content')
<div class="space-y-6">

    <div class="flex items-center space-x-3">
        <a href="{{ route('users.index') }}" class="w-9 h-9 rounded-2xl bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 soft-card-shadow flex items-center justify-center transition" title="Kembali">
            <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-800">Registrasi Pengguna Baru</h2>
            <p class="text-xs text-slate-400 mt-0.5">Lengkapi formulir untuk menambahkan staf atau teknisi ke sistem.</p>
        </div>
    </div>

    <div class="max-w-2xl bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
        <form action="{{ route('users.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Ahmad Rizki" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                    @error('name') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="ahmad@unpkediri.ac.id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 font-mono focus:border-sage-500 focus:outline-none">
                    @error('email') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kata Sandi <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                    @error('password') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Konfirmasi Sandi <span class="text-rose-500">*</span></label>
                    <input type="password" name="password_confirmation" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Peran (Role) <span class="text-rose-500">*</span></label>
                    <select name="role" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none font-semibold">
                        <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>User / Teknisi Kampus</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                </div>
            </div>

            <div class="pt-3 flex justify-end gap-2">
                <a href="{{ route('users.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-semibold hover:bg-slate-200 transition">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-xl bg-sage-600 hover:bg-sage-700 text-white font-semibold transition soft-card-shadow flex items-center gap-1.5">
                    <i class="fa-solid fa-user-plus"></i> Simpan Pengguna
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
