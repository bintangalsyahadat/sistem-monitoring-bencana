@extends('layouts.app')

@section('title', 'Pengaturan Sistem - SIMBANA')
@section('page-title', 'Pengaturan Sistem')
@section('page-subtitle', 'Konfigurasi global platform, keamanan, dan cadangan pengaturan.')

@section('content')
<div class="space-y-6">
    <!-- TOP HEADER -->
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Pengaturan Sistem SIMBANA</h2>
            <p class="text-xs text-slate-400 mt-0.5">Kelola parameter ambang batas, sistem umum, keamanan, dan ekspor konfigurasi.</p>
        </div>
        <button type="button" onclick="clearSystemCache()" class="px-4 py-2 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition">
            <i class="fa-solid fa-broom"></i> Bersihkan Cache
        </button>
    </div>

    <!-- TABS BAR -->
    <div class="bg-white rounded-3xl p-2 soft-card-shadow border border-slate-100 inline-flex flex-wrap gap-1.5">
        <button type="button" onclick="switchSettingsTab('thresholds')" id="tab-btn-thresholds" class="settings-tab-btn px-4 py-2 rounded-2xl text-xs font-bold bg-sage-600 text-white transition">
            <i class="fa-solid fa-sliders mr-1.5"></i> Ambang Batas
        </button>
        <button type="button" onclick="switchSettingsTab('system')" id="tab-btn-system" class="settings-tab-btn px-4 py-2 rounded-2xl text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
            <i class="fa-solid fa-gear mr-1.5"></i> Sistem
        </button>
        <button type="button" onclick="switchSettingsTab('security')" id="tab-btn-security" class="settings-tab-btn px-4 py-2 rounded-2xl text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
            <i class="fa-solid fa-shield-halved mr-1.5"></i> Keamanan
        </button>
        <button type="button" onclick="switchSettingsTab('import-export')" id="tab-btn-import-export" class="settings-tab-btn px-4 py-2 rounded-2xl text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
            <i class="fa-solid fa-file-export mr-1.5"></i> Ekspor / Impor
        </button>
    </div>

    <!-- TAB 1: THRESHOLDS -->
    <div id="tab-pane-thresholds" class="settings-tab-pane bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
        <form id="thresholdsForm" action="{{ route('settings.updateThresholds') }}" method="POST" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($thresholds as $index => $threshold)
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-slate-800">{{ ucfirst($threshold->description) }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold text-white" style="background-color: {{ $threshold->color }};">
                            {{ $threshold->min_value }}
                        </span>
                    </div>
                    <input type="hidden" name="thresholds[{{ $index }}][id]" value="{{ $threshold->id }}">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nilai Minimum</label>
                        <input type="number" step="0.1" name="thresholds[{{ $index }}][min_value]" value="{{ $threshold->min_value }}" required
                               class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-mono text-slate-800 focus:border-sage-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi</label>
                        <input type="text" name="thresholds[{{ $index }}][description]" value="{{ $threshold->description }}" required
                               class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs text-slate-800 focus:border-sage-600 focus:outline-none">
                    </div>
                </div>
                @endforeach
            </div>
            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-bold shadow-sm transition">
                    Simpan Ambang Batas
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 2: SYSTEM -->
    <div id="tab-pane-system" class="settings-tab-pane hidden bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
        <form id="systemForm" action="{{ route('settings.updateSystem') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Sistem</label>
                    <input type="text" name="system_name" value="{{ $settings['system_name'] ?? 'SIMBANA EWS' }}" required
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-sage-600 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Email Sistem</label>
                    <input type="email" name="system_email" value="{{ $settings['system_email'] ?? 'admin@simbana.id' }}" required
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-sage-600 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Zona Waktu</label>
                    <select name="timezone" class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-sage-600 focus:outline-none">
                        <option value="Asia/Jakarta" {{ ($settings['timezone'] ?? 'Asia/Jakarta') === 'Asia/Jakarta' ? 'selected' : '' }}>Asia/Jakarta (WIB)</option>
                        <option value="Asia/Makassar" {{ ($settings['timezone'] ?? '') === 'Asia/Makassar' ? 'selected' : '' }}>Asia/Makassar (WITA)</option>
                        <option value="Asia/Jayapura" {{ ($settings['timezone'] ?? '') === 'Asia/Jayapura' ? 'selected' : '' }}>Asia/Jayapura (WIT)</option>
                        <option value="UTC" {{ ($settings['timezone'] ?? '') === 'UTC' ? 'selected' : '' }}>UTC</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Bahasa</label>
                    <select name="language" class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-sage-600 focus:outline-none">
                        <option value="id" {{ ($settings['language'] ?? 'id') === 'id' ? 'selected' : '' }}>Bahasa Indonesia</option>
                        <option value="en" {{ ($settings['language'] ?? '') === 'en' ? 'selected' : '' }}>English</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Retensi Data (Hari)</label>
                    <input type="number" name="data_retention_days" value="{{ $settings['data_retention_days'] ?? 90 }}"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 font-mono focus:bg-white focus:border-sage-600 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Interval Polling (Detik)</label>
                    <input type="number" name="refresh_interval" value="{{ $settings['refresh_interval'] ?? 3 }}"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 font-mono focus:bg-white focus:border-sage-600 focus:outline-none">
                </div>
            </div>
            <input type="hidden" name="max_log_size" value="{{ $settings['max_log_size'] ?? 100 }}">
            <input type="hidden" name="backup_frequency" value="{{ $settings['backup_frequency'] ?? 'daily' }}">
            <input type="hidden" name="map_provider" value="{{ $settings['map_provider'] ?? 'esri' }}">
            <div class="flex justify-end pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-bold shadow-sm transition">
                    Simpan Pengaturan Sistem
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 3: SECURITY -->
    <div id="tab-pane-security" class="settings-tab-pane hidden bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
        <form id="securityForm" action="{{ route('settings.updateSecurity') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Batas Waktu Sesi (Menit)</label>
                    <input type="number" name="session_timeout" value="{{ $settings['session_timeout'] ?? 120 }}"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 font-mono focus:bg-white focus:border-sage-600 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Maksimal Percobaan Login</label>
                    <input type="number" name="max_login_attempts" value="{{ $settings['max_login_attempts'] ?? 5 }}"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 font-mono focus:bg-white focus:border-sage-600 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Batas Rate API (Req/Menit)</label>
                    <input type="number" name="api_rate_limit" value="{{ $settings['api_rate_limit'] ?? 60 }}"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 font-mono focus:bg-white focus:border-sage-600 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Masa Berlaku Sandi (Hari)</label>
                    <input type="number" name="password_expiry_days" value="{{ $settings['password_expiry_days'] ?? 90 }}"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 font-mono focus:bg-white focus:border-sage-600 focus:outline-none">
                </div>
            </div>
            <div class="flex justify-end pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-bold shadow-sm transition">
                    Simpan Keamanan
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 4: IMPORT / EXPORT -->
    <div id="tab-pane-import-export" class="settings-tab-pane hidden bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                <h3 class="text-sm font-bold text-slate-800">Ekspor Konfigurasi</h3>
                <p class="text-xs text-slate-500">Unduh seluruh konfigurasi sistem dalam format JSON untuk cadangan.</p>
                <a href="{{ route('settings.export') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-bold transition">
                    <i class="fa-solid fa-download"></i> Unduh JSON
                </a>
            </div>
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                <h3 class="text-sm font-bold text-slate-800">Impor Konfigurasi</h3>
                <form id="importForm" action="{{ route('settings.import') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <input type="file" name="settings_file" accept=".json" required class="w-full text-xs text-slate-600">
                    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold transition">
                        <i class="fa-solid fa-upload"></i> Impor File
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function switchSettingsTab(tab) {
        document.querySelectorAll('.settings-tab-pane').forEach(p => p.classList.add('hidden'));
        document.querySelectorAll('.settings-tab-btn').forEach(b => {
            b.classList.remove('bg-sage-600', 'text-white', 'font-bold');
            b.classList.add('text-slate-600', 'hover:bg-slate-50', 'font-semibold');
        });
        document.getElementById('tab-pane-' + tab).classList.remove('hidden');
        const activeBtn = document.getElementById('tab-btn-' + tab);
        activeBtn.classList.add('bg-sage-600', 'text-white', 'font-bold');
        activeBtn.classList.remove('text-slate-600', 'hover:bg-slate-50', 'font-semibold');
    }

    function clearSystemCache() {
        fetch('{{ route("settings.clearCache") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        })
        .then(r => r.json())
        .then(d => Swal.fire({ icon: 'success', title: 'Berhasil', text: d.message || 'Cache berhasil dibersihkan.', confirmButtonColor: '#3d7c6c' }))
        .catch(() => Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal membersihkan cache.' }));
    }
</script>
@endpush
@endsection
