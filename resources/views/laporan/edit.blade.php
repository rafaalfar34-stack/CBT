@extends('layouts.app')

@section('header', 'Edit Laporan')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow-lg p-6 border border-slate-100">
    <form action="{{ route('laporan.update', $laporan->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Kegiatan <span class="text-red-500">*</span></label>
            <select name="kegiatan_id" required
                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
                <option value="">Pilih Kegiatan</option>
                @foreach($kegiatan as $k)
                    <option value="{{ $k->id }}" {{ $laporan->kegiatan_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kegiatan }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Judul Laporan <span class="text-red-500">*</span></label>
            <input type="text" name="judul_laporan" value="{{ $laporan->judul_laporan }}" required
                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Isi Laporan <span class="text-red-500">*</span></label>
            <textarea name="isi_laporan" rows="5" required
                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none resize-none">{{ $laporan->isi_laporan }}</textarea>
        </div>
        <div class="flex gap-3 pt-4">
            <button type="submit"
                class="flex-1 py-3 px-6 rounded-full bg-amber-600 text-white font-semibold hover:bg-amber-700 transition">
                Perbarui
            </button>
            <a href="{{ route('laporan.index') }}"
                class="px-6 py-3 rounded-full bg-slate-200 text-slate-700 font-semibold hover:bg-slate-300 transition text-center">Batal</a>
        </div>
    </form>
</div>
@endsection