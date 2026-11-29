<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMBANA - Pusat Komando Monitoring Bencana')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        appbg: '#f5f7fb',
                        sage: {
                            50: '#f0f7f5',
                            100: '#dceee9',
                            200: '#bcddd4',
                            500: '#4e9381',
                            600: '#3d7c6c',
                            700: '#326659',
                            800: '#2a5349',
                        },
                        amberchip: '#f8d264',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace']
                    },
                    borderRadius: {
                        '2xl': '1.25rem',
                        '3xl': '1.75rem',
                        '4xl': '2.25rem'
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts & Font Awesome 6 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f5f7fb;
            color: #1e293b;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .soft-card-shadow {
            box-shadow: 0 4px 25px -4px rgba(112, 144, 176, 0.12), 0 2px 8px -2px rgba(112, 144, 176, 0.06);
        }

        /* Organic Curved Sidebar */
        .organic-sidebar {
            background: linear-gradient(180deg, #3d7d6b 0%, #30695a 100%);
            width: 76px;
            border-top-right-radius: 36px;
            border-bottom-right-radius: 36px;
            box-shadow: 6px 0 24px -4px rgba(48, 105, 90, 0.28);
            position: relative;
            transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-icon-btn {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.75);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-icon-btn:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.15);
        }
        .sidebar-icon-btn.active {
            background-color: #ffffff;
            color: #30695a !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
        }
        .sidebar-icon-btn.active span {
            color: #30695a !important;
        }

        @media (max-width: 1023px) {
            .organic-sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                width: 240px;
                z-index: 50;
                margin: 0;
                padding-left: 16px;
                padding-right: 16px;
                border-radius: 0 32px 32px 0;
                transform: translateX(-100%);
            }
            .organic-sidebar.drawer-open {
                transform: translateX(0);
            }
            .sidebar-icon-btn {
                width: 100% !important;
                height: 44px !important;
                justify-content: flex-start !important;
                padding-left: 14px !important;
                padding-right: 14px !important;
                gap: 12px !important;
            }
            .sidebar-icon-btn i {
                flex-shrink: 0;
            }
            .sidebar-icon-btn span {
                display: inline-block !important;
                color: rgba(255, 255, 255, 0.85);
            }
            .sidebar-icon-btn:hover span {
                color: #ffffff;
            }
            .sidebar-icon-btn.active span {
                color: #30695a !important;
                font-weight: 700;
            }
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen lg:h-screen lg:overflow-hidden bg-[#f5f7fb] text-slate-800 antialiased flex flex-col selection:bg-sage-600 selection:text-white">

    <!-- TOP APPLICATION COMMAND BAR -->
    <header class="sticky top-0 lg:static w-full px-4 sm:px-8 lg:px-10 py-3 sm:py-4 flex items-center justify-between bg-[#f5f7fb]/90 backdrop-blur-md lg:bg-transparent lg:backdrop-blur-none z-30 gap-3 flex-shrink-0">
        <!-- Left: Mobile Hamburger + Logo + Global Search -->
        <div class="flex items-center space-x-3 sm:space-x-6 flex-1 min-w-0 max-w-xl">
            <!-- Mobile Drawer Toggle -->
            <button type="button" onclick="toggleMobileSidebar(true)" class="lg:hidden w-10 h-10 rounded-2xl bg-white text-slate-700 hover:text-slate-900 border border-slate-200/80 flex items-center justify-center soft-card-shadow flex-shrink-0" title="Buka Menu">
                <i class="fa-solid fa-bars text-sm"></i>
            </button>

            <!-- Brand Logo -->
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 cursor-pointer flex-shrink-0">
                <div class="w-10 h-10 rounded-2xl bg-[#fed049] flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-shapes text-slate-900 text-lg"></i>
                </div>
                <div class="hidden sm:block">
                    <span class="font-extrabold tracking-tight text-slate-800 text-base">SIMBANA</span>
                    <span class="text-[9px] font-mono px-2 py-0.5 rounded-full bg-sage-100 text-sage-700 font-bold ml-1">EWS</span>
                </div>
            </a>
        </div>

        <!-- Right Controls: Clock, Settings, Notifications, Profile -->
        <div class="flex items-center space-x-2 sm:space-x-3 flex-shrink-0">
            <!-- Live Realtime Clock -->
            <div class="hidden xl:flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200/80 text-xs font-mono text-slate-600 soft-card-shadow">
                <i class="fa-regular fa-clock text-sage-600"></i>
                <span id="appLiveClock">--:--:-- WIB</span>
            </div>

            <!-- Settings / Thresholds -->
            <a href="{{ route('thresholds.index') }}" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-900 border border-slate-200/80 flex items-center justify-center transition soft-card-shadow" title="Pengaturan Ambang Batas">
                <i class="fa-solid fa-gear text-xs sm:text-sm"></i>
            </a>

            <!-- Incident Alerts -->
            <a href="{{ route('device-logs.index') }}" class="relative w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-900 border border-slate-200/80 flex items-center justify-center transition soft-card-shadow" title="Log Insiden">
                <i class="fa-regular fa-bell text-xs sm:text-sm"></i>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
            </a>

            <!-- User Profile Dropdown -->
            <div class="relative flex items-center space-x-2.5 pl-1 sm:pl-2" id="userMenuDropdown">
                <span class="text-xs font-bold text-slate-800 hidden md:inline-block">{{ Auth::user()->name ?? 'Bintang Al' }}</span>
                <button type="button" onclick="toggleUserDropdown()" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-slate-200 overflow-hidden border border-slate-300 flex items-center justify-center font-bold text-xs text-slate-600 shadow-sm focus:outline-none">
                    {{ strtoupper(substr(Auth::user()->name ?? 'BA', 0, 2)) }}
                </button>

                <!-- Dropdown Menu -->
                <div id="userDropdownContent" class="hidden absolute right-0 top-12 w-48 bg-white rounded-2xl soft-card-shadow border border-slate-100 py-2 text-xs z-50">
                    <div class="px-4 py-2 border-b border-slate-100">
                        <div class="font-bold text-slate-800 truncate">{{ Auth::user()->name ?? 'Bintang Al' }}</div>
                        <div class="text-[10px] text-slate-400 capitalize">{{ Auth::user()->role ?? 'Administrator' }}</div>
                    </div>
                    <a href="{{ route('profile.show') }}" class="flex items-center gap-2 px-4 py-2 text-slate-700 hover:bg-slate-50 transition">
                        <i class="fa-solid fa-user-gear text-slate-400 w-4"></i> Profil Saya
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-rose-600 hover:bg-rose-50 transition">
                            <i class="fa-solid fa-arrow-right-from-bracket w-4"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- MOBILE BACKDROP OVERLAY -->
    <div id="mobileSidebarBackdrop" onclick="toggleMobileSidebar(false)" class="hidden fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden transition-opacity"></div>

    <!-- MAIN BODY WRAPPER: SIDEBAR + CONTENT -->
    <div class="flex-1 flex min-h-0 overflow-visible lg:overflow-hidden relative">

        <!-- LEFT ORGANIC SAGE SIDEBAR -->
        <aside id="organicSidebar" class="organic-sidebar lg:my-2 lg:h-[calc(100%-1rem)] flex flex-col items-stretch lg:items-center justify-between py-6 flex-shrink-0 z-50">
            <!-- Top Navigation Icons -->
            <div class="flex flex-col items-stretch lg:items-center space-y-2.5 lg:space-y-4">
                <!-- Mobile Drawer Header + Close Button -->
                <div class="lg:hidden flex items-center justify-between pb-3 mb-2 border-b border-white/15">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-[#fed049] flex items-center justify-center shadow-sm">
                            <i class="fa-solid fa-shapes text-slate-900 text-sm"></i>
                        </div>
                        <span class="font-extrabold text-white text-sm tracking-tight">SIMBANA</span>
                    </div>
                    <button type="button" onclick="toggleMobileSidebar(false)" class="w-9 h-9 rounded-xl flex items-center justify-center text-white/80 hover:text-white hover:bg-white/15 transition" title="Tutup Menu">
                        <i class="fa-solid fa-xmark text-base"></i>
                    </button>
                </div>

                <!-- Monitoring Dashboard (Home) -->
                <a href="{{ route('dashboard') }}" class="sidebar-icon-btn {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Monitoring Live">
                    <i class="fa-solid fa-table-cells-large text-base w-5 text-center"></i>
                    <span class="lg:hidden text-xs font-semibold whitespace-nowrap">Monitoring Live</span>
                </a>

                <!-- Devices / Nodes -->
                <a href="{{ route('devices.index') }}" class="sidebar-icon-btn {{ request()->routeIs('devices.*') ? 'active' : '' }}" title="Daftar Node Stasiun">
                    <i class="fa-solid fa-microchip text-base w-5 text-center"></i>
                    <span class="lg:hidden text-xs font-semibold whitespace-nowrap">Daftar Node</span>
                </a>

                <!-- Incident Logs -->
                <a href="{{ route('device-logs.index') }}" class="sidebar-icon-btn {{ request()->routeIs('device-logs.*') ? 'active' : '' }}" title="Log Insiden Bencana">
                    <i class="fa-solid fa-clipboard-list text-base w-5 text-center"></i>
                    <span class="lg:hidden text-xs font-semibold whitespace-nowrap">Log Insiden</span>
                </a>

                <!-- Thresholds -->
                <a href="{{ route('thresholds.index') }}" class="sidebar-icon-btn {{ request()->routeIs('thresholds.*') ? 'active' : '' }}" title="Pengaturan Ambang Batas">
                    <i class="fa-solid fa-sliders text-base w-5 text-center"></i>
                    <span class="lg:hidden text-xs font-semibold whitespace-nowrap">Ambang Batas</span>
                </a>
            </div>

            <!-- Bottom Action Icons -->
            <div class="flex flex-col items-stretch lg:items-center space-y-2.5 lg:space-y-4">
                @if(request()->routeIs('demo'))
                <button type="button" onclick="if(typeof triggerSimModal === 'function') triggerSimModal(); toggleMobileSidebar(false);" class="sidebar-icon-btn" title="Panel Skenario Bencana">
                    <i class="fa-solid fa-bolt text-amber-300 text-base w-5 text-center animate-pulse"></i>
                    <span class="lg:hidden text-xs font-semibold whitespace-nowrap">Panel Skenario</span>
                </button>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="sidebar-icon-btn hover:bg-rose-500/20 hover:text-rose-200" title="Keluar">
                        <i class="fa-solid fa-arrow-right-from-bracket text-sm w-5 text-center"></i>
                        <span class="lg:hidden text-xs font-semibold whitespace-nowrap">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- RIGHT MAIN SCROLLABLE CONTENT CANVAS -->
        <main class="flex-1 overflow-y-auto px-4 sm:px-6 lg:px-8 pb-8 space-y-6">
            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    <script>
        // Realtime Clock (Format HH:mm:ss menggunakan pemisah titik dua ':')
        function updateAppClock() {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            const str = `${h}:${m}:${s} WIB`;
            const el = document.getElementById('appLiveClock');
            if (el) el.textContent = str;
        }
        setInterval(updateAppClock, 1000);
        updateAppClock();

        // Responsive Sidebar Drawer Toggle
        function toggleMobileSidebar(open) {
            const sidebar = document.getElementById('organicSidebar');
            const backdrop = document.getElementById('mobileSidebarBackdrop');
            if (!sidebar || !backdrop) return;
            if (open) {
                sidebar.classList.add('drawer-open');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.remove('drawer-open');
                backdrop.classList.add('hidden');
            }
        }

        // Profile Dropdown Toggle
        function toggleUserDropdown() {
            const dropdown = document.getElementById('userDropdownContent');
            if (dropdown) dropdown.classList.toggle('hidden');
        }

        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            const menu = document.getElementById('userMenuDropdown');
            const dropdown = document.getElementById('userDropdownContent');
            if (menu && dropdown && !menu.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
