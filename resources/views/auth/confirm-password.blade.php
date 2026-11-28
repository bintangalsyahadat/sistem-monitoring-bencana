@extends('layouts.guest')

@section('title', 'Konfirmasi Sandi - SIMBANA')

@section('content')
    <div class="text-center mb-5">
        <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-500 border border-amber-200 flex items-center justify-center text-2xl mx-auto mb-3">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Pemeriksaan Keamanan</h2>
        <p class="text-xs text-slate-400 mt-1">Konfirmasi kata sandi Anda sebelum melanjutkan</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                <i class="fa-solid fa-lock text-sage-600 mr-1"></i> Kata Sandi Saat Ini
            </label>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="current-password" autofocus
                       placeholder="Masukkan kata sandi Anda"
                       class="w-full px-4 py-2.5 pr-10 rounded-2xl bg-slate-50 border {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-200' }} text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none transition">
                <button type="button" class="password-toggle absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-sage-600 text-xs p-1">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="w-full py-3 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold flex items-center justify-center gap-2 shadow-sm transition">
            <i class="fa-solid fa-circle-check"></i> Konfirmasi Kata Sandi
        </button>

        <div class="pt-3 border-t border-slate-100 text-center text-xs">
            <a href="{{ url()->previous() }}" class="inline-flex items-center gap-1.5 text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
@endsection
