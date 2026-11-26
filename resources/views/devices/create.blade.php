@extends('layouts.app')

@section('title', 'Klaim / Registrasi Node - SIMBANA')
@section('page-title', 'Registrasi Node Baru')
@section('page-subtitle', 'Daftarkan modul hardware ESP8266 ke sistem monitoring kampus.')

@section('content')
<div class="space-y-6">

    <div class="flex items-center space-x-3">
        <a href="{{ route('devices.index') }}" class="w-9 h-9 rounded-2xl bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 soft-card-shadow flex items-center justify-center transition" title="Kembali ke Daftar">
            <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-800">Registrasi Perangkat Node EWS</h2>
            <p class="text-xs text-slate-400 mt-0.5">Klaim perangkat fisik dengan memasukkan UUID hardware.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- FORM COLUMN (8 COLS) -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
            <form action="{{ route('devices.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">
                        Device UUID Fisik <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="uuid" value="{{ old('uuid') }}" placeholder="Contoh: SIMBANA-NODE-006" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 font-mono focus:border-sage-500 focus:outline-none">
                    @error('uuid') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                    <span class="text-[10px] text-slate-400 block mt-1">Masukkan kode unik yang tertera pada stiker fisik mikrokontroler NodeMCU ESP8266.</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nama Perangkat <span class="text-rose-500">*</span></label>
                        <input type="text" name="device_name" value="{{ old('device_name') }}" placeholder="Contoh: SIMBANA Node Kampus 1" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                        @error('device_name') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Status Awal <span class="text-rose-500">*</span></label>
                        <select name="status" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none font-semibold">
                            <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif (Siap Menerima Data)</option>
                            <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nama Gedung / Lokasi <span class="text-rose-500">*</span></label>
                        <input type="text" name="location_name" value="{{ old('location_name') }}" placeholder="Contoh: Gedung Rektorat Kampus 1" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                        @error('location_name') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Detail Posisi / Ruang</label>
                        <input type="text" name="location_detail" value="{{ old('location_detail') }}" placeholder="Contoh: Ruang Server Lt. 2" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Latitude</label>
                        <input type="number" step="any" name="latitude" value="{{ old('latitude', -7.8105) }}" placeholder="-7.8105" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 font-mono focus:border-sage-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Longitude</label>
                        <input type="number" step="any" name="longitude" value="{{ old('longitude', 112.0165) }}" placeholder="112.0165" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 font-mono focus:border-sage-500 focus:outline-none">
                    </div>
                </div>

                <div class="pt-3 flex justify-end gap-2">
                    <a href="{{ route('devices.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-semibold hover:bg-slate-200 transition">Batal</a>
                    <button type="submit" class="px-5 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white font-semibold transition soft-card-shadow flex items-center gap-1.5">
                        <i class="fa-solid fa-plus"></i> Simpan Node Baru
                    </button>
                </div>
            </form>
        </div>

        <!-- INFO COLUMN (4 COLS) -->
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-3 text-xs">
                <div class="w-9 h-9 rounded-2xl bg-sage-50 text-sage-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-circle-info"></i>
                </div>
                <h4 class="font-bold text-slate-800">Petunjuk Registrasi</h4>
                <p class="text-slate-500 leading-relaxed">
                    Setiap node modul IoT memiliki UUID unik yang digunakan saat mikrokontroler mengirimkan telemetri via HTTP REST API endpoint:
                </p>
                <code class="block p-2.5 rounded-xl bg-slate-50 border border-slate-100 font-mono text-[10px] text-sage-800 break-all">
                    POST /api/v1/devices/{uuid}/data
                </code>
                <p class="text-[11px] text-slate-400">
                    Pastikan UUID yang Anda daftarkan sama persis dengan yang telah di-flash pada firmware ESP8266.
                </p>
            </div>
        </div>

    </div>

</div>
@endsection
