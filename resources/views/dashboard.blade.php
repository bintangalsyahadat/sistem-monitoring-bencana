@extends('layouts.app')

@section('title', 'Dashboard Utama - SIMBANA')
@section('page-title', 'Pusat Komando Bencana')
@section('page-subtitle', 'Sistem Informasi Monitoring Bencana Multi-Hazard Terpadu')

@push('styles')
<style>
    .dashboard-section {
        margin-bottom: 1.5rem;
    }

    .quick-link-card {
        border: 1px solid #e3e6f0;
        border-radius: 8px;
        transition: all 0.3s ease;
        text-decoration: none !important;
        color: #5a5c69;
        height: 100%;
    }

    .quick-link-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-color: #4e73df;
    }

    .stat-card-icon {
        font-size: 2.2rem;
        opacity: 0.3;
    }

    .badge-sensor {
        font-size: 0.75rem;
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: 600;
    }

    .sensor-item {
        border-bottom: 1px solid #f1f3f9;
        padding: 10px 0;
    }

    .sensor-item:last-child {
        border-bottom: none;
    }
</style>
@endpush

@section('content')
<!-- Welcome Banner -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card dashboard-welcome shadow h-100 py-3" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: rgba(255, 255, 255, 0.8)">
                            Selamat Datang, {{ Auth::user()->name }}!
                        </div>
                        <div class="h4 mb-2 font-weight-bold">
                            {{ Auth::user()->role === 'admin' ? 'SIMBANA Administrator Command Center' : 'SIMBANA Monitoring Panel' }}
                        </div>
                        <p class="mb-0 text-white-50">
                            <i class="fas fa-shield-alt mr-2"></i>
                            Monitoring Terpadu 4 Sensor Bencana: Gempa Bumi (MPU-6050), Api/Kebakaran, Gas Bocor/Asap (MQ-2), dan Banjir.
                        </p>
                    </div>
                    <div class="col-auto d-none d-md-block">
                        <i class="fas fa-tower-broadcast fa-3x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4 Statistics Summary Cards -->
<div class="row mb-4">
    <!-- Total Perangkat -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Node Terpasang
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ \App\Models\Device::count() }}
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('devices.index') }}" class="text-xs text-primary font-weight-bold">
                                <i class="fas fa-arrow-right mr-1"></i>Kelola Perangkat
                            </a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-microchip stat-card-icon text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Node Aktif Online -->
    <div class="col-xl-3 col-md-6 mb-4">
        @php
            $onlineCount = \App\Models\Device::where('last_seen', '>=', now()->subSeconds(15))->count();
        @endphp
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Node Online (Live Telemetri)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $onlineCount }}
                        </div>
                        <div class="mt-2">
                            <span class="text-xs text-muted">
                                @if($onlineCount > 0)
                                    <i class="fas fa-circle text-success mr-1" style="font-size: 0.5rem;"></i>{{ $onlineCount }} node terhubung
                                @else
                                    <i class="fas fa-circle text-secondary mr-1" style="font-size: 0.5rem;"></i>Semua node offline
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-wifi stat-card-icon text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Insiden Hari Ini -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Insiden Hari Ini
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ \App\Models\IncidentLog::whereDate('recorded_at', today())->count() }}
                        </div>
                        <div class="mt-2">
                            <span class="text-xs text-muted">Multi-Hazard Alert</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle stat-card-icon text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Global Bahaya -->
    <div class="col-xl-3 col-md-6 mb-4">
        @php
            $dangerNodes = \App\Models\TelemetryLive::where('global_status', 'DANGER')->count();
        @endphp
        <div class="card {{ $dangerNodes > 0 ? 'border-left-danger' : 'border-left-info' }} shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold {{ $dangerNodes > 0 ? 'text-danger' : 'text-info' }} text-uppercase mb-1">
                            Status Darurat Bencana
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            @if($dangerNodes > 0)
                                <span class="text-danger"><i class="fas fa-bell mr-1"></i>{{ $dangerNodes }} Node Bahaya</span>
                            @else
                                <span class="text-success"><i class="fas fa-check-circle mr-1"></i>Semua Aman</span>
                            @endif
                        </div>
                        <div class="mt-2">
                            <span class="text-xs text-muted">Realtime Status</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shield-virus stat-card-icon {{ $dangerNodes > 0 ? 'text-danger' : 'text-info' }}"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Row: Live Nodes Monitoring & Quick Links -->
