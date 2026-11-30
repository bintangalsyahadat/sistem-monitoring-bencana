@extends('layouts.landing')

@section('title', 'SIMBANA — Sistem Peringatan Dini & Monitoring Bencana')
@section('meta_description', 'Pantau gempa, api, gas, dan banjir secara real-time melalui platform EWS multirisiko SIMBANA berbasis ESP8266.')

@section('content')
    <section class="mx-auto max-w-6xl px-4 pb-16 pt-12 sm:px-6 sm:pt-20 lg:px-8 lg:pb-24 lg:pt-24">
        <div class="grid items-center gap-12 lg:grid-cols-[1.02fr_.98fr] lg:gap-14">
            <div data-aos="fade-up">
                <h1 class="max-w-2xl text-4xl font-extrabold leading-[1.12] tracking-tight text-slate-950 sm:text-5xl lg:text-[3.55rem]">Sistem Peringatan Dini &amp; Monitoring Bencana Terpadu <span class="text-[#3d7c6c]">Real-Time</span></h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-slate-600 sm:text-lg sm:leading-8">Satu platform untuk memantau gempa, api, kebocoran gas, dan banjir. Hubungkan node ESP8266, kelola lokasi secara mandiri, dan pantau kondisi melalui dashboard terpadu.</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('dashboard') }}" class="interactive-cta inline-flex items-center justify-center gap-2 rounded-2xl bg-[#3d7c6c] px-5 py-3.5 text-sm font-bold text-white hover:bg-[#326659]">Buka Live Dashboard <i class="fa-solid fa-arrow-right text-xs"></i></a>
                    <a href="{{ route('demo') }}" class="interactive-cta inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-3.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Coba Simulasi EWS <i class="fa-solid fa-flask text-xs text-sage-600"></i></a>
                </div>
                <div class="mt-9 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-slate-600">
                    <span class="inline-flex items-center gap-2"><i class="fa-solid fa-check text-sage-600"></i> Empat kanal bahaya</span>
                    <span class="inline-flex items-center gap-2"><i class="fa-solid fa-check text-sage-600"></i> Multi-node</span>
                    <span class="inline-flex items-center gap-2"><i class="fa-solid fa-check text-sage-600"></i> Telemetri ESP8266</span>
                </div>
            </div>

            <div id="telemetryPreview" class="rounded-3xl border border-slate-200/80 bg-white p-4 soft-card-shadow sm:p-6" data-aos="fade-up" data-aos-delay="100">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <p id="previewNodeName" class="font-bold text-slate-900">NODE-01 <span class="font-medium text-slate-400">• Gedung Rektorat</span></p>
                        <p id="previewNodeLocation" class="mt-1 text-xs text-slate-500">Kampus Utama · Lantai 1</p>
                    </div>
                    <span id="previewOnlineStatus" class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 font-mono text-[11px] font-bold text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>ONLINE</span>
                </div>
                <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
                    <span class="font-semibold uppercase tracking-wide">Pratinjau Telemetri</span>
                    <span class="font-mono"><i class="fa-regular fa-clock mr-1"></i><span id="telemetryClock">--:--:-- WIB</span></span>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3">
                    <article id="sensorCardEarthquake" class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4 transition-colors">
                        <div class="flex items-center gap-2 text-slate-500"><i class="fa-solid fa-wave-square text-sage-600"></i><span class="text-xs font-semibold">Gempa</span></div>
                        <p id="sensorValueEarthquake" class="mt-3 font-mono text-2xl font-bold text-slate-900">0.02 <span class="text-sm font-medium">G</span></p>
                        <p id="sensorStatusEarthquake" class="mt-1 font-mono text-[10px] font-semibold text-slate-500">MPU-6050 · AMAN</p>
                    </article>
                    <article id="sensorCardFire" class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4 transition-colors">
                        <div class="flex items-center gap-2 text-slate-500"><i class="fa-solid fa-fire text-rose-500"></i><span class="text-xs font-semibold">Api</span></div>
                        <p id="sensorValueFire" class="mt-3 font-mono text-2xl font-bold text-emerald-700">AMAN</p>
                        <p id="sensorStatusFire" class="mt-1 font-mono text-[10px] font-semibold text-slate-500">FLAME SENSOR · DO</p>
                    </article>
                    <article id="sensorCardGas" class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4 transition-colors">
                        <div class="flex items-center gap-2 text-slate-500"><i class="fa-solid fa-smog text-amber-500"></i><span class="text-xs font-semibold">Gas &amp; Asap</span></div>
                        <p id="sensorValueGas" class="mt-3 font-mono text-2xl font-bold text-emerald-700">NORMAL</p>
                        <p id="sensorStatusGas" class="mt-1 font-mono text-[10px] font-semibold text-slate-500">MQ-2 · DIGITAL DO</p>
                    </article>
                    <article id="sensorCardWater" class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4 transition-colors">
                        <div class="flex items-center gap-2 text-slate-500"><i class="fa-solid fa-water text-sky-500"></i><span class="text-xs font-semibold">Banjir</span></div>
                        <p id="sensorValueWater" class="mt-3 font-mono text-2xl font-bold text-slate-900">0.8 <span class="text-sm font-medium">cm</span></p>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-sky-100"><div id="waterLevelBar" class="h-full rounded-full bg-sky-500 transition-all duration-500" style="width: 20%"></div></div>
                        <p id="sensorStatusWater" class="mt-1.5 font-mono text-[10px] font-semibold text-slate-500">WATER LEVEL · A0</p>
                    </article>
                </div>

                <div class="mt-5">
                    <p class="mb-2 text-xs font-bold text-slate-600">Uji Skenario Live</p>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        <button type="button" class="scenario-button rounded-xl border border-slate-200 px-2 py-2.5 text-xs font-semibold text-slate-600 transition hover:border-sage-200 hover:bg-sage-50 hover:text-sage-700" data-scenario="normal">Normal</button>
                        <button type="button" class="scenario-button rounded-xl border border-slate-200 px-2 py-2.5 text-xs font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700" data-scenario="earthquake">Gempa 0.92G</button>
                        <button type="button" class="scenario-button rounded-xl border border-slate-200 px-2 py-2.5 text-xs font-semibold text-slate-600 transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-700" data-scenario="flood">Banjir 3.4cm</button>
                        <button type="button" class="scenario-button rounded-xl border border-slate-200 px-2 py-2.5 text-xs font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700" data-scenario="multiple">Bahaya Ganda</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-slate-200/70 bg-white/70 py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto mb-10 max-w-2xl text-center" data-aos="fade-up">
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Empat Pilar Monitoring Multirisiko</h2>
                <p class="mt-4 leading-7 text-slate-600">Setiap jenis bahaya dipantau melalui kanal sensor yang sesuai dengan karakteristik perangkat keras.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <article class="interactive-card rounded-3xl border border-slate-200/80 bg-white p-6 soft-card-shadow" data-aos="fade-up">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sage-50 text-sage-700"><i class="fa-solid fa-wave-square text-xl"></i></span>
                    <h3 class="mt-5 font-bold text-slate-900">Deteksi Gempa</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Akselerasi tiga sumbu dan G-Force melalui MPU-6050 pada bus I2C.</p>
                </article>
                <article class="interactive-card rounded-3xl border border-slate-200/80 bg-white p-6 soft-card-shadow" data-aos="fade-up" data-aos-delay="75">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-rose-600"><i class="fa-solid fa-fire-flame-curved text-xl"></i></span>
                    <h3 class="mt-5 font-bold text-slate-900">Deteksi Nyala Api</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Sensor optik inframerah Flame dengan pembacaan status digital DO.</p>
                </article>
                <article class="interactive-card rounded-3xl border border-slate-200/80 bg-white p-6 soft-card-shadow" data-aos="fade-up" data-aos-delay="150">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600"><i class="fa-solid fa-smog text-xl"></i></span>
                    <h3 class="mt-5 font-bold text-slate-900">Gas &amp; Asap</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">MQ-2 digital DO mendeteksi status normal atau pekat melalui ambang komparator.</p>
                </article>
                <article class="interactive-card rounded-3xl border border-slate-200/80 bg-white p-6 soft-card-shadow" data-aos="fade-up" data-aos-delay="225">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-600"><i class="fa-solid fa-water text-xl"></i></span>
                    <h3 class="mt-5 font-bold text-slate-900">Ketinggian Air</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Sensor analog Water Level pada pin A0 mengukur genangan hingga 4.0 cm.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="mx-auto grid max-w-6xl gap-5 px-4 py-16 sm:px-6 sm:py-20 lg:grid-cols-2 lg:px-8">
        <article class="rounded-3xl border border-slate-200/80 bg-white p-6 soft-card-shadow sm:p-7" data-aos="fade-up">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Manajemen Multi-Node Dinamis</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Pilih node untuk memperbarui pratinjau telemetri.</p>
                </div>
                <i class="fa-solid fa-tower-broadcast mt-1 text-xl text-sage-600"></i>
            </div>
            <div class="mt-5 space-y-2">
                <button type="button" class="node-select flex w-full items-center justify-between rounded-2xl border border-sage-200 bg-sage-50 px-4 py-3 text-left transition hover:border-sage-500" data-node="NODE-01" data-building="Gedung Rektorat" data-location="Kampus Utama · Lantai 1" data-offline="false">
                    <span><span class="block text-sm font-bold text-slate-800">ESP-01 <span class="font-medium text-slate-500">· Gedung Rektorat</span></span><span class="mt-1 block font-mono text-[10px] text-slate-500">NODE-01</span></span>
                    <span class="font-mono text-[10px] font-bold text-emerald-700">ONLINE</span>
                </button>
                <button type="button" class="node-select flex w-full items-center justify-between rounded-2xl border border-slate-200 px-4 py-3 text-left transition hover:border-sage-200 hover:bg-sage-50" data-node="NODE-02" data-building="Laboratorium IoT" data-location="Gedung Teknik · Lantai 2" data-offline="false">
                    <span><span class="block text-sm font-bold text-slate-800">ESP-02 <span class="font-medium text-slate-500">· Laboratorium IoT</span></span><span class="mt-1 block font-mono text-[10px] text-slate-500">NODE-02</span></span>
                    <span class="font-mono text-[10px] font-bold text-emerald-700">ONLINE</span>
                </button>
                <button type="button" class="node-select flex w-full items-center justify-between rounded-2xl border border-slate-200 px-4 py-3 text-left transition hover:border-slate-300 hover:bg-slate-50" data-node="NODE-03" data-building="Gedung Perpustakaan" data-location="Kampus Utama · Lantai 3" data-offline="true">
                    <span><span class="block text-sm font-bold text-slate-800">ESP-03 <span class="font-medium text-slate-500">· Perpustakaan</span></span><span class="mt-1 block font-mono text-[10px] text-slate-500">NODE-03 · DATA &gt;30 DETIK</span></span>
                    <span class="font-mono text-[10px] font-bold text-slate-500">OFFLINE</span>
                </button>
            </div>
            <a href="{{ route('devices.index') }}" class="interactive-cta mt-5 inline-flex items-center gap-2 rounded-2xl bg-[#3d7c6c] px-4 py-3 text-sm font-bold text-white hover:bg-[#326659]">+ Tambah Node <i class="fa-solid fa-arrow-right text-xs"></i></a>
        </article>

        <article class="rounded-3xl border border-slate-200/80 bg-white p-6 soft-card-shadow sm:p-7" data-aos="fade-up" data-aos-delay="100">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Peta Spasial GIS &amp; Kolaborasi Tim</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Kenali lokasi dan koordinasi status node dalam satu tampilan.</p>
                </div>
                <span class="rounded-full bg-sage-50 px-3 py-1.5 font-mono text-[10px] font-bold text-sage-700">3 NODE AKTIF</span>
            </div>
            <div class="relative mt-5 overflow-hidden rounded-2xl border border-sage-100 bg-[#edf4ee]">
                <svg viewBox="0 0 640 280" class="h-52 w-full sm:h-60" role="img" aria-label="Ilustrasi peta kampus dengan lokasi node">
                    <path d="M0 65C100 95 120 18 215 54S350 106 415 52 530 8 640 42M0 220c110-48 160 31 260-7s160-57 234-10 89 47 146 20" fill="none" stroke="#d4e4d8" stroke-width="24" stroke-linecap="round"/>
                    <path d="M80 0c22 60 14 112 61 153s89 47 103 127M392 0c-22 63-17 108 19 145s98 54 105 135" fill="none" stroke="#fff" stroke-width="11" stroke-linecap="round"/>
                    <rect x="240" y="52" width="100" height="65" rx="14" fill="#fff" stroke="#c6ddd1" stroke-width="3"/>
                    <rect x="406" y="164" width="104" height="62" rx="14" fill="#fff" stroke="#c6ddd1" stroke-width="3"/>
                    <rect x="112" y="174" width="84" height="51" rx="13" fill="#fff" stroke="#c6ddd1" stroke-width="3"/>
                    <text x="290" y="91" text-anchor="middle" fill="#52766b" font-size="12" font-family="sans-serif" font-weight="700">REKTORAT</text>
                    <text x="458" y="200" text-anchor="middle" fill="#52766b" font-size="12" font-family="sans-serif" font-weight="700">LAB IOT</text>
                    <text x="154" y="204" text-anchor="middle" fill="#52766b" font-size="11" font-family="sans-serif" font-weight="700">PERPUS</text>
                    <circle cx="289" cy="47" r="13" fill="#3d7c6c" stroke="#fff" stroke-width="5"/>
                    <circle cx="457" cy="158" r="13" fill="#0ea5e9" stroke="#fff" stroke-width="5"/>
                    <circle cx="154" cy="167" r="13" fill="#94a3b8" stroke="#fff" stroke-width="5"/>
                </svg>
                <div class="absolute left-3 top-3 rounded-xl bg-white/90 px-3 py-2 text-xs font-bold text-slate-700 soft-card-shadow"><i class="fa-solid fa-map-location-dot mr-1 text-sage-600"></i>Peta Kampus Terpadu</div>
                <div class="absolute bottom-3 right-3 flex gap-2">
                    <button type="button" class="map-pin rounded-xl bg-white px-3 py-2 text-xs font-semibold text-slate-700 soft-card-shadow hover:text-sage-700" data-location="Gedung Rektorat">Rektorat</button>
                    <button type="button" class="map-pin rounded-xl bg-white px-3 py-2 text-xs font-semibold text-slate-700 soft-card-shadow hover:text-sage-700" data-location="Laboratorium IoT">Lab A</button>
                </div>
            </div>
            <p id="mapLocationText" class="mt-4 flex items-center gap-2 text-sm text-slate-600"><i class="fa-solid fa-users text-sage-600"></i>Akses Tim Terotorisasi — K3 Kampus · Teknisi Gedung</p>
        </article>
    </section>

    <section class="mx-auto max-w-6xl px-4 pb-4 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl bg-gradient-to-br from-[#2d5e52] via-[#346c5e] to-[#264f45] px-6 py-10 text-white sm:px-10 sm:py-12" data-aos="fade-up">
            <div class="flex flex-col items-start justify-between gap-7 md:flex-row md:items-center">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Uji Skenario Darurat Langsung di Browser Anda</h2>
                    <p class="mt-3 leading-7 text-white/75">Jelajahi berbagai kondisi bahaya melalui lingkungan simulasi yang terpisah dari data operasional.</p>
                </div>
                <a href="{{ route('demo') }}" class="interactive-cta inline-flex shrink-0 items-center gap-2 rounded-2xl bg-[#fed049] px-5 py-3.5 text-sm font-extrabold text-sage-800 hover:bg-[#f8d264]">Coba Mode Simulasi EWS <i class="fa-solid fa-arrow-right text-xs"></i></a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const clock = document.getElementById('telemetryClock');
            const updateClock = function () {
                const parts = new Intl.DateTimeFormat('en-GB', {
                    hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false,
                    timeZone: 'Asia/Jakarta', hourCycle: 'h23'
                }).formatToParts(new Date());
                const time = parts.filter(function (part) {
                    return ['hour', 'minute', 'second'].includes(part.type);
                }).map(function (part) {
                    return part.value;
                }).join(':');
                clock.textContent = time + ' WIB';
            };
            updateClock();
            window.setInterval(updateClock, 1000);

            const styles = {
                safe: { card: 'border-slate-100 bg-slate-50/80', value: 'text-slate-900', status: 'text-slate-500' },
                danger: { card: 'border-rose-200 bg-rose-50', value: 'text-rose-700', status: 'text-rose-700' },
                warning: { card: 'border-amber-200 bg-amber-50', value: 'text-amber-700', status: 'text-amber-700' },
                water: { card: 'border-sky-200 bg-sky-50', value: 'text-sky-700', status: 'text-sky-700' },
                offline: { card: 'border-slate-200 bg-slate-100', value: 'text-slate-500', status: 'text-slate-500' },
                okay: { card: 'border-emerald-200 bg-emerald-50', value: 'text-emerald-700', status: 'text-emerald-700' }
            };
            const setSensor = function (sensor, value, status, tone) {
                const card = document.getElementById('sensorCard' + sensor);
                const valueElement = document.getElementById('sensorValue' + sensor);
                const statusElement = document.getElementById('sensorStatus' + sensor);
                const palette = styles[tone];
                card.className = 'rounded-2xl border p-4 transition-colors ' + palette.card;
                valueElement.className = 'mt-3 font-mono text-2xl font-bold ' + palette.value;
                valueElement.innerHTML = value;
                statusElement.className = 'mt-1 font-mono text-[10px] font-semibold ' + palette.status;
                statusElement.textContent = status;
            };
            const setConnection = function (offline) {
                const status = document.getElementById('previewOnlineStatus');
                status.className = offline
                    ? 'inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 font-mono text-[11px] font-bold text-slate-600'
                    : 'inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 font-mono text-[11px] font-bold text-emerald-700';
                status.innerHTML = '<span class="h-1.5 w-1.5 rounded-full ' + (offline ? 'bg-slate-400' : 'bg-emerald-500') + '"></span>' + (offline ? 'OFFLINE' : 'ONLINE');
            };
            const setScenario = function (name) {
                const waterBar = document.getElementById('waterLevelBar');
                setConnection(false);
                if (name === 'earthquake') {
                    setSensor('Earthquake', '0.92 <span class="text-sm font-medium">G</span>', 'MPU-6050 · BAHAYA', 'danger');
                    setSensor('Fire', 'AMAN', 'FLAME SENSOR · DO', 'okay');
                    setSensor('Gas', 'NORMAL', 'MQ-2 · DIGITAL DO', 'okay');
                    setSensor('Water', '0.8 <span class="text-sm font-medium">cm</span>', 'WATER LEVEL · A0', 'safe');
                    waterBar.style.width = '20%';
                } else if (name === 'flood') {
                    setSensor('Earthquake', '0.02 <span class="text-sm font-medium">G</span>', 'MPU-6050 · AMAN', 'safe');
                    setSensor('Fire', 'AMAN', 'FLAME SENSOR · DO', 'okay');
                    setSensor('Gas', 'NORMAL', 'MQ-2 · DIGITAL DO', 'okay');
                    setSensor('Water', '3.4 <span class="text-sm font-medium">cm</span>', 'WATER LEVEL · SIAGA', 'water');
                    waterBar.style.width = '85%';
                } else if (name === 'multiple') {
                    setSensor('Earthquake', '0.92 <span class="text-sm font-medium">G</span>', 'MPU-6050 · BAHAYA', 'danger');
                    setSensor('Fire', 'TERDETEKSI', 'FLAME SENSOR · BAHAYA', 'danger');
                    setSensor('Gas', 'PEKAT', 'MQ-2 · BAHAYA', 'warning');
                    setSensor('Water', '3.4 <span class="text-sm font-medium">cm</span>', 'WATER LEVEL · SIAGA', 'water');
                    waterBar.style.width = '85%';
                } else {
                    setSensor('Earthquake', '0.02 <span class="text-sm font-medium">G</span>', 'MPU-6050 · AMAN', 'safe');
                    setSensor('Fire', 'AMAN', 'FLAME SENSOR · DO', 'okay');
                    setSensor('Gas', 'NORMAL', 'MQ-2 · DIGITAL DO', 'okay');
                    setSensor('Water', '0.8 <span class="text-sm font-medium">cm</span>', 'WATER LEVEL · A0', 'safe');
                    waterBar.style.width = '20%';
                }
            };

            document.querySelectorAll('.scenario-button').forEach(function (button) {
                button.addEventListener('click', function () {
                    setScenario(button.dataset.scenario);
                });
            });
            document.querySelectorAll('.node-select').forEach(function (button) {
                button.addEventListener('click', function () {
                    document.querySelectorAll('.node-select').forEach(function (node) {
                        node.classList.remove('border-sage-200', 'bg-sage-50');
                        node.classList.add('border-slate-200');
                    });
                    button.classList.add('border-sage-200', 'bg-sage-50');
                    button.classList.remove('border-slate-200');
                    document.getElementById('previewNodeName').innerHTML = button.dataset.node + ' <span class="font-medium text-slate-400">• ' + button.dataset.building + '</span>';
                    document.getElementById('previewNodeLocation').textContent = button.dataset.location;
                    const isOffline = button.dataset.offline === 'true';
                    setConnection(isOffline);
                    if (isOffline) {
                        ['Earthquake', 'Fire', 'Gas', 'Water'].forEach(function (sensor) {
                            setSensor(sensor, '—', 'NODE OFFLINE · DATA >30 DETIK', 'offline');
                        });
                        document.getElementById('waterLevelBar').style.width = '0%';
                    } else {
                        setScenario('normal');
                    }
                    document.getElementById('telemetryPreview').scrollIntoView({
                        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
                        block: 'center'
                    });
                });
            });
            document.querySelectorAll('.map-pin').forEach(function (button) {
                button.addEventListener('click', function () {
                    document.getElementById('mapLocationText').innerHTML = '<i class="fa-solid fa-location-dot text-sage-600"></i>Lokasi dipilih: ' + button.dataset.location + ' · Akses Tim Terotorisasi';
                });
            });
        });
    </script>
@endpush
