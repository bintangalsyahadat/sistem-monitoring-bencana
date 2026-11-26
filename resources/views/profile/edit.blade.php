@extends('layouts.app')

@section('title', 'Edit Profil - SIMBANA')
@section('page-title', 'Edit Profil Pengguna')
@section('page-subtitle', 'Perbarui informasi identitas, nomor kontak, dan kata sandi akun.')

@section('content')
<div class="space-y-6">

    <!-- TOP HEADER -->
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('profile.show') }}" class="w-9 h-9 rounded-2xl bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 soft-card-shadow flex items-center justify-center transition" title="Kembali ke Profil">
                <i class="fa-solid fa-arrow-left text-xs"></i>
            </a>
            <div>
                <h2 class="text-xl font-bold text-slate-800">Edit Profil & Pengaturan Akun</h2>
                <p class="text-xs text-slate-400 mt-0.5">Kelola data profil dan keamanan kata sandi Anda.</p>
            </div>
        </div>
    </div>

    <!-- FLASH MESSAGES -->
    @if(session('status') === 'profile-updated' || session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
            <div class="flex items-center gap-2 font-medium">
                <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                <span>Profil berhasil diperbarui.</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- LEFT COLUMN (8 COLS): FORM EDIT PROFIL & FOTO -->
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-5">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Informasi Pribadi</h3>
                    <p class="text-xs text-slate-400">Perbarui nama lengkap, alamat email, dan nomor telepon aktif.</p>
                </div>

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <!-- Photo Upload -->
                    <div class="flex items-center space-x-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-16 h-16 rounded-full overflow-hidden bg-slate-200 flex-shrink-0 flex items-center justify-center font-bold text-slate-600 text-lg border-2 border-sage-500">
                            @if($user->image)
                                <img id="profilePreview" src="{{ asset('storage/' . $user->image) }}" class="w-full h-full object-cover">
                            @else
                                <span id="profileInitial">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            @endif
                        </div>
                        <div class="space-y-1">
                            <label class="block font-semibold text-slate-700">Foto Profil</label>
                            <input type="file" name="image" id="imageInput" accept="image/*" class="text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-semibold file:bg-sage-600 file:text-white hover:file:bg-sage-700 cursor-pointer">
                            <span class="text-[10px] text-slate-400 block">Maksimal 2MB (JPG, PNG)</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                            @error('name') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 font-mono focus:border-sage-500 focus:outline-none">
                            @error('email') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08123456789" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                            @error('phone') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Zona Waktu</label>
                            <select name="timezone" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none font-semibold">
                                <option value="Asia/Jakarta" {{ old('timezone', $user->timezone) == 'Asia/Jakarta' ? 'selected' : '' }}>Asia/Jakarta (WIB)</option>
                                <option value="Asia/Makassar" {{ old('timezone', $user->timezone) == 'Asia/Makassar' ? 'selected' : '' }}>Asia/Makassar (WITA)</option>
                                <option value="Asia/Jayapura" {{ old('timezone', $user->timezone) == 'Asia/Jayapura' ? 'selected' : '' }}>Asia/Jayapura (WIT)</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block font-semibold text-slate-700 mb-1">Alamat Lengkap</label>
                            <textarea name="full_address" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">{{ old('full_address', $user->full_address) }}</textarea>
                        </div>
                    </div>

                    <div class="pt-3 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white font-semibold transition soft-card-shadow flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- RIGHT COLUMN (4 COLS): UBAH KATA SANDI -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-3xl p-6 soft-card-shadow border border-slate-100 space-y-4">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Keamanan Sandi</h3>
                    <p class="text-xs text-slate-400">Pastikan akun menggunakan kata sandi yang kuat.</p>
                </div>

                <form method="POST" action="{{ route('password.update') }}" class="space-y-3.5 text-xs">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kata Sandi Saat Ini</label>
                        <input type="password" name="current_password" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                        @error('current_password', 'updatePassword') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
                        <input type="password" name="password" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                        @error('password', 'updatePassword') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Konfirmasi Sandi Baru</label>
                        <input type="password" name="password_confirmation" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:border-sage-500 focus:outline-none">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-2.5 rounded-2xl bg-slate-800 hover:bg-slate-900 text-white font-semibold transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-key"></i> Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

</div>
@endsection
