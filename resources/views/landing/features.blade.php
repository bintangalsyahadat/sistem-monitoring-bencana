@extends('layouts.landing')

@section('title', 'Fitur Sistem — SIMBANA')
@section('meta_description', 'Kenali kanal sensor, spesifikasi telemetri, dan alur data real-time platform SIMBANA.')

@section('content')
    <section class="mx-auto max-w-6xl px-4 pb-10 pt-14 sm:px-6 sm:pt-20 lg:px-8">
        <div class="max-w-3xl" data-aos="fade-up">
            <h1 class="text-4xl font-extrabold leading-tight tracking-tight text-slate-950 sm:text-5xl">Fitur Sistem Terintegrasi untuk Mitigasi Bencana</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg sm:leading-8">Pantau empat jenis potensi bahaya dari satu node EWS dan kelola banyak lokasi dengan data yang terhubung, terukur, dan mudah dipahami.</p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 pb-16 sm:px-6 lg:px-8">
        <div class="grid gap-5 md:grid-cols-2">
            <article class="interactive-card rounded-3xl border border-slate-200/80 bg-white p-6 soft-card-shadow sm:p-7" data-aos="fade-up">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sage-50 text-sage-700"><i class="fa-solid fa-wave-square text-xl"></i></div>
                <h2 class="mt-5 text-xl font-extrabold text-slate-900">MPU-6050 · Pemantauan Gempa</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">Akselerometer tiga sumbu membaca percepatan getaran melalui komunikasi I2C untuk membantu mengidentifikasi kondisi guncangan.</p>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 transition hover:border-sage-200 hover:bg-sage-50"><p class="text-xs text-slate-500">Antarmuka</p><p class="mt-1 font-mono text-sm font-bold text-slate-800">I2C · D1/D2</p></div>
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 transition hover:border-sage-200 hover:bg-sage-50"><p class="text-xs text-slate-500">Pembacaan</p><p class="mt-1 font-mono text-sm font-bold text-slate-800">3-Axis · G</p></div>
                </div>
            </article>

            <article class="interactive-card rounded-3xl border border-slate-200/80 bg-white p-6 soft-card-shadow sm:p-7" data-aos="fade-up" data-aos-delay="75">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-rose-600"><i class="fa-solid fa-fire-flame-curved text-xl"></i></div>
                <h2 class="mt-5 text-xl font-extrabold text-slate-900">Flame Sensor · Deteksi Api</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">Sensor optik inframerah menyampaikan status deteksi api sebagai input digital, sehingga kondisi dapat ditampilkan secara langsung.</p>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 transition hover:border-rose-200 hover:bg-rose-50"><p class="text-xs text-slate-500">Antarmuka</p><p class="mt-1 font-mono text-sm font-bold text-slate-800">Digital · DO</p></div>
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 transition hover:border-rose-200 hover:bg-rose-50"><p class="text-xs text-slate-500">Keluaran status</p><p class="mt-1 font-mono text-sm font-bold text-slate-800">AMAN / API</p></div>
                </div>
            </article>

            <article class="interactive-card rounded-3xl border border-slate-200/80 bg-white p-6 soft-card-shadow sm:p-7" data-aos="fade-up">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600"><i class="fa-solid fa-smog text-xl"></i></div>
                <h2 class="mt-5 text-xl font-extrabold text-slate-900">MQ-2 · Gas &amp; Asap</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">Keluaran digital modul MQ-2 mengikuti ambang komparator yang dikalibrasi melalui trimpot; bukan pembacaan ppm analog dari ESP8266.</p>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 transition hover:border-amber-200 hover:bg-amber-50"><p class="text-xs text-slate-500">Antarmuka</p><p class="mt-1 font-mono text-sm font-bold text-slate-800">Digital · DO</p></div>
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 transition hover:border-amber-200 hover:bg-amber-50"><p class="text-xs text-slate-500">Keluaran status</p><p class="mt-1 font-mono text-sm font-bold text-slate-800">NORMAL / PEKAT</p></div>
                </div>
            </article>

            <article class="interactive-card rounded-3xl border border-slate-200/80 bg-white p-6 soft-card-shadow sm:p-7" data-aos="fade-up" data-aos-delay="75">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-600"><i class="fa-solid fa-water text-xl"></i></div>
                <h2 class="mt-5 text-xl font-extrabold text-slate-900">Water Level A0 · Banjir</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">Satu-satunya pin ADC pada ESP8266 digunakan khusus untuk membaca sensor ketinggian air analog dan menyajikan level dalam sentimeter.</p>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 transition hover:border-sky-200 hover:bg-sky-50"><p class="text-xs text-slate-500">Antarmuka</p><p class="mt-1 font-mono text-sm font-bold text-slate-800">Analog · A0</p></div>
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 transition hover:border-sky-200 hover:bg-sky-50"><p class="text-xs text-slate-500">Rentang visual</p><p class="mt-1 font-mono text-sm font-bold text-slate-800">0.0–4.0 cm</p></div>
                </div>
            </article>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 pb-5 sm:px-6 lg:px-8">
        <article class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-5 soft-card-shadow sm:p-8" data-aos="fade-up">
            <div class="grid items-center gap-8 lg:grid-cols-[.95fr_1.05fr]">
                <div class="group relative min-h-[250px] overflow-hidden rounded-2xl bg-gradient-to-br from-sage-100 via-slate-100 to-amber-50 sm:min-h-[330px]">
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-sage-700/70" aria-hidden="true">
                        <i class="fa-solid fa-microchip text-5xl"></i>
                        <span class="mt-3 text-sm font-semibold">Node IoT SIMBANA</span>
                    </div>
                    <img src="{{ asset('img/simbana_iot_node.jpg') }}" alt="Perangkat node IoT SIMBANA berbasis ESP8266" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105" onerror="this.style.display='none'">
                </div>
                <div>
                    <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Alur Pengiriman Data Real-Time</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-600">Data bergerak dari sensor di lapangan hingga menjadi informasi operasional yang dapat ditindaklanjuti.</p>
                    <div class="mt-6 space-y-3">
                        <div class="flex gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sage-100 font-mono text-sm font-bold text-sage-700">01</span>
                            <div><h3 class="font-bold text-slate-900">Akuisisi Node ESP8266</h3><p class="mt-1 text-sm leading-5 text-slate-600">Sensor mengukur kondisi lingkungan dan mengirim telemetri ke layanan.</p></div>
                        </div>
                        <div class="flex gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sage-100 font-mono text-sm font-bold text-sage-700">02</span>
                            <div><h3 class="font-bold text-slate-900">Validasi Cloud Multi-Tenant</h3><p class="mt-1 text-sm leading-5 text-slate-600">Data node dikaitkan dengan perangkat dan akun yang berhak mengaksesnya.</p></div>
                        </div>
                        <div class="flex gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sage-100 font-mono text-sm font-bold text-sage-700">03</span>
                            <div><h3 class="font-bold text-slate-900">Visualisasi GIS &amp; Peringatan</h3><p class="mt-1 text-sm leading-5 text-slate-600">Pantau telemetri, status node, dan lokasi melalui dashboard terpadu.</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </section>

    <section class="mx-auto max-w-6xl px-4 pt-12 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-5 rounded-3xl bg-sage-50 p-6 sm:flex-row sm:items-center sm:p-8">
            <div><h2 class="text-xl font-extrabold text-slate-900">Siap memantau banyak titik?</h2><p class="mt-2 text-sm leading-6 text-slate-600">Kelola perangkat dan akses tim Anda melalui platform SIMBANA.</p></div>
            <a href="{{ route('register') }}" class="interactive-cta inline-flex shrink-0 items-center gap-2 rounded-2xl bg-[#3d7c6c] px-5 py-3 text-sm font-bold text-white hover:bg-[#326659]">Mulai Daftar <i class="fa-solid fa-arrow-right text-xs"></i></a>
        </div>
    </section>
@endsection
