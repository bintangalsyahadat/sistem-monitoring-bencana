@extends('layouts.app')

@section('title', 'Edit Perangkat - SIMBANA')
@section('page-title', 'Edit Perangkat: ' . $device->device_name)

@section('action-button')
    <div class="btn-group" role="group">
        <a href="{{ route('devices.show', $device) }}" class="btn btn-info">
            <i class="fas fa-eye mr-2"></i>Lihat Detail
        </a>
        <a href="{{ route('devices.index') }}" class="btn btn-secondary ml-2">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>
@endsection

@section('content')
<div class="row">
    <div class="col-12 col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit Informasi Perangkat</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('devices.update', $device) }}" method="POST" id="deviceForm">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-dark">
                            <i class="fas fa-barcode mr-1 text-secondary"></i>Device ID / UUID (Read-Only)
                        </label>
                        <input type="text"
                               class="form-control font-monospace bg-light"
                               value="{{ $device->uuid }}"
                               readonly>
                        <small class="form-text text-muted">
                            UUID perangkat bersifat permanen dan tidak dapat diubah setelah registrasi.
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
                                   value="{{ old('device_name', $device->device_name) }}"
                                   required>
                            @error('device_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label font-weight-bold text-dark">
                                <i class="fas fa-power-off mr-1 text-primary"></i>Status <span class="text-danger">*</span>
                            </label>
                            <select class="form-control @error('status') is-invalid @enderror"
                                    id="status"
                                    name="status"
                                    required>
                                <option value="aktif" {{ old('status', $device->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status', $device->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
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
                                   value="{{ old('location_name', $device->location_name) }}"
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
                                   value="{{ old('location_detail', $device->location_detail) }}">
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
                                   value="{{ old('latitude', $device->latitude) }}">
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
                                   value="{{ old('longitude', $device->longitude) }}">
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
                            <i class="fas fa-save mr-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
