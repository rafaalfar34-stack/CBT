@extends('layouts.app')

@section('header', 'Detail Laporan')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-lg p-6 border border-slate-100">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900 mb-2">{{ $laporan->judul_laporan }}</h2>
        <div class="flex items-center gap-4 text-xs text-slate-400">
            <span>Kegiatan: <strong>{{ $laporan->kegiatan->nama_kegiatan }}</strong></span>
            <span>Oleh: <strong>{{ $laporan->user->name }}</strong></span>
            <span>{{ $laporan->created_at->format('d M Y H:i') }}</span>
        </div>
    </div>
    <div class="prose max-w-none text-slate-700 whitespace-pre-line mb-6">
        {{ $laporan->isi_laporan }}
    </div>
    <div class="pt-4 border-t border-slate-100">
        <a href="{{ route('laporan.index') }}"
            class="inline-block px-6 py-2.5 rounded-full bg-slate-200 text-slate-700 font-semibold hover:bg-slate-300 transition text-sm">Kembali</a>
    </div>
</div>
@endsection