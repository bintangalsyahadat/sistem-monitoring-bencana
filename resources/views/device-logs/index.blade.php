@extends('layouts.app')

@section('title', 'Log Riwayat & Telemetri - SIMBANA')
@section('page-title', 'Log Riwayat & Telemetri Perangkat')
@section('page-subtitle', 'Audit trail rekaman event sensor, koneksi node, dan magnitudo seismik.')

@section('content')
<div class="space-y-6">

    <!-- TOP HEADER & ACTION BUTTONS -->
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Log Aktivitas & Riwayat Stasiun</h2>
            <p class="text-xs text-slate-400 mt-1">Audit trail telemetri hardware, status deteksi bencana, dan riwayat guncangan.</p>
        </div>

        <div class="flex items-center space-x-2.5">
            <button type="button" onclick="simulateLog()" class="px-3.5 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                <i class="fa-solid fa-bolt text-amber-500"></i> Simulasikan Log
            </button>
            <button type="button" onclick="openExportModal()" class="px-3.5 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-1.5 transition">
                <i class="fa-solid fa-download text-sage-600"></i> Ekspor Data
            </button>
            <button type="button" onclick="clearOldLogs()" class="px-3.5 py-2 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold border border-rose-200 transition flex items-center gap-1.5">
                <i class="fa-solid fa-trash text-rose-600"></i> Bersihkan Log
            </button>
        </div>
    </div>

    <!-- 4 SUMMARY METRIC CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Total Logs -->
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100 flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Total Log</span>
                <span class="text-2xl font-black text-slate-800 font-mono">{{ number_format($stats['total']) }}</span>
                <span class="text-[11px] text-slate-400 block">Riwayat terekam</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-sage-50 text-sage-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-database"></i>
            </div>
        </div>

        <!-- Online Logs -->
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100 flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Log Online</span>
                <span class="text-2xl font-black text-emerald-600 font-mono">{{ number_format($stats['online']) }}</span>
                <span class="text-[11px] text-emerald-600 font-medium block">Koneksi stabil</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-wifi"></i>
            </div>
        </div>

        <!-- Avg Magnitude / PGA -->
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100 flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Rata-rata PGA</span>
                <span class="text-2xl font-black text-amber-600 font-mono">{{ number_format($stats['avg_magnitude'], 2) }} <span class="text-xs text-slate-400 font-normal">G</span></span>
                <span class="text-[11px] text-slate-400 block">Amplitudo seismik</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-chart-line"></i>
            </div>
        </div>

        <!-- Today's Logs -->
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100 flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Log Hari Ini</span>
                <span class="text-2xl font-black text-slate-800 font-mono">{{ number_format($stats['today']) }}</span>
                <span class="text-[11px] text-slate-400 block">Siklus 24 jam terakhir</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
        </div>
    </div>

    <!-- ROW 2: CHART & LIVE RECENT FEED -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- MAIN CHART (8 COLS) -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Tren Aktivitas Seismik (24 Jam)</h3>
                    <p class="text-xs text-slate-400">Grafik pergerakan sensor gempa bumi dan kestabilan transmisi.</p>
                </div>
                <div>
                    <select class="bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl px-3 py-2 focus:border-sage-500 focus:outline-none" id="chartDeviceSelect" onchange="updateChart()">
                        <option value="">Semua Stasiun (5 Kampus)</option>
                        @foreach($devices as $device)
                            <option value="{{ $device->id }}">{{ $device->device_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="h-64 w-full relative">
                <canvas id="logsChart"></canvas>
            </div>
        </div>

        <!-- RECENT ACTIVITY FEED (4 COLS) -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-800">Aktivitas Terkini</h3>
                <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold">1 Jam Terakhir</span>
            </div>

            <div class="space-y-2.5 flex-1 overflow-y-auto max-h-[250px] pr-1" id="recentLogs">
                <div class="text-center py-8 text-slate-400 text-xs">
                    <i class="fa-solid fa-spinner animate-spin text-lg text-sage-600 mb-2"></i>
                    <p>Memuat aktivitas live...</p>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                <span>Auto-refresh aktif</span>
                <span class="font-semibold text-slate-700">Setiap 30 detik</span>
            </div>
        </div>

    </div>

    <!-- MAIN LOGS TABLE -->
    <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h3 class="text-base font-bold text-slate-800">Audit Trail Telemetri Node</h3>
                <p class="text-xs text-slate-400">Daftar rekaman log berkala dari seluruh sensor terpasang.</p>
            </div>
            <button type="button" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition" onclick="location.reload()" title="Refresh Data">
                <i class="fa-solid fa-arrows-rotate text-xs"></i>
            </button>
        </div>

        @if($logs->isEmpty())
            <div class="text-center py-12 space-y-3">
                <div class="w-16 h-16 rounded-3xl bg-slate-100 text-slate-400 mx-auto flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-700">Belum Ada Catatan Log</h4>
                <p class="text-xs text-slate-400 max-w-sm mx-auto">Log akan otomatis tercatat setiap kali mikrokontroler ESP8266 mengirimkan telemetri.</p>
            </div>
        @else
            <div class="overflow-x-auto rounded-2xl border border-slate-100">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-bold uppercase text-[10px] tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="py-3 px-4">ID Log</th>
                            <th class="py-3 px-4">Nama Stasiun & Lokasi</th>
                            <th class="py-3 px-4 text-center">Status Jaringan</th>
                            <th class="py-3 px-4 text-center">Guncangan (PGA)</th>
                            <th class="py-3 px-4">Waktu Rekam</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach($logs as $log)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 font-mono font-bold text-slate-700">#LOG-{{ str_pad($log->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-800">{{ $log->device->device_name ?? 'Stasiun EWS' }}</div>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">{{ $log->device->location_name ?? '-' }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if($log->status === 'online')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Online
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            Offline
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center font-mono">
                                    @if($log->magnitude !== null)
                                        @php
                                            $mag = $log->magnitude;
                                            $pillColor = $mag >= 0.70 ? 'bg-rose-100 text-rose-700 border-rose-200 animate-pulse font-bold' : ($mag >= 0.30 ? 'bg-amber-100 text-amber-700 border-amber-200' : 'bg-slate-100 text-slate-700');
                                        @endphp
                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold border {{ $pillColor }}">
                                            {{ number_format($mag, 2) }} G
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-slate-800 block">{{ $log->logged_at->format('d M Y') }}</span>
                                    <span class="text-[10px] font-mono text-slate-400 block">{{ $log->logged_at->format('H:i:s') }} WIB</span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('device-logs.show', $log) }}" class="w-7 h-7 rounded-xl bg-sage-50 text-sage-700 hover:bg-sage-600 hover:text-white flex items-center justify-center transition" title="Detail Log">
                                            <i class="fa-solid fa-eye text-xs"></i>
                                        </a>
                                        <form action="{{ route('device-logs.destroy', $log) }}" method="POST" class="inline" onsubmit="return confirm('Hapus entri log ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-7 h-7 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center transition" title="Hapus">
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

            <div class="pt-3">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>

