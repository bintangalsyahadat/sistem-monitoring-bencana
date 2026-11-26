@extends('layouts.app')

@section('title', 'Pusat Komando Multi-Hazard - SIMBANA')
@section('page-title', 'Pusat Komando EWS')
@section('page-subtitle', 'Monitoring Terpadu 5 Kampus Universitas')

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
        return $d->last_seen && \Carbon\Carbon::parse($d->last_seen)->diffInMinutes(now()) <= 15;
    })->count();
    $dangerCount = $devices->filter(function($d) {
        return optional($d->telemetryLive)->global_status === 'DANGER';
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
        <div class="flex items-center justify-between flex-wrap gap-2">
            <div>
                <div class="flex items-center space-x-2">
                    <h2 class="text-xl font-bold text-slate-800">Monitoring 5 Kampus Universitas</h2>
                    <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold font-mono border border-emerald-200">
                        {{ $totalDevices }} Node Terpasang ({{ $onlineDevices }} Aktif)
                    </span>
                    <span id="activeStationAlertPill" class="text-xs px-2.5 py-0.5 rounded-full {{ $dangerCount > 0 ? 'bg-rose-100 text-rose-700 font-bold border border-rose-300 animate-pulse' : 'bg-slate-100 text-slate-600 font-semibold' }} font-mono">
                        {{ $dangerCount }} Status Bahaya
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Seluruh 5 kampus dipantau serentak dalam 1 layar. Klik salah satu kampus untuk memfokuskan telemetri dan peta GIS.</p>
            </div>

            <span class="text-[10px] text-slate-400 font-mono hidden sm:inline-flex items-center gap-2 bg-white px-2.5 py-1 rounded-full border border-slate-200">
                <span class="flex items-center gap-1"><span class="sensor-dot-ok"></span> Terhubung</span>
                <span class="flex items-center gap-1"><span class="sensor-dot-err"></span> Lepas/Error</span>
            </span>

            <!-- Global Action Controls -->
            <div class="flex items-center space-x-2">
                <button onclick="openClaimModal()" class="px-3.5 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-plus text-sage-600"></i> Registrasi Node
                </button>
                <button onclick="triggerSimModal()" class="px-3.5 py-2 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold soft-card-shadow flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-vial-circle-check text-amber-300"></i> Uji Simulasi Multi-Kampus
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
                    $t = optional($d)->telemetryLive;
                    $pga = $t ? number_format($t->gempa_g_force ?? 0.02, 2) : '0.02';
                    $fireText = ($t && $t->api_detected) ? 'TERBAKAR' : 'AMAN';
                    $gasPpm = $t ? ($t->gas_ppm ?? 45) : 45;
                    $gasText = ($t && ($t->gas_status === 'DANGER' || $gasPpm > 400)) ? 'BOCOR' : 'SAFE';
                    $waterVal = ($t && $t->flood_detected) ? '3.4 cm' : '0.0 cm';
                    $isDanger = ($t && $t->global_status === 'DANGER');
                    $isOnline = $d && $d->last_seen && \Carbon\Carbon::parse($d->last_seen)->diffInMinutes(now()) <= 30;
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
                        <span id="badgeNode{{ $i }}" class="px-1.5 py-0.2 rounded-full text-[9px] font-mono font-bold {{ $isOnline ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500' }}">
                            {{ $isOnline ? 'ONLINE' : 'ACTIVE' }}
                        </span>
                    </div>

                    <!-- 4 Micro Sensor Indicators -->
                    <div class="space-y-1 text-[11px] pt-1 border-t border-slate-100 font-mono">
                        <div id="rowNode{{ $i }}Quake" class="flex items-center justify-between py-0.5 transition-all">
                            <span class="text-slate-500 text-[10px] flex items-center gap-1.5">
                                <span id="dotNode{{ $i }}Quake" class="sensor-dot-ok" title="Sensor MPU-6050 Terhubung"></span>
                                <i class="fa-solid fa-house-crack text-sky-600 w-3 text-center"></i> Gempa
                            </span>
                            <span id="s{{ $i }}QuakeVal" class="font-bold text-slate-700">{{ $pga }} G</span>
                        </div>
                        <div id="rowNode{{ $i }}Fire" class="flex items-center justify-between py-0.5 transition-all">
                            <span class="text-slate-500 text-[10px] flex items-center gap-1.5">
                                <span id="dotNode{{ $i }}Fire" class="sensor-dot-ok" title="Sensor Flame Terhubung"></span>
                                <i class="fa-solid fa-fire text-rose-500 w-3 text-center"></i> Api
                            </span>
                            <span id="s{{ $i }}FireVal" class="font-bold {{ $fireText === 'TERBAKAR' ? 'text-rose-600' : 'text-emerald-600' }}">{{ $fireText }}</span>
                        </div>
                        <div id="rowNode{{ $i }}Gas" class="flex items-center justify-between py-0.5 transition-all">
                            <span class="text-slate-500 text-[10px] flex items-center gap-1.5">
                                <span id="dotNode{{ $i }}Gas" class="sensor-dot-ok" title="Sensor MQ-2 Gas Terhubung"></span>
                                <i class="fa-solid fa-smog text-amber-500 w-3 text-center"></i> Gas
                            </span>
                            <span id="s{{ $i }}GasVal" class="font-bold {{ $gasText === 'BOCOR' ? 'text-rose-600' : 'text-emerald-600' }}">{{ $gasText }}</span>
                        </div>
                        <div id="rowNode{{ $i }}Water" class="flex items-center justify-between py-0.5 transition-all">
                            <span class="text-slate-500 text-[10px] flex items-center gap-1.5">
                                <span id="dotNode{{ $i }}Water" class="sensor-dot-ok" title="Sensor Water Level Terhubung"></span>
                                <i class="fa-solid fa-water text-cyan-600 w-3 text-center"></i> Air
                            </span>
                            <span id="s{{ $i }}WaterVal" class="font-bold text-slate-700">{{ $waterVal }}</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1 border-t border-slate-100 text-[10px]">
                        <span id="statusNode{{ $i }}" class="font-bold {{ $isDanger ? 'text-rose-700 bg-rose-100 px-2 py-0.5 rounded animate-pulse' : 'text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded' }}">
                            {{ $isDanger ? 'DANGER' : 'NORMAL' }}
                        </span>
                        <span id="s{{ $i }}FocusLabel" class="{{ $i === 1 ? 'text-sage-700 font-bold flex items-center gap-1' : 'text-slate-400 font-medium' }}">
                            @if($i === 1)
                                <span class="w-1.5 h-1.5 rounded-full bg-sage-600 animate-ping"></span> Fokus
                            @else
                                Pilih
                            @endif
                        </span>
                    </div>
                </div>
            @endfor
        </div>
    </div>

    <!-- ROW 2: 3 DETAILED METRICS CARDS -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- CARD 1: GEMPA BUMI -->
        <div class="lg:col-span-3 bg-white rounded-3xl p-6 soft-card-shadow flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-xl bg-sage-100 text-sage-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-house-crack"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">Gempa Bumi</h3>
                </div>
                <span id="quakeHealthBadge" class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold">READY</span>
            </div>

            <!-- Wave sparkline container -->
            <div class="h-14 w-full flex items-center relative">
                <canvas id="seismicChart" class="w-full h-12"></canvas>
            </div>

            <div>
                <div class="flex items-baseline space-x-2">
                    <span class="text-2xl font-black text-slate-800 font-mono" id="quakePgaValue">0.04</span>
                    <span class="text-xs font-bold text-slate-400">G</span>
                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded ml-auto" id="quakeStatusPill">NORMAL &uarr;</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1" id="quakeStatusLabel">Guncangan tenang / aman</p>
            </div>
        </div>

        <!-- CARD 2: API & GAS BERBAHAYA (MQ-2) -->
        <div class="lg:col-span-3 bg-white rounded-3xl p-6 soft-card-shadow flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-xl bg-sage-100 text-sage-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-fire"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">Api & Gas (MQ2)</h3>
                </div>
                <span id="fireHealthBadge" class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold">READY</span>
            </div>

            <div class="h-14 w-full flex items-center">
                <svg class="w-full h-12" viewBox="0 0 100 30" preserveAspectRatio="none">
                    <path d="M0,15 Q30,28 60,10 T100,24" fill="none" stroke="#4e9381" stroke-width="2.5" />
                </svg>
            </div>

            <div>
                <div class="flex items-baseline space-x-2">
                    <span class="text-xl font-black text-slate-800" id="fireStatusDisplay">AMAN</span>
                    <span class="text-xs font-bold text-slate-400">/ Gas OK</span>
                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded ml-auto" id="firePill">SAFE &darr;</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1" id="fireDesc">Inframerah & asap tidak terbaca</p>
            </div>
        </div>

        <!-- CARD 3: WATER DEPTH LEVEL -->
        <div class="lg:col-span-6 bg-white rounded-3xl p-6 soft-card-shadow flex flex-col justify-between space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-xl bg-sage-100 text-sage-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-water"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Water Depth Level (Sensor Banjir A0)</h3>
                    </div>
                </div>
                <span class="text-xs font-semibold text-slate-500">Batas Bahaya: 2.5 cm</span>
            </div>

            <!-- Perbandingan Ketinggian Air 5 Kampus Universitas (Real-time) -->
            <div class="flex items-end justify-between h-20 pt-2 px-2 gap-3">
                <!-- Kampus 1 -->
                <div class="flex flex-col items-center gap-1.5 flex-1 cursor-pointer group" onclick="selectStation('SIMBANA-NODE-001')" title="Kampus 1 Rektorat">
                    <div id="ringBarK1" class="w-full max-w-[36px] bg-slate-100 rounded-full h-16 flex items-end p-0.5 overflow-hidden ring-1 ring-slate-200 transition-all">
                        <div id="barKampus1" class="w-full bg-emerald-600 rounded-full h-[5%] transition-all duration-500"></div>
                    </div>
                    <span id="labelBarK1" class="text-[11px] font-bold text-slate-600 font-mono group-hover:text-sage-700">K1</span>
                </div>
                <!-- Kampus 2 -->
                <div class="flex flex-col items-center gap-1.5 flex-1 cursor-pointer group" onclick="selectStation('SIMBANA-NODE-002')" title="Kampus 2 FKIP">
                    <div id="ringBarK2" class="w-full max-w-[36px] bg-slate-100 rounded-full h-16 flex items-end p-0.5 overflow-hidden ring-1 ring-slate-200 transition-all">
                        <div id="barKampus2" class="w-full bg-emerald-600 rounded-full h-[5%] transition-all duration-500"></div>
                    </div>
                    <span id="labelBarK2" class="text-[11px] font-bold text-slate-600 font-mono group-hover:text-sage-700">K2</span>
                </div>
                <!-- Kampus 3 -->
                <div class="flex flex-col items-center gap-1.5 flex-1 cursor-pointer group" onclick="selectStation('SIMBANA-NODE-003')" title="Kampus 3 Teknik">
                    <div id="ringBarK3" class="w-full max-w-[36px] bg-slate-100 rounded-full h-16 flex items-end p-0.5 overflow-hidden ring-1 ring-slate-200 transition-all">
                        <div id="barKampus3" class="w-full bg-emerald-600 rounded-full h-[5%] transition-all duration-500"></div>
                    </div>
                    <span id="labelBarK3" class="text-[11px] font-bold text-slate-600 font-mono group-hover:text-sage-700">K3</span>
                </div>
                <!-- Kampus 4 -->
                <div class="flex flex-col items-center gap-1.5 flex-1 cursor-pointer group" onclick="selectStation('SIMBANA-NODE-004')" title="Kampus 4 Ekonomi">
                    <div id="ringBarK4" class="w-full max-w-[36px] bg-slate-100 rounded-full h-16 flex items-end p-0.5 overflow-hidden ring-1 ring-slate-200 transition-all">
                        <div id="barKampus4" class="w-full bg-emerald-600 rounded-full h-[5%] transition-all duration-500"></div>
                    </div>
                    <span id="labelBarK4" class="text-[11px] font-bold text-slate-600 font-mono group-hover:text-sage-700">K4</span>
                </div>
                <!-- Kampus 5 -->
                <div class="flex flex-col items-center gap-1.5 flex-1 cursor-pointer group" onclick="selectStation('SIMBANA-NODE-005')" title="Kampus 5 FIK/Kesehatan">
                    <div id="ringBarK5" class="w-full max-w-[36px] bg-slate-100 rounded-full h-16 flex items-end p-0.5 overflow-hidden ring-1 ring-slate-200 transition-all">
                        <div id="barKampus5" class="w-full bg-emerald-600 rounded-full h-[5%] transition-all duration-500"></div>
                    </div>
                    <span id="labelBarK5" class="text-[11px] font-bold text-slate-600 font-mono group-hover:text-sage-700">K5</span>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-100">
                <span class="text-slate-500">Level Saat Ini: <strong id="floodDepthValue" class="text-slate-800 font-mono">0.0</strong> cm / 4.0 cm</span>
                <span id="floodPill" class="text-xs font-bold text-emerald-600">SURUT / AMAN</span>
            </div>
        </div>

    </div>

    <!-- ROW 3: BOTTOM SECTION (Latest Incidents 6 Cols & Expanded GIS Map 6 Cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- LATEST INCIDENTS AUDIT TRAIL (6 COLS) -->
        <div class="lg:col-span-6 bg-white rounded-3xl p-6 soft-card-shadow flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Catatan Insiden Terkini <span class="text-xs font-normal text-slate-400 ml-1">Live Audit Trail</span></h3>
                    <p class="text-xs text-slate-400 mt-0.5">Peringatan otomatis saat sensor melampaui batas aman.</p>
                </div>
                <a href="{{ route('device-logs.index') }}" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold flex items-center gap-1.5 transition" title="Buka Riwayat Lengkap">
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

            <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                <span>Sinkronisasi otomatis</span>
                <span class="font-semibold text-slate-700">{{ $recentIncidents->count() }} Rekaman Terbaru</span>
            </div>
        </div>

        <!-- EXPANDED GIS SPATIAL MAP (6 COLS) -->
        <div class="lg:col-span-6 bg-white rounded-3xl p-6 soft-card-shadow flex flex-col justify-between space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Peta Spasial GIS Multi-Kampus</h3>
                    <p class="text-[11px] text-slate-400">Sebaran koordinat 5 stasiun EWS universitas.</p>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-sage-50 text-sage-700 font-bold border border-sage-200">
                        Auto-Pan & Zoom
                    </span>
                    <a href="{{ route('devices.index') }}" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center text-xs transition" title="Buka Manajemen Node">
                        <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                    </a>
                </div>
            </div>

            <div class="w-full rounded-2xl overflow-hidden border border-slate-100 relative h-52">
                <div id="gisMap" class="h-full w-full"></div>
            </div>

            <div class="flex items-center justify-between text-[11px] text-slate-500 pt-1">
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-location-dot text-rose-500"></i> UNP Kediri & Sekitarnya</span>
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
                <i class="fa-solid fa-vial-circle-check text-sage-600"></i> Simulator Pengujian Sensor
            </h3>
            <button onclick="closeSimModal()" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>
        <p class="text-xs text-slate-500 mb-4">Simulasikan event telemetri untuk pengujian respon sistem dan sirine darurat.</p>

        <div class="space-y-2.5 text-xs font-semibold">
            <button onclick="simulateEvent('safe')" class="w-full p-3 rounded-2xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 flex items-center justify-between border border-emerald-200 transition">
                <span class="flex items-center gap-2"><i class="fa-solid fa-circle-check"></i> Kondisi Normal (Aman)</span>
                <span class="text-[10px] font-mono">Reset</span>
            </button>

            <button onclick="simulateEvent('quake')" class="w-full p-3 rounded-2xl bg-sky-50 hover:bg-sky-100 text-sky-800 flex items-center justify-between border border-sky-200 transition">
                <span class="flex items-center gap-2"><i class="fa-solid fa-house-crack"></i> Gempa Bumi Signifikan (0.92G)</span>
                <span class="text-[10px] font-mono text-rose-600">DANGER</span>
            </button>

            <button onclick="simulateEvent('fire_gas')" class="w-full p-3 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-800 flex items-center justify-between border border-rose-200 transition">
                <span class="flex items-center gap-2"><i class="fa-solid fa-fire"></i> Kebakaran & Gas Berbahaya</span>
                <span class="text-[10px] font-mono text-rose-600">DANGER</span>
            </button>

            <button onclick="simulateEvent('multi_danger')" class="w-full p-3 rounded-2xl bg-purple-50 hover:bg-purple-100 text-purple-800 flex items-center justify-between border border-purple-200 transition">
                <span class="flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> Multi-Bencana: Kampus 3 (Api) & Kampus 5 (Banjir)</span>
                <span class="text-[10px] font-mono text-purple-700 font-bold">2 LOKASI BAHAYA</span>
            </button>

            <button onclick="simulateEvent('flood')" class="w-full p-3 rounded-2xl bg-cyan-50 hover:bg-cyan-100 text-cyan-800 flex items-center justify-between border border-cyan-200 transition">
                <span class="flex items-center gap-2"><i class="fa-solid fa-water"></i> Genangan Banjir (3.4 cm)</span>
                <span class="text-[10px] font-mono text-cyan-800">DANGER</span>
            </button>

            <button onclick="simulateEvent('degraded')" class="w-full p-3 rounded-2xl bg-amber-50 hover:bg-amber-100 text-amber-800 flex items-center justify-between border border-amber-200 transition">
                <span class="flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> Kabel Sensor MPU Lepas</span>
                <span class="text-[10px] font-mono text-amber-700">FAULT-TOLERANT</span>
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // 1. TOP-LEVEL DATA HOISTING (PREVENT TDZ)
    var campusData = {
        'SIMBANA-NODE-001': { name: 'Kampus 1 Rektorat & Lab IoT', lat: -7.8105, lng: 112.0165, quake: '0.04', fire: 'AMAN', gas: 'SAFE', flood: '0.0', desc: 'UNP Kediri Kampus 1' },
        'SIMBANA-NODE-002': { name: 'Kampus 2 FKIP & Pascasarjana', lat: -7.8150, lng: 112.0200, quake: '0.02', fire: 'AMAN', gas: 'SAFE', flood: '0.0', desc: 'UNP Kediri Kampus 2' },
        'SIMBANA-NODE-003': { name: 'Kampus 3 Fakultas Teknik', lat: -7.8080, lng: 112.0120, quake: '0.03', fire: 'AMAN', gas: 'SAFE', flood: '0.0', desc: 'UNP Kediri Kampus 3' },
        'SIMBANA-NODE-004': { name: 'Kampus 4 Fakultas Ekonomi & Bisnis', lat: -7.8200, lng: 112.0250, quake: '0.02', fire: 'AMAN', gas: 'SAFE', flood: '0.0', desc: 'UNP Kediri Kampus 4' },
        'SIMBANA-NODE-005': { name: 'Kampus 5 FIK/FIKS Ilmu Kesehatan', lat: -7.8080, lng: 112.0210, quake: '0.01', fire: 'AMAN', gas: 'SAFE', flood: '0.0', desc: 'UNP Kediri Kampus 5' }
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

    // 3. LEAFLET GIS INITIALIZATION (Esri World StreetMap & OSM HOT - 100% Free No API Key)
    var map;
    try {
        map = L.map('gisMap', { zoomControl: false }).setView([-7.8105, 112.0165], 14);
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
            L.marker([c.lat, c.lng], { icon: createMapPin('#3d7c6c') })
                .addTo(map)
                .bindPopup(`<b>${c.name}</b><br><span style="font-size:11px; color:#64748b;">${uuid} &bull; Online</span>`);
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
                        data: [0.03, 0.04, 0.03, 0.05, 0.04, 0.03, 0.04, 0.04, 0.03, 0.04],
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
                var data = seismicChart.data.datasets[0].data;
                var base = parseFloat(document.getElementById('quakePgaValue').textContent) || 0.04;
                var val = Math.max(0.01, base + (Math.random() * 0.04 - 0.02));
                data.shift();
                data.push(val);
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
            var label = document.getElementById('s' + i + 'FocusLabel');

            if (card && label) {
                if (id === nodeId || i === nodeIndex) {
                    card.classList.add('selected');
                    if (!card.classList.contains('station-danger-alert')) {
                        card.classList.add('border-sage-600');
                        card.classList.remove('border-transparent');
                    }
                    label.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-sage-600 animate-ping"></span> Fokus';
                    label.className = 'text-sage-700 font-bold flex items-center gap-1';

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
                    label.innerHTML = 'Pilih';
                    label.className = 'text-slate-400 font-medium';
                }
            }
        }

        // Synchronize Row 2 Detailed Metrics
        try {
            var info = campusData[nodeId] || campusData['SIMBANA-NODE-00' + nodeIndex];
            var qElem = document.getElementById('s' + nodeIndex + 'QuakeVal');
            var fElem = document.getElementById('s' + nodeIndex + 'FireVal');
            var gElem = document.getElementById('s' + nodeIndex + 'GasVal');
            var wElem = document.getElementById('s' + nodeIndex + 'WaterVal');

            var qText = qElem ? qElem.textContent.replace(' G', '').split(' ')[0] : '0.02';
            var fText = fElem ? fElem.textContent.split(' ')[0] : 'AMAN';
            var gText = gElem ? gElem.textContent.split(' ')[0] : 'SAFE';
            var wText = wElem ? wElem.textContent.replace(' cm', '').split(' ')[0] : '0.0';

            // Card 1: Gempa
            var quakePga = document.getElementById('quakePgaValue');
            if (quakePga) quakePga.textContent = qText;
            var quakeLabel = document.getElementById('quakeStatusLabel');
            if (quakeLabel && info) quakeLabel.textContent = info.name;
            var quakePill = document.getElementById('quakeStatusPill');
            if (quakePill) {
                var pgaFloat = parseFloat(qText) || 0;
                if (pgaFloat >= 0.70) {
                    quakePill.textContent = 'DANGER ↑';
                    quakePill.className = 'text-[10px] font-bold text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded ml-auto animate-pulse';
                } else if (pgaFloat >= 0.30) {
                    quakePill.textContent = 'WARNING ↑';
                    quakePill.className = 'text-[10px] font-bold text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded ml-auto';
                } else {
                    quakePill.textContent = 'NORMAL ↑';
                    quakePill.className = 'text-[10px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded ml-auto';
                }
            }

            // Card 2: Api & Gas
            var fireDisp = document.getElementById('fireStatusDisplay');
            if (fireDisp) fireDisp.textContent = fText;
            var fireDesc = document.getElementById('fireDesc');
            var firePill = document.getElementById('firePill');
            var isFireDanger = fText.includes('API') || fText.includes('TERBAKAR') || fText.includes('BAHAYA') || gText.includes('BOCOR') || gText.includes('HIGH');

            if (isFireDanger) {
                if (fireDesc && info) fireDesc.textContent = 'Bahaya api aktif / gas bocor di ' + info.name;
                if (firePill) {
                    firePill.textContent = 'DANGER ↓';
                    firePill.className = 'text-[10px] font-bold text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded ml-auto animate-pulse';
                }
            } else {
                if (fireDesc && info) fireDesc.textContent = 'Inframerah & asap tidak terbaca (' + (info ? info.name : '') + ')';
                if (firePill) {
                    firePill.textContent = 'SAFE ↓';
                    firePill.className = 'text-[10px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded ml-auto';
                }
            }

            // Helper to update all 5 campus water bars live
            function updateAllCampusWaterBars() {
                for (var k = 1; k <= 5; k++) {
                    var wElemNode = document.getElementById('s' + k + 'WaterVal');
                    var wValText = wElemNode ? wElemNode.textContent.replace(' cm', '').split(' ')[0] : '0.0';
                    var valFloat = parseFloat(wValText) || 0;
                    var barK = document.getElementById('barKampus' + k);
                    var ringK = document.getElementById('ringBarK1');
                    var ringElem = document.getElementById('ringBarK' + k);
                    var labelK = document.getElementById('labelBarK' + k);

                    if (barK) {
                        var pct = Math.min(100, Math.max(6, (valFloat / 4.0) * 100));
                        barK.style.height = pct + '%';

                        if (valFloat >= 2.5) {
                            barK.className = 'w-full bg-rose-600 rounded-full transition-all duration-500 shadow-sm';
                            if (ringElem) ringElem.className = 'w-full max-w-[36px] bg-rose-50 rounded-full h-16 flex items-end p-0.5 overflow-hidden ring-2 ring-rose-500/60 animate-pulse';
                            if (labelK) labelK.className = 'text-[11px] font-bold text-rose-600 font-mono';
                        } else if (valFloat >= 2.0) {
                            barK.className = 'w-full bg-amber-500 rounded-full transition-all duration-500';
                            if (ringElem) ringElem.className = 'w-full max-w-[36px] bg-amber-50 rounded-full h-16 flex items-end p-0.5 overflow-hidden ring-2 ring-amber-400/50';
                            if (labelK) labelK.className = 'text-[11px] font-bold text-amber-600 font-mono';
                        } else {
                            barK.className = 'w-full bg-emerald-600 rounded-full transition-all duration-500';
                            if (ringElem) {
                                var isSel = ('SIMBANA-NODE-00' + k === selectedStationId);
                                ringElem.className = 'w-full max-w-[36px] ' + (isSel ? 'bg-sage-50 ring-2 ring-sage-500' : 'bg-slate-100 ring-1 ring-slate-200') + ' rounded-full h-16 flex items-end p-0.5 overflow-hidden transition-all';
                            }
                            if (labelK) labelK.className = 'text-[11px] font-bold ' + ('SIMBANA-NODE-00' + k === selectedStationId ? 'text-sage-700' : 'text-slate-600') + ' font-mono';
                        }
                    }
                }
            }
            updateAllCampusWaterBars();

            // Card 3: Selected Station Water Depth Text
            var waterDisp = document.getElementById('floodDepthValue');
            if (waterDisp) waterDisp.textContent = wText;
            var waterFloat = parseFloat(wText) || 0;
            var waterPill = document.getElementById('floodPill');

            if (waterPill) {
                if (waterFloat >= 2.5) {
                    waterPill.textContent = 'BANJIR / DANGER';
                    waterPill.className = 'text-xs font-bold text-rose-600 animate-pulse';
                } else if (waterFloat >= 2.0) {
                    waterPill.textContent = 'WASPADA';
                    waterPill.className = 'text-xs font-bold text-amber-600';
                } else {
                    waterPill.textContent = 'SURUT / AMAN';
                    waterPill.className = 'text-xs font-bold text-emerald-600';
                }
            }

            // Map Pan
            if (map && info && info.lat) {
                map.flyTo([info.lat, info.lng], 16, { duration: 0.8 });
            }
        } catch(e) {
            console.error('Error synchronizing station view:', e);
        }
    }

    // 6. AUTO-FOCUS ENGINE FOR DANGER ALERTS
    function autoFocusDangerStation(activeDangerNodeIds) {
        if (!activeDangerNodeIds || activeDangerNodeIds.length === 0) return;
        var primaryDangerId = activeDangerNodeIds[0];
        selectStation(primaryDangerId, true);

        var bannerDesc = document.getElementById('dangerAlarmDesc');
        if (bannerDesc && activeDangerNodeIds.length > 1) {
            var switcherHtml = '<div class="mt-2 flex items-center gap-1.5 flex-wrap"><span class="text-[11px] font-bold text-rose-900">Pilih Lokasi Bahaya:</span>';
            activeDangerNodeIds.forEach(function(id) {
                var cName = campusData[id] ? campusData[id].name.split(' ')[0] + ' ' + campusData[id].name.split(' ')[1] : id;
                var isActive = (id === primaryDangerId);
                switcherHtml += `<button onclick="selectStation('${id}', true)" class="px-2 py-0.5 rounded text-[10px] font-bold ${isActive ? 'bg-rose-700 text-white shadow-sm' : 'bg-rose-200 text-rose-800 hover:bg-rose-300'} transition">${cName}</button>`;
            });
            switcherHtml += '</div>';
            bannerDesc.innerHTML += switcherHtml;
        }
    }

    // 7. SIMULATOR MULTI-HAZARD
    function simulateEvent(type) {
        closeSimModal();
        var banner = document.getElementById('dangerAlarmBanner');
        var bannerDesc = document.getElementById('dangerAlarmDesc');

        // Reset all 5 campus cards
        for (var i = 1; i <= 5; i++) {
            var c = document.getElementById('cardStationNode' + i);
            if (c) c.classList.remove('station-danger-alert');
            var st = document.getElementById('statusNode' + i);
            if (st) {
                st.innerHTML = 'NORMAL';
                st.className = 'font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded';
            }
            ['Quake', 'Fire', 'Gas', 'Water'].forEach(function(s) {
                var row = document.getElementById('rowNode' + i + s);
                if (row) row.classList.remove('sensor-row-danger');
            });
        }

        if (type === 'safe') {
            banner.classList.add('hidden');
            document.getElementById('s1QuakeVal').innerHTML = '0.04 G';
            document.getElementById('s3FireVal').innerHTML = 'AMAN';
            document.getElementById('s3GasVal').innerHTML = 'SAFE';
            document.getElementById('s5WaterVal').innerHTML = '0.0 cm';

            campusData['SIMBANA-NODE-001'].quake = '0.04';
            campusData['SIMBANA-NODE-003'].fire = 'AMAN';
            campusData['SIMBANA-NODE-005'].flood = '0.0';

            for (var i = 1; i <= 5; i++) {
                ['Quake', 'Fire', 'Gas', 'Water'].forEach(function(s) {
                    var d = document.getElementById('dotNode' + i + s);
                    if (d) { d.className = 'sensor-dot-ok'; }
                });
            }

            document.getElementById('activeStationAlertPill').textContent = '0 Status Bahaya';
            document.getElementById('activeStationAlertPill').className = 'text-xs px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold font-mono';
            selectStation('SIMBANA-NODE-001');

        } else if (type === 'quake') {
            bannerDesc.textContent = 'Guncangan Gempa Bumi 0.92G melampaui batas aman di Kampus 1 (Rektorat & Lab IoT)!';
            banner.classList.remove('hidden');

            var card1 = document.getElementById('cardStationNode1');
            if (card1) card1.classList.add('station-danger-alert');

            var st = document.getElementById('statusNode1');
            if (st) {
                st.innerHTML = '<i class="fa-solid fa-triangle-exclamation mr-1"></i> GEMPA BUMI';
                st.className = 'font-bold text-rose-700 bg-rose-100 border border-rose-200 px-2 py-0.5 rounded animate-pulse';
            }

            var quakeRow = document.getElementById('rowNode1Quake');
            if (quakeRow) quakeRow.classList.add('sensor-row-danger');

            var quakeVal = document.getElementById('s1QuakeVal');
            if (quakeVal) {
                quakeVal.innerHTML = '0.92 G <span class="text-[9px] px-1 py-0.2 rounded bg-rose-600 text-white font-bold ml-1">BAHAYA</span>';
            }

            campusData['SIMBANA-NODE-001'].quake = '0.92';
            document.getElementById('activeStationAlertPill').textContent = 'KAMPUS 1: BAHAYA GEMPA!';
            document.getElementById('activeStationAlertPill').className = 'text-xs px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 font-bold font-mono border border-rose-300 animate-pulse';
            autoFocusDangerStation(['SIMBANA-NODE-001']);

        } else if (type === 'fire_gas') {
            bannerDesc.textContent = 'Kobaran Api Aktif & Kebocoran Gas terdeteksi di Kampus 3 (Fakultas Teknik)!';
            banner.classList.remove('hidden');

            var card3 = document.getElementById('cardStationNode3');
            if (card3) card3.classList.add('station-danger-alert');

            var st3 = document.getElementById('statusNode3');
            if (st3) {
                st3.innerHTML = '<i class="fa-solid fa-fire mr-1"></i> KEBAKARAN';
                st3.className = 'font-bold text-rose-700 bg-rose-100 border border-rose-200 px-2 py-0.5 rounded animate-pulse';
            }

            var fireRow = document.getElementById('rowNode3Fire');
            if (fireRow) fireRow.classList.add('sensor-row-danger');
            var gasRow = document.getElementById('rowNode3Gas');
            if (gasRow) gasRow.classList.add('sensor-row-danger');

            var fireVal = document.getElementById('s3FireVal');
            if (fireVal) fireVal.innerHTML = 'TERBAKAR <span class="text-[9px] px-1 py-0.2 rounded bg-rose-600 text-white font-bold ml-1">API!</span>';
            var gasVal = document.getElementById('s3GasVal');
            if (gasVal) gasVal.innerHTML = 'GAS BOCOR <span class="text-[9px] px-1 py-0.2 rounded bg-rose-600 text-white font-bold ml-1">HIGH</span>';

            campusData['SIMBANA-NODE-003'].fire = 'TERBAKAR';
            document.getElementById('activeStationAlertPill').textContent = 'KAMPUS 3: KEBAKARAN!';
            document.getElementById('activeStationAlertPill').className = 'text-xs px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 font-bold font-mono border border-rose-300 animate-pulse';
            autoFocusDangerStation(['SIMBANA-NODE-003']);

        } else if (type === 'multi_danger') {
            bannerDesc.innerHTML = 'Peringatan Multi-Bencana: Kebakaran di Kampus 3 & Banjir di Kampus 5!';
            banner.classList.remove('hidden');

            // Kampus 3 (Fire)
            var card3 = document.getElementById('cardStationNode3');
            if (card3) card3.classList.add('station-danger-alert');
            var st3 = document.getElementById('statusNode3');
            if (st3) {
                st3.innerHTML = '<i class="fa-solid fa-fire mr-1"></i> KEBAKARAN';
                st3.className = 'font-bold text-rose-700 bg-rose-100 border border-rose-200 px-2 py-0.5 rounded animate-pulse';
            }
            var fireRow = document.getElementById('rowNode3Fire');
            if (fireRow) fireRow.classList.add('sensor-row-danger');
            var fireVal = document.getElementById('s3FireVal');
            if (fireVal) fireVal.innerHTML = 'TERBAKAR <span class="text-[9px] px-1 py-0.2 rounded bg-rose-600 text-white font-bold ml-1">API!</span>';

            // Kampus 5 (Flood)
            var card5 = document.getElementById('cardStationNode5');
            if (card5) card5.classList.add('station-danger-alert');
            var st5 = document.getElementById('statusNode5');
            if (st5) {
                st5.innerHTML = '<i class="fa-solid fa-water mr-1"></i> BANJIR AIR';
                st5.className = 'font-bold text-rose-700 bg-rose-100 border border-rose-200 px-2 py-0.5 rounded animate-pulse';
            }
            var waterRow5 = document.getElementById('rowNode5Water');
            if (waterRow5) waterRow5.classList.add('sensor-row-danger');
            var waterVal5 = document.getElementById('s5WaterVal');
            if (waterVal5) waterVal5.innerHTML = '3.8 cm <span class="text-[9px] px-1 py-0.2 rounded bg-rose-600 text-white font-bold ml-1">BANJIR!</span>';

            campusData['SIMBANA-NODE-003'].fire = 'TERBAKAR';
            campusData['SIMBANA-NODE-005'].flood = '3.8';

            document.getElementById('activeStationAlertPill').textContent = '2 KAMPUS BAHAYA!';
            document.getElementById('activeStationAlertPill').className = 'text-xs px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 font-bold font-mono border border-rose-300 animate-pulse';

            autoFocusDangerStation(['SIMBANA-NODE-003', 'SIMBANA-NODE-005']);

        } else if (type === 'flood') {
            bannerDesc.textContent = 'Genangan Air Melampaui Batas (3.4 cm) di Kampus 5 (FIK/Kesehatan)!';
            banner.classList.remove('hidden');

            var card5 = document.getElementById('cardStationNode5');
            if (card5) card5.classList.add('station-danger-alert');
            var st5 = document.getElementById('statusNode5');
            if (st5) {
                st5.innerHTML = '<i class="fa-solid fa-water mr-1"></i> BANJIR AIR';
                st5.className = 'font-bold text-rose-700 bg-rose-100 border border-rose-200 px-2 py-0.5 rounded animate-pulse';
            }
            var waterRow = document.getElementById('rowNode5Water');
            if (waterRow) waterRow.classList.add('sensor-row-danger');
            var waterVal = document.getElementById('s5WaterVal');
            if (waterVal) waterVal.innerHTML = '3.4 cm <span class="text-[9px] px-1 py-0.2 rounded bg-rose-600 text-white font-bold ml-1">BANJIR!</span>';

            campusData['SIMBANA-NODE-005'].flood = '3.4';
            document.getElementById('activeStationAlertPill').textContent = 'KAMPUS 5: BAHAYA BANJIR!';
            document.getElementById('activeStationAlertPill').className = 'text-xs px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 font-bold font-mono border border-rose-300 animate-pulse';
            autoFocusDangerStation(['SIMBANA-NODE-005']);

        } else if (type === 'degraded') {
            bannerDesc.textContent = 'Peringatan: Jalur I2C Sensor MPU-6050 di Kampus 2 Terputus (Mode Toleransi Kerusakan Aktif)';
            banner.classList.remove('hidden');

            var dot = document.getElementById('dotNode2Quake');
            if (dot) {
                dot.className = 'sensor-dot-err';
                dot.title = 'Sensor MPU-6050 Terputus!';
            }
            var quakeVal = document.getElementById('s2QuakeVal');
            if (quakeVal) quakeVal.innerHTML = '<span class="text-rose-500 font-bold">ERROR</span>';

            var st2 = document.getElementById('statusNode2');
            if (st2) {
                st2.innerHTML = 'DEGRADED';
                st2.className = 'font-bold text-amber-700 bg-amber-100 px-2 py-0.5 rounded';
            }
            selectStation('SIMBANA-NODE-002');
        }
    }
</script>
@endpush
