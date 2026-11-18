@extends('layouts.app')

@section('title', 'Manajemen Perangkat - SIMBANA')
@section('page-title', 'Daftar Node Perangkat IoT')

@section('action-button')
<div class="btn-group" role="group">
    <a href="{{ route('devices.create') }}" class="btn btn-primary">
        <i class="fas fa-plus mr-2"></i>Klaim / Tambah Device
    </a>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Statistics Cards -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Perangkat Terhubung
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $devices->total() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-microchip fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Perangkat Aktif
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $devices->where('status', 'aktif')->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-signal fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Total Riwayat Insiden
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $devices->sum('incident_logs_count') }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Table -->
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary mb-0">Daftar Node Multi-Hazard SIMBANA</h6>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if($devices->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-microchip fa-3x text-gray-300 mb-3"></i>
                        <h5 class="text-gray-600">Belum Ada Perangkat yang Didaftarkan</h5>
                        <p class="text-muted">Klaim perangkat ESP8266 SIMBANA Anda dengan memasukkan UUID yang ada di stiker fisik modul.</p>
                        <a href="{{ route('devices.create') }}" class="btn btn-primary mt-2">
                            <i class="fas fa-plus mr-2"></i>Klaim Perangkat Sekarang
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 20%">Nama Device</th>
                                    <th style="width: 15%">Device UUID</th>
                                    <th style="width: 18%">Lokasi</th>
                                    <th style="width: 10%">Koneksi</th>
                                    <th style="width: 10%">Izin Node</th>
                                    <th style="width: 13%">Kondisi Sensor</th>
                                    <th style="width: 7%">Role</th>
                                    <th style="width: 7%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($devices as $device)
                                <tr>
                                    <td class="align-middle">
                                        <div class="font-weight-bold text-dark">{{ $device->device_name }}</div>
                                        <small class="text-muted">
                                            @if($device->last_seen)
                                                Aktif: {{ $device->last_seen->diffForHumans() }}
                                            @else
                                                Belum pernah kirim data
                                            @endif
                                        </small>
                                    </td>
                                    <td class="align-middle font-monospace">
                                        <span class="badge badge-light border text-dark font-monospace px-2 py-1">
                                            {{ $device->uuid }}
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <div><i class="fas fa-map-marker-alt text-danger mr-1"></i><strong>{{ $device->location_name }}</strong></div>
                                        @if($device->location_detail)
                                            <small class="text-muted">{{ $device->location_detail }}</small>
                                        @endif
                                    </td>
                                    <td class="align-middle text-center">
                                        @if($device->is_online)
                                            <span class="badge badge-success px-2 py-1"><i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i>ONLINE</span>
                                        @else
                                            <span class="badge badge-secondary px-2 py-1">OFFLINE</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge badge-{{ $device->status === 'aktif' ? 'light text-success border-success' : 'light text-muted border-secondary' }} px-2 py-1">
                                            {{ ucfirst($device->status) }}
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        @php
                                            $live = $device->telemetryLive;
                                            $gStatus = $live->global_status ?? 'AMAN';
                                        @endphp
                                        @if($gStatus === 'BAHAYA')
                                            <span class="badge badge-danger px-2 py-1">BAHAYA</span>
                                        @elseif($gStatus === 'WASPADA')
                                            <span class="badge badge-warning px-2 py-1">WASPADA</span>
                                        @else
                                            <span class="badge badge-success px-2 py-1">AMAN</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        @if($device->owner_id === Auth::id())
                                            <span class="badge badge-primary px-2 py-1"><i class="fas fa-crown mr-1"></i>Owner</span>
                                        @else
                                            <span class="badge badge-info px-2 py-1"><i class="fas fa-user-friends mr-1"></i>Shared</span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('devices.show', $device) }}"
                                               class="btn btn-info"
                                               title="Dashboard Monitoring 4 Sensor">
                                                <i class="fas fa-desktop"></i>
                                            </a>
                                            @if($device->owner_id === Auth::id())
                                                <a href="{{ route('devices.edit', $device) }}"
                                                   class="btn btn-warning"
                                                   title="Edit Data">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('devices.destroy', $device) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus perangkat ini? Semua riwayat telemetri akan terhapus.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" title="Hapus Perangkat">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $devices->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