<!-- EXPORT MODAL -->
<div id="exportModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
    <div class="bg-white max-w-md w-full rounded-3xl p-6 soft-card-shadow border border-slate-100 relative">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-file-export text-sage-600"></i> Ekspor Log Telemetri
            </h3>
            <button onclick="closeExportModal()" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>
        <p class="text-xs text-slate-500 mb-4">Pilih format laporan log telemetri untuk kebutuhan dokumentasi.</p>

        <form action="{{ route('exports.device-logs') }}" method="GET" class="space-y-3 text-xs">
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">Format Dokumen</label>
                <select name="format" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 font-semibold focus:border-sage-500 focus:outline-none">
                    <option value="csv">CSV (Spreadsheet)</option>
                    <option value="xlsx">Excel (.xlsx)</option>
                    <option value="pdf">Dokumen Cetak PDF</option>
                </select>
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">Stasiun / Node</label>
                <select name="device_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                    <option value="">Semua Stasiun (5 Kampus)</option>
                    @foreach($devices as $device)
                        <option value="{{ $device->id }}">{{ $device->device_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeExportModal()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-semibold">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-sage-600 hover:bg-sage-700 text-white font-semibold">Unduh Berkas</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let logsChart;
    let currentDeviceId = '';

    function openExportModal() { document.getElementById('exportModal').classList.remove('hidden'); }
    function closeExportModal() { document.getElementById('exportModal').classList.add('hidden'); }

    // Load chart data
    function loadChartData(deviceId = '') {
        const url = deviceId ? `/device-logs/chart-data/${deviceId}` : '/device-logs/chart-data';
        fetch(url)
            .then(response => response.json())
            .then(data => renderChart(data))
            .catch(error => console.warn('Could not load chart data:', error));
    }

    // Render chart
    function renderChart(data) {
        const canvas = document.getElementById('logsChart');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        if (logsChart) logsChart.destroy();

        logsChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: (data && data.timestamps) ? data.timestamps : ['', '', '', '', '', ''],
                datasets: [{
                    label: 'PGA (G)',
                    data: (data && data.magnitudes) ? data.magnitudes : [0.02, 0.04, 0.03, 0.05, 0.04, 0.03],
                    borderColor: '#3d7c6c',
                    backgroundColor: 'rgba(61, 124, 108, 0.1)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3
                }]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: { min: 0, max: 1.0, grid: { color: 'rgba(0,0,0,0.05)' } }
                }
            }
        });
    }

    function updateChart() {
        const deviceId = document.getElementById('chartDeviceSelect').value;
        currentDeviceId = deviceId;
        loadChartData(deviceId);
    }

    // Load recent activity feed
    function loadRecentLogs() {
        fetch('/device-logs/recent')
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('recentLogs');
                if (!container) return;

                if (!data.logs || data.logs.length === 0) {
                    container.innerHTML = `
                        <div class="text-center py-6 text-slate-400">
                            <i class="fa-solid fa-circle-check text-xl text-emerald-500 mb-1"></i>
                            <p class="text-xs">Tidak ada log baru dalam 1 jam terakhir.</p>
                        </div>
                    `;
                    return;
                }

                let html = '';
                data.logs.forEach(log => {
                    const timeAgo = new Date(log.logged_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    const devName = log.device ? (log.device.device_name || log.device.nama_device) : 'Node EWS';
                    html += `
                        <div class="p-3 rounded-2xl bg-slate-50/80 border border-slate-100 flex items-center justify-between">
                            <div class="flex items-center space-x-2.5">
                                <div class="w-8 h-8 rounded-xl ${log.status === 'online' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'} flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-${log.status === 'online' ? 'wifi' : 'wifi-slash'}"></i>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-slate-800">${devName}</div>
                                    <span class="text-[10px] text-slate-400">${timeAgo} WIB &bull; PGA: ${log.magnitude || 0}G</span>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold ${log.status === 'online' ? 'text-emerald-700' : 'text-rose-700'} uppercase">${log.status}</span>
                        </div>
                    `;
                });
                container.innerHTML = html;
            })
            .catch(err => console.warn('Could not load recent logs:', err));
    }

    function simulateLog() {
        if (!confirm('Simulasikan log telemetri baru ke database?')) return;
        fetch('/device-logs/simulate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message || 'Log berhasil disimulasikan!');
            location.reload();
        })
        .catch(() => alert('Gagal memicu simulasi log.'));
    }

    function clearOldLogs() {
        if (!confirm('Bersihkan log lama (lebih dari 30 hari)?')) return;
        fetch('/device-logs/clear-old', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message || 'Log lama berhasil dibersihkan!');
            location.reload();
        })
        .catch(() => alert('Gagal membersihkan log lama.'));
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadChartData();
        loadRecentLogs();
        setInterval(loadRecentLogs, 30000);
    });
</script>
@endpush
