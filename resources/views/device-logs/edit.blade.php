@extends('layouts.app')

@section('title', 'Edit Log Perangkat - SIMBANA')
@section('page-title', 'Edit Log Perangkat')
@section('page-subtitle', 'Perbarui entri log perangkat monitoring EWS.')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Edit Log #{{ $deviceLog->id }}</h2>
            <p class="text-xs text-slate-400 mt-1">Ubah detail status atau waktu catatan log.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('device-logs.show', $deviceLog) }}" class="px-3.5 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                <i class="fa-regular fa-eye text-sage-600"></i> Detail
            </a>
            <a href="{{ route('device-logs.index') }}" class="px-3.5 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                <i class="fa-solid fa-arrow-left text-slate-400"></i> Kembali
            </a>
        </div>
    </div>

    <div class="max-w-2xl bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
        <form action="{{ route('device-logs.update', $deviceLog) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="device_id" class="block text-xs font-bold text-slate-700 mb-1.5">Perangkat <span class="text-rose-500">*</span></label>
                    <select id="device_id" name="device_id" required class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none">
                        @foreach($devices as $device)
                            <option value="{{ $device->id }}" {{ old('device_id', $deviceLog->device_id) == $device->id ? 'selected' : '' }}>
                                {{ $device->device_name ?? $device->nama_device }} - {{ $device->location_name ?? $device->lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">Status <span class="text-rose-500">*</span></label>
                    <select id="status" name="status" required class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none">
                        <option value="online" {{ old('status', $deviceLog->status) == 'online' ? 'selected' : '' }}>Online</option>
                        <option value="offline" {{ old('status', $deviceLog->status) == 'offline' ? 'selected' : '' }}>Offline</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="magnitude" class="block text-xs font-bold text-slate-700 mb-1.5">Magnitudo / Getaran</label>
                    <input type="number" id="magnitude" name="magnitude" value="{{ old('magnitude', $deviceLog->magnitude) }}" step="0.01" min="0" max="10"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none">
                </div>
                <div>
                    <label for="logged_at" class="block text-xs font-bold text-slate-700 mb-1.5">Waktu Log</label>
                    <input type="datetime-local" id="logged_at" name="logged_at" value="{{ old('logged_at', optional($deviceLog->logged_at)->format('Y-m-d\TH:i')) }}"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none">
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <a href="{{ route('device-logs.index') }}" class="px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold">Batal</a>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-bold flex items-center gap-2 shadow-sm transition">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
