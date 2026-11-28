@extends('layouts.guest')

@section('title', 'Masuk - SIMBANA')

@section('content')
    <div class="text-center mb-6">
        <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Selamat Datang Kembali</h2>
        <p class="text-xs text-slate-400 mt-1">Masuk ke pusat komando monitoring bencana Anda</p>
    </div>

    @if (session('status'))
        <div class="mb-4 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                <i class="fa-regular fa-envelope text-sage-600 mr-1"></i> Alamat Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                   placeholder="nama@email.com"
                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-200' }} text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none transition">
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-semibold text-slate-700">
                    <i class="fa-solid fa-lock text-sage-600 mr-1"></i> Kata Sandi
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-[11px] font-semibold text-sage-600 hover:text-sage-700">
                        Lupa sandi?
                    </a>
                @endif
            </div>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       placeholder="Masukkan kata sandi"
                       class="w-full px-4 py-2.5 pr-10 rounded-2xl bg-slate-50 border {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-200' }} text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none transition">
                <button type="button" class="password-toggle absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-sage-600 text-xs p-1">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>

        <!-- Remember Me -->
        <div class="flex items-center gap-2 pt-0.5">
            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}
                   class="w-4 h-4 rounded border-slate-300 text-sage-600 focus:ring-sage-500">
            <label for="remember" class="text-xs text-slate-600 cursor-pointer">Ingat sesi saya</label>
        </div>

        <!-- Submit -->
        <button type="submit" class="w-full py-3 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-bold flex items-center justify-center gap-2 shadow-sm transition">
            <i class="fa-solid fa-right-to-bracket"></i> Masuk ke Dashboard
        </button>

        <!-- Footer Links -->
        <div class="pt-4 border-t border-slate-100 text-center space-y-2 text-xs">
            <p class="text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-sage-600 hover:text-sage-700">Daftar sekarang</a>
            </p>
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 text-[11px] text-slate-400 hover:text-slate-600 transition">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </form>
@endsection
