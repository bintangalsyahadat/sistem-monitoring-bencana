@extends('layouts.app')

@section('title', 'Detail Node SIMBANA - ' . $device->device_name)
@section('page-title', 'Detail Monitoring: ' . $device->device_name)
@section('page-subtitle', 'Pantauan Real-time 4 Sensor Terpadu & Riwayat Insiden')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #nodeMap {
        height: 220px;
        width: 100%;
        border-radius: 1rem;
        z-index: 10;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">

    <!-- TOP HEADER & ACTION BUTTONS -->
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('devices.index') }}" class="w-9 h-9 rounded-2xl bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 soft-card-shadow flex items-center justify-center transition" title="Kembali">
                <i class="fa-solid fa-arrow-left text-xs"></i>
            </a>
            <div>
                <div class="flex items-center space-x-2">
                    <h2 class="text-xl font-bold text-slate-800">{{ $device->device_name }}</h2>
                    <span id="onlineBadge" class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold {{ ($device->last_seen && $device->last_seen->diffInSeconds(now()) <= 30) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500' }}">
                        <span class="inline-block w-1.5 h-1.5 rounded-full {{ ($device->last_seen && $device->last_seen->diffInSeconds(now()) <= 30) ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400' }} mr-1"></span>
                        <span id="onlineText">{{ ($device->last_seen && $device->last_seen->diffInSeconds(now()) <= 30) ? 'ONLINE' : 'OFFLINE' }}</span>
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">
                    <i class="fa-solid fa-location-dot text-rose-500 mr-1"></i>
                    <strong>{{ $device->location_name }}</strong>
                    @if($device->location_detail) &bull; {{ $device->location_detail }} @endif
                </p>
            </div>
        </div>

        <div class="flex items-center space-x-2.5">
            @if($device->owner_id === Auth::id())
                <button type="button" onclick="openShareModal()" class="px-3.5 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-user-plus text-sage-600"></i> Bagikan Akses
                </button>
                <a href="{{ route('devices.edit', $device) }}" class="px-3.5 py-2 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold soft-card-shadow flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-pen-to-square text-amber-300"></i> Edit Node
                </a>
            @endif
        </div>
    </div>

    <!-- FLASH MESSAGES -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
            <div class="flex items-center gap-2 font-medium">
                <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    @php
        $live = $device->telemetryLive;
        $isGlobalDanger = ($live && $live->global_status === 'DANGER');
    @endphp

    <!-- CRITICAL DANGER ALERT BANNER -->
    <div id="dangerBanner" class="{{ $isGlobalDanger ? 'block' : 'hidden' }} p-4 rounded-3xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-2xl bg-rose-600 text-white flex items-center justify-center text-lg animate-bounce">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <h4 class="font-bold text-sm text-rose-900">PERINGATAN DINI BENCANA TERDETEKSI!</h4>
                <p class="text-xs text-rose-700">Salah satu sensor mendeteksi parameter di atas ambang batas aman. Sirine darurat aktif.</p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-xl bg-rose-600 text-white font-bold text-xs">BAHAYA AKTIF</span>
    </div>

    <!-- MAIN BODY GRID (4 COLS LEFT / 8 COLS RIGHT) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- LEFT COLUMN (4 COLS): IDENTITAS PERANGKAT, PETA GIS, STATISTIK -->
        <div class="lg:col-span-4 space-y-6">

            <!-- Card Identitas Hardware -->
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-microchip text-sage-600"></i> Identitas Hardware
                    </h3>
                    <span class="text-[11px] font-mono text-sage-700 font-bold bg-sage-50 px-2 py-0.5 rounded-md">ESP8266</span>
                </div>

                <div class="space-y-2.5 text-xs">
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Device UUID:</span>
                        <code class="font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded">{{ $device->uuid }}</code>
                    </div>
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Pemilik (Owner):</span>
                        <span class="font-bold text-slate-800">{{ $device->owner->name ?? 'Admin' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Dibagikan ke:</span>
                        <span class="font-bold text-sage-700">{{ $device->sharedUsers->count() }} Pengguna</span>
                    </div>
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Terakhir Kirim Data:</span>
                        <span id="lastSeenText" class="font-bold text-slate-800">
                            {{ $device->last_seen ? $device->last_seen->diffForHumans() : 'Belum pernah' }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center py-1.5">
                        <span class="text-slate-400">Sinyal Wi-Fi (RSSI):</span>
                        <span id="wifiRssiText" class="font-mono font-bold text-slate-800">
                            {{ $device->telemetryLive->wifi_rssi ?? '-' }} dBm
                        </span>
                    </div>
                </div>

                <!-- GIS Map Leaflet -->
                <div class="pt-2 border-t border-slate-100 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-slate-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-map-location-dot text-sage-600"></i> Peta Spasial Node
                        </span>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $device->latitude ?? -7.8105 }}, {{ $device->longitude ?? 112.0165 }}</span>
                    </div>
                    <div id="nodeMap" class="overflow-hidden border border-slate-100"></div>
                </div>
            </div>

            <!-- Card Statistik Insiden Node Ini -->
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-chart-pie text-sage-600"></i> Akumulasi Kejadian Bencana
                    </h3>
                </div>

                <div class="grid grid-cols-2 gap-3 text-center">
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <i class="fa-solid fa-house-crack text-sky-600 mb-1"></i>
                        <div class="text-lg font-black text-slate-800 font-mono">{{ $statistics['gempa_incidents'] ?? 0 }}</div>
                        <span class="text-[10px] text-slate-400 font-semibold">Gempa Bumi</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <i class="fa-solid fa-fire text-rose-500 mb-1"></i>
                        <div class="text-lg font-black text-slate-800 font-mono">{{ $statistics['api_incidents'] ?? 0 }}</div>
                        <span class="text-[10px] text-slate-400 font-semibold">Kebakaran</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <i class="fa-solid fa-smog text-amber-500 mb-1"></i>
                        <div class="text-lg font-black text-slate-800 font-mono">{{ $statistics['gas_incidents'] ?? 0 }}</div>
                        <span class="text-[10px] text-slate-400 font-semibold">Gas / Asap</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <i class="fa-solid fa-water text-cyan-600 mb-1"></i>
                        <div class="text-lg font-black text-slate-800 font-mono">{{ $statistics['banjir_incidents'] ?? 0 }}</div>
                        <span class="text-[10px] text-slate-400 font-semibold">Genangan Banjir</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN (8 COLS): 4 LIVE SENSOR CARDS & INCIDENT LOG TABLE -->
        <div class="lg:col-span-8 space-y-6">

            <!-- Real-time Polling Status Bar -->
            <div class="bg-white rounded-2xl p-4 soft-card-shadow border border-slate-100 flex items-center justify-between text-xs">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    <span class="font-bold text-slate-700">Polling Telemetri Real-time:</span>
                    <span class="text-sage-700 font-semibold">1 Detik Sekali</span>
                </div>
                <div class="text-slate-400">
                    Pembaruan: <span id="telemetryUpdatedAt" class="font-mono font-bold text-slate-700">-</span>
                </div>
            </div>

            <!-- 4 SENSOR METRICS GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- 1. SENSOR GEMPA BUMI (MPU-6050) -->
                <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100 flex flex-col justify-between space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-house-crack"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-800">1. Gempa Bumi</h4>
                                <span class="text-[10px] text-slate-400 block">MPU-6050 (I2C)</span>
                            </div>
                        </div>
                        <span id="badgeGempa" class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold {{ ($live && $live->gempa_status === 'DANGER') ? 'bg-rose-100 text-rose-700 animate-pulse' : 'bg-emerald-50 text-emerald-700' }}">
                            {{ $live ? $live->gempa_status : 'SAFE' }}
                        </span>
                    </div>

                    <div class="space-y-1">
                        <div class="flex items-baseline space-x-2">
                            <span class="text-2xl font-black text-slate-800 font-mono" id="valGempa">{{ $live ? number_format($live->gempa_g_force, 2) : '0.02' }}</span>
                            <span class="text-xs font-bold text-slate-400">G</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div id="progGempa" class="bg-sky-500 h-2 rounded-full transition-all duration-300" style="width: {{ min(($live->gempa_g_force ?? 0) * 100, 100) }}%"></div>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span id="hwGempa" class="inline-flex items-center gap-1 font-semibold {{ ($live && $live->sensor_mpu_ok) ? 'text-emerald-600' : 'text-amber-600' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ ($live && $live->sensor_mpu_ok) ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            <span id="hwGempaText">{{ ($live && $live->sensor_mpu_ok) ? 'Hardware: Terhubung' : 'Hardware: Terputus (I2C)' }}</span>
                        </span>
                        <span class="text-slate-400 text-[10px]">Batas: &ge;0.70G</span>
                    </div>
                </div>

                <!-- 2. SENSOR API / KEBAKARAN (FLAME) -->
                <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100 flex flex-col justify-between space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-fire"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-800">2. Api & Kebakaran</h4>
                                <span class="text-[10px] text-slate-400 block">Flame Sensor (DO D5)</span>
                            </div>
                        </div>
                        <span id="badgeApi" class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold {{ ($live && $live->api_detected) ? 'bg-rose-100 text-rose-700 animate-pulse' : 'bg-emerald-50 text-emerald-700' }}">
                            {{ ($live && $live->api_detected) ? 'BAHAYA' : 'AMAN' }}
                        </span>
                    </div>

                    <div class="space-y-1">
                        <div class="flex items-baseline space-x-2">
                            <span class="text-xl font-black text-slate-800" id="valApi">{{ ($live && $live->api_detected) ? 'TERBAKAR' : 'TIDAK ADA' }}</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div id="progApi" class="bg-rose-500 h-2 rounded-full transition-all duration-300" style="width: {{ ($live && $live->api_detected) ? '100%' : '0%' }}"></div>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span id="hwApi" class="inline-flex items-center gap-1 font-semibold {{ ($live && $live->sensor_flame_ok) ? 'text-emerald-600' : 'text-amber-600' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ ($live && $live->sensor_flame_ok) ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            <span id="hwApiText">{{ ($live && $live->sensor_flame_ok) ? 'Hardware: Terhubung' : 'Hardware: Terputus' }}</span>
                        </span>
                        <span class="text-slate-400 text-[10px]">Spektrum: 760-1100nm</span>
                    </div>
                </div>

                <!-- 3. SENSOR GAS & ASAP (MQ-2) -->
                <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100 flex flex-col justify-between space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-smog"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-800">3. Gas Bocor & Asap</h4>
                                <span class="text-[10px] text-slate-400 block">MQ-2 Sensor (DO D7)</span>
                            </div>
                        </div>
                        <span id="badgeGas" class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold {{ ($live && $live->gas_status === 'DANGER') ? 'bg-rose-100 text-rose-700 animate-pulse' : 'bg-emerald-50 text-emerald-700' }}">
                            {{ $live ? $live->gas_status : 'SAFE' }}
                        </span>
                    </div>

                    <div class="space-y-1">
                        <div class="flex items-baseline space-x-2">
                            <span class="text-2xl font-black text-slate-800 font-mono" id="valGas">{{ $live ? $live->gas_ppm : '45' }}</span>
                            <span class="text-xs font-bold text-slate-400">PPM</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div id="progGas" class="bg-amber-500 h-2 rounded-full transition-all duration-300" style="width: {{ min(($live->gas_ppm ?? 45) / 10, 100) }}%"></div>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span id="hwGas" class="inline-flex items-center gap-1 font-semibold {{ ($live && $live->sensor_mq2_ok) ? 'text-emerald-600' : 'text-amber-600' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ ($live && $live->sensor_mq2_ok) ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            <span id="hwGasText">{{ ($live && $live->sensor_mq2_ok) ? 'Hardware: Terhubung' : 'Hardware: Terputus' }}</span>
                        </span>
                        <span class="text-slate-400 text-[10px]">Batas: &ge;400 PPM</span>
                    </div>
                </div>

                <!-- 4. SENSOR BANJIR / GENANGAN AIR (WATER LEVEL) -->
                <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100 flex flex-col justify-between space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-water"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-800">4. Genangan Air</h4>
                                <span class="text-[10px] text-slate-400 block">Water Sensor (Pin A0)</span>
                            </div>
                        </div>
                        <span id="badgeBanjir" class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold {{ ($live && $live->flood_detected) ? 'bg-rose-100 text-rose-700 animate-pulse' : 'bg-emerald-50 text-emerald-700' }}">
                            {{ ($live && $live->flood_detected) ? 'BAHAYA' : 'AMAN' }}
                        </span>
                    </div>

                    <div class="space-y-1">
                        <div class="flex items-baseline space-x-2">
                            <span class="text-xl font-black text-slate-800" id="valBanjir">{{ ($live && $live->flood_detected) ? 'TERENDAM' : 'SURUT / KERING' }}</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div id="progBanjir" class="bg-cyan-500 h-2 rounded-full transition-all duration-300" style="width: {{ ($live && $live->flood_detected) ? '100%' : '0%' }}"></div>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span id="hwBanjir" class="inline-flex items-center gap-1 font-semibold {{ ($live && $live->sensor_flood_ok) ? 'text-emerald-600' : 'text-amber-600' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ ($live && $live->sensor_flood_ok) ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            <span id="hwBanjirText">{{ ($live && $live->sensor_flood_ok) ? 'Hardware: Terhubung' : 'Hardware: Terputus' }}</span>
                        </span>
                        <span class="text-slate-400 text-[10px]">Batas: &ge;2.5 cm</span>
                    </div>
                </div>

            </div>

            <!-- INCIDENT LOG AUDIT TRAIL TABLE (NODE SPECIFIC) -->
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Riwayat Insiden Bencana Stasiun Ini</h3>
                        <p class="text-xs text-slate-400">Catatan telemetri darurat yang pernah dipicu oleh node ini.</p>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-mono">
                        {{ $recentIncidents->count() }} Insiden Tercatat
                    </span>
                </div>

                @if($recentIncidents->isEmpty())
                    <div class="text-center py-10 space-y-2">
                        <i class="fa-solid fa-circle-check text-3xl text-emerald-500"></i>
                        <h5 class="text-xs font-bold text-slate-700">Tidak Ada Catatan Bencana</h5>
                        <p class="text-[11px] text-slate-400">Node ini belum pernah mendeteksi parameter di atas ambang batas bahaya.</p>
                    </div>
                @else
                    <div class="overflow-x-auto rounded-2xl border border-slate-100">
                        <table class="w-full text-left text-xs text-slate-600">
                            <thead class="bg-slate-50 text-slate-700 font-bold uppercase text-[10px] tracking-wider border-b border-slate-100">
                                <tr>
                                    <th class="py-3 px-4">Waktu Kejadian</th>
                                    <th class="py-3 px-4">Jenis Bencana</th>
                                    <th class="py-3 px-4 text-center">Nilai Pemicu</th>
                                    <th class="py-3 px-4 text-center">Level Status</th>
                                    <th class="py-3 px-4">Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                @foreach($recentIncidents as $inc)
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="py-3 px-4">
                                            <span class="font-bold text-slate-800 block">{{ $inc->recorded_at->format('d M Y H:i:s') }}</span>
                                            <span class="text-[10px] text-slate-400">{{ $inc->recorded_at->diffForHumans() }}</span>
                                        </td>
                                        <td class="py-3 px-4">
                                            @if($inc->disaster_type === 'GEMPA')
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-50 text-sky-700"><i class="fa-solid fa-house-crack mr-1"></i>GEMPA</span>
                                            @elseif($inc->disaster_type === 'API')
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700"><i class="fa-solid fa-fire mr-1"></i>KEBAKARAN</span>
                                            @elseif($inc->disaster_type === 'GAS')
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700"><i class="fa-solid fa-smog mr-1"></i>GAS</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-50 text-cyan-700"><i class="fa-solid fa-water mr-1"></i>BANJIR</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-center font-mono font-bold">{{ $inc->trigger_value }}</td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $inc->severity_level === 'DANGER' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                                                {{ $inc->severity_level }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-slate-500 text-[11px]">{{ $inc->description }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>

<!-- MODAL BAGIKAN AKSES (SHARING FR-10) -->
@if($device->owner_id === Auth::id())
<div id="shareModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
    <div class="bg-white max-w-lg w-full rounded-3xl p-6 soft-card-shadow border border-slate-100 relative">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-user-plus text-sage-600"></i> Kelola Hak Akses Stasiun
            </h3>
            <button onclick="closeShareModal()" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>
        <p class="text-xs text-slate-500 mb-4">Berikan hak pantau stasiun kepada teknisi atau staf fakultas lain.</p>

        <form action="{{ route('devices.share', $device) }}" method="POST" class="flex gap-2 mb-4 text-xs">
            @csrf
            <input type="email" name="email" placeholder="email.rekan@kampus.ac.id" required class="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
            <select name="role" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-700 font-semibold focus:border-sage-500 focus:outline-none">
                <option value="viewer">Viewer</option>
                <option value="operator">Operator</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-sage-600 hover:bg-sage-700 text-white font-semibold">Bagi</button>
        </form>

        <div class="border-t border-slate-100 pt-3">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Anggota dengan Akses</span>
            <div class="mt-2 space-y-2 max-h-40 overflow-y-auto text-xs">
                @forelse($device->sharedUsers as $user)
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <div>
                            <span class="font-bold text-slate-800">{{ $user->email }}</span>
                            <span class="ml-2 px-1.5 py-0.5 rounded text-[10px] bg-slate-200 text-slate-700 uppercase font-mono">{{ $user->pivot->role ?? 'Viewer' }}</span>
                        </div>
                        <form action="{{ route('devices.share.revoke', [$device, $user]) }}" method="POST" class="inline" onsubmit="return confirm('Cabut hak akses?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-semibold text-xs">Cabut</button>
                        </form>
                    </div>
                @empty
                    <p class="text-slate-400 text-xs py-2">Belum ada pengguna tambahan yang diberikan akses.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    function openShareModal() {
        const m = document.getElementById('shareModal');
        if (m) m.classList.remove('hidden');
    }
    function closeShareModal() {
        const m = document.getElementById('shareModal');
        if (m) m.classList.add('hidden');
    }

    // 1. Inisialisasi Peta Leaflet (Esri World StreetMap - 100% Free No API Key)
    const lat = {{ $device->latitude ?? -7.8105 }};
    const lng = {{ $device->longitude ?? 112.0165 }};

    try {
        const map = L.map('nodeMap', { zoomControl: false }).setView([lat, lng], 15);
        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
            attribution: '&copy; Esri'
        }).addTo(map);

        L.marker([lat, lng]).addTo(map)
            .bindPopup('<b>{{ $device->device_name }}</b><br>{{ $device->location_name }}')
            .openPopup();
    } catch(e) {
        console.warn('Map error:', e);
    }

    // 2. Real-time AJAX Polling 1 Detik Sekali
    const deviceUuid = "{{ $device->uuid }}";
    const pollingUrl = `/api/v1/devices/${deviceUuid}/telemetry`;

    function updateLiveTelemetry() {
        fetch(pollingUrl)
            .then(res => res.json())
            .then(data => {
                if (!data.success) return;

                // Update Status Online/Offline
                const onlineBadge = document.getElementById('onlineBadge');
                const onlineText = document.getElementById('onlineText');
                if (onlineBadge && onlineText) {
                    if (data.is_online) {
                        onlineBadge.className = 'px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-emerald-50 text-emerald-700 border border-emerald-200';
                        onlineText.textContent = 'ONLINE';
                    } else {
                        onlineBadge.className = 'px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-slate-100 text-slate-500';
                        onlineText.textContent = 'OFFLINE';
                    }
                }

                const lastSeenEl = document.getElementById('lastSeenText');
                if (lastSeenEl && data.last_seen) lastSeenEl.textContent = data.last_seen;

                if (!data.telemetry) return;
                const t = data.telemetry;

                const updatedAtEl = document.getElementById('telemetryUpdatedAt');
                if (updatedAtEl) updatedAtEl.textContent = t.updated_at || 'Baru saja';

                const rssiEl = document.getElementById('wifiRssiText');
                if (rssiEl) rssiEl.textContent = (t.wifi_rssi ? t.wifi_rssi + ' dBm' : '-');

                // Update Danger Banner
                const dangerBanner = document.getElementById('dangerBanner');
                if (dangerBanner) {
                    if (t.global_status === 'DANGER') {
                        dangerBanner.classList.remove('hidden');
                        dangerBanner.classList.add('block');
                    } else {
                        dangerBanner.classList.remove('block');
                        dangerBanner.classList.add('hidden');
                    }
                }

                // 1. Sensor Gempa
                const valGempa = document.getElementById('valGempa');
                if (valGempa) valGempa.textContent = t.gempa_g_force.toFixed(2);
                const bGempa = document.getElementById('badgeGempa');
                if (bGempa) {
                    bGempa.textContent = t.gempa_status;
                    bGempa.className = `px-2 py-0.5 rounded-full text-[10px] font-mono font-bold ${t.gempa_status === 'DANGER' ? 'bg-rose-100 text-rose-700 animate-pulse' : 'bg-emerald-50 text-emerald-700'}`;
                }
                const progGempa = document.getElementById('progGempa');
                if (progGempa) progGempa.style.width = Math.min(t.gempa_g_force * 100, 100) + '%';
                
                const hwGempa = document.getElementById('hwGempa');
                const hwGempaText = document.getElementById('hwGempaText');
                if (hwGempa && hwGempaText) {
                    hwGempa.className = `inline-flex items-center gap-1 font-semibold ${t.sensor_mpu_ok ? 'text-emerald-600' : 'text-amber-600'}`;
                    hwGempaText.textContent = t.sensor_mpu_ok ? 'Hardware: Terhubung' : 'Hardware: Terputus (I2C)';
                }

                // 2. Sensor Api
                const valApi = document.getElementById('valApi');
                const bApi = document.getElementById('badgeApi');
                const progApi = document.getElementById('progApi');
                if (valApi && bApi && progApi) {
                    if (t.api_detected) {
                        valApi.textContent = 'TERBAKAR';
                        bApi.textContent = 'BAHAYA';
                        bApi.className = 'px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-rose-100 text-rose-700 animate-pulse';
                        progApi.style.width = '100%';
                    } else {
                        valApi.textContent = 'TIDAK ADA';
                        bApi.textContent = 'AMAN';
                        bApi.className = 'px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-emerald-50 text-emerald-700';
                        progApi.style.width = '0%';
                    }
                }

                // 3. Sensor Gas
                const valGas = document.getElementById('valGas');
                if (valGas) valGas.textContent = t.gas_ppm;
                const bGas = document.getElementById('badgeGas');
                if (bGas) {
                    bGas.textContent = t.gas_status;
                    bGas.className = `px-2 py-0.5 rounded-full text-[10px] font-mono font-bold ${t.gas_status === 'DANGER' ? 'bg-rose-100 text-rose-700 animate-pulse' : 'bg-emerald-50 text-emerald-700'}`;
                }
                const progGas = document.getElementById('progGas');
                if (progGas) progGas.style.width = Math.min(t.gas_ppm / 10, 100) + '%';

                // 4. Sensor Banjir
                const valBanjir = document.getElementById('valBanjir');
                const bBanjir = document.getElementById('badgeBanjir');
                const progBanjir = document.getElementById('progBanjir');
                if (valBanjir && bBanjir && progBanjir) {
                    if (t.flood_detected) {
                        valBanjir.textContent = 'TERENDAM';
                        bBanjir.textContent = 'BAHAYA';
                        bBanjir.className = 'px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-rose-100 text-rose-700 animate-pulse';
                        progBanjir.style.width = '100%';
                    } else {
                        valBanjir.textContent = 'SURUT / KERING';
                        bBanjir.textContent = 'AMAN';
                        bBanjir.className = 'px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-emerald-50 text-emerald-700';
                        progBanjir.style.width = '0%';
                    }
                }
            })
            .catch(err => console.warn("Error polling telemetri:", err));
    }

    setInterval(updateLiveTelemetry, 1000);
</script>
@endpush
