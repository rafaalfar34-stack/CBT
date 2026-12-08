@extends('layouts.app')

@section('header', 'Detail Absensi')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow-lg p-6 border border-slate-100">
    <div class="space-y-4 text-sm">
        <div class="flex justify-between border-b border-slate-100 pb-2">
            <span class="text-slate-500">Nama Anggota</span>
            <span class="font-semibold text-slate-900">{{ $absensi->anggota->nama_lengkap }}</span>
        </div>
        <div class="flex justify-between border-b border-slate-100 pb-2">
            <span class="text-slate-500">No Anggota</span>
            <span class="font-semibold text-slate-900">{{ $absensi->anggota->no_anggota }}</span>
        </div>
        <div class="flex justify-between border-b border-slate-100 pb-2">
            <span class="text-slate-500">Kegiatan</span>
            <span class="font-semibold text-slate-900">{{ $absensi->kegiatan->nama_kegiatan }}</span>
        </div>
        <div class="flex justify-between border-b border-slate-100 pb-2">
            <span class="text-slate-500">Status</span>
            <span class="font-semibold capitalize text-slate-900">{{ $absensi->status }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-slate-500">Waktu</span>
            <span class="font-semibold text-slate-900">{{ date('d/m/Y H:i', strtotime($absensi->tanggal_absensi)) }}</span>
        </div>
    </div>
    <div class="pt-6 mt-6 border-t border-slate-100">
        <a href="{{ route('absensi.index') }}"
            class="inline-block px-6 py-2.5 rounded-full bg-slate-200 text-slate-700 font-semibold hover:bg-slate-300 transition text-sm">Kembali</a>
    </div>
</div>
@endsection