@extends('layouts.app')

@section('title', 'Tambah Ambang Batas - SIMBANA')
@section('page-title', 'Tambah Parameter Ambang Batas')
@section('page-subtitle', 'Konfigurasi batas sensitivitas baru untuk sistem peringatan dini.')

@section('content')
<div class="space-y-6">

    <!-- TOP HEADER -->
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Tambah Parameter Ambang Batas</h2>
            <p class="text-xs text-slate-400 mt-1">Atur nilai pemicu status peringatan, warna indikator, dan notifikasi otomatis.</p>
        </div>
        <a href="{{ route('thresholds.index') }}" class="px-4 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-2 transition">
            <i class="fa-solid fa-arrow-left text-slate-400"></i> Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- MAIN FORM (8 COLS) -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
            <form action="{{ route('thresholds.store') }}" method="POST" id="thresholdForm" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="description" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Nama Status <span class="text-rose-500">*</span>
                        </label>
                        <select id="description" name="description" required onchange="updatePreview()"
                                class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border {{ $errors->has('description') ? 'border-rose-400' : 'border-slate-200' }} text-xs text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none">
                            <option value="">Pilih Status</option>
                            <option value="warning" {{ old('description') == 'warning' ? 'selected' : '' }}>Warning (Waspada)</option>
                            <option value="danger" {{ old('description') == 'danger' ? 'selected' : '' }}>Danger (Bahaya)</option>
                            <option value="critical" {{ old('description') == 'critical' ? 'selected' : '' }}>Critical (Kritis)</option>
                        </select>
                        @error('description')
                            <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="min_value" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Nilai Minimum <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex">
                            <input type="number" id="min_value" name="min_value" value="{{ old('min_value') }}"
                                   step="0.1" min="0" max="10" required oninput="updatePreview()"
                                   placeholder="Contoh: 3.0"
                                   class="w-full px-3.5 py-2.5 rounded-l-2xl bg-slate-50 border {{ $errors->has('min_value') ? 'border-rose-400' : 'border-slate-200' }} text-xs font-mono text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none">
                            <span class="px-3 py-2.5 rounded-r-2xl bg-slate-100 border border-l-0 border-slate-200 text-[11px] font-mono text-slate-500 flex items-center whitespace-nowrap">
                                Skala / G
                            </span>
                        </div>
                        @error('min_value')
                            <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="color" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Warna Indikator <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex items-center gap-3">
                            <input type="color" id="color" name="color" value="{{ old('color', '#f59e0b') }}"
                                   onchange="updatePreview()"
                                   class="w-12 h-10 rounded-xl border border-slate-200 cursor-pointer bg-white p-1">
                            <span id="colorHexText" class="text-xs font-mono text-slate-500 bg-slate-50 px-3 py-2 rounded-xl border border-slate-200">
                                {{ old('color', '#f59e0b') }}
                            </span>
                        </div>
                        @error('color')
                            <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="priority" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Prioritas (1 = Tertinggi)
                        </label>
                        <input type="number" id="priority" name="priority" value="{{ old('priority', 1) }}" min="1" max="999"
                               class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border {{ $errors->has('priority') ? 'border-rose-400' : 'border-slate-200' }} text-xs font-mono text-slate-800 focus:bg-white focus:border-sage-600 focus:outline-none">
                        @error('priority')
                            <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Notification Settings -->
                <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-4">
                    <h3 class="text-xs font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-bell text-sage-600"></i> Pengaturan Notifikasi & Sirine
                    </h3>

                    <label class="flex items-start gap-2.5 cursor-pointer">
                        <input type="checkbox" id="notification_enabled" name="notification_enabled" value="1"
                               {{ old('notification_enabled', true) ? 'checked' : '' }}
                               class="w-4 h-4 mt-0.5 rounded border-slate-300 text-sage-600 focus:ring-sage-500">
                        <div>
                            <span class="text-xs font-semibold text-slate-700 block">Aktifkan Notifikasi Peringatan</span>
                            <span class="text-[11px] text-slate-400">Kirim notifikasi saat sensor menyentuh ambang batas ini.</span>
                        </div>
                    </label>

                    <div>
                        <label for="notification_message" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Template Pesan Notifikasi
                        </label>
                        <textarea id="notification_message" name="notification_message" rows="3"
                                  placeholder="Peringatan: Terdeteksi getaran {magnitude} di {location} pada {time}."
                                  class="w-full px-3.5 py-2.5 rounded-2xl bg-white border {{ $errors->has('notification_message') ? 'border-rose-400' : 'border-slate-200' }} text-xs text-slate-800 focus:border-sage-600 focus:outline-none">{{ old('notification_message') }}</textarea>
                        <p class="text-[10px] text-slate-400 font-mono mt-1">Placeholder: {magnitude}, {location}, {device}, {time}</p>
                    </div>

                    <label class="flex items-start gap-2.5 cursor-pointer">
                        <input type="checkbox" id="auto_alert" name="auto_alert" value="1"
                               {{ old('auto_alert') ? 'checked' : '' }}
                               class="w-4 h-4 mt-0.5 rounded border-slate-300 text-sage-600 focus:ring-sage-500">
                        <div>
                            <span class="text-xs font-semibold text-slate-700 block">Aktifkan Auto-Alert Sirine</span>
                            <span class="text-[11px] text-slate-400">Picu alarm bahaya secara otomatis tanpa konfirmasi manual.</span>
                        </div>
                    </label>
                </div>

                <div class="pt-2 flex flex-wrap items-center justify-end gap-2">
                    <a href="{{ route('thresholds.index') }}" class="px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-bold flex items-center gap-2 shadow-sm transition">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Parameter
                    </button>
                </div>
            </form>
        </div>

        <!-- SIDEBAR PREVIEW (4 COLS) -->
        <div class="lg:col-span-4 space-y-5">
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
                <h3 class="text-sm font-bold text-slate-800">Pratinjau Status</h3>
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 text-center space-y-2">
                    <span id="previewBadge" class="inline-block px-4 py-1.5 rounded-full text-xs font-bold font-mono text-white" style="background-color: #f59e0b;">
                        WARNING
                    </span>
                    <div id="previewVal" class="text-2xl font-black text-slate-800 font-mono">&ge; 3.0</div>
                    <p class="text-[11px] text-slate-400">Nilai minimum pemicu status</p>
                </div>
            </div>

            <div class="bg-sage-50/70 rounded-3xl p-5 border border-sage-200/80 space-y-2 text-xs">
                <h4 class="font-bold text-sage-900 flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-info text-sage-600"></i> Panduan Nilai
                </h4>
                <ul class="space-y-1.5 text-[11px] text-slate-600">
                    <li><strong class="text-amber-600">Warning:</strong> Ambang waspada awal (mis. 0.30 G / 2.0 cm)</li>
                    <li><strong class="text-rose-600">Danger:</strong> Ambang evakuasi & sirine aktif (mis. 0.75 G / 2.5 cm)</li>
                    <li><strong class="text-rose-800">Critical:</strong> Kondisi darurat ekstrem</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function updatePreview() {
        const desc = document.getElementById('description').value || 'WARNING';
        const minVal = document.getElementById('min_value').value || '0.0';
        const color = document.getElementById('color').value || '#f59e0b';

        document.getElementById('colorHexText').textContent = color;
        const badge = document.getElementById('previewBadge');
        badge.textContent = desc.toUpperCase();
        badge.style.backgroundColor = color;
        document.getElementById('previewVal').textContent = '≥ ' + parseFloat(minVal).toFixed(1);
    }
    document.addEventListener('DOMContentLoaded', updatePreview);
</script>
@endpush
@endsection
