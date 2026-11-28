@extends('layouts.guest')

@section('title', 'Daftar Akun - SIMBANA')

@section('content')
    <div class="text-center mb-5">
        <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Buat Akun Baru</h2>
        <p class="text-xs text-slate-400 mt-1">Mulai pantau perangkat EWS multi-hazard Anda</p>
    </div>

    <form method="POST" action="{{ route('register') }}" id="registerForm" class="space-y-3.5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">
                    <i class="fa-regular fa-user text-sage-600 mr-1"></i> Nama Lengkap
                </label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                       placeholder="Nama lengkap"
                       class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-200' }} text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none transition">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">
                    <i class="fa-regular fa-envelope text-sage-600 mr-1"></i> Email
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                       placeholder="nama@email.com"
                       class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-200' }} text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none transition">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">
                    <i class="fa-solid fa-lock text-sage-600 mr-1"></i> Kata Sandi
                </label>
                <div class="relative">
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           placeholder="Kata sandi"
                           class="w-full px-3.5 py-2.5 pr-9 rounded-2xl bg-slate-50 border {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-200' }} text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none transition">
                    <button type="button" class="password-toggle absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-sage-600 text-xs p-1">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">
                    <i class="fa-solid fa-lock text-sage-600 mr-1"></i> Konfirmasi Sandi
                </label>
                <div class="relative">
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                           placeholder="Ulangi sandi"
                           class="w-full px-3.5 py-2.5 pr-9 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none transition">
                    <button type="button" class="password-toggle absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-sage-600 text-xs p-1">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Strength Bar & Match -->
        <div class="space-y-1.5">
            <div class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                <div id="password-strength" class="h-full w-0 rounded-full transition-all duration-300 bg-rose-500"></div>
            </div>
            <div id="password-match" class="text-[11px] font-medium"></div>
        </div>

        <!-- Password Requirements -->
        <ul class="grid grid-cols-2 gap-1.5 text-[11px] text-slate-400 bg-slate-50 p-3 rounded-2xl border border-slate-100">
            <li id="req-length" class="flex items-center gap-1.5"><i class="fa-regular fa-circle"></i> 8+ karakter</li>
            <li id="req-uppercase" class="flex items-center gap-1.5"><i class="fa-regular fa-circle"></i> Huruf besar</li>
            <li id="req-lowercase" class="flex items-center gap-1.5"><i class="fa-regular fa-circle"></i> Huruf kecil</li>
            <li id="req-number" class="flex items-center gap-1.5"><i class="fa-regular fa-circle"></i> Angka</li>
            <li id="req-special" class="flex items-center gap-1.5 col-span-2"><i class="fa-regular fa-circle"></i> Karakter spesial (!@#$)</li>
        </ul>

        <!-- Terms -->
        <div class="flex items-start gap-2 pt-0.5">
            <input type="checkbox" name="terms" id="terms" required
                   class="w-4 h-4 mt-0.5 rounded border-slate-300 text-sage-600 focus:ring-sage-500">
            <label for="terms" class="text-[11px] text-slate-600 leading-relaxed">
                Saya menyetujui <button type="button" onclick="openPolicyModal('Syarat & Ketentuan', 'Dengan mendaftar, Anda menyetujui ketentuan penggunaan platform monitoring SIMBANA.')" class="font-semibold text-sage-600 hover:underline">Syarat & Ketentuan</button> serta <button type="button" onclick="openPolicyModal('Kebijakan Privasi', 'Data akun dan telemetri perangkat Anda dilindungi dan hanya dapat diakses oleh pemilik dan pengguna yang diberi izin.')" class="font-semibold text-sage-600 hover:underline">Kebijakan Privasi</button>.
            </label>
        </div>

        <button type="submit" class="w-full py-3 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-bold flex items-center justify-center gap-2 shadow-sm transition">
            <i class="fa-solid fa-user-plus"></i> Buat Akun
        </button>

        <div class="pt-3 border-t border-slate-100 text-center space-y-2 text-xs">
            <p class="text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-sage-600 hover:text-sage-700">Masuk di sini</a>
            </p>
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 text-[11px] text-slate-400 hover:text-slate-600 transition">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </form>

    @push('scripts')
    <script>
        function openPolicyModal(title, text) {
            Swal.fire({ title: title, text: text, confirmButtonColor: '#3d7c6c', confirmButtonText: 'Tutup' });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirmation');
            const strengthBar = document.getElementById('password-strength');
            const matchText = document.getElementById('password-match');

            function updateRequirement(id, isValid) {
                const element = document.getElementById(id);
                if (!element) return;
                const icon = element.querySelector('i');
                if (isValid) {
                    icon.className = 'fa-solid fa-circle-check text-emerald-500';
                    element.classList.remove('text-slate-400');
                    element.classList.add('text-emerald-700', 'font-medium');
                } else {
                    icon.className = 'fa-regular fa-circle text-slate-300';
                    element.classList.add('text-slate-400');
                    element.classList.remove('text-emerald-700', 'font-medium');
                }
            }

            function checkPasswordStrength(password) {
                const reqs = {
                    length: password.length >= 8,
                    uppercase: /[A-Z]/.test(password),
                    lowercase: /[a-z]/.test(password),
                    number: /[0-9]/.test(password),
                    special: /[^A-Za-z0-9]/.test(password)
                };
                Object.keys(reqs).forEach(r => updateRequirement('req-' + r, reqs[r]));
                const score = Object.values(reqs).filter(Boolean).length;
                if (strengthBar) {
                    const widths = ['0%', '20%', '40%', '60%', '80%', '100%'];
                    const colors = ['bg-rose-500', 'bg-rose-500', 'bg-amber-500', 'bg-sky-500', 'bg-emerald-500', 'bg-sage-600'];
                    strengthBar.style.width = widths[score];
                    strengthBar.className = 'h-full rounded-full transition-all duration-300 ' + colors[score];
                }
                return score;
            }

            function checkPasswordMatch() {
                if (!matchText) return;
                if (confirmInput.value === '') { matchText.innerHTML = ''; return; }
                if (passwordInput.value === confirmInput.value) {
                    matchText.innerHTML = '<span class="text-emerald-600"><i class="fa-solid fa-circle-check mr-1"></i>Kata sandi cocok</span>';
                } else {
                    matchText.innerHTML = '<span class="text-rose-600"><i class="fa-solid fa-circle-xmark mr-1"></i>Kata sandi tidak cocok</span>';
                }
            }

            passwordInput.addEventListener('input', function() { checkPasswordStrength(this.value); checkPasswordMatch(); });
            confirmInput.addEventListener('input', checkPasswordMatch);

            document.getElementById('registerForm').addEventListener('submit', function(e) {
                if (passwordInput.value !== confirmInput.value) {
                    e.preventDefault();
                    Swal.fire({ icon: 'error', title: 'Sandi Tidak Cocok', text: 'Pastikan konfirmasi kata sandi sama.', confirmButtonColor: '#3d7c6c' });
                    return;
                }
                if (!document.getElementById('terms').checked) {
                    e.preventDefault();
                    Swal.fire({ icon: 'error', title: 'Persetujuan Diperlukan', text: 'Silakan centang syarat & ketentuan.', confirmButtonColor: '#3d7c6c' });
                    return;
                }
                if (checkPasswordStrength(passwordInput.value) < 3) {
                    e.preventDefault();
                    Swal.fire({ icon: 'warning', title: 'Sandi Terlalu Lemah', text: 'Gunakan kombinasi huruf besar, kecil, dan angka.', confirmButtonColor: '#3d7c6c' });
                }
            });
        });
    </script>
    @endpush
@endsection
