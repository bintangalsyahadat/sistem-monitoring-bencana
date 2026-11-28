@extends('layouts.app')

@section('title', 'Log Aktivitas - SIMBANA')
@section('page-title', 'Log Aktivitas Sistem')
@section('page-subtitle', 'Audit trail seluruh aktivitas pengguna dan perubahan sistem.')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Log Aktivitas Pengguna</h2>
            <p class="text-xs text-slate-400 mt-0.5">Rekaman jejak aktivitas autentikasi, perangkat, dan konfigurasi.</p>
        </div>
        <a href="{{ route('activity-logs.export') . ($request->has('user_id') ? '?user_id=' . $request->user_id : '') . ($request->has('start_date') ? '&start_date=' . $request->start_date : '') . ($request->has('end_date') ? '&end_date=' . $request->end_date : '') }}"
           class="px-4 py-2 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition">
            <i class="fa-solid fa-download"></i> Ekspor Log
        </a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100">
            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Total Log</span>
            <span class="text-2xl font-black text-slate-800 font-mono mt-1 block">{{ $stats['total'] ?? 0 }}</span>
        </div>
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100">
            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Hari Ini</span>
            <span class="text-2xl font-black text-sage-600 font-mono mt-1 block">{{ $stats['today'] ?? 0 }}</span>
        </div>
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100">
            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Pengguna Aktif</span>
            <span class="text-2xl font-black text-sky-600 font-mono mt-1 block">{{ $stats['users'] ?? 0 }}</span>
        </div>
        <div class="bg-white rounded-3xl p-5 soft-card-shadow border border-slate-100">
            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Jenis Aksi</span>
            <span class="text-2xl font-black text-amber-500 font-mono mt-1 block">{{ $stats['actions'] ?? 0 }}</span>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[10px] font-bold uppercase text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Pengguna</th>
                        <th class="py-3 px-4">Aksi</th>
                        <th class="py-3 px-4">IP Address</th>
                        <th class="py-3 px-4 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3 px-4 font-mono text-[11px]">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                        <td class="py-3 px-4 font-semibold text-slate-800">{{ $log->user->name ?? 'System' }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold font-mono bg-sage-50 text-sage-700">
                                {{ str_replace('_', ' ', ucwords($log->action)) }}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-mono text-slate-400">{{ $log->ip_address }}</td>
                        <td class="py-3 px-4 text-right">
                            <a href="{{ route('activity-logs.show', $log) }}" class="text-sage-600 hover:underline font-semibold">Lihat</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400">Belum ada log aktivitas tercatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($logs, 'links'))
            <div class="mt-4">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection
