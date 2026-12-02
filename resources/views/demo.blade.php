@extends('layouts.app')

@section('title', 'Ruang Demo & Simulasi Sensor - SIMBANA')
@section('page-title', 'Mode Demo & Simulasi EWS')
@section('page-subtitle', 'Pengujian Respon Sensor & Skenario Bencana Multi-Hazard')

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
    $devices = \App\Models\Device::with('telemetryLive')->orderBy('id', 'asc')->get();
    $totalDevices = $devices->count();
    $onlineDevices = $devices->filter(function($d) {
        return $d->last_seen && \Carbon\Carbon::parse($d->last_seen)->diffInSeconds(now()) <= 30;
    })->count();
    $dangerCount = $devices->filter(function($d) {
        $isOnline = $d->last_seen && \Carbon\Carbon::parse($d->last_seen)->diffInSeconds(now()) <= 30;
        return $isOnline && optional($d->telemetryLive)->global_status === 'DANGER';
    })->count();

    $recentIncidents = \App\Models\IncidentLog::with('device')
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

    <!-- ROW 1: 5-CAMPUS SIMULTANEOUS MONITORING MATRIX -->
    <div class="space-y-3">
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="flex items-center flex-wrap gap-2">
                    <h2 class="text-lg sm:text-xl font-bold text-slate-800">Monitoring 5 Kampus Universitas</h2>
                    <span id="headerOnlinePill" class="text-[11px] sm:text-xs px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border-emerald-200 font-bold font-mono border">
                        5 Node Terpasang (5 Aktif)
                    </span>
                    <span id="activeStationAlertPill" class="text-[11px] sm:text-xs px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold font-mono">
                        0 Status Bahaya
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-1">Seluruh 5 kampus dipantau serentak dalam 1 layar. Klik salah satu kampus untuk memfokuskan telemetri dan peta GIS.</p>
            </div>

            <!-- Global Action Controls -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('dashboard') }}" class="px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-[11px] sm:text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-arrow-left text-slate-500"></i> Kembali ke Data Riil
                </a>
                <button onclick="triggerSimModal()" class="px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white text-[11px] sm:text-xs font-semibold soft-card-shadow flex items-center gap-1.5 transition animate-pulse" title="Buka Panel Skenario Simulasi">
                    <i class="fa-solid fa-vial-circle-check text-white"></i> Panel Skenario Simulasi
                </button>
            </div>
        </div>

        <!-- 5-Campus Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
            @php
                $campusMeta = [
                    1 => ['code' => 'K1', 'default_name' => 'Kampus 1 Rektorat', 'uuid' => 'SIMBANA-NODE-001'],
                    2 => ['code' => 'K2', 'default_name' => 'Kampus 2 FKIP', 'uuid' => 'SIMBANA-NODE-002'],
                    3 => ['code' => 'K3', 'default_name' => 'Kampus 3 Teknik', 'uuid' => 'SIMBANA-NODE-003'],
                    4 => ['code' => 'K4', 'default_name' => 'Kampus 4 Ekonomi', 'uuid' => 'SIMBANA-NODE-004'],
                    5 => ['code' => 'K5', 'default_name' => 'Kampus 5 FIK/FIKS', 'uuid' => 'SIMBANA-NODE-005'],
                ];
            @endphp

            @for($i = 1; $i <= 5; $i++)
                @php
                    $d = $devices->get($i - 1);
                    $meta = $campusMeta[$i];
                    $nodeUuid = $d->uuid ?? $meta['uuid'];
                    $nodeName = $d->device_name ?? $meta['default_name'];
                    // Default demo: status awal aktif/online untuk simulasi
                    $pga = '0.02 G';
                    $fireText = 'AMAN';
                    $gasText = 'NORMAL';
                    $waterVal = '0.0 cm';
                    $isDanger = false;
                    $statusText = 'NORMAL';
                    $dotClass = 'sensor-dot-ok';
                    $isOnline = true;
                @endphp

                <!-- KAMPUS {{ $i }} CARD -->
                <div id="cardStationNode{{ $i }}" onclick="selectStation('{{ $nodeUuid }}')" class="station-card-btn {{ $i === 1 ? 'selected' : '' }} cursor-pointer bg-white rounded-3xl p-4 soft-card-shadow border-2 {{ $i === 1 ? 'border-sage-600' : 'border-transparent hover:border-slate-300' }} flex flex-col justify-between space-y-3 relative overflow-hidden transition-all">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-1.5">
                            <div class="w-6 h-6 rounded-lg {{ $i === 1 ? 'bg-sage-100 text-sage-700' : 'bg-slate-100 text-slate-700' }} flex items-center justify-center text-[10px] font-bold">
                                {{ $meta['code'] }}
                            </div>
                            <div>
                                <span class="text-[9px] font-mono text-slate-400 block leading-none">{{ $nodeUuid }}</span>
                                <h3 class="text-xs font-bold text-slate-800 leading-tight truncate max-w-[110px]" title="{{ $nodeName }}">{{ $nodeName }}</h3>
                            </div>
                        </div>
                        <span id="badgeNode{{ $i }}" class="px-1.5 py-0.2 rounded-full text-[9px] font-mono font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            ONLINE
                        </span>
                    </div>

                    <!-- 4 Micro Sensor Indicators -->
                    <div class="space-y-1 text-[11px] pt-1 border-t border-slate-100 font-mono">
                        <div id="rowNode{{ $i }}Quake" class="flex items-center justify-between py-0.5 transition-all">
                            <span class="text-slate-500 text-[10px] flex items-center gap-1.5">
                                <span id="dotNode{{ $i }}Quake" class="{{ $dotClass }}" title="Sensor MPU-6050"></span>
                                <i class="fa-solid fa-house-crack text-sky-600 w-3 text-center"></i> Gempa
                            </span>
                            <span id="s{{ $i }}QuakeVal" class="font-bold text-slate-700">{{ $pga }}</span>
                        </div>
                        <div id="rowNode{{ $i }}Fire" class="flex items-center justify-between py-0.5 transition-all">
                            <span class="text-slate-500 text-[10px] flex items-center gap-1.5">
                                <span id="dotNode{{ $i }}Fire" class="{{ $dotClass }}" title="Sensor Flame"></span>
                                <i class="fa-solid fa-fire text-rose-500 w-3 text-center"></i> Api
                            </span>
                            <span id="s{{ $i }}FireVal" class="font-bold text-emerald-600">{{ $fireText }}</span>
                        </div>
                        <div id="rowNode{{ $i }}Gas" class="flex items-center justify-between py-0.5 transition-all">
                            <span class="text-slate-500 text-[10px] flex items-center gap-1.5">
                                <span id="dotNode{{ $i }}Gas" class="{{ $dotClass }}" title="Sensor MQ-2 Gas"></span>
                                <i class="fa-solid fa-smog text-amber-500 w-3 text-center"></i> Gas
                            </span>
                            <span id="s{{ $i }}GasVal" class="font-bold text-emerald-600">{{ $gasText }}</span>
                        </div>
                        <div id="rowNode{{ $i }}Water" class="flex items-center justify-between py-0.5 transition-all">
                            <span class="text-slate-500 text-[10px] flex items-center gap-1.5">
                                <span id="dotNode{{ $i }}Water" class="{{ $dotClass }}" title="Sensor Water Level"></span>
                                <i class="fa-solid fa-water text-cyan-600 w-3 text-center"></i> Air
                            </span>
                            <span id="s{{ $i }}WaterVal" class="font-bold text-slate-700">{{ $waterVal }}</span>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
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
                <span id="quakeHealthBadge" class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-slate-100 text-slate-400 font-bold">OFFLINE</span>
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
                    <span id="fireHealthBadge" class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-slate-100 text-slate-400 font-bold">OFFLINE</span>
                </div>

                <div class="flex items-center justify-between gap-2">
                    <div>
                        <span class="text-lg font-black text-slate-800 font-mono block leading-none" id="fireStatusDisplay">OFFLINE</span>
                        <p class="text-[10px] text-slate-400 mt-1" id="fireDesc">Pantauan inframerah api</p>
                    </div>
                    <div id="fireVisualWrapper" class="flex items-center gap-1.5 px-3 py-1.5 rounded-2xl bg-slate-50 border border-slate-100 flex-shrink-0">
                        <i id="fireVisualIcon" class="fa-solid fa-fire text-slate-300 text-base transition-all"></i>
                        <span id="fireVisualText" class="text-[11px] font-bold text-slate-400">Sensor Siaga</span>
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
                    <span id="gasHealthBadge" class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-slate-100 text-slate-400 font-bold">OFFLINE</span>
                </div>

                <div class="flex items-center justify-between gap-2">
                    <div>
                        <span class="text-lg font-black text-slate-800 font-mono block leading-none" id="gasStatusDisplay">OFFLINE</span>
                        <p class="text-[10px] text-slate-400 mt-1" id="gasDesc">Ambang batas gas & asap</p>
                    </div>
                    <div id="gasVisualWrapper" class="flex items-center gap-1.5 px-3 py-1.5 rounded-2xl bg-slate-50 border border-slate-100 flex-shrink-0">
                        <i id="gasVisualIcon" class="fa-solid fa-cloud-bolt text-slate-300 text-base transition-all"></i>
                        <span id="gasVisualText" class="text-[11px] font-bold text-slate-400">Normal / Aman</span>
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
                <span id="waterHealthBadge" class="text-[10px] font-mono px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-400 font-bold">OFFLINE</span>
            </div>

            <!-- 5 Tabung Silinder Vertikal Kampus K1 - K5 (Lega & Tidak Mepet) -->
            <div class="h-28 w-full flex items-end justify-evenly px-2 gap-4 pt-2 my-auto">
                @for($k = 1; $k <= 5; $k++)
                @php
                    $devK = $devices->get($k - 1);
                    $isKOnline = $devK && $devK->last_seen && \Carbon\Carbon::parse($devK->last_seen)->diffInSeconds(now()) <= 30;
                @endphp
                <div class="flex flex-col items-center gap-1.5 flex-1 max-w-[68px] cursor-pointer group" onclick="selectStation('SIMBANA-NODE-00{{ $k }}')" title="Kampus {{ $k }}">
                    <div id="ringBarK{{ $k }}" class="w-full max-w-[44px] bg-slate-100 rounded-full h-20 flex flex-col justify-between p-1 relative overflow-hidden ring-1 ring-slate-200 transition-all">
                        <!-- Tanda Status Offline / Error per Tabung -->
                        <span id="offBadgeK{{ $k }}" class="text-[9px] font-mono font-bold text-slate-400 text-center block pt-1 {{ $isKOnline ? 'hidden' : '' }}" title="Node Offline">OFF</span>
                        <div class="w-full flex items-end flex-1">
                            <div id="barKampus{{ $k }}" class="w-full bg-slate-300 rounded-full h-[6%] transition-all duration-500"></div>
                        </div>
                    </div>
                    <span id="labelBarK{{ $k }}" class="text-[11px] font-bold text-slate-400 font-mono">K{{ $k }}</span>
                </div>
                @endfor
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
                        <span class="text-xs font-bold text-slate-700">Kondisi Semua Kampus Aman</span>
                        <span class="text-[11px] text-slate-400">Belum ada catatan insiden bencana darurat hari ini.</span>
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
                    <h3 class="text-base font-bold text-slate-800">Peta Spasial GIS Multi-Kampus</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Sebaran koordinat 5 stasiun EWS universitas.</p>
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

            <div class="w-full rounded-2xl overflow-hidden border border-slate-100 relative h-52">
                <div id="gisMap" class="h-full w-full"></div>
            </div>

            <div class="flex items-center justify-end text-[11px] text-slate-500 pt-1">
                <span class="font-semibold text-sage-700 font-mono">{{ $totalDevices }} Node Terhubung</span>
            </div>
        </div>

    </div>

