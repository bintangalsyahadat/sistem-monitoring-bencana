@extends('layouts.app')

@section('title', 'Riwayat Kejadian Gempa - SIMBANA')
@section('page-title', 'Riwayat Kejadian Gempa')
@section('page-subtitle', 'Catatan historis aktivitas seismik dari seluruh node sensor.')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Daftar Kejadian Gempa</h2>
            <p class="text-xs text-slate-400 mt-0.5">Rekaman getaran dan gempa bumi yang tercatat di sistem.</p>
        </div>
        <a href="{{ route('earthquake-events.create') }}" class="px-4 py-2 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition">
            <i class="fa-solid fa-plus"></i> Catat Kejadian
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[10px] font-bold uppercase text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Perangkat</th>
                        <th class="py-3 px-4">Magnitudo</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($events as $event)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3 px-4 font-mono text-[11px]">{{ optional($event->occurred_at)->format('d M Y H:i:s') }} WIB</td>
                        <td class="py-3 px-4 font-semibold text-slate-800">{{ $event->device->device_name ?? $event->device->nama_device ?? '-' }}</td>
                        <td class="py-3 px-4 font-mono font-bold">{{ number_format($event->magnitude, 2) }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold font-mono {{ $event->status === 'danger' ? 'bg-rose-100 text-rose-700' : ($event->status === 'warning' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">
                                {{ strtoupper($event->status) }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('earthquake-events.show', $event) }}" class="text-sage-600 hover:underline font-semibold">Detail</a>
                            <a href="{{ route('earthquake-events.edit', $event) }}" class="text-amber-600 hover:underline font-semibold">Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400">Belum ada kejadian tercatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($events, 'links'))
            <div class="mt-4">{{ $events->links() }}</div>
        @endif
    </div>
</div>
@endsection
