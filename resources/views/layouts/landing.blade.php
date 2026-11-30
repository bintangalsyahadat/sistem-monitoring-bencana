<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'SIMBANA adalah platform monitoring bencana multirisiko berbasis IoT untuk kampus, gedung, dan instansi.')">
    <meta name="theme-color" content="#f5f7fb">
    <title>@yield('title', 'SIMBANA — Sistem Monitoring Bencana Terpadu')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        appbg: '#f5f7fb',
                        sage: { 50: '#f0f7f5', 100: '#dceee9', 200: '#bcddd4', 500: '#4e9381', 600: '#3d7c6c', 700: '#326659', 800: '#2a5349' },
                        amberchip: '#f8d264'
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace']
                    },
                    borderRadius: { '2xl': '1.25rem', '3xl': '1.75rem', '4xl': '2.25rem' }
                }
            }
        };
    </script>
    <style>
        :root { color-scheme: light; }
        html { scroll-behavior: smooth; scroll-padding-top: 6rem; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f5f7fb; color: #17212b; overflow-x: hidden; }
        .soft-card-shadow { box-shadow: 0 4px 25px -4px rgba(112, 144, 176, 0.12), 0 2px 8px -2px rgba(112, 144, 176, 0.06); }
        .ambient-blob { position: absolute; border-radius: 9999px; filter: blur(85px); pointer-events: none; }
        .interactive-card { transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
        .interactive-card:hover { transform: translateY(-4px); box-shadow: 0 14px 30px -8px rgba(61, 124, 108, .16); border-color: rgba(61, 124, 108, .38); }
        .interactive-cta { transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease; }
        .interactive-cta:hover { transform: translateY(-2px); box-shadow: 0 10px 22px -8px rgba(61, 124, 108, .34); }
        .interactive-cta:active { transform: translateY(0); box-shadow: none; }
        .nav-link-animated { position: relative; transition: color .2s ease, transform .2s ease; }
        .nav-link-animated::after { content: ''; position: absolute; left: 50%; bottom: -.35rem; width: 100%; height: 2px; border-radius: 9999px; background: #3d7c6c; transform: translateX(-50%) scaleX(0); transform-origin: center; transition: transform .2s ease; }
        .nav-link-animated:hover, .nav-link-animated.is-active { color: #3d7c6c; }
        .nav-link-animated:hover { transform: translateY(-1px); }
        .nav-link-animated:hover::after, .nav-link-animated.is-active::after { transform: translateX(-50%) scaleX(1); }
        .footer-link { transition: color .2s ease, transform .2s ease; }
        .footer-link:hover { color: #fff; transform: translateX(4px); }
        .footer-section-content { display: block; }
        .footer-section-toggle { pointer-events: none; }
        #scrollToTopBtn { opacity: 0; visibility: hidden; transform: translateY(8px); transition: opacity .2s ease, visibility .2s ease, transform .2s ease; }
        #scrollToTopBtn.is-visible { opacity: 1; visibility: visible; transform: translateY(0); }
        @media (max-width: 767px) {
            .footer-section-content { display: none; }
            .footer-section-content.is-open { display: block; }
            .footer-section-toggle { pointer-events: auto; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
            [data-aos] { opacity: 1 !important; transform: none !important; }
        }
    </style>
    @stack('head')
</head>
<body class="min-h-screen antialiased">
    <div class="fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="ambient-blob -left-36 -top-32 h-96 w-96 bg-[#3d7c6c]/[0.08]"></div>
        <div class="ambient-blob -right-32 top-52 h-80 w-80 bg-[#fed049]/[0.15]"></div>
        <div class="ambient-blob left-1/3 top-[48rem] h-96 w-96 bg-[#dceee9]/[0.4]"></div>
    </div>

    <header class="sticky top-0 z-50 border-b border-slate-200/70 bg-white/85 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8" aria-label="Navigasi utama">
            <a href="{{ route('landing') }}" class="flex shrink-0 items-center gap-2.5 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-sage-600" aria-label="SIMBANA, beranda">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#fed049] text-sage-800"><i class="fa-solid fa-shapes text-lg"></i></span>
                <span class="text-lg font-extrabold tracking-tight text-slate-900">SIMBANA</span>
            </a>

            <div class="hidden items-center gap-7 md:flex">
                <a href="{{ route('landing') }}" class="nav-link-animated py-2 text-sm font-semibold {{ request()->routeIs('landing') ? 'is-active' : 'text-slate-600' }}">Beranda</a>
                <a href="{{ route('features') }}" class="nav-link-animated py-2 text-sm font-semibold {{ request()->routeIs('features') ? 'is-active' : 'text-slate-600' }}">Fitur Sistem</a>
                <a href="{{ route('about') }}" class="nav-link-animated py-2 text-sm font-semibold {{ request()->routeIs('about') ? 'is-active' : 'text-slate-600' }}">Tentang</a>
                <a href="{{ route('contact') }}" class="nav-link-animated py-2 text-sm font-semibold {{ request()->routeIs('contact') ? 'is-active' : 'text-slate-600' }}">Kontak</a>
            </div>

            <div class="hidden items-center gap-3 md:flex">
                @auth
                    <a href="{{ route('demo') }}" class="nav-link-animated text-sm font-semibold text-slate-600">Mode Demo</a>
                    <a href="{{ route('dashboard') }}" class="interactive-cta inline-flex items-center gap-2 rounded-2xl bg-[#3d7c6c] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#326659]">Dashboard <i class="fa-solid fa-arrow-right text-xs"></i></a>
                @else
                    <a href="{{ route('login') }}" class="nav-link-animated text-sm font-semibold text-slate-600">Masuk</a>
                    <a href="{{ route('register') }}" class="interactive-cta inline-flex items-center gap-2 rounded-2xl bg-[#3d7c6c] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#326659]">Daftar <i class="fa-solid fa-arrow-right text-xs"></i></a>
                @endauth
            </div>

            <button type="button" id="mobileMenuButton" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 md:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="mobileMenu">
                <i class="fa-solid fa-bars"></i>
            </button>
        </nav>

        <div id="mobileMenu" class="hidden border-t border-slate-200/70 bg-white px-4 pb-5 pt-3 md:hidden">
            <div class="mx-auto grid max-w-6xl gap-1">
                <a href="{{ route('landing') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('landing') ? 'bg-sage-50 text-sage-700' : 'text-slate-700 hover:bg-slate-50' }}">Beranda</a>
                <a href="{{ route('features') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('features') ? 'bg-sage-50 text-sage-700' : 'text-slate-700 hover:bg-slate-50' }}">Fitur Sistem</a>
                <a href="{{ route('about') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('about') ? 'bg-sage-50 text-sage-700' : 'text-slate-700 hover:bg-slate-50' }}">Tentang</a>
                <a href="{{ route('contact') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('contact') ? 'bg-sage-50 text-sage-700' : 'text-slate-700 hover:bg-slate-50' }}">Kontak</a>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    @auth
                        <a href="{{ route('demo') }}" class="interactive-cta inline-flex items-center justify-center rounded-2xl border border-slate-200 px-3 py-3 text-sm font-bold text-slate-700">Mode Demo</a>
                        <a href="{{ route('dashboard') }}" class="interactive-cta inline-flex items-center justify-center rounded-2xl bg-[#3d7c6c] px-3 py-3 text-sm font-bold text-white">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="interactive-cta inline-flex items-center justify-center rounded-2xl border border-slate-200 px-3 py-3 text-sm font-bold text-slate-700">Masuk</a>
                        <a href="{{ route('register') }}" class="interactive-cta inline-flex items-center justify-center rounded-2xl bg-[#3d7c6c] px-3 py-3 text-sm font-bold text-white">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="mt-20 bg-[#203b35] text-slate-300">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
                <div>
                    <a href="{{ route('landing') }}" class="mb-3 inline-flex items-center gap-2.5 text-white">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#fed049] text-sage-800"><i class="fa-solid fa-shapes"></i></span>
                        <span class="text-lg font-extrabold">SIMBANA</span>
                    </a>
                    <p class="max-w-xs text-sm leading-6 text-slate-300/80">Platform pemantauan multirisiko berbasis IoT untuk membantu kampus dan gedung merespons potensi bencana lebih dini.</p>
                </div>

                <section>
                    <button class="footer-section-toggle flex w-full items-center justify-between py-1 text-left font-bold text-white" type="button" aria-expanded="true" aria-controls="footerPublic">
                        Portal Publik <i class="fa-solid fa-chevron-down text-xs md:hidden"></i>
                    </button>
                    <div class="footer-section-content mt-3 space-y-2.5 text-sm" id="footerPublic">
                        <a class="footer-link block" href="{{ route('landing') }}">Beranda <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i></a>
                        <a class="footer-link block" href="{{ route('features') }}">Fitur Sistem <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i></a>
                        <a class="footer-link block" href="{{ route('about') }}">Tentang <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i></a>
                        <a class="footer-link block" href="{{ route('contact') }}">Kontak <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i></a>
                    </div>
                </section>

                <section>
                    <button class="footer-section-toggle flex w-full items-center justify-between py-1 text-left font-bold text-white" type="button" aria-expanded="true" aria-controls="footerPlatform">
                        Akses Platform <i class="fa-solid fa-chevron-down text-xs md:hidden"></i>
                    </button>
                    <div class="footer-section-content mt-3 space-y-2.5 text-sm" id="footerPlatform">
                        <a class="footer-link block" href="{{ route('dashboard') }}">Live Dashboard <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i></a>
                        <a class="footer-link block" href="{{ route('demo') }}">Mode Demo EWS <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i></a>
                        @auth
                            <a class="footer-link block" href="{{ route('devices.index') }}">Manajemen Node <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i></a>
                            <a class="footer-link block" href="{{ route('device-logs.index') }}">Riwayat Log <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i></a>
                        @else
                            <a class="footer-link block" href="{{ route('login') }}">Masuk Akun <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i></a>
                            <a class="footer-link block" href="{{ route('register') }}">Daftar Baru <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i></a>
                        @endauth
                    </div>
                </section>

                <section>
                    <button class="footer-section-toggle flex w-full items-center justify-between py-1 text-left font-bold text-white" type="button" aria-expanded="true" aria-controls="footerInfo">
                        Info &amp; Kontak <i class="fa-solid fa-chevron-down text-xs md:hidden"></i>
                    </button>
                    <div class="footer-section-content mt-3 space-y-3 text-sm" id="footerInfo">
                        <p class="flex gap-2.5 leading-6"><i class="fa-solid fa-location-dot mt-1 text-[#fed049]"></i><span>Laboratorium IoT Terpadu, Jawa Timur, Indonesia</span></p>
                        <a class="footer-link inline-flex items-center gap-2" href="mailto:support@simbana.id"><i class="fa-regular fa-envelope text-[#fed049]"></i>support@simbana.id</a>
                    </div>
                </section>
            </div>

            <div class="mt-10 flex flex-col gap-3 border-t border-white/10 pt-5 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
                <p>© {{ date('Y') }} SIMBANA EWS Platform. Seluruh hak cipta dilindungi.</p>
                <p class="font-mono">ESP8266 Telemetry · Multi-Hazard EWS</p>
            </div>
        </div>
    </footer>

    <button id="scrollToTopBtn" type="button" class="fixed bottom-5 right-5 z-40 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#3d7c6c] text-white soft-card-shadow hover:bg-[#326659]" aria-label="Kembali ke atas">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (window.AOS) {
                AOS.init({ duration: reduceMotion ? 0 : 650, once: true, offset: 70, disable: reduceMotion });
            }

            const menuButton = document.getElementById('mobileMenuButton');
            const mobileMenu = document.getElementById('mobileMenu');
            if (menuButton && mobileMenu) {
                menuButton.addEventListener('click', function () {
                    const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
                    menuButton.setAttribute('aria-expanded', String(!isOpen));
                    menuButton.setAttribute('aria-label', isOpen ? 'Buka menu' : 'Tutup menu');
                    mobileMenu.classList.toggle('hidden', isOpen);
                    menuButton.innerHTML = isOpen ? '<i class="fa-solid fa-bars"></i>' : '<i class="fa-solid fa-xmark"></i>';
                });
            }

            const footerToggles = document.querySelectorAll('.footer-section-toggle');
            const mobileFooterQuery = window.matchMedia('(max-width: 767px)');
            const setFooterState = function (isMobile) {
                footerToggles.forEach(function (button) {
                    button.setAttribute('aria-expanded', String(!isMobile));
                    if (isMobile) {
                        document.getElementById(button.getAttribute('aria-controls')).classList.remove('is-open');
                    }
                });
            };
            window.toggleFooterSection = function (button) {
                if (!mobileFooterQuery.matches) return;
                const content = document.getElementById(button.getAttribute('aria-controls'));
                const isOpen = button.getAttribute('aria-expanded') === 'true';
                button.setAttribute('aria-expanded', String(!isOpen));
                content.classList.toggle('is-open', !isOpen);
            };
            setFooterState(mobileFooterQuery.matches);
            mobileFooterQuery.addEventListener('change', function (event) {
                setFooterState(event.matches);
            });
            footerToggles.forEach(function (button) {
                button.addEventListener('click', function () {
                    window.toggleFooterSection(button);
                });
            });

            const scrollButton = document.getElementById('scrollToTopBtn');
            if (scrollButton) {
                window.addEventListener('scroll', function () {
                    scrollButton.classList.toggle('is-visible', window.scrollY > 360);
                }, { passive: true });
                scrollButton.addEventListener('click', function () {
                    window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
