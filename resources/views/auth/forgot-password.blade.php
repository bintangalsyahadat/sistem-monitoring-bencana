@extends('layouts.guest')

@section('title', 'Lupa Kata Sandi - SIMBANA')

@section('content')
    <div class="text-center mb-6">
        <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Reset Kata Sandi</h2>
        <p class="text-xs text-slate-400 mt-1">Masukkan email terdaftar untuk menerima tautan pemulihan</p>
    </div>

    @if (session('status'))
        <div class="mb-4 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                <i class="fa-regular fa-envelope text-sage-600 mr-1"></i> Alamat Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="nama@email.com"
                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-200' }} text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none transition">
        </div>

        <button type="submit" class="w-full py-3 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-bold flex items-center justify-center gap-2 shadow-sm transition">
            <i class="fa-solid fa-paper-plane"></i> Kirim Tautan Reset
        </button>

        <div class="pt-4 border-t border-slate-100 text-center space-y-2 text-xs">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 font-semibold text-sage-600 hover:text-sage-700">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Halaman Masuk
            </a>
            <p class="text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-sage-600 hover:text-sage-700">Daftar di sini</a>
            </p>
        </div>
    </form>
@endsection
