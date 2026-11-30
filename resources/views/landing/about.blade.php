@extends('layouts.landing')

@section('title', 'Tentang SIMBANA')
@section('meta_description', 'Tentang misi SIMBANA untuk membantu kampus, gedung, dan instansi membangun kesiapsiagaan bencana berbasis telemetri.')

@section('content')
    <section class="mx-auto max-w-6xl px-4 pb-10 pt-14 sm:px-6 sm:pt-20 lg:px-8">
        <div class="max-w-3xl" data-aos="fade-up">
            <h1 class="text-4xl font-extrabold leading-tight tracking-tight text-slate-950 sm:text-5xl">Membangun Ketangguhan Kampus &amp; Gedung Melalui Telemetri Terbuka</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg sm:leading-8">SIMBANA menghubungkan sensor lapangan, node IoT, dan pemantauan terpusat agar organisasi dapat memahami kondisi lingkungan dengan lebih baik.</p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 pb-16 sm:px-6 lg:px-8">
        <div class="grid gap-5 lg:grid-cols-12">
            <article class="interactive-card group relative min-h-[420px] overflow-hidden rounded-3xl border border-slate-200/80 bg-gradient-to-br from-[#294f45] via-[#3d7c6c] to-[#a5c1a8] text-white soft-card-shadow lg:col-span-7" data-aos="fade-up">
                <div class="absolute inset-0 flex items-center justify-center text-white/20" aria-hidden="true"><i class="fa-solid fa-building-columns text-8xl"></i></div>
                <img src="{{ asset('img/simbana_campus_building.jpg') }}" alt="Gedung kampus yang menggunakan sistem pemantauan SIMBANA" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105" onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-t from-[#17342d]/95 via-[#17342d]/40 to-transparent"></div>
                <div class="relative flex min-h-[420px] flex-col justify-end p-6 sm:p-9">
                    <h2 class="max-w-xl text-2xl font-extrabold leading-tight tracking-tight sm:text-3xl">Mengapa Pemantauan Multirisiko Terpadu Penting?</h2>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-white/80">Ancaman lingkungan hadir dalam berbagai bentuk. Informasi dari kanal gempa, api, gas, dan air membantu tim melihat kondisi secara menyeluruh, bukan terpisah-pisah.</p>
                    <a href="{{ route('features') }}" class="interactive-cta mt-6 inline-flex w-fit items-center gap-2 rounded-full bg-white px-5 py-3 text-sm font-bold text-sage-800 hover:bg-sage-50">Lihat Spesifikasi Sistem <i class="fa-solid fa-arrow-right text-xs"></i></a>
                </div>
            </article>

            <div class="grid grid-cols-2 gap-4 lg:col-span-5" data-aos="fade-up" data-aos-delay="100">
                <article class="interactive-card flex min-h-44 flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-5 soft-card-shadow sm:p-6">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sage-50 text-sage-700"><i class="fa-solid fa-sliders"></i></span>
                    <div><p class="font-mono text-3xl font-extrabold text-sage-700">4</p><h3 class="mt-1 text-sm font-bold text-slate-900">Kanal Sensor</h3><p class="mt-1 text-xs leading-5 text-slate-500">Gempa, api, gas, banjir</p></div>
                </article>
                <article class="interactive-card flex min-h-44 flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-5 soft-card-shadow sm:p-6">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-600"><i class="fa-solid fa-rotate"></i></span>
                    <div><p class="font-mono text-3xl font-extrabold text-sky-600">2.5 <span class="text-base">dtk</span></p><h3 class="mt-1 text-sm font-bold text-slate-900">Polling Live</h3><p class="mt-1 text-xs leading-5 text-slate-500">Pembaruan berkala dashboard</p></div>
                </article>
                <article class="interactive-card flex min-h-44 flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-5 soft-card-shadow sm:p-6">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600"><i class="fa-solid fa-link-slash"></i></span>
                    <div><p class="font-mono text-3xl font-extrabold text-slate-700">&gt;30 <span class="text-base">dtk</span></p><h3 class="mt-1 text-sm font-bold text-slate-900">Batas Offline</h3><p class="mt-1 text-xs leading-5 text-slate-500">Node tanpa data terbaru</p></div>
                </article>
                <article class="interactive-card flex min-h-44 flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-5 soft-card-shadow sm:p-6">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i class="fa-solid fa-people-group"></i></span>
                    <div><p class="font-mono text-xl font-extrabold text-amber-700">Multi-Tenant</p><h3 class="mt-1 text-sm font-bold text-slate-900">Akses Terisolasi</h3><p class="mt-1 text-xs leading-5 text-slate-500">Per akun dan perangkat</p></div>
                </article>
            </div>
        </div>
    </section>

    <section class="border-y border-slate-200/70 bg-white/70 py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto mb-10 max-w-2xl text-center" data-aos="fade-up">
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Dirancang untuk Berbagai Lingkungan</h2>
                <p class="mt-4 leading-7 text-slate-600">Penerapan multi-node mendukung kebutuhan pemantauan di lokasi dan organisasi yang beragam.</p>
            </div>
            <div class="grid gap-4 md:grid-cols-3">
                <article class="interactive-card rounded-3xl border border-slate-200/80 bg-white p-6 soft-card-shadow" data-aos="fade-up">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sage-50 text-sage-700"><i class="fa-solid fa-graduation-cap text-xl"></i></span>
                    <h3 class="mt-5 font-bold text-slate-900">Kampus &amp; Universitas</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Pantau area belajar, laboratorium, fasilitas umum, dan gedung kampus dari beberapa node.</p>
                </article>
                <article class="interactive-card rounded-3xl border border-slate-200/80 bg-white p-6 soft-card-shadow" data-aos="fade-up" data-aos-delay="75">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-600"><i class="fa-solid fa-building text-xl"></i></span>
                    <h3 class="mt-5 font-bold text-slate-900">Gedung Terintegrasi</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Letakkan node di titik strategis dan bagikan akses pemantauan kepada tim gedung.</p>
                </article>
                <article class="interactive-card rounded-3xl border border-slate-200/80 bg-white p-6 soft-card-shadow" data-aos="fade-up" data-aos-delay="150">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600"><i class="fa-solid fa-landmark text-xl"></i></span>
                    <h3 class="mt-5 font-bold text-slate-900">Instansi Independen</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Kelola perangkat mandiri dan skala jaringan pemantauan sesuai kebutuhan organisasi.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 pt-14 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-sage-50 p-6 sm:flex sm:items-center sm:justify-between sm:gap-6 sm:p-8">
            <div><h2 class="text-xl font-extrabold text-slate-900">Pelajari cara kerja setiap sensor</h2><p class="mt-2 text-sm leading-6 text-slate-600">Buka detail kanal dan spesifikasi telemetri SIMBANA.</p></div>
            <a href="{{ route('features') }}" class="interactive-cta mt-5 inline-flex items-center gap-2 rounded-2xl bg-[#3d7c6c] px-5 py-3 text-sm font-bold text-white hover:bg-[#326659] sm:mt-0">Jelajahi Fitur <i class="fa-solid fa-arrow-right text-xs"></i></a>
        </div>
    </section>
@endsection
