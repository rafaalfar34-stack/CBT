@extends('layouts.app')

@section('title', 'Tambah Foto Galeri')

@section('header', 'Unggah Foto Galeri Kegiatan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
        <div class="mb-6 pb-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Unggah Dokumentasi Kegiatan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Unggah foto dokumentasi kegiatan pramuka langsung dari perangkat Anda.</p>
            </div>
            <a href="{{ route('galeri.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
                &larr; Kembali
            </a>
        </div>

        <form action="{{ route('galeri.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5" x-data="{ photoName: null, photoPreview: null }">
            @csrf

            <!-- Upload File Box with Preview -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">File Foto Dokumentasi <span class="text-red-500">*</span></label>
                
                <input type="file" name="gambar" id="gambar" accept="image/jpeg,image/png,image/jpg,image/webp" required class="hidden"
                    @change="
                        photoName = $event.target.files[0].name;
                        const reader = new FileReader();
                        reader.onload = (e) => { photoPreview = e.target.result; };
                        reader.readAsDataURL($event.target.files[0]);
                    ">

                <!-- Dropzone / Selector Area -->
                <div @click="document.getElementById('gambar').click()"
                     class="border-2 border-dashed rounded-2xl p-6 text-center cursor-pointer transition flex flex-col items-center justify-center min-h-[180px]"
                     :class="photoPreview ? 'border-amber-400 bg-amber-50/20' : 'border-slate-300 hover:border-amber-500 hover:bg-slate-50'">
                    
                    <!-- Preview Image -->
                    <template x-if="photoPreview">
                        <div class="relative w-full max-w-sm mx-auto">
                            <img :src="photoPreview" class="h-48 w-full object-cover rounded-xl shadow-sm border border-amber-200 mx-auto">
                            <p class="text-xs text-amber-800 font-medium mt-2 truncate" x-text="photoName"></p>
                            <span class="inline-block mt-1 text-xs text-amber-600 underline">Klik untuk ganti foto</span>
                        </div>
                    </template>

                    <!-- Placeholder icon & text -->
                    <template x-if="!photoPreview">
                        <div class="space-y-2">
                            <div class="mx-auto h-12 w-12 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="text-sm text-slate-600 font-medium">
                                <span class="text-amber-600 font-semibold hover:underline">Klik untuk pilih file foto</span> atau drag file ke sini
                            </div>
                            <p class="text-xs text-slate-400">Format: JPG, JPEG, PNG, WEBP (Maksimal 2MB)</p>
                        </div>
                    </template>
                </div>
                @error('gambar')
                    <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Judul -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Judul Kegiatan <span class="text-red-500">*</span></label>
                <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Apel Pembukaan Persami 2026" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm transition">
                @error('judul')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm transition bg-white">
                        <option value="Ekskul" {{ old('kategori') == 'Ekskul' ? 'selected' : '' }}>Ekskul Mingguan</option>
                        <option value="Kemah" {{ old('kategori') == 'Kemah' ? 'selected' : '' }}>Perkemahan / Persami</option>
                        <option value="Lomba" {{ old('kategori') == 'Lomba' ? 'selected' : '' }}>Lomba & Prestasi</option>
                        <option value="Upacara" {{ old('kategori') == 'Upacara' ? 'selected' : '' }}>Upacara & Pelantikan</option>
                        <option value="Bakti Sosial" {{ old('kategori') == 'Bakti Sosial' ? 'selected' : '' }}>Bakti Sosial</option>
                    </select>
                </div>

                <!-- Tanggal -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Kegiatan</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm transition bg-white">
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Keterangan / Cerita Singkat</label>
                <textarea name="deskripsi" rows="3" placeholder="Tuliskan catatan singkat mengenai foto ini..."
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm resize-none transition">{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex gap-3 pt-3">
                <button type="submit"
                    class="flex-1 py-2.5 px-6 rounded-xl bg-amber-600 text-white font-semibold hover:bg-amber-700 transition shadow-sm text-sm">
                    Unggah ke Galeri
                </button>
                <a href="{{ route('galeri.index') }}"
                    class="px-6 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 transition text-sm text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
