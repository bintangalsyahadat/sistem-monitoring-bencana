<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SIMBANA - Sistem Informasi Monitoring Bencana Terpadu">
    <title>@yield('title', 'SIMBANA - Autentikasi')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        sage: {
                            50: '#f0f7f5',
                            100: '#dceee9',
                            200: '#b9ddd3',
                            300: '#89c4b5',
                            400: '#59a693',
                            500: '#4e9381',
                            600: '#3d7c6c',
                            700: '#326659',
                            800: '#295248',
                            900: '#22433b',
                        },
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f5f7fb;
            color: #1e293b;
        }
        .soft-card-shadow {
            box-shadow: 0 4px 25px -4px rgba(112, 144, 176, 0.14), 0 2px 8px -2px rgba(112, 144, 176, 0.06);
        }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen bg-[#f5f7fb] flex flex-col items-center justify-center p-4 sm:p-6 relative overflow-x-hidden selection:bg-sage-600 selection:text-white">

    <!-- Soft Organic Decorative Blobs -->
    <div class="pointer-events-none fixed -top-24 -left-24 w-80 h-80 rounded-full bg-sage-200/40 blur-3xl"></div>
    <div class="pointer-events-none fixed -bottom-24 -right-24 w-80 h-80 rounded-full bg-[#fed049]/25 blur-3xl"></div>

    <div class="w-full max-w-md relative z-10 space-y-5">
        <!-- Brand Header -->
        <div class="flex flex-col items-center text-center">
            <a href="{{ route('landing') }}" class="inline-flex items-center space-x-2.5 group">
                <div class="w-11 h-11 rounded-2xl bg-[#fed049] flex items-center justify-center shadow-sm group-hover:scale-105 transition">
                    <i class="fa-solid fa-shapes text-slate-900 text-lg"></i>
                </div>
                <div class="text-left">
                    <div class="flex items-center gap-1.5">
                        <span class="font-extrabold tracking-tight text-slate-800 text-lg">SIMBANA</span>
                        <span class="text-[9px] font-mono px-2 py-0.5 rounded-full bg-sage-100 text-sage-700 font-bold">EWS</span>
                    </div>
                    <p class="text-[11px] text-slate-400 font-medium">Sistem Informasi Monitoring Bencana</p>
                </div>
            </a>
        </div>

        <!-- Auth Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 soft-card-shadow border border-slate-200/80">
            @yield('content')
        </div>

        <p class="text-center text-[11px] text-slate-400">
            &copy; {{ date('Y') }} SIMBANA Early Warning System
        </p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.password-toggle').forEach(button => {
                button.addEventListener('click', function() {
                    const input = this.parentElement.querySelector('input');
                    const icon = this.querySelector('i');
                    if (!input || !icon) return;
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            });

            @if ($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal',
                    html: `<div style="text-align:left;max-height:150px;overflow-y:auto;font-size:13px;">@foreach ($errors->all() as $error)<p class="mb-1">&bull; {{ $error }}</p>@endforeach</div>`,
                    confirmButtonColor: '#3d7c6c',
                    confirmButtonText: 'OK'
                });
            @endif

            @if (session('status'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: '{{ session("status") }}',
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>
