@extends('layouts.app')

@section('title', 'Edit Pengguna - SIMBANA')
@section('page-title', 'Edit Akun Pengguna')
@section('page-subtitle', 'Perbarui data staf: ' . $user->name)

@section('content')
<div class="space-y-6">

    <div class="flex items-center space-x-3">
        <a href="{{ route('users.index') }}" class="w-9 h-9 rounded-2xl bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 soft-card-shadow flex items-center justify-center transition" title="Kembali">
            <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-800">Edit Akun Pengguna</h2>
            <p class="text-xs text-slate-400 mt-0.5">{{ $user->name }} &bull; {{ $user->email }}</p>
        </div>
    </div>

    <div class="max-w-2xl bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
        <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                    @error('name') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 font-mono focus:border-sage-500 focus:outline-none">
                    @error('email') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Peran (Role) <span class="text-rose-500">*</span></label>
                    <select name="role" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none font-semibold">
                        <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User / Teknisi Kampus</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                </div>

                <div class="md:col-span-2 p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-3">
                    <span class="font-bold text-slate-700 block">Ubah Sandi Pengguna (Opsional)</span>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-slate-500 mb-1">Sandi Baru (Kosongkan bila tidak diubah)</label>
                            <input type="password" name="password" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-slate-500 mb-1">Konfirmasi Sandi Baru</label>
                            <input type="password" name="password_confirmation" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-3 flex justify-end gap-2">
                <a href="{{ route('users.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-semibold hover:bg-slate-200 transition">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-xl bg-sage-600 hover:bg-sage-700 text-white font-semibold transition soft-card-shadow flex items-center gap-1.5">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