</div>

<!-- MODAL: KLAIM / REGISTRASI NODE (FR-02) -->
<div id="claimModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
    <div class="bg-white max-w-md w-full rounded-3xl p-6 soft-card-shadow border border-slate-100 relative">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-barcode text-sage-600"></i> Registrasi Node Baru
            </h3>
            <button onclick="closeClaimModal()" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form action="{{ route('devices.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">Device UUID Fisik <span class="text-rose-500">*</span></label>
                <input type="text" name="uuid" placeholder="SIMBANA-NODE-006" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 font-mono focus:border-sage-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">Nama Perangkat</label>
                <input type="text" name="device_name" placeholder="SIMBANA Node Kampus 6" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">Lokasi Gedung / Kampus</label>
                <input type="text" name="location_name" placeholder="Gedung Laboratorium Terpadu" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeClaimModal()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-semibold">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-sage-600 hover:bg-sage-700 text-white font-semibold">Simpan Node</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: SIMULATOR BENCANA MULTI-KAMPUS -->
<div id="simModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
    <div class="bg-white max-w-md w-full rounded-3xl p-6 soft-card-shadow border border-slate-100 relative">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-vial-circle-check text-amber-500"></i> Simulator Skenario Bencana EWS
            </h3>
            <button onclick="closeSimModal()" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>
        <p class="text-xs text-slate-500 mb-4">Simulasikan event telemetri untuk pengujian respon sistem dan sirine darurat (Khusus Mode Demo Sidang).</p>

        <div class="space-y-2.5 text-xs font-semibold">
            <button onclick="simulateEvent('safe')" class="w-full p-3 rounded-2xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 flex items-center justify-between border border-emerald-200 transition">
                <span class="flex items-center gap-2"><i class="fa-solid fa-circle-check"></i> Semua Node Online (Kondisi Normal)</span>
                <span class="text-[10px] font-mono">Reset</span>
            </button>

            <button onclick="simulateEvent('quake')" class="w-full p-3 rounded-2xl bg-sky-50 hover:bg-sky-100 text-sky-800 flex items-center justify-between border border-sky-200 transition">
                <span class="flex items-center gap-2"><i class="fa-solid fa-house-crack"></i> Gempa Bumi Signifikan (0.92G) - Kampus 1</span>
                <span class="text-[10px] font-mono text-rose-600">DANGER</span>
            </button>

            <button onclick="simulateEvent('fire')" class="w-full p-3 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-800 flex items-center justify-between border border-rose-200 transition">
                <span class="flex items-center gap-2"><i class="fa-solid fa-fire"></i> Kobaran Api Aktif (Flame DO) - Kampus 3</span>
                <span class="text-[10px] font-mono text-rose-600">DANGER</span>
            </button>

            <button onclick="simulateEvent('gas')" class="w-full p-3 rounded-2xl bg-amber-50 hover:bg-amber-100 text-amber-800 flex items-center justify-between border border-amber-200 transition">
                <span class="flex items-center gap-2"><i class="fa-solid fa-smog"></i> Kebocoran Gas Pekat (MQ-2 DO) - Kampus 2</span>
                <span class="text-[10px] font-mono text-amber-700">DANGER</span>
            </button>

            <button onclick="simulateEvent('flood')" class="w-full p-3 rounded-2xl bg-cyan-50 hover:bg-cyan-100 text-cyan-800 flex items-center justify-between border border-cyan-200 transition">
                <span class="flex items-center gap-2"><i class="fa-solid fa-water"></i> Genangan Banjir (3.4 cm) - Kampus 5</span>
                <span class="text-[10px] font-mono text-cyan-800">DANGER</span>
            </button>

            <button onclick="simulateEvent('multi_danger')" class="w-full p-3 rounded-2xl bg-purple-50 hover:bg-purple-100 text-purple-800 flex items-center justify-between border border-purple-200 transition">
                <span class="flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> Multi-Bencana: Kampus 3 (Api) & Kampus 5 (Banjir)</span>
                <span class="text-[10px] font-mono text-purple-700 font-bold">2 LOKASI BAHAYA</span>
            </button>

            <button onclick="simulateEvent('all_offline')" class="w-full p-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-between border border-slate-200 transition">
                <span class="flex items-center gap-2"><i class="fa-solid fa-power-off"></i> Simulasikan Semua Node OFFLINE</span>
                <span class="text-[10px] font-mono text-slate-500">OFFLINE</span>
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // 1. TOP-LEVEL DATA HOISTING (DEFAULT DEMO: SEMUA NODE ONLINE & NORMAL)
    var campusData = {
        'SIMBANA-NODE-001': { name: 'SIMBANA Node Kampus 1 (Rektorat)', lat: -7.8105, lng: 112.0165, is_online: true, quake: '0.02', fire: 'AMAN', gas: 'NORMAL', flood: '0.0', desc: 'Gedung Rektorat Kampus 1' },
        'SIMBANA-NODE-002': { name: 'SIMBANA Node Kampus 2 (Teknik)', lat: -7.8150, lng: 112.0200, is_online: true, quake: '0.02', fire: 'AMAN', gas: 'NORMAL', flood: '0.0', desc: 'Gedung Fakultas Teknik Kampus 2' },
        'SIMBANA-NODE-003': { name: 'SIMBANA Node Kampus 3 (Perpustakaan)', lat: -7.8080, lng: 112.0120, is_online: true, quake: '0.02', fire: 'AMAN', gas: 'NORMAL', flood: '0.0', desc: 'Gedung Perpustakaan Pusat' },
        'SIMBANA-NODE-004': { name: 'SIMBANA Node Kampus 4 (Asrama)', lat: -7.8200, lng: 112.0250, is_online: true, quake: '0.01', fire: 'AMAN', gas: 'NORMAL', flood: '0.0', desc: 'Gedung Asrama Mahasiswa' },
        'SIMBANA-NODE-005': { name: 'SIMBANA Node Kampus 5 (FIK/Kesehatan)', lat: -7.8080, lng: 112.0210, is_online: true, quake: '0.01', fire: 'AMAN', gas: 'NORMAL', flood: '0.0', desc: 'Gedung FIK Kampus 5' }
    };
    var selectedStationId = 'SIMBANA-NODE-001';

    // 2. MODAL CONTROLS
    function triggerSimModal() { document.getElementById('simModal').classList.remove('hidden'); }
    function closeSimModal() { document.getElementById('simModal').classList.add('hidden'); }
    function openClaimModal() { document.getElementById('claimModal').classList.remove('hidden'); }
    function closeClaimModal() { document.getElementById('claimModal').classList.add('hidden'); }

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
        var firstLat = {{ $devices->first()->latitude ?? -7.8105 }};
        var firstLng = {{ $devices->first()->longitude ?? 112.0165 }};
        map = L.map('gisMap', { zoomControl: false }).setView([firstLat, firstLng], 14);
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

        Object.keys(campusData).forEach(function(uuid) {
            var c = campusData[uuid];
            var marker = L.marker([c.lat, c.lng], { icon: createMapPin('#3d7c6c') })
                .addTo(map)
                .bindPopup(`<b>${c.name}</b><br><span style="font-size:11px; color:#64748b;">${uuid}</span>`);
            mapMarkers[uuid] = marker;
        });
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
                        y: { display: false, min: 0, max: 1.0 }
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
                    var val = Math.max(0.00, base + (Math.random() * 0.02 - 0.01));
                    data.shift();
                    data.push(val);

                    if (base >= 0.25) {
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

    // 5. BULLETPROOF SELECT & FOCUS STATION
    function selectStation(nodeId, isAutoDanger) {
        selectedStationId = nodeId;
        var nodeIndex = parseInt(nodeId.slice(-1)) || 1;

        for (var i = 1; i <= 5; i++) {
            var id = 'SIMBANA-NODE-00' + i;
            var card = document.getElementById('cardStationNode' + i);

            if (card) {
                if (id === nodeId || i === nodeIndex) {
                    card.classList.add('selected');
                    if (!card.classList.contains('station-danger-alert')) {
                        card.classList.add('border-sage-600');
                        card.classList.remove('border-transparent');
                    }

                    if (isAutoDanger) {
                        try {
                            card.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                        } catch (e) {}
                    }
                } else {
                    card.classList.remove('selected');
                    if (!card.classList.contains('station-danger-alert')) {
                        card.classList.remove('border-sage-600');
                        card.classList.add('border-transparent');
                    }
                }
            }
        }

        // Synchronize Row 2 Detailed Metrics
        try {
            var info = campusData[nodeId] || campusData['SIMBANA-NODE-00' + nodeIndex];
            var isOnline = info ? info.is_online : false;

            var qElem = document.getElementById('s' + nodeIndex + 'QuakeVal');
            var fElem = document.getElementById('s' + nodeIndex + 'FireVal');
            var gElem = document.getElementById('s' + nodeIndex + 'GasVal');
            var wElem = document.getElementById('s' + nodeIndex + 'WaterVal');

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
            var isQuakeDanger = isOnline && (qValFloat >= 0.25);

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
            var fireDisp = document.getElementById('fireStatusDisplay');
            var fireDesc = document.getElementById('fireDesc');
            var fireHealth = document.getElementById('fireHealthBadge');
            var fireCard = document.getElementById('fireCardContainer');
            var fireIconBox = document.getElementById('fireIconBox');
            var fireWrapper = document.getElementById('fireVisualWrapper');
            var fireIcon = document.getElementById('fireVisualIcon');
            var fireText = document.getElementById('fireVisualText');

            if (!isOnline) {
                if (fireDisp) { fireDisp.textContent = 'OFFLINE'; fireDisp.className = 'text-lg font-black text-slate-400 font-mono block leading-none'; }
                if (fireHealth) {
                    fireHealth.textContent = 'OFFLINE';
                    fireHealth.className = 'text-[10px] font-mono px-2 py-0.5 rounded-full font-bold bg-slate-100 text-slate-400 border border-slate-200';
                }
                if (fireCard) fireCard.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
                if (fireIconBox) fireIconBox.className = 'w-8 h-8 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-sm font-bold transition-all';
                if (fireDesc && info) { fireDesc.textContent = 'Menunggu data telemetri dari mikrokontroler...'; fireDesc.className = 'text-[10px] text-slate-400 mt-1'; }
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
            var gasDisp = document.getElementById('gasStatusDisplay');
            var gasDesc = document.getElementById('gasDesc');
            var gasHealth = document.getElementById('gasHealthBadge');
            var gasCard = document.getElementById('gasCardContainer');
            var gasIconBox = document.getElementById('gasIconBox');
            var gasWrapper = document.getElementById('gasVisualWrapper');
            var gasIcon = document.getElementById('gasVisualIcon');
            var gasText = document.getElementById('gasVisualText');

            if (!isOnline) {
                if (gasDisp) { gasDisp.textContent = 'OFFLINE'; gasDisp.className = 'text-lg font-black text-slate-400 font-mono block leading-none'; }
                if (gasHealth) {
                    gasHealth.textContent = 'OFFLINE';
                    gasHealth.className = 'text-[10px] font-mono px-2 py-0.5 rounded-full font-bold bg-slate-100 text-slate-400 border border-slate-200';
                }
                if (gasCard) gasCard.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
                if (gasIconBox) gasIconBox.className = 'w-8 h-8 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-sm font-bold transition-all';
                if (gasDesc && info) { gasDesc.textContent = 'Menunggu data telemetri dari mikrokontroler...'; gasDesc.className = 'text-[10px] text-slate-400 mt-1'; }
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
            var waterDisp = document.getElementById('floodDepthValue');
            var floodDesc = document.getElementById('floodDesc');
            var waterBadge = document.getElementById('waterHealthBadge');
            var waterCard = document.getElementById('waterCardContainer');
            var waterIconBox = document.getElementById('waterIconBox');

            var wValFloat = parseFloat(wText) || 0.0;
            var isWaterDanger = isOnline && (wValFloat >= 2.5);

            if (!isOnline) {
                if (waterDisp) { waterDisp.textContent = '--'; waterDisp.className = 'text-2xl font-black text-slate-400 font-mono'; }
                if (floodDesc && info) { floodDesc.textContent = 'Node terputus (' + info.name + ')'; floodDesc.className = 'text-[11px] text-slate-400 mt-1'; }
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
        } catch(e) {
            console.error('Error synchronizing station view:', e);
        }
    }

    // Helper to update all 5 campus water bars live
    function updateAllCampusWaterBars() {
        var anyOnline = false;

        for (var k = 1; k <= 5; k++) {
            var infoK = campusData['SIMBANA-NODE-00' + k];
            var isKOnline = infoK ? infoK.is_online : false;
            if (isKOnline) anyOnline = true;

            var wElemNode = document.getElementById('s' + k + 'WaterVal');
            var wValText = wElemNode ? wElemNode.textContent.replace(' cm', '').trim() : '--';
            var valFloat = isKOnline ? (parseFloat(wValText) || 0) : 0;
            var barK = document.getElementById('barKampus' + k);
            var ringElem = document.getElementById('ringBarK' + k);
            var labelK = document.getElementById('labelBarK' + k);
            var offBadge = document.getElementById('offBadgeK' + k);

            if (barK) {
                if (!isKOnline) {
                    barK.style.height = '6%';
                    barK.className = 'w-full bg-slate-300 rounded-full transition-all duration-500';
                    if (offBadge) offBadge.classList.remove('hidden');
                    if (ringElem) {
                        var isSel = ('SIMBANA-NODE-00' + k === selectedStationId);
                        ringElem.className = 'w-full max-w-[44px] bg-slate-50 ' + (isSel ? 'ring-2 ring-sage-500' : 'ring-1 ring-slate-200') + ' rounded-full h-20 flex flex-col justify-between p-1 relative overflow-hidden transition-all opacity-75';
                    }
                    if (labelK) labelK.className = 'text-[11px] font-bold text-slate-400 font-mono';
                } else {
                    if (offBadge) offBadge.classList.add('hidden');
                    var pct = Math.min(100, Math.max(8, (valFloat / 4.0) * 100));
                    barK.style.height = pct + '%';

                    if (valFloat >= 2.5) {
                        barK.className = 'w-full bg-rose-600 rounded-full transition-all duration-500 shadow-sm';
                        if (ringElem) ringElem.className = 'w-full max-w-[44px] bg-rose-50 rounded-full h-20 flex flex-col justify-end p-1 relative overflow-hidden ring-2 ring-rose-500/60 animate-pulse';
                        if (labelK) labelK.className = 'text-[11px] font-bold text-rose-600 font-mono';
                    } else if (valFloat >= 2.0) {
                        barK.className = 'w-full bg-amber-500 rounded-full transition-all duration-500';
                        if (ringElem) ringElem.className = 'w-full max-w-[44px] bg-amber-50 rounded-full h-20 flex flex-col justify-end p-1 relative overflow-hidden ring-2 ring-amber-400/50';
                        if (labelK) labelK.className = 'text-[11px] font-bold text-amber-600 font-mono';
                    } else {
                        barK.className = 'w-full bg-sky-500 rounded-full transition-all duration-500';
                        if (ringElem) {
                            var isSel = ('SIMBANA-NODE-00' + k === selectedStationId);
                            ringElem.className = 'w-full max-w-[44px] ' + (isSel ? 'bg-sky-50 ring-2 ring-sage-500' : 'bg-slate-100 ring-1 ring-slate-200') + ' rounded-full h-20 flex flex-col justify-end p-1 relative overflow-hidden transition-all';
                        }
                        if (labelK) labelK.className = 'text-[11px] font-bold ' + ('SIMBANA-NODE-00' + k === selectedStationId ? 'text-sage-700' : 'text-slate-600') + ' font-mono';
                    }
                }
            }
        }

        // Badge OFFLINE/READY/BAHAYA di header Card 4 dikelola oleh selectStation()
    }

    // 7. MULTI-HAZARD SIMULATION ENGINE (KHUSUS MODE DEMO SIDANG)
    function simulateEvent(type) {
        closeSimModal();
        var banner = document.getElementById('dangerAlarmBanner');
        var bannerDesc = document.getElementById('dangerAlarmDesc');

        if (type === 'all_offline') {
            banner.classList.add('hidden');
            for (var i = 1; i <= 5; i++) {
                var cId = 'SIMBANA-NODE-00' + i;
                if (campusData[cId]) {
                    campusData[cId].is_online = false;
                    campusData[cId].quake = '--';
                    campusData[cId].fire = 'OFFLINE';
                    campusData[cId].gas = '--';
                    campusData[cId].flood = '--';
                }
                var qVal = document.getElementById('s' + i + 'QuakeVal'); if (qVal) { qVal.textContent = '-- G'; qVal.className = 'font-bold text-slate-400 font-mono'; }
                var fVal = document.getElementById('s' + i + 'FireVal'); if (fVal) { fVal.textContent = 'OFFLINE'; fVal.className = 'font-bold text-slate-400 font-mono'; }
                var gVal = document.getElementById('s' + i + 'GasVal'); if (gVal) { gVal.textContent = 'OFFLINE'; gVal.className = 'font-bold text-slate-400 font-mono'; }
                var wVal = document.getElementById('s' + i + 'WaterVal'); if (wVal) wVal.textContent = '-- cm';

                var b = document.getElementById('badgeNode' + i);
                if (b) { b.textContent = 'OFFLINE'; b.className = 'px-1.5 py-0.2 rounded-full text-[9px] font-mono font-bold bg-slate-100 text-slate-400 border border-slate-200'; }

                var st = document.getElementById('statusNode' + i);
                if (st) { st.textContent = 'OFFLINE'; st.className = 'font-bold text-slate-400 bg-slate-100 px-2 py-0.5 rounded font-mono'; }

                var cd = document.getElementById('cardStationNode' + i);
                if (cd) cd.classList.remove('station-danger-alert');

                ['Quake', 'Fire', 'Gas', 'Water'].forEach(function(s) {
                    var dot = document.getElementById('dotNode' + i + s);
                    if (dot) dot.className = 'sensor-dot-off';
                });
            }

            var pill = document.getElementById('activeStationAlertPill');
            if (pill) { pill.textContent = '0 Status Bahaya'; pill.className = 'text-xs px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold font-mono'; }

            var onlinePill = document.getElementById('headerOnlinePill');
            if (onlinePill) { onlinePill.textContent = '5 Node Terpasang (0 Aktif)'; onlinePill.className = 'text-xs px-2.5 py-0.5 rounded-full font-bold font-mono border bg-slate-100 text-slate-500 border-slate-200'; }

            selectStation('SIMBANA-NODE-001');
            updateAllCampusWaterBars();
            return;
        }

        // Bikin semua node online sebagai baseline demo
        for (var i = 1; i <= 5; i++) {
            var cId = 'SIMBANA-NODE-00' + i;
            if (campusData[cId]) {
                campusData[cId].is_online = true;
                campusData[cId].quake = '0.02';
                campusData[cId].fire = 'AMAN';
                campusData[cId].gas = 'NORMAL';
                campusData[cId].flood = '0.0';
            }
            var qVal = document.getElementById('s' + i + 'QuakeVal'); if (qVal) { qVal.textContent = '0.02 G'; qVal.className = 'font-bold text-slate-700'; }
            var fVal = document.getElementById('s' + i + 'FireVal'); if (fVal) { fVal.textContent = 'AMAN'; fVal.className = 'font-bold text-emerald-600'; }
            var gVal = document.getElementById('s' + i + 'GasVal'); if (gVal) { gVal.textContent = 'NORMAL'; gVal.className = 'font-bold text-emerald-600'; }
            var wVal = document.getElementById('s' + i + 'WaterVal'); if (wVal) wVal.textContent = '0.0 cm';

            var b = document.getElementById('badgeNode' + i);
            if (b) { b.textContent = 'ONLINE'; b.className = 'px-1.5 py-0.2 rounded-full text-[9px] font-mono font-bold bg-emerald-50 text-emerald-700 border border-emerald-200'; }

            var cd = document.getElementById('cardStationNode' + i);
            if (cd) cd.classList.remove('station-danger-alert');

            ['Quake', 'Fire', 'Gas', 'Water'].forEach(function(s) {
                var dot = document.getElementById('dotNode' + i + s);
                if (dot) dot.className = 'sensor-dot-ok';
            });
        }

        var onlinePill = document.getElementById('headerOnlinePill');
        if (onlinePill) { onlinePill.textContent = '5 Node Terpasang (5 Aktif)'; onlinePill.className = 'text-xs px-2.5 py-0.5 rounded-full font-bold font-mono border bg-emerald-50 text-emerald-700 border-emerald-200'; }

        if (type === 'safe') {
            banner.classList.add('hidden');
            var pill = document.getElementById('activeStationAlertPill');
            if (pill) { pill.textContent = '0 Status Bahaya'; pill.className = 'text-xs px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold font-mono'; }
            selectStation('SIMBANA-NODE-001');

        } else if (type === 'quake') {
            bannerDesc.textContent = 'Guncangan Gempa Bumi 0.92G melampaui ambang aman di Kampus 1 (Rektorat)!';
            banner.classList.remove('hidden');

            campusData['SIMBANA-NODE-001'].quake = '0.92';
            var card1 = document.getElementById('cardStationNode1');
            if (card1) card1.classList.add('station-danger-alert');
            var qVal1 = document.getElementById('s1QuakeVal');
            if (qVal1) { qVal1.textContent = '0.92 G'; qVal1.className = 'font-bold text-rose-600 animate-pulse'; }

            var pill = document.getElementById('activeStationAlertPill');
            if (pill) { pill.textContent = 'KAMPUS 1: BAHAYA GEMPA!'; pill.className = 'text-xs px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 font-bold border border-rose-300 animate-pulse font-mono'; }
            selectStation('SIMBANA-NODE-001');

        } else if (type === 'fire') {
            bannerDesc.textContent = 'Kobaran Api Aktif terdeteksi oleh Flame Sensor di Kampus 3 (Teknik)!';
            banner.classList.remove('hidden');

            campusData['SIMBANA-NODE-003'].fire = 'TERBAKAR';
            var card3 = document.getElementById('cardStationNode3');
            if (card3) card3.classList.add('station-danger-alert');
            var fVal3 = document.getElementById('s3FireVal');
            if (fVal3) { fVal3.textContent = 'TERBAKAR'; fVal3.className = 'font-bold text-rose-600 animate-pulse'; }

            var pill = document.getElementById('activeStationAlertPill');
            if (pill) { pill.textContent = 'KAMPUS 3: KEBAKARAN!'; pill.className = 'text-xs px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 font-bold border border-rose-300 animate-pulse font-mono'; }
            selectStation('SIMBANA-NODE-003');

        } else if (type === 'gas') {
            bannerDesc.textContent = 'Kebocoran Gas Pekat terdeteksi oleh Sensor MQ-2 di Kampus 2 (FKIP)!';
            banner.classList.remove('hidden');

            campusData['SIMBANA-NODE-002'].gas = 'BOCOR';
            var card2 = document.getElementById('cardStationNode2');
            if (card2) card2.classList.add('station-danger-alert');
            var gVal2 = document.getElementById('s2GasVal');
            if (gVal2) { gVal2.textContent = 'BOCOR'; gVal2.className = 'font-bold text-rose-600 animate-pulse'; }

            var pill = document.getElementById('activeStationAlertPill');
            if (pill) { pill.textContent = 'KAMPUS 2: GAS BOCOR!'; pill.className = 'text-xs px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 font-bold border border-rose-300 animate-pulse font-mono'; }
            selectStation('SIMBANA-NODE-002');

        } else if (type === 'flood') {
            bannerDesc.textContent = 'Ketinggian Genangan Air 3.4 cm (Banjir) terdeteksi di Kampus 5 (FIK/Kesehatan)!';
            banner.classList.remove('hidden');

            campusData['SIMBANA-NODE-005'].flood = '3.4';
            var card5 = document.getElementById('cardStationNode5');
            if (card5) card5.classList.add('station-danger-alert');
            var wVal5 = document.getElementById('s5WaterVal');
            if (wVal5) wVal5.textContent = '3.4 cm';

            var pill = document.getElementById('activeStationAlertPill');
            if (pill) { pill.textContent = 'KAMPUS 5: BAHAYA BANJIR!'; pill.className = 'text-xs px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 font-bold border border-rose-300 animate-pulse font-mono'; }
            selectStation('SIMBANA-NODE-005');

        } else if (type === 'multi_danger') {
            bannerDesc.innerHTML = 'Multi-Bencana Serentak: Kebakaran di Kampus 3 & Banjir di Kampus 5!';
            banner.classList.remove('hidden');

            campusData['SIMBANA-NODE-003'].fire = 'TERBAKAR';
            campusData['SIMBANA-NODE-005'].flood = '3.8';

            var card3 = document.getElementById('cardStationNode3');
            if (card3) card3.classList.add('station-danger-alert');
            var fVal3 = document.getElementById('s3FireVal');
            if (fVal3) { fVal3.textContent = 'TERBAKAR'; fVal3.className = 'font-bold text-rose-600 animate-pulse'; }

            var card5 = document.getElementById('cardStationNode5');
            if (card5) card5.classList.add('station-danger-alert');
            var wVal5 = document.getElementById('s5WaterVal');
            if (wVal5) wVal5.textContent = '3.8 cm';

            var pill = document.getElementById('activeStationAlertPill');
            if (pill) { pill.textContent = '2 KAMPUS BAHAYA!'; pill.className = 'text-xs px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 font-bold border border-rose-300 animate-pulse font-mono'; }
            selectStation('SIMBANA-NODE-003');
        }

        updateAllCampusWaterBars();
    }

    // Initial sync
    document.addEventListener('DOMContentLoaded', function() {
        simulateEvent('safe');
    });
</script>
@endpush
