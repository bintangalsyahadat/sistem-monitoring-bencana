@extends('layouts.app')

@section('title', 'Tambah / Klaim Perangkat - SIMBANA')
@section('page-title', 'Registrasi Perangkat SIMBANA')

@section('action-button')
    <a href="{{ route('devices.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Perangkat
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-12 col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Perangkat IoT</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('devices.store') }}" method="POST" id="deviceForm">
                    @csrf

                    <div class="mb-3">
                        <label for="uuid" class="form-label font-weight-bold text-dark">
                            <i class="fas fa-barcode mr-1 text-primary"></i>Device ID / UUID Fisik <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control font-monospace @error('uuid') is-invalid @enderror"
                               id="uuid"
                               name="uuid"
                               value="{{ old('uuid') }}"
                               placeholder="Contoh: SIMBANA-NODE-001"
                               required>
                        @error('uuid')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Masukkan kode ID unik yang tertera pada stiker fisik ESP8266 atau yang dikonfigurasi pada firmware node Anda.
                        </small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="device_name" class="form-label font-weight-bold text-dark">
                                <i class="fas fa-microchip mr-1 text-primary"></i>Nama Perangkat <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('device_name') is-invalid @enderror"
                                   id="device_name"
                                   name="device_name"
                                   value="{{ old('device_name') }}"
                                   placeholder="Contoh: Node Gedung A"
                                   required>
                            @error('device_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label font-weight-bold text-dark">
                                <i class="fas fa-power-off mr-1 text-primary"></i>Status Awal <span class="text-danger">*</span>
                            </label>
                            <select class="form-control @error('status') is-invalid @enderror"
                                    id="status"
                                    name="status"
                                    required>
                                <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif (Siap Menerima Data)</option>
                                <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="location_name" class="form-label font-weight-bold text-dark">
                                <i class="fas fa-building mr-1 text-primary"></i>Nama Lokasi / Gedung <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('location_name') is-invalid @enderror"
                                   id="location_name"
                                   name="location_name"
                                   value="{{ old('location_name') }}"
                                   placeholder="Contoh: Gedung Rektorat Kampus 1"
                                   required>
                            @error('location_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="location_detail" class="form-label font-weight-bold text-dark">
                                <i class="fas fa-door-open mr-1 text-primary"></i>Detail Ruangan / Posisi
                            </label>
                            <input type="text"
                                   class="form-control @error('location_detail') is-invalid @enderror"
                                   id="location_detail"
                                   name="location_detail"
                                   value="{{ old('location_detail') }}"
                                   placeholder="Contoh: Lantai 2, Ruang Server">
                            @error('location_detail')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="latitude" class="form-label font-weight-bold text-dark">
                                <i class="fas fa-map-pin mr-1 text-danger"></i>Latitude (GPS)
                            </label>
                            <input type="number"
                                   step="any"
                                   class="form-control @error('latitude') is-invalid @enderror"
                                   id="latitude"
                                   name="latitude"
                                   value="{{ old('latitude', '-7.8105') }}"
                                   placeholder="-7.8105">
                            @error('latitude')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="longitude" class="form-label font-weight-bold text-dark">
                                <i class="fas fa-map-pin mr-1 text-danger"></i>Longitude (GPS)
                            </label>
                            <input type="number"
                                   step="any"
                                   class="form-control @error('longitude') is-invalid @enderror"
                                   id="longitude"
                                   name="longitude"
                                   value="{{ old('longitude', '112.0165') }}"
                                   placeholder="112.0165">
                            @error('longitude')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('devices.index') }}" class="btn btn-outline-secondary">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save mr-2"></i>Simpan & Daftarkan Perangkat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card border-left-primary shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-info-circle mr-2"></i>Panduan Klaim Perangkat
                </h6>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-3">
                    Setiap unit <strong>SIMBANA Node</strong> dilengkapi dengan 4 sensor bencana terintegrasi dalam 1 modul ESP8266:
                </p>
                <ul class="list-group list-group-flush small mb-3">
                    <li class="list-group-item px-0 py-1">
                        <i class="fas fa-check-circle text-success mr-1"></i> <strong>Gempa:</strong> MPU-6050 Accelerometer
                    </li>
                    <li class="list-group-item px-0 py-1">
                        <i class="fas fa-check-circle text-success mr-1"></i> <strong>Api:</strong> Sensor Api Infrared (Flame)
                    </li>
                    <li class="list-group-item px-0 py-1">
                        <i class="fas fa-check-circle text-success mr-1"></i> <strong>Gas & Asap:</strong> MQ-2 Gas Sensor
                    </li>
                    <li class="list-group-item px-0 py-1">
                        <i class="fas fa-check-circle text-success mr-1"></i> <strong>Banjir:</strong> Sensor Kelembapan / Detektor Air
                    </li>
                </ul>
                <div class="alert alert-info py-2 px-3 small mb-0">
                    <i class="fas fa-shield-alt mr-1"></i> Perangkat yang Anda daftarkan otomatis menjadikan akun Anda sebagai <strong>Owner</strong> resmi. Anda dapat membagikan akses pemantauan ke akun lain melalui menu <em>Device Sharing</em>.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
