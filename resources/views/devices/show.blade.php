@extends('layouts.app')

@section('title', 'Detail Node SIMBANA - ' . $device->device_name)
@section('page-title', 'Detail Monitoring: ' . $device->device_name)
@section('page-subtitle', 'Pantauan Real-time 4 Sensor Terpadu & Riwayat Insiden')

@section('action-button')
<div class="btn-group" role="group">
    @if($device->owner_id === Auth::id())
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#shareModal">
            <i class="fas fa-user-plus mr-2"></i>Bagikan Akses
        </button>
        <a href="{{ route('devices.edit', $device) }}" class="btn btn-warning ml-2">
            <i class="fas fa-edit mr-2"></i>Edit Node
        </a>
    @endif
    <a href="{{ route('devices.index') }}" class="btn btn-secondary ml-2">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .sensor-card {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        border-radius: 12px;
        position: relative;
        overflow: hidden;
    }
    .sensor-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12) !important;
    }
    .sensor-icon-circle {
        width: 54px;
        height: 54px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .sensor-val {
        font-size: 1.85rem;
        font-weight: 700;
        line-height: 1.2;
    }
    .live-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        animation: blinker 1.5s linear infinite;
    }
    @keyframes blinker {
        50% { opacity: 0.2; }
    }
    #nodeMap {
        height: 260px;
        width: 100%;
        border-radius: 10px;
        z-index: 1;
    }
    .alarm-banner {
        animation: pulseDanger 1.2s infinite alternate;
    }
    @keyframes pulseDanger {
        from { background-color: #e74a3b; }
        to { background-color: #c0392b; }
    }
</style>
@endpush

@section('content')
<!-- Feedback Notifikasi Alert -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<!-- Banner Status Darurat Global (Muncul jika ada sensor DANGER) -->
<div id="dangerBanner" class="alert alert-danger shadow-lg py-3 px-4 mb-4 text-white alarm-banner" style="display: {{ ($device->telemetryLive && $device->telemetryLive->global_status === 'DANGER') ? 'block' : 'none' }}; border: none;">
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-2x mr-3 text-warning"></i>
            <div>
                <h5 class="mb-0 font-weight-bold">PERINGATAN DINI BENCANA TERDETEKSI!</h5>
                <small>Salah satu sensor mendeteksi parameter di atas ambang batas aman. Segera lakukan evakuasi/pemeriksaan lokasi.</small>
            </div>
        </div>
        <span class="badge badge-warning px-3 py-2 font-weight-bold text-dark">BAHAYA AKTIF</span>
    </div>
</div>

<div class="row">
    <!-- Kolom Kiri: Profil Perangkat & Peta GIS (Lebar: 4) -->
    <div class="col-lg-4 mb-4">
        <!-- Informasi Node -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-microchip mr-2"></i>Identitas Perangkat
                </h6>
                <span id="onlineBadge" class="badge badge-{{ ($device->last_seen && $device->last_seen->diffInSeconds(now()) <= 15) ? 'success' : 'secondary' }} px-2 py-1">
                    <span class="live-dot bg-white mr-1"></span>
                    <span id="onlineText">{{ ($device->last_seen && $device->last_seen->diffInSeconds(now()) <= 15) ? 'ONLINE' : 'OFFLINE' }}</span>
                </span>
            </div>
            <div class="card-body">
                <h5 class="font-weight-bold text-dark mb-1">{{ $device->device_name }}</h5>
                <p class="text-muted small mb-3">
                    <i class="fas fa-map-marker-alt text-danger mr-1"></i>
                    <strong>{{ $device->location_name }}</strong>
                    @if($device->location_detail)
                        - {{ $device->location_detail }}
                    @endif
                </p>

                <div class="bg-light p-3 rounded mb-3">
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Device UUID:</span>
                        <code class="font-weight-bold">{{ $device->uuid }}</code>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Pemilik (Owner):</span>
                        <span class="font-weight-bold text-dark">{{ $device->owner->name ?? 'Admin' }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Dibagikan ke:</span>
                        <span class="font-weight-bold text-primary">{{ $device->sharedUsers->count() }} Pengguna</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Terakhir Kirim Data:</span>
                        <span id="lastSeenText" class="font-weight-bold text-dark">
                            {{ $device->last_seen ? $device->last_seen->diffForHumans() : 'Belum pernah' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted">Sinyal Wi-Fi (RSSI):</span>
                        <span id="wifiRssiText" class="font-weight-bold text-dark">
                            {{ $device->telemetryLive->wifi_rssi ?? '-' }} dBm
                        </span>
                    </div>
                </div>

                <!-- GIS Map Leaflet -->
                <h6 class="font-weight-bold text-dark small mb-2">
                    <i class="fas fa-map mr-1 text-primary"></i>Lokasi Geografis (GIS)
                </h6>
                <div id="nodeMap"></div>
                <small class="text-muted d-block mt-1">Koordinat: {{ $device->latitude ?? -7.8105 }}, {{ $device->longitude ?? 112.0165 }}</small>
            </div>
        </div>

        <!-- Statistik Ringkasan Insiden Node Ini -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-pie mr-2"></i>Statistik Bencana Node Ini
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="border rounded p-2">
                            <i class="fas fa-wave-square text-primary mb-1"></i>
                            <div class="h5 mb-0 font-weight-bold">{{ $statistics['gempa_incidents'] }}</div>
                            <small class="text-muted">Gempa</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="border rounded p-2">
                            <i class="fas fa-fire text-danger mb-1"></i>
                            <div class="h5 mb-0 font-weight-bold">{{ $statistics['api_incidents'] }}</div>
                            <small class="text-muted">Api</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <i class="fas fa-smog text-warning mb-1"></i>
                            <div class="h5 mb-0 font-weight-bold">{{ $statistics['gas_incidents'] }}</div>
                            <small class="text-muted">Gas / Asap</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <i class="fas fa-water text-info mb-1"></i>
                            <div class="h5 mb-0 font-weight-bold">{{ $statistics['banjir_incidents'] }}</div>
                            <small class="text-muted">Banjir</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: 4 Live Sensor Dashboard & Riwayat Log (Lebar: 8) -->
    <div class="col-lg-8 mb-4">
        <!-- Status Bar Header Polling -->
        <div class="card shadow-sm border-0 mb-4 bg-white py-2 px-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="small">
                    <i class="fas fa-sync-alt fa-spin mr-1 text-primary"></i>
                    <span>Polling Telemetri Aktif: </span>
                    <strong class="text-primary">1 Detik Sekali</strong>
                </div>
                <div class="small text-muted">
                    Update Terakhir: <span id="telemetryUpdatedAt" class="font-weight-bold text-dark">-</span>
                </div>
            </div>
        </div>

        @php
            $live = $device->telemetryLive;
        @endphp

        <!-- 4 Kotak Sensor Live SIMBANA -->
        <div class="row">
            <!-- 1. SENSOR GEMPA BUMI (MPU-6050) -->
            <div class="col-md-6 mb-4">
                <div class="card shadow sensor-card border-left-primary h-100 py-2">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div>
                                <span class="text-xs font-weight-bold text-primary text-uppercase">1. Sensor Gempa Bumi</span>
                                <h6 class="text-muted small mb-0">MPU-6050 Accelerometer (I2C)</h6>
                            </div>
                            <div class="sensor-icon-circle bg-light text-primary">
                                <i class="fas fa-wave-square"></i>
                            </div>
                        </div>
                        <div class="mb-2">
                            <span id="hwGempa" class="badge badge-{{ ($live && $live->sensor_mpu_ok) ? 'success' : 'warning' }} py-1 px-2 font-weight-normal" style="font-size: 0.75rem;">
                                <i class="fas fa-plug mr-1"></i><span id="hwGempaText">{{ ($live && $live->sensor_mpu_ok) ? 'Hardware: Terhubung' : 'Hardware: Terputus (I2C)' }}</span>
                            </span>
                        </div>
                        <div class="d-flex align-items-baseline justify-content-between mt-2">
                            <div class="sensor-val text-dark" id="valGempa">
                                {{ $live ? $live->gempa_g_force : '0.00' }} <span style="font-size: 1rem;">g</span>
                            </div>
                            <span id="badgeGempa" class="badge badge-{{ ($live && $live->gempa_status === 'DANGER') ? 'danger' : (($live && $live->gempa_status === 'WARNING') ? 'warning' : 'success') }} px-3 py-2 font-weight-bold">
                                {{ $live ? $live->gempa_status : 'SAFE' }}
                            </span>
                        </div>
                        <div class="progress mt-3" style="height: 6px;">
                            <div id="progGempa" class="progress-bar bg-primary" role="progressbar" style="width: {{ min(($live->gempa_g_force ?? 0) * 100, 100) }}%"></div>
                        </div>
                        <small class="text-muted mt-2 d-block">Ambang Batas: Warning ≥ 0.25g | Danger ≥ 0.70g</small>
                    </div>
                </div>
            </div>

            <!-- 2. SENSOR API / KEBAKARAN (FLAME SENSOR) -->
            <div class="col-md-6 mb-4">
                <div class="card shadow sensor-card border-left-danger h-100 py-2">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div>
                                <span class="text-xs font-weight-bold text-danger text-uppercase">2. Sensor Api / Kebakaran</span>
                                <h6 class="text-muted small mb-0">Flame Sensor (Infrared DO)</h6>
                            </div>
                            <div class="sensor-icon-circle bg-light text-danger">
                                <i class="fas fa-fire"></i>
                            </div>
                        </div>
                        <div class="mb-2">
                            <span id="hwApi" class="badge badge-{{ ($live && $live->sensor_flame_ok) ? 'success' : 'warning' }} py-1 px-2 font-weight-normal" style="font-size: 0.75rem;">
                                <i class="fas fa-plug mr-1"></i><span id="hwApiText">{{ ($live && $live->sensor_flame_ok) ? 'Hardware: Terhubung' : 'Hardware: Terputus' }}</span>
                            </span>
                        </div>
                        <div class="d-flex align-items-baseline justify-content-between mt-2">
                            <div class="sensor-val text-dark" id="valApi">
                                {{ ($live && $live->api_detected) ? 'TERDETEKSI' : 'TIDAK ADA' }}
                            </div>
                            <span id="badgeApi" class="badge badge-{{ ($live && $live->api_detected) ? 'danger' : 'success' }} px-3 py-2 font-weight-bold">
                                {{ ($live && $live->api_detected) ? 'BAHAYA' : 'AMAN' }}
                            </span>
                        </div>
                        <div class="progress mt-3" style="height: 6px;">
                            <div id="progApi" class="progress-bar bg-danger" role="progressbar" style="width: {{ ($live && $live->api_detected) ? '100%' : '0%' }}"></div>
                        </div>
                        <small class="text-muted mt-2 d-block">Mendeteksi spektrum cahaya api 760nm - 1100nm</small>
                    </div>
                </div>
            </div>

            <!-- 3. SENSOR KEBOCORAN GAS & ASAP (MQ-2) -->
            <div class="col-md-6 mb-4">
                <div class="card shadow sensor-card border-left-warning h-100 py-2">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div>
                                <span class="text-xs font-weight-bold text-warning text-uppercase">3. Sensor Gas Bocor / Asap</span>
                                <h6 class="text-muted small mb-0">MQ-2 Analog Sensor (Pin A0)</h6>
                            </div>
                            <div class="sensor-icon-circle bg-light text-warning">
                                <i class="fas fa-smog"></i>
                            </div>
                        </div>
                        <div class="mb-2">
                            <span id="hwGas" class="badge badge-{{ ($live && $live->sensor_mq2_ok) ? 'success' : 'warning' }} py-1 px-2 font-weight-normal" style="font-size: 0.75rem;">
                                <i class="fas fa-plug mr-1"></i><span id="hwGasText">{{ ($live && $live->sensor_mq2_ok) ? 'Hardware: Terhubung' : 'Hardware: Terputus' }}</span>
                            </span>
                        </div>
                        <div class="d-flex align-items-baseline justify-content-between mt-2">
                            <div class="sensor-val text-dark" id="valGas">
                                {{ $live ? $live->gas_ppm : '0' }} <span style="font-size: 1rem;">PPM</span>
                            </div>
                            <span id="badgeGas" class="badge badge-{{ ($live && $live->gas_status === 'DANGER') ? 'danger' : (($live && $live->gas_status === 'WARNING') ? 'warning' : 'success') }} px-3 py-2 font-weight-bold">
                                {{ $live ? $live->gas_status : 'SAFE' }}
                            </span>
                        </div>
                        <div class="progress mt-3" style="height: 6px;">
                            <div id="progGas" class="progress-bar bg-warning" role="progressbar" style="width: {{ min(($live->gas_ppm ?? 0) / 10, 100) }}%"></div>
                        </div>
                        <small class="text-muted mt-2 d-block">Ambang Batas: Warning ≥ 300 PPM | Danger ≥ 600 PPM</small>
                    </div>
                </div>
            </div>

            <!-- 4. SENSOR BANJIR / GENANGAN AIR (RAIN/WATER) -->
            <div class="col-md-6 mb-4">
                <div class="card shadow sensor-card border-left-info h-100 py-2">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div>
                                <span class="text-xs font-weight-bold text-info text-uppercase">4. Sensor Banjir / Genangan</span>
                                <h6 class="text-muted small mb-0">Water Raindrop Sensor DO</h6>
                            </div>
                            <div class="sensor-icon-circle bg-light text-info">
                                <i class="fas fa-water"></i>
                            </div>
                        </div>
                        <div class="mb-2">
                            <span id="hwBanjir" class="badge badge-{{ ($live && $live->sensor_flood_ok) ? 'success' : 'warning' }} py-1 px-2 font-weight-normal" style="font-size: 0.75rem;">
                                <i class="fas fa-plug mr-1"></i><span id="hwBanjirText">{{ ($live && $live->sensor_flood_ok) ? 'Hardware: Terhubung' : 'Hardware: Terputus' }}</span>
                            </span>
                        </div>
                        <div class="d-flex align-items-baseline justify-content-between mt-2">
                            <div class="sensor-val text-dark" id="valBanjir">
                                {{ ($live && $live->flood_detected) ? 'TERENDAM' : 'KERING' }}
                            </div>
                            <span id="badgeBanjir" class="badge badge-{{ ($live && $live->flood_detected) ? 'danger' : 'success' }} px-3 py-2 font-weight-bold">
                                {{ ($live && $live->flood_detected) ? 'BAHAYA' : 'AMAN' }}
                            </span>
                        </div>
                        <div class="progress mt-3" style="height: 6px;">
                            <div id="progBanjir" class="progress-bar bg-info" role="progressbar" style="width: {{ ($live && $live->flood_detected) ? '100%' : '0%' }}"></div>
                        </div>
                        <small class="text-muted mt-2 d-block">Mendeteksi konduktivitas luapan air di lantai</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Log Riwayat Insiden Terakhir pada Node Ini -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-history mr-2"></i>Riwayat Catatan Insiden Bencana (Node Ini)
                </h6>
            </div>
            <div class="card-body p-0">
                @if($recentIncidents->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-clipboard-check fa-3x text-success mb-2"></i>
                        <h6 class="text-gray-600 font-weight-bold">Belum Ada Riwayat Bencana</h6>
                        <small class="text-muted">Node ini belum pernah mencatat pelanggaran ambang batas sensor.</small>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Waktu Kejadian</th>
                                    <th>Jenis Bencana</th>
                                    <th>Nilai Pemicu</th>
                                    <th>Level Bahaya</th>
                                    <th>Deskripsi Kejadian</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentIncidents as $inc)
                                    <tr>
                                        <td class="small text-nowrap">
                                            <strong>{{ $inc->recorded_at->format('d M Y H:i:s') }}</strong>
                                            <div class="text-muted">{{ $inc->recorded_at->diffForHumans() }}</div>
                                        </td>
                                        <td>
                                            @if($inc->disaster_type === 'GEMPA')
                                                <span class="badge badge-primary px-2 py-1"><i class="fas fa-wave-square mr-1"></i>GEMPA</span>
                                            @elseif($inc->disaster_type === 'API')
                                                <span class="badge badge-danger px-2 py-1"><i class="fas fa-fire mr-1"></i>API</span>
                                            @elseif($inc->disaster_type === 'GAS')
                                                <span class="badge badge-warning px-2 py-1"><i class="fas fa-smog mr-1"></i>GAS</span>
                                            @else
                                                <span class="badge badge-info px-2 py-1"><i class="fas fa-water mr-1"></i>BANJIR</span>
                                            @endif
                                        </td>
                                        <td><code>{{ $inc->trigger_value }}</code></td>
                                        <td>
                                            <span class="badge badge-{{ $inc->severity_level === 'DANGER' ? 'danger' : 'warning' }}">
                                                {{ $inc->severity_level }}
                                            </span>
                                        </td>
                                        <td class="small text-muted">{{ $inc->description }}</td>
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

<!-- Modal Bagikan Akses Perangkat (Device Sharing) -->
@if($device->owner_id === Auth::id())
<div class="modal fade" id="shareModal" tabindex="-1" role="dialog" aria-labelledby="shareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="card-header py-3 bg-primary text-white d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-share-alt mr-2"></i>Kelola Akses Pemantauan Node (Device Sharing)
                </h6>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <!-- Form Tambah User Share Baru -->
                <div class="card border-left-primary shadow-sm mb-4">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-dark mb-2">
                            <i class="fas fa-user-plus text-primary mr-1"></i>Berikan Akses Baru
                        </h6>
                        <p class="small text-muted mb-3">
                            Masukkan email dosen, staf, atau mahasiswa yang sudah memiliki akun di sistem SIMBANA untuk memberikan hak akses pemantauan pada node <strong>{{ $device->device_name }}</strong>.
                        </p>
                        <form action="{{ route('devices.share', $device) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-7 mb-2">
                                    <input type="email"
                                           class="form-control"
                                           name="email"
                                           placeholder="Masukkan email pengguna (contoh: user@eqmonitor.com)"
                                           required>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <select name="permission" class="form-control">
                                        <option value="viewer">Viewer (Hanya Pantau)</option>
                                        <option value="operator">Operator</option>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-paper-plane mr-1"></i>Bagi
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabel Pengguna yang Sudah Diberi Akses -->
                <h6 class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-users text-primary mr-1"></i>Daftar Pengguna yang Memiliki Akses ({{ $device->sharedUsers->count() }})
                </h6>
                @if($device->sharedUsers->isEmpty())
                    <div class="text-center py-4 text-muted bg-light rounded">
                        <i class="fas fa-user-slash fa-2x mb-2 text-gray-400"></i>
                        <p class="mb-0 small">Belum ada pengguna lain yang dibagikan akses ke node ini.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nama Pengguna</th>
                                    <th>Email</th>
                                    <th>Izin (Role)</th>
                                    <th>Waktu Diberikan</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($device->sharedUsers as $sharedUser)
                                    <tr>
                                        <td class="font-weight-bold text-dark">{{ $sharedUser->name }}</td>
                                        <td>{{ $sharedUser->email }}</td>
                                        <td>
                                            <span class="badge badge-info text-uppercase">
                                                {{ $sharedUser->pivot->permission ?? 'viewer' }}
                                            </span>
                                        </td>
                                        <td class="small text-muted">
                                            {{ \Carbon\Carbon::parse($sharedUser->pivot->created_at)->diffForHumans() }}
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('devices.share.revoke', [$device, $sharedUser]) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mencabut hak akses pemantauan untuk {{ $sharedUser->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Cabut Akses">
                                                    <i class="fas fa-user-times mr-1"></i>Cabut
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // 1. Inisialisasi Peta GIS Leaflet
    const lat = {{ $device->latitude ?? -7.8105 }};
    const lng = {{ $device->longitude ?? 112.0165 }};

    const map = L.map('nodeMap').setView([lat, lng], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const marker = L.marker([lat, lng]).addTo(map)
        .bindPopup('<strong>{{ $device->device_name }}</strong><br>{{ $device->location_name }}')
        .openPopup();

    // 2. Real-time AJAX Polling 1 Detik Sekali
    const deviceUuid = "{{ $device->uuid }}";
    const pollingUrl = `/api/v1/devices/${deviceUuid}/telemetry`;

    function updateLiveTelemetry() {
        fetch(pollingUrl)
            .then(res => res.json())
            .then(data => {
                if (!data.success) return;

                // Update Status Online/Offline & Last Seen
                const onlineBadge = document.getElementById('onlineBadge');
                const onlineText = document.getElementById('onlineText');
                if (data.is_online) {
                    onlineBadge.className = 'badge badge-success px-2 py-1';
                    onlineText.textContent = 'ONLINE';
                } else {
                    onlineBadge.className = 'badge badge-secondary px-2 py-1';
                    onlineText.textContent = 'OFFLINE';
                }

                document.getElementById('lastSeenText').textContent = data.last_seen;

                if (!data.telemetry) return;
                const t = data.telemetry;

                document.getElementById('telemetryUpdatedAt').textContent = t.updated_at || 'Baru saja';
                document.getElementById('wifiRssiText').textContent = (t.wifi_rssi ? t.wifi_rssi + ' dBm' : '-');

                // Update Banner Bahaya Global
                const dangerBanner = document.getElementById('dangerBanner');
                if (t.global_status === 'DANGER') {
                    dangerBanner.style.display = 'block';
                } else {
                    dangerBanner.style.display = 'none';
                }

                // 1. Sensor Gempa
                document.getElementById('valGempa').innerHTML = `${t.gempa_g_force.toFixed(2)} <span style="font-size: 1rem;">g</span>`;
                const bGempa = document.getElementById('badgeGempa');
                bGempa.textContent = t.gempa_status;
                bGempa.className = `badge badge-${t.gempa_status === 'DANGER' ? 'danger' : (t.gempa_status === 'WARNING' ? 'warning' : 'success')} px-3 py-2 font-weight-bold`;
                document.getElementById('progGempa').style.width = Math.min(t.gempa_g_force * 100, 100) + '%';
                
                // Hardware Status Gempa
                const hwGempa = document.getElementById('hwGempa');
                const hwGempaText = document.getElementById('hwGempaText');
                if (t.sensor_mpu_ok) {
                    hwGempa.className = 'badge badge-success py-1 px-2 font-weight-normal';
                    hwGempaText.textContent = 'Hardware: Terhubung';
                } else {
                    hwGempa.className = 'badge badge-warning py-1 px-2 font-weight-normal';
                    hwGempaText.textContent = 'Hardware: Terputus (I2C)';
                }

                // 2. Sensor Api
                const valApi = document.getElementById('valApi');
                const bApi = document.getElementById('badgeApi');
                if (t.api_detected) {
                    valApi.textContent = 'TERDETEKSI';
                    bApi.textContent = 'BAHAYA';
                    bApi.className = 'badge badge-danger px-3 py-2 font-weight-bold';
                    document.getElementById('progApi').style.width = '100%';
                } else {
                    valApi.textContent = 'TIDAK ADA';
                    bApi.textContent = 'AMAN';
                    bApi.className = 'badge badge-success px-3 py-2 font-weight-bold';
                    document.getElementById('progApi').style.width = '0%';
                }
                
                // Hardware Status Api
                const hwApi = document.getElementById('hwApi');
                const hwApiText = document.getElementById('hwApiText');
                if (t.sensor_flame_ok) {
                    hwApi.className = 'badge badge-success py-1 px-2 font-weight-normal';
                    hwApiText.textContent = 'Hardware: Terhubung';
                } else {
                    hwApi.className = 'badge badge-warning py-1 px-2 font-weight-normal';
                    hwApiText.textContent = 'Hardware: Terputus';
                }

                // 3. Sensor Gas
                document.getElementById('valGas').innerHTML = `${t.gas_ppm} <span style="font-size: 1rem;">PPM</span>`;
                const bGas = document.getElementById('badgeGas');
                bGas.textContent = t.gas_status;
                bGas.className = `badge badge-${t.gas_status === 'DANGER' ? 'danger' : (t.gas_status === 'WARNING' ? 'warning' : 'success')} px-3 py-2 font-weight-bold`;
                document.getElementById('progGas').style.width = Math.min(t.gas_ppm / 10, 100) + '%';
                
                // Hardware Status Gas
                const hwGas = document.getElementById('hwGas');
                const hwGasText = document.getElementById('hwGasText');
                if (t.sensor_mq2_ok) {
                    hwGas.className = 'badge badge-success py-1 px-2 font-weight-normal';
                    hwGasText.textContent = 'Hardware: Terhubung';
                } else {
                    hwGas.className = 'badge badge-warning py-1 px-2 font-weight-normal';
                    hwGasText.textContent = 'Hardware: Terputus';
                }

                // 4. Sensor Banjir
                const valBanjir = document.getElementById('valBanjir');
                const bBanjir = document.getElementById('badgeBanjir');
                if (t.flood_detected) {
                    valBanjir.textContent = 'TERENDAM';
                    bBanjir.textContent = 'BAHAYA';
                    bBanjir.className = 'badge badge-danger px-3 py-2 font-weight-bold';
                    document.getElementById('progBanjir').style.width = '100%';
                } else {
                    valBanjir.textContent = 'KERING';
                    bBanjir.textContent = 'AMAN';
                    bBanjir.className = 'badge badge-success px-3 py-2 font-weight-bold';
                    document.getElementById('progBanjir').style.width = '0%';
                }
                
                // Hardware Status Banjir
                const hwBanjir = document.getElementById('hwBanjir');
                const hwBanjirText = document.getElementById('hwBanjirText');
                if (t.sensor_flood_ok) {
                    hwBanjir.className = 'badge badge-success py-1 px-2 font-weight-normal';
                    hwBanjirText.textContent = 'Hardware: Terhubung';
                } else {
                    hwBanjir.className = 'badge badge-warning py-1 px-2 font-weight-normal';
                    hwBanjirText.textContent = 'Hardware: Terputus';
                }
            })
            .catch(err => console.error("Error polling telemetri:", err));
    }

    // Jalankan polling setiap 1000ms (1 detik)
    setInterval(updateLiveTelemetry, 1000);
</script>
@endpush
