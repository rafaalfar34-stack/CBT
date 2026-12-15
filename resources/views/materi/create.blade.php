@extends('layouts.app')

@section('title', 'Tambah Materi Pramuka')
@section('header', 'Tambah Materi Pramuka')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Materi Baru</h2>
            <p class="text-xs text-slate-500">Tambahkan materi pembelajaran kepramukaan baru.</p>
        </div>
        <a href="{{ route('materi.index') }}"
           class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200 transition">
            Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('materi.store') }}" class="p-6 space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul Materi <span class="text-red-500">*</span></label>
            <input type="text" name="judul" value="{{ old('judul') }}" required
                   placeholder="Contoh: Sandi Angka & Kompas"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Singkat <span class="text-red-500">*</span></label>
            <input type="text" name="deskripsi_singkat" value="{{ old('deskripsi_singkat') }}" required
                   placeholder="Ringkasan singkat mengenai isi materi..."
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Ikon SVG Path (Opsional)</label>
            <input type="text" name="icon" value="{{ old('icon') }}"
                   placeholder="Kosongkan untuk menggunakan ikon buku standar"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm font-mono">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Konten Materi (Mendukung HTML) <span class="text-red-500">*</span></label>
            <textarea name="konten" rows="12" required
                      placeholder="Tulis isi materi pembelajaran di sini. Anda dapat menggunakan tag HTML seperti <p>, <h4>, <ul>, <li>, <strong>..."
                      class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">{{ old('konten') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('materi.index') }}"
               class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-amber-600 text-white text-sm font-bold hover:bg-amber-700 shadow-sm transition">
                Simpan Materi
            </button>
        </div>
    </form>
</div>
@endsection
