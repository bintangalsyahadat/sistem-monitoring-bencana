@extends('layouts.app')

@section('title', 'Manajemen Pengguna - SIMBANA')
@section('page-title', 'Manajemen Staf & Pengguna')
@section('page-subtitle', 'Kelola hak akses akun staf dan teknisi universitas.')

@section('content')
<div class="space-y-6">

    <!-- TOP HEADER -->
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Daftar Pengguna Sistem</h2>
            <p class="text-xs text-slate-400 mt-1">Daftar akun administrator, teknisi, dan staf fakultas SIMBANA.</p>
        </div>

        <div class="flex items-center space-x-2.5">
            <a href="{{ route('users.create') }}" class="px-4 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition soft-card-shadow">
                <i class="fa-solid fa-user-plus text-amber-300"></i> Tambah Pengguna Baru
            </a>
        </div>
    </div>

    <!-- FLASH MESSAGES -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
            <div class="flex items-center gap-2 font-medium">
                <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    <!-- USERS TABLE CARD -->
    <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
        @if($users->isEmpty())
            <div class="text-center py-12 space-y-3">
                <div class="w-16 h-16 rounded-3xl bg-slate-100 text-slate-400 mx-auto flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-700">Belum Ada Pengguna Lain</h4>
                <p class="text-xs text-slate-400 max-w-sm mx-auto">Tambahkan staf atau operator untuk memantau telemetri perangkat.</p>
            </div>
        @else
            <div class="overflow-x-auto rounded-2xl border border-slate-100">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-bold uppercase text-[10px] tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="py-3 px-4">Pengguna</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4 text-center">Peran (Role)</th>
                            <th class="py-3 px-4">Terdaftar Sejak</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach($users as $user)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-9 h-9 rounded-full bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center font-bold text-slate-700 text-xs flex-shrink-0">
                                            @if($user->image)
                                                <img src="{{ asset('storage/' . $user->image) }}" class="w-full h-full object-cover">
                                            @else
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            @endif
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-800 block">{{ $user->name }}</span>
                                            <span class="text-[10px] text-slate-400">{{ $user->phone ?? '-' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-slate-700">{{ $user->email }}</td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase font-mono {{ $user->role === 'admin' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $user->role ?? 'Staff' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-slate-500">
                                    {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('users.edit', $user) }}" class="w-7 h-7 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 flex items-center justify-center transition" title="Edit Akun">
                                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                                        </a>
                                        @if($user->id !== Auth::id())
                                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengguna ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-7 h-7 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center transition" title="Hapus Akun">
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
                {{ $users->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
