@extends('layouts.app')

@section('header', 'Export Laporan')

@section('content')
<div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-slate-100">
    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
        <h3 class="text-lg font-bold text-slate-900">Export Laporan Kegiatan</h3>
        <a href="{{ route('laporan.index') }}"
            class="px-4 py-2 rounded-full bg-slate-200 text-slate-700 font-semibold hover:bg-slate-300 transition text-sm">Kembali</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-xs text-slate-600 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-4 font-semibold">Judul Laporan</th>
                    <th class="px-4 py-4 font-semibold">Kegiatan</th>
                    <th class="px-4 py-4 font-semibold">Pembuat</th>
                    <th class="px-4 py-4 font-semibold">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($laporan as $l)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-4 py-4 text-slate-900 font-medium">{{ $l->judul_laporan }}</td>
                        <td class="px-4 py-4 text-slate-500 text-sm">{{ $l->kegiatan->nama_kegiatan }}</td>
                        <td class="px-4 py-4 text-slate-500 text-sm">{{ $l->user->name }}</td>
                        <td class="px-4 py-4 text-slate-500 text-sm">{{ $l->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection