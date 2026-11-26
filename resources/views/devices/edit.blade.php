@extends('layouts.app')

@section('title', 'Edit Perangkat - SIMBANA')
@section('page-title', 'Edit Perangkat: ' . $device->device_name)
@section('page-subtitle', 'Perbarui konfigurasi nama, status, dan koordinat spasial node.')

@section('content')
<div class="space-y-6">

    <div class="flex items-center space-x-3">
        <a href="{{ route('devices.index') }}" class="w-9 h-9 rounded-2xl bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 soft-card-shadow flex items-center justify-center transition" title="Kembali ke Daftar">
            <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-800">Edit Konfigurasi Stasiun</h2>
            <p class="text-xs text-slate-400 mt-0.5">{{ $device->device_name }} &bull; <span class="font-mono">{{ $device->uuid }}</span></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <div class="lg:col-span-8 bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
            <form action="{{ route('devices.update', $device) }}" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Device ID / UUID (Read-Only)</label>
                    <input type="text" value="{{ $device->uuid }}" readonly class="w-full bg-slate-100 border border-slate-200 rounded-xl px-3 py-2 text-slate-500 font-mono cursor-not-allowed">
                    <span class="text-[10px] text-slate-400 block mt-1">UUID bersifat permanen sebagai pengenal identitas unik hardware mikrokontroler.</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nama Perangkat <span class="text-rose-500">*</span></label>
                        <input type="text" name="device_name" value="{{ old('device_name', $device->device_name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                        @error('device_name') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Status Izin Node <span class="text-rose-500">*</span></label>
                        <select name="status" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none font-semibold">
                            <option value="aktif" {{ old('status', $device->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $device->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nama Gedung / Lokasi <span class="text-rose-500">*</span></label>
                        <input type="text" name="location_name" value="{{ old('location_name', $device->location_name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                        @error('location_name') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Detail Posisi / Ruang</label>
                        <input type="text" name="location_detail" value="{{ old('location_detail', $device->location_detail) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Latitude</label>
                        <input type="number" step="any" name="latitude" value="{{ old('latitude', $device->latitude) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 font-mono focus:border-sage-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Longitude</label>
                        <input type="number" step="any" name="longitude" value="{{ old('longitude', $device->longitude) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 font-mono focus:border-sage-500 focus:outline-none">
                    </div>
                </div>

                <div class="pt-3 flex justify-end gap-2">
                    <a href="{{ route('devices.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-semibold hover:bg-slate-200 transition">Batal</a>
                    <button type="submit" class="px-5 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white font-semibold transition soft-card-shadow flex items-center gap-1.5">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <div class="lg:col-span-4 space-y-4">
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-3 text-xs">
                <h4 class="font-bold text-slate-800">Aksi Cepat Stasiun</h4>
                <div class="space-y-2 pt-1">
                    <a href="{{ route('devices.show', $device) }}" class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold flex items-center justify-center gap-2 transition">
                        <i class="fa-solid fa-desktop text-sage-600"></i> Buka Pantauan Live Node
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
