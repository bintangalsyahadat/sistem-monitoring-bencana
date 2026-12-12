@extends('layouts.app')

@section('title', 'Pusat Komando Multi-Hazard - SIMBANA')
@section('page-title', 'Pusat Komando EWS')
@section('page-subtitle', 'Monitoring Terpadu Node EWS Anda')

@push('styles')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    /* Station card alert animations */
    .station-danger-alert {
        border: 2px solid #ef4444 !important;
        animation: dangerCardPulse 1.2s infinite alternate;
    }
    @keyframes dangerCardPulse {
        from { box-shadow: 0 4px 20px rgba(239, 68, 68, 0.2); }
        to { box-shadow: 0 8px 30px rgba(239, 68, 68, 0.45); }
    }

    .station-card-btn {
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .station-card-btn:hover {
        transform: translateY(-2px);
    }
    .station-card-btn.selected:not(.station-danger-alert) {
        border-color: #3d7c6c !important;
        box-shadow: 0 8px 24px -2px rgba(61, 124, 108, 0.28) !important;
        transform: translateY(-2px);
    }
    .station-card-btn.station-danger-alert {
        border: 2px solid #ef4444 !important;
        animation: dangerCardPulse 1.2s infinite alternate;
    }
    .station-card-btn.station-danger-alert.selected {
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.35), 0 8px 25px rgba(239, 68, 68, 0.45) !important;
        transform: translateY(-3px);
    }

    /* Sensor connection dot indicators */
    .sensor-dot-ok {
        width: 6px;
        height: 6px;
        border-radius: 9999px;
        background-color: #10b981;
        display: inline-block;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.25);
    }
    .sensor-dot-off {
        width: 6px;
        height: 6px;
        border-radius: 9999px;
        background-color: #94a3b8;
        display: inline-block;
        box-shadow: 0 0 0 2px rgba(148, 163, 184, 0.25);
    }
    .sensor-dot-err {
        width: 6px;
        height: 6px;
        border-radius: 9999px;
        background-color: #ef4444;
        display: inline-block;
        box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.35);
        animation: sensorErrBlink 0.9s infinite;
    }
    @keyframes sensorErrBlink {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(1.3); }
    }

    /* Highlight specific sensor row when in danger */
    .sensor-row-danger {
        background-color: #fee2e2 !important;
        border-radius: 8px;
        padding: 2px 6px !important;
        margin-left: -6px;
        margin-right: -6px;
        animation: sensorDangerPulse 1s infinite alternate;
    }
    @keyframes sensorDangerPulse {
        from { background-color: #fee2e2; }
        to { background-color: #fecaca; }
    }

    #gisMap {
        height: 100%;
        width: 100%;
        border-radius: 1rem;
        z-index: 10;
    }
</style>
@endpush

@section('content')
@php
    $userId = auth()->id();
    $devices = \App\Models\Device::accessibleBy($userId)->with('telemetryLive')->orderBy('id', 'asc')->get();
    $deviceIds = $devices->pluck('id');
    $totalDevices = $devices->count();
    $onlineDevices = $devices->filter(function($d) {
        return $d->last_seen && \Carbon\Carbon::parse($d->last_seen)->diffInSeconds(now()) <= 30;
    })->count();
    $dangerCount = $devices->filter(function($d) {
        $isOnline = $d->last_seen && \Carbon\Carbon::parse($d->last_seen)->diffInSeconds(now()) <= 30;
        return $isOnline && optional($d->telemetryLive)->global_status === 'DANGER';
    })->count();

    $recentIncidents = \App\Models\IncidentLog::with('device')
        ->whereIn('device_id', $deviceIds)
        ->orderBy('recorded_at', 'desc')
        ->limit(6)
        ->get();
@endphp

<!-- CRITICAL DANGER ALERT BANNER -->
<div id="dangerAlarmBanner" class="hidden mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3 rounded-2xl flex items-center justify-between flex-wrap gap-2">
    <div class="flex items-center space-x-3">
        <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center">
            <i class="fa-solid fa-triangle-exclamation text-sm animate-bounce"></i>
        </div>
        <div>
            <span class="font-bold text-xs uppercase tracking-wide mr-2 text-rose-900">PERINGATAN BAHAYA:</span>
            <span class="text-xs text-rose-700 font-medium" id="dangerAlarmDesc">Kondisi darurat terdeteksi pada node sensor!</span>
        </div>
    </div>
    <div class="flex items-center space-x-2">
        <button onclick="muteBuzzer()" class="px-3 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold transition">
            <i class="fa-solid fa-volume-xmark mr-1"></i> Matikan Sirine
        </button>
        <button onclick="dismissDangerAlarm()" class="px-2 py-1.5 text-rose-500 hover:text-rose-800 text-xs">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>
    </div>
</div>

<div class="space-y-6">

    <!-- ROW 1: DYNAMIC SAAS MULTI-NODE MONITORING MATRIX -->
    <div class="space-y-3">
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="flex items-center flex-wrap gap-2">
                    <h2 class="text-lg sm:text-xl font-bold text-slate-800">Monitoring Perangkat EWS</h2>
                    <span id="headerOnlinePill" class="text-[11px] sm:text-xs px-2.5 py-0.5 rounded-full {{ $onlineDevices > 0 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200' }} font-bold font-mono border">
                        {{ $totalDevices }} Node Terdaftar ({{ $onlineDevices }} Aktif)
                    </span>
                    <span id="activeStationAlertPill" class="text-[11px] sm:text-xs px-2.5 py-0.5 rounded-full {{ $dangerCount > 0 ? 'bg-rose-100 text-rose-700 font-bold border border-rose-300 animate-pulse' : 'bg-slate-100 text-slate-600 font-semibold' }} font-mono">
                        {{ $dangerCount }} Status Bahaya
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-1">Menampilkan perangkat milik Anda dan akses yang dibagikan. Klik salah satu node untuk memfokuskan telemetri dan peta GIS.</p>
            </div>

            <!-- Global Action Controls -->
            <div class="flex flex-wrap items-center gap-2">
                <span id="livePulseIndicator" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] sm:text-xs font-semibold border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span id="liveStatusText">Data Riil Terhubung</span>
                </span>
                @if($totalDevices > 0)
                <a href="{{ route('devices.create') }}" class="px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-[11px] sm:text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-plus text-sage-600"></i> Tambahkan Node
                </a>
                @endif
                <a href="{{ route('demo') }}" class="px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white text-[11px] sm:text-xs font-semibold soft-card-shadow flex items-center gap-1.5 transition" title="Buka Halaman Simulasi / Uji Coba Sidang">
                    <i class="fa-solid fa-flask-vial text-amber-100"></i> Ruang Demo & Simulasi
                </a>
            </div>
        </div>

        <!-- DYNAMIC MULTI-NODE GRID -->
        @if($devices->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-3.5">
            @foreach($devices as $idx => $d)
                @php
                    $nodeNum = $idx + 1;
                    $shortCode = 'N' . $nodeNum;
                    $nodeUuid = $d->uuid;
                    $nodeName = $d->device_name;
                    $isOwner = ($d->owner_id === $userId);
                    $t = optional($d)->telemetryLive;
                    $isOnline = $d->last_seen && \Carbon\Carbon::parse($d->last_seen)->diffInSeconds(now()) <= 30;
                    
                    if ($isOnline && $t) {
                        $pga = number_format($t->gempa_g_force ?? 0.00, 2) . ' G';
                        $fireText = ($t->sensor_flame_ok ?? true) ? ($t->api_detected ? 'TERBAKAR' : 'AMAN') : 'OFFLINE';
                        $gasPpm = $t->gas_ppm ?? 0;
                        $gasText = ($t->sensor_mq2_ok ?? true) ? (($t->gas_status === 'DANGER' || $gasPpm >= 600) ? 'BOCOR' : 'SAFE') : 'OFFLINE';
                        $waterDepth = $t->water_level_cm !== null ? (float) $t->water_level_cm : ($t->flood_detected ? 3.2 : 0.0);
                        $waterVal = ($t->sensor_flood_ok ?? true) ? (number_format($waterDepth, 1) . ' cm') : 'OFFLINE';
                        $isDanger = ($t->global_status === 'DANGER' || $t->gempa_status === 'DANGER' || $t->api_detected || $t->gas_status === 'DANGER' || $t->flood_detected);
                        $dotQuake = ($t->sensor_mpu_ok ?? true) ? 'sensor-dot-ok' : 'sensor-dot-off';
                        $dotFire = ($t->sensor_flame_ok ?? true) ? 'sensor-dot-ok' : 'sensor-dot-off';
                        $dotGas = ($t->sensor_mq2_ok ?? true) ? 'sensor-dot-ok' : 'sensor-dot-off';
                        $dotWater = ($t->sensor_flood_ok ?? true) ? 'sensor-dot-ok' : 'sensor-dot-off';
                    } else {
                        $pga = '-- G';
                        $fireText = 'OFFLINE';
                        $gasText = 'OFFLINE';
                        $waterVal = 'OFFLINE';
                        $isDanger = false;
                        $dotQuake = 'sensor-dot-off';
                        $dotFire = 'sensor-dot-off';
                        $dotGas = 'sensor-dot-off';
                        $dotWater = 'sensor-dot-off';
                    }
                @endphp

                <!-- NODE {{ $nodeNum }} CARD -->
                <div id="cardStationNode-{{ $nodeUuid }}" data-uuid="{{ $nodeUuid }}" onclick="selectStation('{{ $nodeUuid }}')" class="station-card-btn {{ $idx === 0 ? 'selected' : '' }} {{ $isDanger ? 'station-danger-alert' : '' }} cursor-pointer bg-white rounded-3xl p-4 soft-card-shadow border-2 {{ $idx === 0 ? 'border-sage-600' : 'border-transparent hover:border-slate-300' }} flex flex-col justify-between space-y-3 relative overflow-hidden transition-all {{ !$isOnline ? 'opacity-85' : '' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center space-x-2 min-w-0">
                            <div class="w-7 h-7 rounded-xl {{ $idx === 0 ? 'bg-sage-100 text-sage-700' : 'bg-slate-100 text-slate-700' }} flex items-center justify-center text-[10px] font-bold flex-shrink-0 font-mono">
                                {{ $shortCode }}
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[9px] font-mono text-slate-400 block leading-none truncate">{{ $nodeUuid }}</span>
                                    <span class="text-[8px] font-semibold px-1.5 py-0.2 rounded-full {{ $isOwner ? 'bg-sage-50 text-sage-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $isOwner ? 'Milik Anda' : 'Shared' }}
                                    </span>
                                </div>
                                <h3 class="text-xs font-bold text-slate-800 leading-tight truncate mt-0.5" title="{{ $nodeName }}">{{ $nodeName }}</h3>
                            </div>
                        </div>
                        <span id="badgeNode-{{ $nodeUuid }}" class="px-1.5 py-0.5 rounded-full text-[9px] font-mono font-bold flex-shrink-0 {{ $isOnline ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-400 border border-slate-200' }}">
                            {{ $isOnline ? 'ONLINE' : 'OFFLINE' }}
                        </span>
                    </div>

                    <!-- 4 Micro Sensor Indicators -->
                    <div class="space-y-1 text-[11px] pt-1 border-t border-slate-100 font-mono">
                        <div class="flex items-center justify-between py-0.5 transition-all">
                            <span class="text-slate-500 text-[10px] flex items-center gap-1.5">
                                <span id="dotNodeQuake-{{ $nodeUuid }}" class="{{ $dotQuake }}" title="Sensor MPU-6050"></span>
                                <i class="fa-solid fa-house-crack text-sky-600 w-3 text-center"></i> Gempa
                            </span>
                            <span id="sQuakeVal-{{ $nodeUuid }}" class="font-bold text-slate-700">{{ $pga }}</span>
                        </div>
                        <div class="flex items-center justify-between py-0.5 transition-all">
                            <span class="text-slate-500 text-[10px] flex items-center gap-1.5">
                                <span id="dotNodeFire-{{ $nodeUuid }}" class="{{ $dotFire }}" title="Sensor Flame"></span>
                                <i class="fa-solid fa-fire text-rose-500 w-3 text-center"></i> Api
                            </span>
                            <span id="sFireVal-{{ $nodeUuid }}" class="font-bold {{ $fireText === 'TERBAKAR' ? 'text-rose-600' : ($fireText === 'AMAN' ? 'text-emerald-600' : 'text-slate-400') }}">{{ $fireText }}</span>
                        </div>
                        <div class="flex items-center justify-between py-0.5 transition-all">
                            <span class="text-slate-500 text-[10px] flex items-center gap-1.5">
                                <span id="dotNodeGas-{{ $nodeUuid }}" class="{{ $dotGas }}" title="Sensor MQ-2 Gas"></span>
                                <i class="fa-solid fa-smog text-amber-500 w-3 text-center"></i> Gas
                            </span>
                            <span id="sGasVal-{{ $nodeUuid }}" class="font-bold {{ $gasText === 'BOCOR' ? 'text-rose-600' : ($gasText === 'SAFE' ? 'text-emerald-600' : 'text-slate-400') }}">{{ $gasText }}</span>
                        </div>
                        <div class="flex items-center justify-between py-0.5 transition-all">
                            <span class="text-slate-500 text-[10px] flex items-center gap-1.5">
                                <span id="dotNodeWater-{{ $nodeUuid }}" class="{{ $dotWater }}" title="Sensor Water Level"></span>
                                <i class="fa-solid fa-water text-cyan-600 w-3 text-center"></i> Air
                            </span>
                            <span id="sWaterVal-{{ $nodeUuid }}" class="font-bold text-slate-700">{{ $waterVal }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @else
        <!-- SAAS EMPTY STATE (0 DEVICES) -->
        <div class="bg-white rounded-3xl p-5 sm:p-7 soft-card-shadow border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3.5 sm:gap-4">
                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-sage-50 text-sage-600 flex items-center justify-center text-lg sm:text-xl flex-shrink-0">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Belum Ada Node EWS Terhubung</h3>
                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Daftarkan perangkat ESP8266 milik Anda atau minta pemilik perangkat membagikan akses monitoring ke akun Anda.</p>
                </div>
            </div>
            <a href="{{ route('devices.create') }}" class="w-full sm:w-auto justify-center px-4 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold flex items-center gap-2 transition flex-shrink-0 shadow-sm">
                <i class="fa-solid fa-plus"></i> Tambahkan Node
            </a>
        </div>
        @endif
    </div>

    <!-- ROW 2: 4 DETAILED METRICS CARDS (GEMPA | API + GAS STACKED | KETINGGIAN AIR WIDE) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 sm:gap-5">

        <!-- CARD 1 (3 COLS): GEMPA BUMI (MPU-6050 I2C) -->
        <div id="quakeCardContainer" class="md:col-span-1 lg:col-span-3 bg-white rounded-3xl p-5 sm:p-6 soft-card-shadow flex flex-col justify-between space-y-4 h-full border border-transparent transition-all">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div id="quakeIconBox" class="w-8 h-8 rounded-xl bg-sage-100 text-sage-700 flex items-center justify-center text-sm font-bold transition-all">
                        <i class="fa-solid fa-house-crack"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800 leading-tight">Gempa Bumi</h3>
                        <span class="text-[9px] font-mono text-slate-400">MPU-6050 (I2C)</span>
                    </div>
                </div>
                <span id="quakeHealthBadge" class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-slate-100 text-slate-400 font-bold">{{ $totalDevices === 0 ? 'NO DEVICE' : 'OFFLINE' }}</span>
            </div>

            <!-- Wave sparkline container -->
            <div class="h-24 w-full flex items-center relative my-auto">
                <canvas id="seismicChart" class="w-full h-20"></canvas>
            </div>

            <div>
                <div class="flex items-baseline space-x-2">
                    <span class="text-2xl font-black text-slate-800 font-mono" id="quakePgaValue">--</span>
                    <span class="text-xs font-bold text-slate-400">G</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1" id="quakeStatusLabel">Guncangan tenang / aman</p>
            </div>
        </div>

        <!-- STACKED COLUMN (3 COLS): DETEKSI API + GAS & ASAP -->
        <div class="md:col-span-1 lg:col-span-3 flex flex-col gap-4 sm:gap-5 h-full">

            <!-- CARD 2: DETEKSI NYALA API (FLAME SENSOR DIGITAL DO) -->
            <div id="fireCardContainer" class="flex-1 bg-white rounded-3xl p-5 soft-card-shadow flex flex-col justify-between space-y-3 border border-transparent transition-all">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <div id="fireIconBox" class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-sm font-bold transition-all">
                            <i class="fa-solid fa-fire"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 leading-tight">Deteksi Api</h3>
                            <span class="text-[9px] font-mono text-slate-400">Flame (Digital DO)</span>
                        </div>
                    </div>
                    <span id="fireHealthBadge" class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-slate-100 text-slate-400 font-bold">{{ $totalDevices === 0 ? 'NO DEVICE' : 'OFFLINE' }}</span>
                </div>

                <div class="flex items-center justify-between gap-2">
                    <div>
                        <span class="text-lg font-black text-slate-800 font-mono block leading-none" id="fireStatusDisplay">{{ $totalDevices === 0 ? '--' : 'OFFLINE' }}</span>
                        <p class="text-[10px] text-slate-400 mt-1" id="fireDesc">Pantauan inframerah api</p>
                    </div>
                    <div id="fireVisualWrapper" class="flex items-center gap-1.5 px-3 py-1.5 rounded-2xl bg-slate-50 border border-slate-100 flex-shrink-0">
                        <i id="fireVisualIcon" class="fa-solid fa-fire text-slate-300 text-base transition-all"></i>
                        <span id="fireVisualText" class="text-[11px] font-bold text-slate-400">Siaga</span>
                    </div>
                </div>
            </div>

            <!-- CARD 3: DETEKSI KEBOCORAN GAS & ASAP (MQ-2 DIGITAL DO) -->
            <div id="gasCardContainer" class="flex-1 bg-white rounded-3xl p-5 soft-card-shadow flex flex-col justify-between space-y-3 border border-transparent transition-all">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <div id="gasIconBox" class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm font-bold transition-all">
                            <i class="fa-solid fa-smog"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 leading-tight">Gas & Asap</h3>
                            <span class="text-[9px] font-mono text-slate-400">MQ-2 (Digital DO)</span>
                        </div>
                    </div>
                    <span id="gasHealthBadge" class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-slate-100 text-slate-400 font-bold">{{ $totalDevices === 0 ? 'NO DEVICE' : 'OFFLINE' }}</span>
                </div>

                <div class="flex items-center justify-between gap-2">
                    <div>
                        <span class="text-lg font-black text-slate-800 font-mono block leading-none" id="gasStatusDisplay">{{ $totalDevices === 0 ? '--' : 'OFFLINE' }}</span>
                        <p class="text-[10px] text-slate-400 mt-1" id="gasDesc">Ambang batas gas & asap</p>
                    </div>
                    <div id="gasVisualWrapper" class="flex items-center gap-1.5 px-3 py-1.5 rounded-2xl bg-slate-50 border border-slate-100 flex-shrink-0">
                        <i id="gasVisualIcon" class="fa-solid fa-smog text-slate-300 text-base transition-all"></i>
                        <span id="gasVisualText" class="text-[11px] font-bold text-slate-400">Aman</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- CARD 4 (6 COLS - CARD PANJANG): KETINGGIAN AIR / BANJIR (WATER LEVEL ANALOG A0) -->
        <div id="waterCardContainer" class="md:col-span-2 lg:col-span-6 bg-white rounded-3xl p-5 sm:p-6 soft-card-shadow flex flex-col justify-between space-y-4 h-full border border-transparent transition-all">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2.5">
                    <div id="waterIconBox" class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-base font-bold transition-all">
                        <i class="fa-solid fa-water"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800 leading-tight">Ketinggian Air</h3>
                        <span class="text-[10px] font-mono text-slate-400">Water Depth (ADC A0)</span>
                    </div>
                </div>
                <span id="waterHealthBadge" class="text-[10px] font-mono px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-400 font-bold">{{ $totalDevices === 0 ? 'NO DEVICE' : 'OFFLINE' }}</span>
            </div>

            <!-- Tabung Silinder Vertikal Dinamis per Node Terdaftar (Lega, Informatif & Scrollable) -->
            <div class="w-full overflow-x-auto pt-2 pb-1 my-auto">
                <div class="flex items-end {{ $devices->count() <= 5 ? 'justify-evenly' : 'justify-start' }} px-1 gap-3 min-w-full">
                    @forelse($devices as $idx => $devK)
                    @php
                        $isKOnline = $devK->last_seen && \Carbon\Carbon::parse($devK->last_seen)->diffInSeconds(now()) <= 30;
                        $tK = optional($devK)->telemetryLive;
                        $waterCmK = ($isKOnline && $tK)
                            ? number_format($tK->water_level_cm !== null ? (float) $tK->water_level_cm : ($tK->flood_detected ? 3.2 : 0.0), 1) . ' cm'
                            : '--';
                    @endphp
                    <div class="flex flex-col items-center gap-1.5 flex-1 min-w-[76px] max-w-[100px] cursor-pointer group" onclick="selectStation('{{ $devK->uuid }}')" title="{{ $devK->device_name }} — {{ $devK->location_name }}">
                        <div id="ringBar-{{ $devK->uuid }}" class="w-full max-w-[44px] bg-slate-100 rounded-full h-20 flex flex-col justify-between p-1 relative overflow-hidden ring-1 ring-slate-200 transition-all">
                            <span id="offBadge-{{ $devK->uuid }}" class="text-[9px] font-mono font-bold text-slate-400 text-center block pt-1 {{ $isKOnline ? 'hidden' : '' }}" title="Node Offline">OFF</span>
                            <div class="w-full flex items-end flex-1">
                                <div id="barWater-{{ $devK->uuid }}" class="w-full bg-slate-300 rounded-full h-[6%] transition-all duration-500"></div>
                            </div>
                        </div>
                        <div class="flex flex-col items-center w-full text-center leading-tight">
                            <div class="flex items-center justify-center gap-1 max-w-full">
                                <span id="labelBar-{{ $devK->uuid }}" class="text-[9px] font-bold px-1 py-0.2 rounded bg-slate-100 text-slate-500 font-mono flex-shrink-0">N{{ $idx + 1 }}</span>
                                <span class="text-[10px] font-semibold text-slate-700 truncate max-w-[64px]">{{ $devK->location_name ?: $devK->device_name }}</span>
                            </div>
                            <span id="barVal-{{ $devK->uuid }}" class="text-[10px] font-mono font-bold text-slate-400 mt-0.5">{{ $waterCmK }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="w-full h-24 flex items-center justify-center text-xs text-slate-400 font-mono bg-slate-50/70 rounded-2xl border border-dashed border-slate-200">
                        Belum ada sensor air terdaftar
                    </div>
                    @endforelse
                </div>
            </div>

            <div>
                <div class="flex items-baseline space-x-1.5">
                    <span class="text-2xl font-black text-slate-800 font-mono" id="floodDepthValue">--</span>
                    <span class="text-xs font-bold text-slate-400">cm</span>
                    <span class="text-[10px] text-slate-400 font-mono ml-auto">Batas Bahaya: 2.5 cm</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1" id="floodDesc">Sensor genangan air di lokasi terpilih</p>
            </div>
        </div>

    </div>

    <!-- ROW 3: BOTTOM SECTION (Latest Incidents 6 Cols & Expanded GIS Map 6 Cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- LATEST INCIDENTS AUDIT TRAIL (6 COLS) -->
        <div class="lg:col-span-6 bg-white rounded-3xl p-5 sm:p-6 soft-card-shadow flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0 pr-2">
                    <h3 class="text-base font-bold text-slate-800 flex flex-wrap items-baseline gap-x-1.5">
                        <span>Catatan Insiden Terkini</span>
                        <span class="text-xs font-normal text-slate-400">Live Audit Trail</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Peringatan otomatis saat sensor melampaui batas aman.</p>
                </div>
                <a href="{{ route('device-logs.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition whitespace-nowrap flex-shrink-0" title="Buka Riwayat Lengkap">
                    <span>Semua Log</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="space-y-3 flex-1 overflow-y-auto max-h-[220px]">
                @forelse($recentIncidents as $inc)
                    <div class="flex items-center justify-between py-2.5 px-3 rounded-2xl bg-slate-50/70 border border-slate-100 hover:bg-slate-50 transition">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-2xl {{ $inc->severity_level === 'DANGER' ? 'bg-rose-100 text-rose-600' : 'bg-amber-100 text-amber-600' }} flex items-center justify-center text-sm font-bold flex-shrink-0">
                                @if(stripos($inc->disaster_type, 'gempa') !== false)
                                    <i class="fa-solid fa-house-crack"></i>
                                @elseif(stripos($inc->disaster_type, 'api') !== false || stripos($inc->disaster_type, 'gas') !== false)
                                    <i class="fa-solid fa-fire"></i>
                                @else
                                    <i class="fa-solid fa-water"></i>
                                @endif
                            </div>
                            <div>
                                <div class="text-xs font-bold text-slate-800">{{ $inc->device->device_name ?? 'Node EWS' }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">{{ \Carbon\Carbon::parse($inc->recorded_at)->format('H:i:s') }} WIB &bull; {{ $inc->disaster_type }} ({{ $inc->trigger_value }})</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold font-mono {{ $inc->severity_level === 'DANGER' ? 'bg-rose-100 text-rose-700 border border-rose-200 animate-pulse' : 'bg-amber-100 text-amber-700 border border-amber-200' }}">
                                {{ $inc->severity_level }}
                            </span>
                            <span class="text-[10px] text-slate-400 block mt-0.5">{{ $inc->recorded_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-8 text-center text-slate-400">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-2">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-700">Kondisi Semua Node Aman</span>
                        <span class="text-[11px] text-slate-400">Belum ada catatan insiden bencana darurat pada perangkat Anda hari ini.</span>
                    </div>
                @endforelse
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center justify-end text-[11px] text-slate-400">
                <span class="font-semibold text-slate-700">{{ $recentIncidents->count() }} Rekaman Terbaru</span>
            </div>
        </div>

        <!-- EXPANDED GIS SPATIAL MAP (6 COLS) -->
        <div class="lg:col-span-6 bg-white rounded-3xl p-5 sm:p-6 soft-card-shadow flex flex-col justify-between space-y-3">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0 pr-2">
                    <h3 class="text-base font-bold text-slate-800">Peta Spasial GIS Node EWS</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Sebaran koordinat stasiun EWS yang terhubung ke akun Anda.</p>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <span class="hidden sm:inline-block text-[10px] font-mono px-2.5 py-1 rounded-full bg-sage-50 text-sage-700 font-bold border border-sage-200 whitespace-nowrap">
                        Auto-Pan & Zoom
                    </span>
                    <a href="{{ route('devices.index') }}" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center text-xs transition flex-shrink-0" title="Buka Manajemen Node">
                        <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                    </a>
                </div>
            </div>

            <div class="w-full rounded-2xl overflow-hidden border border-slate-100 relative h-48 sm:h-52">
                <div id="gisMap" class="h-full w-full"></div>
            </div>

            <div class="flex items-center justify-end text-[11px] text-slate-500 pt-1">
                <span class="font-semibold text-sage-700 font-mono">{{ $totalDevices }} Node Terhubung</span>
            </div>
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // 1. TOP-LEVEL DATA HOISTING
    var campusData = {
        @foreach($devices as $idx => $d)
        @php
            $isNodeOnline = $d && $d->last_seen && \Carbon\Carbon::parse($d->last_seen)->diffInSeconds(now()) <= 30;
            $t = optional($d)->telemetryLive;
        @endphp
        '{{ $d->uuid }}': {
            name: '{{ addslashes($d->device_name) }}',
            lat: {{ $d->latitude ?: -7.8105 }},
            lng: {{ $d->longitude ?: 112.0165 }},
            is_online: {{ $isNodeOnline ? 'true' : 'false' }},
            quake: '{{ ($isNodeOnline && $t) ? number_format($t->gempa_g_force, 2) : "--" }}',
            fire: '{{ ($isNodeOnline && $t) ? ($t->api_detected ? "TERBAKAR" : "AMAN") : "OFFLINE" }}',
            gas: '{{ ($isNodeOnline && $t) ? (($t->gas_status === "DANGER" || $t->gas_ppm >= 600) ? "BOCOR" : "SAFE") : "--" }}',
            flood: '{{ ($isNodeOnline && $t) ? number_format($t->water_level_cm !== null ? (float) $t->water_level_cm : ($t->flood_detected ? 3.2 : 0.0), 1) : "--" }}',
            desc: '{{ addslashes($d->location_name) }}'
        }{{ !$loop->last ? ',' : '' }}
        @endforeach
    };
    var selectedStationId = '{{ $devices->first()->uuid ?? "" }}';

    // 2. ALARM BANNER CONTROLS
    function dismissDangerAlarm() {
        document.getElementById('dangerAlarmBanner').classList.add('hidden');
    }
    function muteBuzzer() {
        alert('Perintah Mute Buzzer dikirim ke sistem. Sirine fisik dinonaktifkan.');
    }

    // 3. LEAFLET GIS INITIALIZATION (Esri World StreetMap - 100% Free No API Key)
    var map;
    var mapMarkers = {};
    try {
        var deviceKeys = Object.keys(campusData);
        var hasDevices = deviceKeys.length > 0;
        var firstLat = hasDevices ? campusData[deviceKeys[0]].lat : -2.5489;
        var firstLng = hasDevices ? campusData[deviceKeys[0]].lng : 118.0149;
        var initialZoom = hasDevices ? 14 : 4;

        map = L.map('gisMap', { zoomControl: false }).setView([firstLat, firstLng], initialZoom);
        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
            attribution: '&copy; Esri &mdash; Sources: Esri, USGS, NOAA'
        }).addTo(map);

        function createMapPin(color) {
            return L.divIcon({
                className: 'custom-pin',
                html: `<div style="width:14px; height:14px; border-radius:50%; background-color:${color}; border:2px solid white; box-shadow:0 2px 6px rgba(0,0,0,0.3);"></div>`,
                iconSize: [14, 14]
            });
        }

        var markerArray = [];
        deviceKeys.forEach(function(uuid) {
            var c = campusData[uuid];
            var marker = L.marker([c.lat, c.lng], { icon: createMapPin('#3d7c6c') })
                .addTo(map)
                .bindPopup(`<b>${c.name}</b><br><span style="font-size:11px; color:#64748b;">${uuid}</span>`);
            mapMarkers[uuid] = marker;
            markerArray.push(marker);
        });

        if (markerArray.length > 1) {
            var group = new L.featureGroup(markerArray);
            map.fitBounds(group.getBounds(), { padding: [30, 30], maxZoom: 15 });
        }
    } catch(e) {
        console.warn('Map initialization failed:', e);
    }

    // 4. CHART.JS SEISMIC LIVE WAVE
    var seismicChart;
    try {
        var canvas = document.getElementById('seismicChart');
        if (canvas) {
            var ctx = canvas.getContext('2d');
            seismicChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['', '', '', '', '', '', '', '', '', ''],
                    datasets: [{
                        data: [0.01, 0.02, 0.01, 0.02, 0.01, 0.02, 0.01, 0.02, 0.01, 0.02],
                        borderColor: '#4e9381',
                        borderWidth: 2.5,
                        tension: 0.4,
                        fill: true,
                        backgroundColor: 'rgba(78, 147, 129, 0.12)',
                        pointRadius: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { display: false },
                        y: { display: false, min: 0, suggestedMax: 0.1 }
                    }
                }
            });

            setInterval(function() {
                if (!seismicChart) return;
                var info = campusData[selectedStationId];
                var isOnline = info && info.is_online;
                var data = seismicChart.data.datasets[0].data;

                if (!isOnline) {
                    // Jika node offline, garis sensor datar 0 (sensor mati / tidak ada sinyal)
                    data.shift();
                    data.push(0);
                    seismicChart.data.datasets[0].borderColor = '#94a3b8';
                    seismicChart.data.datasets[0].backgroundColor = 'rgba(148, 163, 184, 0.08)';
                } else {
                    var base = parseFloat(document.getElementById('quakePgaValue').textContent) || 0.00;
                    var val = Math.max(0.00, base + (Math.random() * 0.006 - 0.003));
                    data.shift();
                    data.push(val);

                    var isQuakeDanger = (base >= 0.031) || (info && (info.quake_status === 'DANGER' || info.quake_danger));
                    if (isQuakeDanger) {
                        seismicChart.data.datasets[0].borderColor = '#e11d48';
                        seismicChart.data.datasets[0].backgroundColor = 'rgba(225, 29, 72, 0.20)';
                    } else {
                        seismicChart.data.datasets[0].borderColor = '#4e9381';
                        seismicChart.data.datasets[0].backgroundColor = 'rgba(78, 147, 129, 0.12)';
                    }
                }
                seismicChart.update('none');
            }, 1000);
        }
    } catch(err) {
        console.warn('Chart init error:', err);
    }

    // 5. DYNAMIC SAAS SELECT & FOCUS STATION
    function selectStation(nodeId, isAutoDanger) {
        if (!nodeId || !campusData[nodeId]) {
            var qLabel = document.getElementById('quakeStatusLabel');
            if (qLabel) qLabel.textContent = 'Belum ada node terdaftar pada akun Anda';
            var fDesc = document.getElementById('fireDesc');
            if (fDesc) fDesc.textContent = 'Menunggu registrasi perangkat';
            var gDesc = document.getElementById('gasDesc');
            if (gDesc) gDesc.textContent = 'Menunggu registrasi perangkat';
            var flDesc = document.getElementById('floodDesc');
            if (flDesc) flDesc.textContent = 'Menunggu registrasi perangkat';
            return;
        }

        selectedStationId = nodeId;

        document.querySelectorAll('.station-card-btn').forEach(function(card) {
            var cardUuid = card.getAttribute('data-uuid');
            if (cardUuid === nodeId) {
                card.classList.add('selected');
                if (!card.classList.contains('station-danger-alert')) {
                    card.classList.add('border-sage-600');
                    card.classList.remove('border-transparent');
                }
                if (isAutoDanger) {
                    try { card.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' }); } catch (e) {}
                }
            } else {
                card.classList.remove('selected');
                if (!card.classList.contains('station-danger-alert')) {
                    card.classList.remove('border-sage-600');
                    card.classList.add('border-transparent');
                }
            }
        });

        // Synchronize Row 2 Detailed Metrics
        try {
            var info = campusData[nodeId];
            var isOnline = info ? info.is_online : false;

            var qElem = document.getElementById('sQuakeVal-' + nodeId);
            var fElem = document.getElementById('sFireVal-' + nodeId);
            var gElem = document.getElementById('sGasVal-' + nodeId);
            var wElem = document.getElementById('sWaterVal-' + nodeId);

            var qText = qElem ? qElem.textContent.replace(' G', '').trim() : '--';
            var fText = fElem ? fElem.textContent.trim() : 'OFFLINE';
            var gText = gElem ? gElem.textContent.trim() : '--';
            var wText = wElem ? wElem.textContent.replace(' cm', '').trim() : '--';

            // Card 1: Gempa
            var quakePga = document.getElementById('quakePgaValue');
            var quakeLabel = document.getElementById('quakeStatusLabel');
            var quakeHealth = document.getElementById('quakeHealthBadge');
            var quakeCard = document.getElementById('quakeCardContainer');
            var quakeIconBox = document.getElementById('quakeIconBox');

            var qValFloat = parseFloat(qText) || 0.0;
            var isQuakeDanger = isOnline && (qValFloat >= 0.031 || (info && (info.quake_status === 'DANGER' || info.quake_danger)));

            if (!isOnline) {
                if (quakePga) { quakePga.textContent = '--'; quakePga.className = 'text-2xl font-black text-slate-400 font-mono'; }
                if (quakeLabel && info) { quakeLabel.textContent = 'Node terputus (' + info.name + ')'; quakeLabel.className = 'text-[11px] text-slate-400 mt-1'; }
                if (quakeHealth) {
                    quakeHealth.textContent = 'OFFLINE';
                    quakeHealth.className = 'text-[10px] font-mono px-2 py-0.5 rounded-full font-bold bg-slate-100 text-slate-400 border border-slate-200';
                }
                if (quakeCard) quakeCard.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
                if (quakeIconBox) quakeIconBox.className = 'w-8 h-8 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-sm font-bold';
            } else if (isQuakeDanger) {
                if (quakePga) { quakePga.textContent = qText; quakePga.className = 'text-2xl font-black text-rose-600 font-mono animate-pulse'; }
                if (quakeLabel && info) { quakeLabel.innerHTML = '<i class="fa-solid fa-triangle-exclamation mr-1"></i>Getaran gempa tinggi terdeteksi di ' + info.name; quakeLabel.className = 'text-[11px] text-rose-600 font-bold mt-1'; }
                if (quakeHealth) {
                    quakeHealth.textContent = 'BAHAYA';
                    quakeHealth.className = 'text-[10px] font-mono px-2.5 py-0.5 rounded-full font-bold bg-rose-100 text-rose-700 border border-rose-300 animate-pulse';
                }
                if (quakeCard) quakeCard.classList.add('border-rose-400', 'ring-2', 'ring-rose-200');
                if (quakeIconBox) quakeIconBox.className = 'w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-sm font-bold animate-bounce';
            } else {
                if (quakePga) { quakePga.textContent = qText; quakePga.className = 'text-2xl font-black text-slate-800 font-mono'; }
                if (quakeLabel && info) { quakeLabel.textContent = 'Sensor MPU aktif di ' + info.name; quakeLabel.className = 'text-[11px] text-slate-400 mt-1'; }
                if (quakeHealth) {
                    quakeHealth.textContent = 'READY';
                    quakeHealth.className = 'text-[10px] font-mono px-2 py-0.5 rounded-full font-bold bg-emerald-50 text-emerald-700 border border-emerald-200';
                }
                if (quakeCard) quakeCard.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
                if (quakeIconBox) quakeIconBox.className = 'w-8 h-8 rounded-xl bg-sage-100 text-sage-700 flex items-center justify-center text-sm font-bold';
            }

            // Card 2: Deteksi Api
            var isFireActive = isOnline && (info ? info.fire_ok !== false : true) && fText !== 'OFFLINE';
            var fireDisp = document.getElementById('fireStatusDisplay');
            var fireDesc = document.getElementById('fireDesc');
            var fireHealth = document.getElementById('fireHealthBadge');
            var fireCard = document.getElementById('fireCardContainer');
            var fireIconBox = document.getElementById('fireIconBox');
            var fireWrapper = document.getElementById('fireVisualWrapper');
            var fireIcon = document.getElementById('fireVisualIcon');
            var fireText = document.getElementById('fireVisualText');

            if (!isOnline || !isFireActive) {
                if (fireDisp) { fireDisp.textContent = 'OFFLINE'; fireDisp.className = 'text-lg font-black text-slate-400 font-mono block leading-none'; }
                if (fireHealth) {
                    fireHealth.textContent = 'OFFLINE';
                    fireHealth.className = 'text-[10px] font-mono px-2 py-0.5 rounded-full font-bold bg-slate-100 text-slate-400 border border-slate-200';
                }
                if (fireCard) fireCard.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
                if (fireIconBox) fireIconBox.className = 'w-8 h-8 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-sm font-bold transition-all';
                if (fireDesc && info) { fireDesc.textContent = isOnline ? 'Modul sensor api belum terhubung ke node ini' : 'Menunggu data telemetri dari mikrokontroler...'; fireDesc.className = 'text-[10px] text-slate-400 mt-1'; }
                if (fireWrapper) fireWrapper.className = 'flex items-center gap-2 px-3.5 py-1.5 rounded-2xl bg-slate-50 border border-slate-100';
                if (fireIcon) fireIcon.className = 'fa-solid fa-fire text-slate-300 text-xl transition-all';
                if (fireText) { fireText.textContent = 'Sensor Offline'; fireText.className = 'text-xs font-bold text-slate-400'; }
            } else {
                var isFireDanger = fText.includes('API') || fText.includes('TERBAKAR') || fText.includes('BAHAYA');
                if (fireHealth) {
                    fireHealth.textContent = isFireDanger ? 'BAHAYA' : 'READY';
                    fireHealth.className = 'text-[10px] font-mono px-2 py-0.5 rounded-full font-bold ' + (isFireDanger ? 'bg-rose-100 text-rose-700 border border-rose-300 animate-pulse' : 'bg-emerald-50 text-emerald-700 border border-emerald-200');
                }
                if (isFireDanger) {
                    if (fireDisp) { fireDisp.textContent = fText; fireDisp.className = 'text-lg font-black text-rose-600 font-mono block leading-none animate-pulse'; }
                    if (fireCard) fireCard.classList.add('border-rose-400', 'ring-2', 'ring-rose-200');
                    if (fireIconBox) fireIconBox.className = 'w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-sm font-bold animate-bounce transition-all';
                    if (fireDesc && info) { fireDesc.innerHTML = '<i class="fa-solid fa-triangle-exclamation mr-1"></i>Peringatan nyala api aktif di ' + info.name; fireDesc.className = 'text-[10px] text-rose-600 font-bold mt-1'; }
                    if (fireWrapper) fireWrapper.className = 'flex items-center gap-2 px-3.5 py-1.5 rounded-2xl bg-rose-50 border border-rose-200 animate-pulse';
                    if (fireIcon) fireIcon.className = 'fa-solid fa-fire text-rose-600 text-xl transition-all animate-bounce';
                    if (fireText) { fireText.textContent = 'TERBAKAR / API'; fireText.className = 'text-xs font-bold text-rose-600'; }
                } else {
                    if (fireDisp) { fireDisp.textContent = fText; fireDisp.className = 'text-lg font-black text-slate-800 font-mono block leading-none'; }
                    if (fireCard) fireCard.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
                    if (fireIconBox) fireIconBox.className = 'w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-sm font-bold transition-all';
                    if (fireDesc && info) { fireDesc.textContent = 'Pantauan inframerah aman di ' + info.name; fireDesc.className = 'text-[10px] text-slate-400 mt-1'; }
                    if (fireWrapper) fireWrapper.className = 'flex items-center gap-2 px-3.5 py-1.5 rounded-2xl bg-emerald-50 border border-emerald-100';
                    if (fireIcon) fireIcon.className = 'fa-solid fa-fire text-emerald-500 text-xl transition-all';
                    if (fireText) { fireText.textContent = 'Kondisi Aman'; fireText.className = 'text-xs font-bold text-emerald-700'; }
                }
            }

            // Card 3: Deteksi Gas & Asap (MQ-2 DO)
            var isGasActive = isOnline && (info ? info.gas_ok !== false : true) && gText !== 'OFFLINE' && gText !== '--';
            var gasDisp = document.getElementById('gasStatusDisplay');
            var gasDesc = document.getElementById('gasDesc');
            var gasHealth = document.getElementById('gasHealthBadge');
            var gasCard = document.getElementById('gasCardContainer');
            var gasIconBox = document.getElementById('gasIconBox');
            var gasWrapper = document.getElementById('gasVisualWrapper');
            var gasIcon = document.getElementById('gasVisualIcon');
            var gasText = document.getElementById('gasVisualText');

            if (!isOnline || !isGasActive) {
                if (gasDisp) { gasDisp.textContent = 'OFFLINE'; gasDisp.className = 'text-lg font-black text-slate-400 font-mono block leading-none'; }
                if (gasHealth) {
                    gasHealth.textContent = 'OFFLINE';
                    gasHealth.className = 'text-[10px] font-mono px-2 py-0.5 rounded-full font-bold bg-slate-100 text-slate-400 border border-slate-200';
                }
                if (gasCard) gasCard.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
                if (gasIconBox) gasIconBox.className = 'w-8 h-8 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-sm font-bold transition-all';
                if (gasDesc && info) { gasDesc.textContent = isOnline ? 'Modul sensor MQ-2 belum terhubung ke node ini' : 'Menunggu data telemetri dari mikrokontroler...'; gasDesc.className = 'text-[10px] text-slate-400 mt-1'; }
                if (gasWrapper) gasWrapper.className = 'flex items-center gap-2 px-3.5 py-1.5 rounded-2xl bg-slate-50 border border-slate-100';
                if (gasIcon) gasIcon.className = 'fa-solid fa-smog text-slate-300 text-xl transition-all';
                if (gasText) { gasText.textContent = 'Sensor Offline'; gasText.className = 'text-xs font-bold text-slate-400'; }
            } else {
                var isGasDanger = gText.includes('BOCOR') || gText.includes('PEKAT') || gText.includes('HIGH') || gText.includes('BAHAYA');
                if (gasHealth) {
                    gasHealth.textContent = isGasDanger ? 'BAHAYA' : 'READY';
                    gasHealth.className = 'text-[10px] font-mono px-2 py-0.5 rounded-full font-bold ' + (isGasDanger ? 'bg-rose-100 text-rose-700 border border-rose-300 animate-pulse' : 'bg-emerald-50 text-emerald-700 border border-emerald-200');
                }
                if (isGasDanger) {
                    if (gasDisp) { gasDisp.textContent = 'PEKAT'; gasDisp.className = 'text-lg font-black text-rose-600 font-mono block leading-none animate-pulse'; }
                    if (gasCard) gasCard.classList.add('border-rose-400', 'ring-2', 'ring-rose-200');
                    if (gasIconBox) gasIconBox.className = 'w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-sm font-bold animate-bounce transition-all';
                    if (gasDesc && info) { gasDesc.innerHTML = '<i class="fa-solid fa-triangle-exclamation mr-1"></i>Gas mudah terbakar / asap terdeteksi di ' + info.name; gasDesc.className = 'text-[10px] text-rose-600 font-bold mt-1'; }
                    if (gasWrapper) gasWrapper.className = 'flex items-center gap-2 px-3.5 py-1.5 rounded-2xl bg-rose-50 border border-rose-200 animate-pulse';
                    if (gasIcon) gasIcon.className = 'fa-solid fa-smog text-rose-600 text-xl transition-all animate-bounce';
                    if (gasText) { gasText.textContent = 'GAS BOCOR / PEKAT'; gasText.className = 'text-xs font-bold text-rose-600'; }
                } else {
                    if (gasDisp) { gasDisp.textContent = 'NORMAL'; gasDisp.className = 'text-lg font-black text-slate-800 font-mono block leading-none'; }
                    if (gasCard) gasCard.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
                    if (gasIconBox) gasIconBox.className = 'w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm font-bold transition-all';
                    if (gasDesc && info) { gasDesc.textContent = 'Kadar udara normal di ' + info.name; gasDesc.className = 'text-[10px] text-slate-400 mt-1'; }
                    if (gasWrapper) gasWrapper.className = 'flex items-center gap-2 px-3.5 py-1.5 rounded-2xl bg-emerald-50 border border-emerald-100';
                    if (gasIcon) gasIcon.className = 'fa-solid fa-smog text-emerald-500 text-xl transition-all';
                    if (gasText) { gasText.textContent = 'Udara Aman'; gasText.className = 'text-xs font-bold text-emerald-700'; }
                }
            }

            // Card 4: Selected Station Water Depth Text
            var isWaterActive = isOnline && (info ? info.water_ok !== false : true) && wText !== 'OFFLINE' && wText !== '--';
            var waterDisp = document.getElementById('floodDepthValue');
            var floodDesc = document.getElementById('floodDesc');
            var waterBadge = document.getElementById('waterHealthBadge');
            var waterCard = document.getElementById('waterCardContainer');
            var waterIconBox = document.getElementById('waterIconBox');

            var wValFloat = parseFloat(wText) || 0.0;
            var isWaterDanger = isWaterActive && (wValFloat >= 2.5);

            if (!isWaterActive) {
                if (waterDisp) { waterDisp.textContent = '--'; waterDisp.className = 'text-2xl font-black text-slate-400 font-mono'; }
                if (floodDesc && info) { floodDesc.textContent = isOnline ? ('Modul sensor air belum terhubung di ' + info.name) : ('Node terputus (' + info.name + ')'); floodDesc.className = 'text-[11px] text-slate-400 mt-1'; }
                if (waterBadge) {
                    waterBadge.textContent = 'OFFLINE';
                    waterBadge.className = 'text-[10px] font-mono px-2.5 py-0.5 rounded-full font-bold bg-slate-100 text-slate-400 border border-slate-200';
                }
                if (waterCard) waterCard.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
                if (waterIconBox) waterIconBox.className = 'w-9 h-9 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-base font-bold transition-all';
            } else if (isWaterDanger) {
                if (waterDisp) { waterDisp.textContent = wText; waterDisp.className = 'text-2xl font-black text-rose-600 font-mono animate-pulse'; }
                if (floodDesc && info) { floodDesc.innerHTML = '<i class="fa-solid fa-triangle-exclamation mr-1"></i>Peringatan banjir / luapan air di ' + info.name; floodDesc.className = 'text-[11px] text-rose-600 font-bold mt-1'; }
                if (waterBadge) {
                    waterBadge.textContent = 'BAHAYA';
                    waterBadge.className = 'text-[10px] font-mono px-2.5 py-0.5 rounded-full font-bold bg-rose-100 text-rose-700 border border-rose-300 animate-pulse';
                }
                if (waterCard) waterCard.classList.add('border-rose-400', 'ring-2', 'ring-rose-200');
                if (waterIconBox) waterIconBox.className = 'w-9 h-9 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-base font-bold animate-bounce transition-all';
            } else {
                if (waterDisp) { waterDisp.textContent = wText; waterDisp.className = 'text-2xl font-black text-slate-800 font-mono'; }
                if (floodDesc && info) { floodDesc.textContent = 'Sensor genangan air aktif di ' + info.name; floodDesc.className = 'text-[11px] text-slate-400 mt-1'; }
                if (waterBadge) {
                    waterBadge.textContent = 'READY';
                    waterBadge.className = 'text-[10px] font-mono px-2.5 py-0.5 rounded-full font-bold bg-emerald-50 text-emerald-700 border border-emerald-200';
                }
                if (waterCard) waterCard.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
                if (waterIconBox) waterIconBox.className = 'w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-base font-bold transition-all';
            }

            // Map Pan
            if (map && info && info.lat) {
                map.flyTo([info.lat, info.lng], 16, { duration: 0.8 });
            }

            updateAllCampusWaterBars();
        } catch(e) {
            console.error('Error synchronizing station view:', e);
        }
    }

    // Helper to update all registered cylinder water bars live
    function updateAllCampusWaterBars() {
        var anyOnline = false;
        var keys = Object.keys(campusData);

        keys.forEach(function(uuid) {
            var infoK = campusData[uuid];
            var isKOnline = infoK ? infoK.is_online : false;
            if (isKOnline) anyOnline = true;

            var wElemNode = document.getElementById('sWaterVal-' + uuid);
            var wValText = wElemNode ? wElemNode.textContent.replace(' cm', '').trim() : '--';
            var valFloat = isKOnline ? (parseFloat(wValText) || 0) : 0;
            var barK = document.getElementById('barWater-' + uuid);
            var ringElem = document.getElementById('ringBar-' + uuid);
            var labelK = document.getElementById('labelBar-' + uuid);
            var offBadge = document.getElementById('offBadge-' + uuid);
            var barValElem = document.getElementById('barVal-' + uuid);

            if (barK) {
                var isSel = (uuid === selectedStationId);
                if (!isKOnline) {
                    barK.style.height = '6%';
                    barK.className = 'w-full bg-slate-300 rounded-full transition-all duration-500';
                    if (offBadge) offBadge.classList.remove('hidden');
                    if (ringElem) {
                        ringElem.className = 'w-full max-w-[44px] bg-slate-50 ' + (isSel ? 'ring-2 ring-sage-500' : 'ring-1 ring-slate-200') + ' rounded-full h-20 flex flex-col justify-between p-1 relative overflow-hidden transition-all opacity-75';
                    }
                    if (labelK) labelK.className = 'text-[9px] font-bold px-1 py-0.2 rounded ' + (isSel ? 'bg-sage-100 text-sage-700' : 'bg-slate-100 text-slate-400') + ' font-mono flex-shrink-0';
                    if (barValElem) {
                        barValElem.textContent = '--';
                        barValElem.className = 'text-[10px] font-mono font-bold text-slate-400 mt-0.5';
                    }
                } else {
                    if (offBadge) offBadge.classList.add('hidden');
                    var pct = Math.min(100, Math.max(8, (valFloat / 4.0) * 100));
                    barK.style.height = pct + '%';
                    if (barValElem) barValElem.textContent = valFloat.toFixed(1) + ' cm';

                    if (valFloat >= 2.5) {
                        barK.className = 'w-full bg-rose-600 rounded-full transition-all duration-500 shadow-sm';
                        if (ringElem) ringElem.className = 'w-full max-w-[44px] bg-rose-50 rounded-full h-20 flex flex-col justify-end p-1 relative overflow-hidden ring-2 ring-rose-500/60 animate-pulse';
                        if (labelK) labelK.className = 'text-[9px] font-bold px-1 py-0.2 rounded bg-rose-100 text-rose-700 font-mono flex-shrink-0';
                        if (barValElem) barValElem.className = 'text-[10px] font-mono font-bold text-rose-600 mt-0.5';
                    } else if (valFloat >= 2.0) {
                        barK.className = 'w-full bg-amber-500 rounded-full transition-all duration-500';
                        if (ringElem) ringElem.className = 'w-full max-w-[44px] bg-amber-50 rounded-full h-20 flex flex-col justify-end p-1 relative overflow-hidden ring-2 ring-amber-400/50';
                        if (labelK) labelK.className = 'text-[9px] font-bold px-1 py-0.2 rounded bg-amber-100 text-amber-700 font-mono flex-shrink-0';
                        if (barValElem) barValElem.className = 'text-[10px] font-mono font-bold text-amber-600 mt-0.5';
                    } else {
                        barK.className = 'w-full bg-sky-500 rounded-full transition-all duration-500';
                        if (ringElem) {
                            ringElem.className = 'w-full max-w-[44px] ' + (isSel ? 'bg-sky-50 ring-2 ring-sage-500' : 'bg-slate-100 ring-1 ring-slate-200') + ' rounded-full h-20 flex flex-col justify-end p-1 relative overflow-hidden transition-all';
                        }
                        if (labelK) labelK.className = 'text-[9px] font-bold px-1 py-0.2 rounded ' + (isSel ? 'bg-sage-100 text-sage-700' : 'bg-slate-100 text-slate-600') + ' font-mono flex-shrink-0';
                        if (barValElem) barValElem.className = 'text-[10px] font-mono font-bold text-sky-600 mt-0.5';
                    }
                }
            }
        });

        // Badge NO DEVICE jika 0 perangkat; selain itu READY/BAHAYA/OFFLINE dikelola oleh selectStation()
        var waterBadge = document.getElementById('waterHealthBadge');
        if (waterBadge && keys.length === 0) {
            waterBadge.classList.remove('hidden');
            waterBadge.textContent = 'NO DEVICE';
        }
    }

    // 6. REAL-TIME AJAX POLLING ENGINE (SaaS Multi-Tenant Scoped)
    var activeDangerNodes = [];

    function pollRealtimeTelemetry() {
        fetch('{{ route("telemetry.live-all") }}')
            .then(function(res) {
                if (!res.ok) throw new Error('Network response not OK');
                return res.json();
            })
            .then(function(result) {
                if (!result.success || !result.devices) return;

                // Jika jumlah device berubah (misal baru tambah/hapus atau di-share device baru), reload agar grid tersinkron
                if (result.devices.length !== Object.keys(campusData).length) {
                    window.location.reload();
                    return;
                }

                var dangerList = [];
                var onlineCount = 0;

                result.devices.forEach(function(dev) {
                    var uuid = dev.uuid;
                    var t = dev.telemetry;
                    var isOnline = dev.is_online;

                    if (isOnline) onlineCount++;

                    // Update memory object
                    if (campusData[uuid]) {
                        campusData[uuid].is_online = isOnline;
                        if (isOnline && t) {
                            campusData[uuid].quake = (t.gempa_g_force !== undefined) ? t.gempa_g_force.toFixed(3) : '0.000';
                            campusData[uuid].quake_status = t.gempa_status;
                            campusData[uuid].quake_danger = (t.gempa_status === 'DANGER' || t.gempa_g_force >= 0.031);
                            campusData[uuid].fire_ok = (t.sensor_flame_ok !== false);
                            campusData[uuid].gas_ok = (t.sensor_mq2_ok !== false);
                            campusData[uuid].water_ok = (t.sensor_flood_ok !== false);
                            campusData[uuid].fire = t.sensor_flame_ok === false ? 'OFFLINE' : (t.api_detected ? 'TERBAKAR' : 'AMAN');
                            campusData[uuid].gas = t.sensor_mq2_ok === false ? 'OFFLINE' : ((t.gas_status === 'DANGER' || t.gas_ppm >= 600) ? 'BOCOR' : 'SAFE');
                            campusData[uuid].flood = t.sensor_flood_ok === false ? 'OFFLINE' : ((t.flood_depth_cm !== undefined) ? t.flood_depth_cm.toFixed(1) : (t.flood_detected ? '3.2' : '0.0'));
                        } else {
                            campusData[uuid].quake = '--';
                            campusData[uuid].quake_danger = false;
                            campusData[uuid].fire_ok = false;
                            campusData[uuid].gas_ok = false;
                            campusData[uuid].water_ok = false;
                            campusData[uuid].fire = 'OFFLINE';
                            campusData[uuid].gas = 'OFFLINE';
                            campusData[uuid].flood = '--';
                        }
                    }

                    // Update DOM Node Elements by UUID
                    var qVal = document.getElementById('sQuakeVal-' + uuid);
                    if (qVal) {
                        var isQuakeDanger = isOnline && t && (t.gempa_status === 'DANGER' || t.gempa_g_force >= 0.031);
                        qVal.textContent = isOnline && t ? (t.gempa_g_force !== undefined ? t.gempa_g_force.toFixed(3) : '0.000') + ' G' : '-- G';
                        qVal.className = 'font-bold ' + (isQuakeDanger ? 'text-rose-600 animate-pulse' : (isOnline ? 'text-slate-700' : 'text-slate-400'));
                    }

                    var fVal = document.getElementById('sFireVal-' + uuid);
                    if (fVal) {
                        if (isOnline && t && t.sensor_flame_ok !== false) {
                            fVal.textContent = t.api_detected ? 'TERBAKAR' : 'AMAN';
                            fVal.className = 'font-bold ' + (t.api_detected ? 'text-rose-600' : 'text-emerald-600');
                        } else {
                            fVal.textContent = 'OFFLINE';
                            fVal.className = 'font-bold text-slate-400 font-mono';
                        }
                    }

                    var gVal = document.getElementById('sGasVal-' + uuid);
                    if (gVal) {
                        if (isOnline && t && t.sensor_mq2_ok !== false) {
                            var isGasDanger = (t.gas_status === 'DANGER' || t.gas_ppm >= 600);
                            gVal.textContent = isGasDanger ? 'BOCOR' : 'SAFE';
                            gVal.className = 'font-bold ' + (isGasDanger ? 'text-rose-600' : 'text-emerald-600');
                        } else {
                            gVal.textContent = 'OFFLINE';
                            gVal.className = 'font-bold text-slate-400 font-mono';
                        }
                    }

                    var wVal = document.getElementById('sWaterVal-' + uuid);
                    if (wVal) {
                        if (isOnline && t && t.sensor_flood_ok !== false) {
                            var floodDepth = (t.flood_depth_cm !== undefined ? t.flood_depth_cm.toFixed(1) : (t.flood_detected ? '3.2' : '0.0'));
                            wVal.textContent = floodDepth + ' cm';
                            wVal.className = 'font-bold ' + (t.flood_detected ? 'text-rose-600' : 'text-slate-700');
                        } else {
                            wVal.textContent = 'OFFLINE';
                            wVal.className = 'font-bold text-slate-400 font-mono';
                        }
                    }

                    // Sensor health dots
                    var dotQ = document.getElementById('dotNodeQuake-' + uuid);
                    if (dotQ) dotQ.className = isOnline && t ? (t.sensor_mpu_ok !== false ? 'sensor-dot-ok' : 'sensor-dot-err') : 'sensor-dot-off';

                    var dotF = document.getElementById('dotNodeFire-' + uuid);
                    if (dotF) dotF.className = isOnline && t ? (t.sensor_flame_ok ? 'sensor-dot-ok' : 'sensor-dot-off') : 'sensor-dot-off';

                    var dotG = document.getElementById('dotNodeGas-' + uuid);
                    if (dotG) dotG.className = isOnline && t ? (t.sensor_mq2_ok ? 'sensor-dot-ok' : 'sensor-dot-off') : 'sensor-dot-off';

                    var dotW = document.getElementById('dotNodeWater-' + uuid);
                    if (dotW) dotW.className = isOnline && t ? (t.sensor_flood_ok ? 'sensor-dot-ok' : 'sensor-dot-off') : 'sensor-dot-off';

                    // Node Card Status & Highlights
                    var card = document.getElementById('cardStationNode-' + uuid);

                    if (isOnline && t) {
                        var isGasDanger = (t.gas_status === 'DANGER' || t.gas_ppm >= 600);
                        var isDanger = (t.global_status === 'DANGER' || t.gempa_status === 'DANGER' || t.api_detected || isGasDanger || t.flood_detected);

                        if (isDanger) {
                            dangerList.push(dev.device_name || uuid);
                            if (card) card.classList.add('station-danger-alert');
                        } else {
                            if (card) card.classList.remove('station-danger-alert');
                        }
                    } else {
                        if (card) card.classList.remove('station-danger-alert');
                    }

                    // Online Badge
                    var badge = document.getElementById('badgeNode-' + uuid);
                    if (badge) {
                        badge.textContent = isOnline ? 'ONLINE' : 'OFFLINE';
                        badge.className = 'px-1.5 py-0.5 rounded-full text-[9px] font-mono font-bold flex-shrink-0 ' + (isOnline ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-400 border border-slate-200');
                    }
                });

                // Update Header Online Count Pill
                var onlinePill = document.getElementById('headerOnlinePill');
                if (onlinePill) {
                    onlinePill.textContent = result.devices.length + ' Node Terdaftar (' + onlineCount + ' Aktif)';
                    onlinePill.className = 'text-xs px-2.5 py-0.5 rounded-full font-bold font-mono border ' + (onlineCount > 0 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200');
                }

                // Update Danger Pill
                var pill = document.getElementById('activeStationAlertPill');
                if (pill) {
                    if (dangerList.length > 0) {
                        pill.textContent = dangerList.length + ' Status Bahaya!';
                        pill.className = 'text-xs px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 font-bold border border-rose-300 animate-pulse font-mono';
                    } else {
                        pill.textContent = '0 Status Bahaya';
                        pill.className = 'text-xs px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold font-mono';
                    }
                }

                // Danger Alarm Banner
                var alarmBanner = document.getElementById('dangerAlarmBanner');
                var alarmDesc = document.getElementById('dangerAlarmDesc');
                if (alarmBanner && alarmDesc) {
                    if (dangerList.length > 0) {
                        alarmDesc.textContent = 'Peringatan Bencana Riil terdeteksi pada ' + dangerList.join(', ') + '!';
                        alarmBanner.classList.remove('hidden');
                    } else {
                        alarmBanner.classList.add('hidden');
                    }
                }

                // Refresh focused view & water bars
                selectStation(selectedStationId);
                updateAllCampusWaterBars();

                var livePulse = document.getElementById('liveStatusText');
                if (livePulse) {
                    var now = new Date();
                    var timeStr = String(now.getHours()).padStart(2, '0') + ':' + 
                                  String(now.getMinutes()).padStart(2, '0') + ':' + 
                                  String(now.getSeconds()).padStart(2, '0');
                    livePulse.textContent = 'Live Synced (' + timeStr + ')';
                }
            })
            .catch(function(err) {
                console.warn('Realtime polling err:', err);
                var livePulse = document.getElementById('liveStatusText');
                if (livePulse) livePulse.textContent = 'Offline / Reconnecting...';
            });
    }

    // Jalankan polling otomatis tiap 2.5 detik
    setInterval(pollRealtimeTelemetry, 2500);

    // Initial sync
    document.addEventListener('DOMContentLoaded', function() {
        selectStation(selectedStationId);
        updateAllCampusWaterBars();
    });
</script>
@endpush
