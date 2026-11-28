@extends('layouts.app')

@section('title', 'Edit Kejadian Gempa - SIMBANA')
@section('page-title', 'Edit Kejadian Gempa')
@section('page-subtitle', 'Perbarui data kejadian seismik.')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <h2 class="text-xl font-bold text-slate-800">Edit Kejadian #{{ $earthquakeEvent->id }}</h2>
        <a href="{{ route('earthquake-events.index') }}" class="px-4 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-2 transition">
            <i class="fa-solid fa-arrow-left text-slate-400"></i> Kembali
        </a>
    </div>

    <div class="max-w-2xl bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
        <form action="{{ route('earthquake-events.update', $earthquakeEvent) }}" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Perangkat <span class="text-rose-500">*</span></label>
                <select name="device_id" required class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-sage-600 focus:outline-none">
                    @foreach($devices as $device)
                        <option value="{{ $device->id }}" {{ old('device_id', $earthquakeEvent->device_id) == $device->id ? 'selected' : '' }}>
                            {{ $device->device_name ?? $device->nama_device }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Magnitudo <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.01" min="0" max="10" name="magnitude" value="{{ old('magnitude', $earthquakeEvent->magnitude) }}" required
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 font-mono focus:bg-white focus:border-sage-600 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Waktu Kejadian <span class="text-rose-500">*</span></label>
                    <input type="datetime-local" name="occurred_at" value="{{ old('occurred_at', optional($earthquakeEvent->occurred_at)->format('Y-m-d\TH:i')) }}" required
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 font-mono focus:bg-white focus:border-sage-600 focus:outline-none">
                </div>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Catatan / Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-sage-600 focus:outline-none">{{ old('description', $earthquakeEvent->description) }}</textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('earthquake-events.index') }}" class="px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-600 font-semibold">Batal</a>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white font-bold shadow-sm transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
