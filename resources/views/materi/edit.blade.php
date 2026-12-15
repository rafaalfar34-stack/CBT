@extends('layouts.app')

@section('title', 'Edit Materi Pramuka')
@section('header', 'Edit Materi Pramuka')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Edit Materi: {{ $materi->judul }}</h2>
            <p class="text-xs text-slate-500">Perbarui judul, deskripsi, atau isi materi pembelajaran.</p>
        </div>
        <a href="{{ route('materi.index', ['tab' => $materi->slug]) }}"
           class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200 transition">
            Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('materi.update', $materi->id) }}" class="p-6 space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul Materi <span class="text-red-500">*</span></label>
            <input type="text" name="judul" value="{{ old('judul', $materi->judul) }}" required
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Singkat <span class="text-red-500">*</span></label>
            <input type="text" name="deskripsi_singkat" value="{{ old('deskripsi_singkat', $materi->deskripsi_singkat) }}" required
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Ikon SVG Path (Opsional)</label>
            <input type="text" name="icon" value="{{ old('icon', $materi->icon) }}"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm font-mono">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Konten Materi (Mendukung HTML) <span class="text-red-500">*</span></label>
            <textarea name="konten" rows="14" required
                      class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm font-mono">{{ old('konten', $materi->konten) }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('materi.index', ['tab' => $materi->slug]) }}"
               class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-amber-600 text-white text-sm font-bold hover:bg-amber-700 shadow-sm transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
