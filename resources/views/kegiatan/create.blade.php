@extends('layouts.app')

@section('header', 'Tambah Kegiatan')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow-lg p-6 border border-slate-100">
    <form action="{{ route('kegiatan.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Kategori <span class="text-red-500">*</span></label>
            <select name="kategori" required
                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
                <option value="Ekskul Rutin">Ekskul Rutin</option>
                <option value="Lomba">Lomba</option>
                <option value="Perkemahan">Perkemahan</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Nama Kegiatan <span class="text-red-500">*</span></label>
            <input type="text" name="nama_kegiatan" required
                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Kegiatan <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_kegiatan" required
                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Tempat</label>
            <input type="text" name="tempat"
                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Kuota <span class="text-red-500">*</span></label>
            <input type="number" name="kuota" value="50" min="1" required
                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none resize-none"></textarea>
        </div>
        <div class="flex gap-3 pt-4">
            <button type="submit"
                class="flex-1 py-3 px-6 rounded-full bg-amber-600 text-white font-semibold hover:bg-amber-700 transition">
                Simpan
            </button>
            <a href="{{ route('kegiatan.index') }}"
                class="px-6 py-3 rounded-full bg-slate-200 text-slate-700 font-semibold hover:bg-slate-300 transition text-center">Batal</a>
        </div>
    </form>
</div>
@endsection