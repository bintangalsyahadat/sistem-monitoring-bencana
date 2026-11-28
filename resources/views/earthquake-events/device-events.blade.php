@extends('layouts.app')

@section('title', 'Kejadian Perangkat - SIMBANA')
@section('page-title', 'Kejadian: ' . ($device->device_name ?? $device->nama_device))
@section('page-subtitle', 'Riwayat kejadian seismik pada perangkat ini.')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">{{ $device->device_name ?? $device->nama_device }}</h2>
            <p class="text-xs text-slate-400 mt-0.5 font-mono">{{ $device->uuid }} &bull; {{ $device->location_name ?? $device->lokasi }}</p>
        </div>
        <a href="{{ route('devices.show', $device) }}" class="px-4 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 soft-card-shadow flex items-center gap-2 transition">
            <i class="fa-solid fa-arrow-left text-slate-400"></i> Detail Perangkat
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[10px] font-bold uppercase text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Magnitudo</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($events as $event)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3 px-4 font-mono">{{ optional($event->occurred_at)->format('d M Y H:i:s') }} WIB</td>
                        <td class="py-3 px-4 font-mono font-bold">{{ number_format($event->magnitude, 2) }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold font-mono {{ $event->status === 'danger' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ strtoupper($event->status) }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <a href="{{ route('earthquake-events.show', $event) }}" class="text-sage-600 hover:underline font-semibold">Lihat</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-slate-400">Belum ada kejadian tercatat untuk perangkat ini.</td>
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
