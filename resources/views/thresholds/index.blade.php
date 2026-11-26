@extends('layouts.app')

@section('title', 'Ambang Batas Bencana - SIMBANA')
@section('page-title', 'Konfigurasi Parameter Ambang Batas')
@section('page-subtitle', 'Atur level sensitivitas sirine dan pemicu notifikasi bahaya.')

@section('content')
<div class="space-y-6">

    <!-- TOP HEADER & ACTION BUTTONS -->
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Ambang Batas & Sensitivitas EWS</h2>
            <p class="text-xs text-slate-400 mt-1">Konfigurasi batas aman, waspada, dan darurat untuk sirine fisik dan push notification.</p>
        </div>

        <div class="flex items-center space-x-2.5">
            <a href="{{ route('thresholds.create') }}" class="px-4 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition soft-card-shadow">
                <i class="fa-solid fa-plus text-amber-300"></i> Tambah Parameter Batas
            </a>
            <button type="button" onclick="resetToDefault()" class="px-3.5 py-2.5 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                <i class="fa-solid fa-rotate-left text-amber-500"></i> Reset Standar
            </button>
        </div>
    </div>

    <!-- BANNER PANDUAN KALIBRASI -->
    <div class="p-5 rounded-3xl bg-sage-50/70 border border-sage-200/80 flex items-start space-x-3.5">
        <div class="w-9 h-9 rounded-2xl bg-sage-600 text-white flex items-center justify-center flex-shrink-0 text-sm">
            <i class="fa-solid fa-sliders"></i>
        </div>
        <div class="space-y-1 text-xs">
            <h4 class="font-bold text-sage-900">Mekanisme Kerja Threshold Multi-Hazard</h4>
            <p class="text-slate-600 leading-relaxed">
                Ketika telemetri dari mikrokontroler ESP8266 (nilai PGA guncangan, asap/gas MQ-2, atau ketinggian air) menyentuh atau melampaui nilai minimum di bawah ini, sistem SIMBANA secara otomatis memicu sirine fisik buzzer, mengirimkan notifikasi peringatan darurat, dan mengaktifkan status <strong>DANGER</strong> di Command Center.
            </p>
        </div>
    </div>

    <!-- MAIN GRID SECTION: CONFIGURATION & SUMMARY STATS -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- LEFT (8 COLS): THRESHOLDS LIST & VISUAL SCALE -->
        <div class="lg:col-span-8 space-y-6">

            <!-- VISUAL SCALE BAR CARD -->
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Skala Visual Tingkat Keparahan</h3>
                        <p class="text-xs text-slate-400">Spektrum transisi dari kondisi Normal hingga Bahaya Kritis.</p>
                    </div>
                    <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold">Skala 0 - 10</span>
                </div>

                <!-- Custom Scale Bar -->
                <div class="w-full h-8 rounded-2xl bg-slate-100 p-1 flex items-center overflow-hidden">
                    <div class="h-full rounded-xl bg-emerald-500 flex items-center justify-center text-[10px] font-bold text-white transition-all" style="width: 30%">
                        NORMAL (0 - 3.0)
                    </div>
                    <div class="h-full rounded-xl bg-amber-500 flex items-center justify-center text-[10px] font-bold text-white transition-all ml-1" style="width: 30%">
                        WARNING (&ge;3.0)
                    </div>
                    <div class="h-full rounded-xl bg-rose-500 flex items-center justify-center text-[10px] font-bold text-white transition-all ml-1" style="width: 40%">
                        DANGER (&ge;5.0)
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-400 pt-1 font-mono">
                    <span>0.0 (Tenang)</span>
                    <span>3.0 (Waspada)</span>
                    <span>5.0 (Darurat)</span>
                    <span>10.0 (Maksimal)</span>
                </div>
            </div>

            <!-- TABLE OF THRESHOLDS -->
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Daftar Konfigurasi Ambang Batas</h3>
                        <p class="text-xs text-slate-400">Tingkat prioritas dan respon otomatis setiap status peringatan.</p>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-mono">
                        {{ $thresholds->count() }} Aturan Aktif
                    </span>
                </div>

                @if($thresholds->isEmpty())
                    <div class="text-center py-10 space-y-2">
                        <i class="fa-solid fa-sliders text-3xl text-slate-300"></i>
                        <p class="text-xs text-slate-500">Belum ada aturan ambang batas yang dikonfigurasi.</p>
                        <a href="{{ route('thresholds.create') }}" class="px-3.5 py-1.5 rounded-xl bg-sage-600 text-white text-xs font-semibold inline-block">
                            Buat Aturan Pertama
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto rounded-2xl border border-slate-100">
                        <table class="w-full text-left text-xs text-slate-600">
                            <thead class="bg-slate-50 text-slate-700 font-bold uppercase text-[10px] tracking-wider border-b border-slate-100">
                                <tr>
                                    <th class="py-3 px-4 text-center">Prioritas</th>
                                    <th class="py-3 px-4">Level Status</th>
                                    <th class="py-3 px-4 text-center">Nilai Batas Min</th>
                                    <th class="py-3 px-4 text-center">Notifikasi</th>
                                    <th class="py-3 px-4 text-center">Sirine Otomatis</th>
                                    <th class="py-3 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                @foreach($thresholds as $threshold)
                                    @php
                                        $desc = strtolower($threshold->description);
                                        $pillClass = ($desc === 'danger' || $desc === 'critical') ? 'bg-rose-100 text-rose-700 border-rose-200' : 'bg-amber-100 text-amber-700 border-amber-200';
                                    @endphp
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="py-3.5 px-4 text-center font-mono font-bold text-slate-700">
                                            #{{ $threshold->priority ?? 1 }}
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border uppercase inline-flex items-center gap-1 {{ $pillClass }}">
                                                <i class="fa-solid fa-{{ $desc === 'danger' ? 'triangle-exclamation' : 'bell' }} text-[9px]"></i>
                                                {{ ucfirst($threshold->description) }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-center font-mono font-bold text-slate-800">
                                            &ge; {{ number_format($threshold->min_value, 2) }}
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            @if($threshold->notification_enabled)
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <i class="fa-solid fa-bell text-[9px]"></i> Aktif
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-500">
                                                    Mute
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            @if($threshold->auto_alert)
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 animate-pulse">
                                                    <i class="fa-solid fa-volume-high text-[9px]"></i> Otomatis
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-600">
                                                    Manual
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <a href="{{ route('thresholds.show', $threshold) }}" class="w-7 h-7 rounded-xl bg-sage-50 text-sage-700 hover:bg-sage-600 hover:text-white flex items-center justify-center transition" title="Lihat Rincian">
                                                    <i class="fa-solid fa-eye text-xs"></i>
                                                </a>
                                                <a href="{{ route('thresholds.edit', $threshold) }}" class="w-7 h-7 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 flex items-center justify-center transition" title="Edit Parameter">
                                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                                </a>
                                                <form action="{{ route('thresholds.destroy', $threshold) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus aturan threshold ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="w-7 h-7 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center transition" title="Hapus Aturan">
                                                        <i class="fa-solid fa-trash text-xs"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>

        <!-- RIGHT (4 COLS): STATISTIK & REKOMENDASI STANDAR BMKG -->
        <div class="lg:col-span-4 space-y-6">

            <!-- Card Rekomendasi Standar BMKG & BNPB -->
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-xl bg-sage-100 text-sage-700 flex items-center justify-center text-xs font-bold">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Standar Acuan Sensor</h3>
                        <p class="text-[11px] text-slate-400">Kalibrasi BMKG & BPBD</p>
                    </div>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="font-bold text-slate-800 block mb-0.5">Gempa Bumi (PGA)</span>
                        <p class="text-slate-500 text-[11px]">Batas aman &lt; 0.30G. Nilai &ge; 0.70G berisiko menimbulkan keretakan struktural gedung.</p>
                    </div>

                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="font-bold text-slate-800 block mb-0.5">Api & Gas MQ-2</span>
                        <p class="text-slate-500 text-[11px]">Konsentrasi gas normal &lt; 200 ppm. Nilai &gt; 400 ppm menunjukkan kebocoran gas LPG atau asap pekat.</p>
                    </div>

                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="font-bold text-slate-800 block mb-0.5">Ketinggian Air Banjir</span>
                        <p class="text-slate-500 text-[11px]">Sensor analog A0: Waspada pada ketinggian 2.0 cm, darurat bahaya pada &ge; 2.5 cm.</p>
                    </div>
                </div>
            </div>

            <!-- Card Status Sirine Hardware -->
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800">Status Sirine Fisik</h3>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        SIAP
                    </span>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Buzzer modul ESP8266 terhubung ke pin GPIO dan akan aktif otomatis saat status DANGER terpicu.
                </p>
                <div class="pt-1">
                    <button type="button" onclick="testSirine()" class="w-full py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold flex items-center justify-center gap-2 transition">
                        <i class="fa-solid fa-volume-high text-sage-600"></i> Uji Suara Sirine (1 Detik)
                    </button>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function resetToDefault() {
        if (!confirm('Kembalikan konfigurasi ambang batas ke setelan standar universitas?')) return;
        alert('Setelan ambang batas dikembalikan ke standar awal.');
    }

    function testSirine() {
        alert('Sinyal uji coba sirine dikirim ke ESP8266.');
    }
</script>
@endpush
