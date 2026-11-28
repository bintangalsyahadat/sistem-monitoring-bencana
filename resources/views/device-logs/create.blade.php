@extends('layouts.app')

@section('title', 'Tambah Log Perangkat - SIMBANA')
@section('page-title', 'Tambah Log Perangkat')
@section('page-subtitle', 'Catat entri log manual untuk perangkat monitoring EWS.')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Tambah Log Perangkat</h2>
            <p class="text-xs text-slate-400 mt-1">Buat entri log manual untuk pengujian atau pencatatan perangkat.</p>
        </div>
        <a href="{{ route('device-logs.index') }}" class="px-4 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-2 transition">
            <i class="fa-solid fa-arrow-left text-slate-400"></i> Kembali
        </a>
    </div>

    <div class="max-w-2xl bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
        <form action="{{ route('device-logs.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="device_id" class="block text-xs font-bold text-slate-700 mb-1.5">Perangkat <span class="text-rose-500">*</span></label>
                    <select id="device_id" name="device_id" required class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none">
                        <option value="">Pilih Perangkat</option>
                        @foreach($devices as $device)
                            <option value="{{ $device->id }}" {{ old('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->device_name ?? $device->nama_device }} - {{ $device->location_name ?? $device->lokasi }}
                            </option>
                        @endforeach
                    </select>
                    @error('device_id')<p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">Status <span class="text-rose-500">*</span></label>
                    <select id="status" name="status" required class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none">
                        <option value="">Pilih Status</option>
                        <option value="online" {{ old('status') == 'online' ? 'selected' : '' }}>Online</option>
                        <option value="offline" {{ old('status') == 'offline' ? 'selected' : '' }}>Offline</option>
                    </select>
                    @error('status')<p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="magnitude" class="block text-xs font-bold text-slate-700 mb-1.5">Magnitudo / Getaran (Opsional)</label>
                    <input type="number" id="magnitude" name="magnitude" value="{{ old('magnitude') }}" step="0.01" min="0" max="10"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none">
                </div>
                <div>
                    <label for="logged_at" class="block text-xs font-bold text-slate-700 mb-1.5">Waktu Log</label>
                    <input type="datetime-local" id="logged_at" name="logged_at" value="{{ old('logged_at', now()->format('Y-m-d\TH:i')) }}"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none">
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <a href="{{ route('device-logs.index') }}" class="px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold">Batal</a>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-bold flex items-center gap-2 shadow-sm transition">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Log
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
