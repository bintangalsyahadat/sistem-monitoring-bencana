@extends('layouts.guest')

@section('title', 'Atur Ulang Kata Sandi - SIMBANA')

@section('content')
    <div class="text-center mb-6">
        <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Buat Kata Sandi Baru</h2>
        <p class="text-xs text-slate-400 mt-1">Masukkan kata sandi baru untuk akun SIMBANA Anda</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" id="resetForm" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                <i class="fa-regular fa-envelope text-sage-600 mr-1"></i> Alamat Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required readonly
                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-100 border border-slate-200 text-xs text-slate-500 font-mono cursor-not-allowed">
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                <i class="fa-solid fa-lock text-sage-600 mr-1"></i> Kata Sandi Baru
            </label>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       placeholder="Masukkan kata sandi baru"
                       class="w-full px-4 py-2.5 pr-10 rounded-2xl bg-slate-50 border {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-200' }} text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none transition">
                <button type="button" class="password-toggle absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-sage-600 text-xs p-1">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">
                <i class="fa-solid fa-lock text-sage-600 mr-1"></i> Konfirmasi Kata Sandi
            </label>
            <div class="relative">
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       placeholder="Ulangi kata sandi baru"
                       class="w-full px-4 py-2.5 pr-10 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none transition">
                <button type="button" class="password-toggle absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-sage-600 text-xs p-1">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
            <div id="password-match" class="text-[11px] font-medium mt-1.5"></div>
        </div>

        <button type="submit" class="w-full py-3 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-bold flex items-center justify-center gap-2 shadow-sm transition">
            <i class="fa-solid fa-rotate"></i> Simpan Kata Sandi Baru
        </button>

        <div class="pt-4 border-t border-slate-100 text-center text-xs">
            <p class="text-slate-500">
                Ingat kata sandi Anda?
                <a href="{{ route('login') }}" class="font-bold text-sage-600 hover:text-sage-700">Masuk di sini</a>
            </p>
        </div>
    </form>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirmation');
            const matchText = document.getElementById('password-match');

            function checkMatch() {
                if (!confirmInput.value) { matchText.innerHTML = ''; return; }
                matchText.innerHTML = (passwordInput.value === confirmInput.value)
                    ? '<span class="text-emerald-600"><i class="fa-solid fa-circle-check mr-1"></i>Kata sandi cocok</span>'
                    : '<span class="text-rose-600"><i class="fa-solid fa-circle-xmark mr-1"></i>Kata sandi tidak cocok</span>';
            }

            passwordInput.addEventListener('input', checkMatch);
            confirmInput.addEventListener('input', checkMatch);

            document.getElementById('resetForm').addEventListener('submit', function(e) {
                if (passwordInput.value !== confirmInput.value) {
                    e.preventDefault();
                    Swal.fire({ icon: 'error', title: 'Sandi Tidak Cocok', text: 'Pastikan konfirmasi kata sandi sama.', confirmButtonColor: '#3d7c6c' });
                }
            });
        });
    </script>
    @endpush
@endsection