<div class="row">
    <!-- Daftar Kondisi Live Semua Node (Kiri) -->
    <div class="col-xl-8 col-lg-7 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-satellite-dish mr-2"></i>Status Realtime Node & 4 Sensor SIMBANA
                </h6>
                <a href="{{ route('devices.index') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-list mr-1"></i>Semua Device
                </a>
            </div>
            <div class="card-body">
                @php
                    $devices = \App\Models\Device::with('telemetryLive')->get();
                @endphp

                @if($devices->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-microchip fa-3x text-gray-300 mb-3"></i>
                        <h5 class="text-gray-600">Belum Ada Node Terdaftar</h5>
                        <p class="text-muted">Daftarkan modul ESP8266 SIMBANA Anda untuk memantau 4 sensor secara terpadu.</p>
                        <a href="{{ route('devices.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i>Tambah Perangkat Sekarang
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0" width="100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nama Node & Lokasi</th>
                                    <th class="text-center">Koneksi</th>
                                    <th class="text-center">Gempa (MPU6050)</th>
                                    <th class="text-center">Api (Flame)</th>
                                    <th class="text-center">Gas/Asap (MQ-2)</th>
                                    <th class="text-center">Banjir</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($devices as $dev)
                                    @php
                                        $live = $dev->telemetryLive;
                                        $isOnline = $dev->is_online;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold text-dark">{{ $dev->device_name }}</div>
                                            <small class="text-muted"><i class="fas fa-map-marker-alt text-danger mr-1"></i>{{ $dev->location_name }}</small>
                                            <div>
                                                <code style="font-size: 0.75rem;">{{ $dev->uuid }}</code>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if($isOnline)
                                                <span class="badge badge-success px-2 py-1"><i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i>ONLINE</span>
                                            @else
                                                <span class="badge badge-secondary px-2 py-1">OFFLINE</span>
                                            @endif
                                        </td>
                                        <!-- Gempa -->
                                        <td class="text-center">
                                            @if($live)
                                                <span class="badge badge-{{ $live->gempa_status === 'DANGER' ? 'danger' : ($live->gempa_status === 'WARNING' ? 'warning' : 'success') }}">
                                                    {{ $live->gempa_g_force }}g ({{ $live->gempa_status }})
                                                </span>
                                            @else
                                                <span class="badge badge-secondary">-</span>
                                            @endif
                                        </td>
                                        <!-- Api -->
                                        <td class="text-center">
                                            @if($live)
                                                @if($live->api_detected)
                                                    <span class="badge badge-danger"><i class="fas fa-fire mr-1"></i>ADA API</span>
                                                @else
                                                    <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Aman</span>
                                                @endif
                                            @else
                                                <span class="badge badge-secondary">-</span>
                                            @endif
                                        </td>
                                        <!-- Gas -->
                                        <td class="text-center">
                                            @if($live)
                                                <span class="badge badge-{{ $live->gas_status === 'DANGER' ? 'danger' : ($live->gas_status === 'WARNING' ? 'warning' : 'success') }}">
                                                    {{ $live->gas_ppm }} ppm
                                                </span>
                                            @else
                                                <span class="badge badge-secondary">-</span>
                                            @endif
                                        </td>
                                        <!-- Banjir -->
                                        <td class="text-center">
                                            @if($live)
                                                @if($live->flood_detected)
                                                    <span class="badge badge-danger"><i class="fas fa-water mr-1"></i>TERENDAM</span>
                                                @else
                                                    <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Kering</span>
                                                @endif
                                            @else
                                                <span class="badge badge-secondary">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('devices.show', $dev) }}" class="btn btn-sm btn-info" title="Detail Node">
                                                <i class="fas fa-desktop"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Panduan Multi-Hazard -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-info-circle mr-2"></i>Tentang Sistem Terpadu SIMBANA
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-2 text-muted">
                    Sistem SIMBANA mengintegrasikan 4 sensor fisik ke dalam satu mikrokontroler NodeMCU ESP8266 secara bersamaan:
                </p>
                <div class="row text-center mt-3">
                    <div class="col-md-3 col-6 mb-3">
                        <div class="p-2 border rounded bg-light">
                            <i class="fas fa-wave-square fa-2x text-primary mb-2"></i>
                            <div class="font-weight-bold small">1. Gempa Bumi</div>
                            <div class="text-muted" style="font-size: 0.75rem;">MPU-6050 (I2C)</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="p-2 border rounded bg-light">
                            <i class="fas fa-fire fa-2x text-danger mb-2"></i>
                            <div class="font-weight-bold small">2. Api / Kebakaran</div>
                            <div class="text-muted" style="font-size: 0.75rem;">Flame Sensor (Digital D5)</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="p-2 border rounded bg-light">
                            <i class="fas fa-smog fa-2x text-warning mb-2"></i>
                            <div class="font-weight-bold small">3. Gas Bocor & Asap</div>
                            <div class="text-muted" style="font-size: 0.75rem;">MQ-2 Sensor (Analog A0)</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="p-2 border rounded bg-light">
                            <i class="fas fa-water fa-2x text-info mb-2"></i>
                            <div class="font-weight-bold small">4. Banjir / Genangan</div>
                            <div class="text-muted" style="font-size: 0.75rem;">Detektor Air (Digital D7)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel Samping: Riwayat Insiden Terkini & Quick Links (Kanan) -->
    <div class="col-xl-4 col-lg-5">
        <!-- Quick Actions -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bolt mr-2"></i>Aksi Cepat
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <a href="{{ route('devices.create') }}" class="card quick-link-card text-center p-3">
                            <i class="fas fa-plus fa-2x mb-2 text-primary"></i>
                            <div class="font-weight-bold small">Klaim Device</div>
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="{{ route('devices.index') }}" class="card quick-link-card text-center p-3">
                            <i class="fas fa-microchip fa-2x mb-2 text-success"></i>
                            <div class="font-weight-bold small">Daftar Node</div>
                        </a>
                    </div>
                    @if(Auth::user()->isAdmin())
                    <div class="col-6 mb-3">
                        <a href="{{ route('users.index') }}" class="card quick-link-card text-center p-3">
                            <i class="fas fa-users fa-2x mb-2 text-info"></i>
                            <div class="font-weight-bold small">User Staff</div>
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="{{ route('profile.show') }}" class="card quick-link-card text-center p-3">
                            <i class="fas fa-user-circle fa-2x mb-2 text-secondary"></i>
                            <div class="font-weight-bold small">Profil Saya</div>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Riwayat Insiden Terakhir -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-history mr-2"></i>Log Insiden Bencana Terkini
                </h6>
            </div>
            <div class="card-body p-0">
                @php
                    $recentIncidents = \App\Models\IncidentLog::with('device')
                        ->orderBy('recorded_at', 'desc')
                        ->limit(6)
                        ->get();
                @endphp

                @if($recentIncidents->isEmpty())
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-2"></i>
                        <p class="text-muted mb-0">Belum ada catatan insiden bencana.</p>
                        <small class="text-muted">Semua sensor dalam batas normal aman.</small>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($recentIncidents as $inc)
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                    <span class="badge badge-{{ $inc->severity_level === 'DANGER' ? 'danger' : 'warning' }}">
                                        {{ strtoupper($inc->disaster_type) }} - {{ $inc->severity_level }}
                                    </span>
                                    <small class="text-muted">{{ $inc->recorded_at->diffForHumans() }}</small>
                                </div>
                                <div class="font-weight-bold text-dark small">{{ $inc->device->device_name ?? 'Perangkat' }}</div>
                                <div class="text-muted small">{{ $inc->description }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
