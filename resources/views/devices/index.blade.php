@extends('layouts.app')

@section('title', 'Manajemen Perangkat - SIMBANA')
@section('page-title', 'Daftar Node Perangkat IoT')
@section('page-subtitle', 'Kelola modul hardware ESP8266 multi-hazard dan izin akses node.')

@section('content')
<div class="space-y-6">

    <!-- TOP HEADER & STATISTICS SUMMARY -->
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Manajemen Stasiun & Node EWS</h2>
            <p class="text-xs text-slate-400 mt-1">Daftar node modul ESP8266 multi-hazard yang terdaftar di sistem monitoring.</p>
        </div>

        <div class="flex items-center space-x-3">
            <a href="{{ route('devices.create') }}" class="px-4 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition soft-card-shadow">
                <i class="fa-solid fa-plus text-amber-300"></i> Klaim / Registrasi Node
            </a>
        </div>
    </div>

    <!-- 3 SUMMARY METRIC CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Card 1: Total Perangkat -->
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100 flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Total Terpasang</span>
                <span class="text-2xl font-black text-slate-800 font-mono">{{ $devices->total() }}</span>
                <span class="text-[11px] text-slate-400 block">Unit modul multi-hazard</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-sage-50 text-sage-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-microchip"></i>
            </div>
        </div>

        <!-- Card 2: Perangkat Aktif -->
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100 flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Node Aktif</span>
                <span class="text-2xl font-black text-emerald-600 font-mono">
                    {{ $devices->where('status', 'aktif')->count() }}
                </span>
                <span class="text-[11px] text-emerald-600 font-medium block">Siap mengirim telemetri</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-signal"></i>
            </div>
        </div>

        <!-- Card 3: Total Insiden -->
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100 flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Riwayat Insiden</span>
                <span class="text-2xl font-black text-slate-800 font-mono">
                    {{ $devices->sum('incident_logs_count') }}
                </span>
                <span class="text-[11px] text-slate-400 block">Total peringatan tercatat</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
        </div>
    </div>

    <!-- MAIN CARD TABLE -->
    <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
        
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
                <div class="flex items-center gap-2 font-medium">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if($devices->isEmpty())
            <div class="text-center py-12 space-y-3">
                <div class="w-16 h-16 rounded-3xl bg-slate-100 text-slate-400 mx-auto flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <h3 class="text-base font-bold text-slate-700">Belum Ada Node Terdaftar</h3>
                <p class="text-xs text-slate-400 max-w-sm mx-auto">Klaim perangkat ESP8266 SIMBANA Anda dengan memasukkan UUID yang tertera di stiker fisik modul.</p>
                <div class="pt-2">
                    <a href="{{ route('devices.create') }}" class="px-4 py-2 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold inline-flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> Klaim Perangkat Sekarang
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto rounded-2xl border border-slate-100">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-bold uppercase text-[10px] tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="py-3 px-4">Nama Perangkat</th>
                            <th class="py-3 px-4">Device UUID</th>
                            <th class="py-3 px-4">Lokasi Gedung</th>
                            <th class="py-3 px-4 text-center">Koneksi</th>
                            <th class="py-3 px-4 text-center">Izin Node</th>
                            <th class="py-3 px-4 text-center">Kondisi</th>
                            <th class="py-3 px-4 text-center">Role Akses</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach($devices as $device)
                            <tr class="hover:bg-slate-50/70 transition">
                                <!-- Nama Perangkat -->
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-800">{{ $device->device_name }}</div>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">
                                        @if($device->last_seen)
                                            Aktif: {{ $device->last_seen->diffForHumans() }}
                                        @else
                                            Belum pernah kirim telemetri
                                        @endif
                                    </span>
                                </td>

                                <!-- UUID -->
                                <td class="py-3.5 px-4 font-mono">
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold border border-slate-200">
                                        {{ $device->uuid }}
                                    </span>
                                </td>

                                <!-- Lokasi -->
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-1.5 font-semibold text-slate-800">
                                        <i class="fa-solid fa-location-dot text-rose-500 text-xs"></i>
                                        <span>{{ $device->location_name }}</span>
                                    </div>
                                    @if($device->location_detail)
                                        <span class="text-[10px] text-slate-400 block mt-0.5">{{ $device->location_detail }}</span>
                                    @endif
                                </td>

                                <!-- Koneksi Online/Offline -->
                                <td class="py-3.5 px-4 text-center">
                                    @if($device->is_online)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> ONLINE
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">
                                            OFFLINE
                                        </span>
                                    @endif
                                </td>

                                <!-- Izin Node -->
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ $device->status === 'aktif' ? 'bg-sage-50 text-sage-700 border border-sage-200' : 'bg-slate-100 text-slate-600' }}">
                                        {{ ucfirst($device->status) }}
                                    </span>
                                </td>

                                <!-- Kondisi Sensor -->
                                <td class="py-3.5 px-4 text-center">
                                    @php
                                        $live = $device->telemetryLive;
                                        $gStatus = $live->global_status ?? 'AMAN';
                                    @endphp
                                    @if($gStatus === 'BAHAYA' || $gStatus === 'DANGER')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 border border-rose-200 animate-pulse">
                                            BAHAYA
                                        </span>
                                    @elseif($gStatus === 'WASPADA' || $gStatus === 'WARNING')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 border border-amber-200">
                                            WASPADA
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            AMAN
                                        </span>
                                    @endif
                                </td>

                                <!-- Role -->
                                <td class="py-3.5 px-4 text-center">
                                    @if($device->owner_id === Auth::id())
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 flex items-center justify-center gap-1 mx-auto w-fit">
                                            <i class="fa-solid fa-crown text-amber-500 text-[9px]"></i> Owner
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-cyan-50 text-cyan-700 flex items-center justify-center gap-1 mx-auto w-fit">
                                            <i class="fa-solid fa-user-group text-[9px]"></i> Shared
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="py-3.5 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('devices.show', $device) }}"
                                           class="w-7 h-7 rounded-xl bg-sage-50 text-sage-700 hover:bg-sage-600 hover:text-white flex items-center justify-center transition"
                                           title="Pantau Telemetri Node">
                                            <i class="fa-solid fa-desktop text-xs"></i>
                                        </a>

                                        @if($device->owner_id === Auth::id())
                                            <a href="{{ route('devices.edit', $device) }}"
                                               class="w-7 h-7 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 flex items-center justify-center transition"
                                               title="Edit Parameter Node">
                                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                                            </a>

                                            <form action="{{ route('devices.destroy', $device) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus perangkat ini? Semua riwayat telemetri akan terhapus.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-7 h-7 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center transition" title="Hapus Node">
                                                    <i class="fa-solid fa-trash text-xs"></i>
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

            <div class="pt-3">
                {{ $devices->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
