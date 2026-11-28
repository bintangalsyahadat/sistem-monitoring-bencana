@extends('layouts.guest')

@section('title', 'Verifikasi Email - SIMBANA')

@section('content')
    <div class="text-center mb-5">
        <div class="w-14 h-14 rounded-2xl bg-sage-50 text-sage-600 border border-sage-200 flex items-center justify-center text-2xl mx-auto mb-3">
            <i class="fa-regular fa-envelope-open"></i>
        </div>
        <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Verifikasi Email Anda</h2>
        <p class="text-xs text-slate-400 mt-1">Silakan periksa kotak masuk email Anda untuk tautan verifikasi</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            <span>Tautan verifikasi baru telah dikirim ke alamat email Anda.</span>
        </div>
    @endif

    <div class="space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full py-3 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-bold flex items-center justify-center gap-2 shadow-sm transition">
                <i class="fa-solid fa-paper-plane"></i> Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold flex items-center justify-center gap-2 transition">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar
            </button>
        </form>
    </div>

    <div class="pt-4 mt-4 border-t border-slate-100 text-center text-xs">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 text-slate-400 hover:text-slate-600">
            <i class="fa-solid fa-house"></i> Kembali ke Beranda
        </a>
    </div>
@endsection
