@extends('layouts.app')

@section('header', 'Export Kegiatan')

@section('content')
<div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-slate-100">
    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
        <h3 class="text-lg font-bold text-slate-900">Data Kehadiran - {{ $kegiatan->nama_kegiatan }}</h3>
        <a href="{{ route('kegiatan.index') }}"
            class="px-4 py-2 rounded-full bg-slate-200 text-slate-700 font-semibold hover:bg-slate-300 transition text-sm">Kembali</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-xs text-slate-600 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-4 font-semibold">No Anggota</th>
                    <th class="px-4 py-4 font-semibold">Nama Lengkap</th>
                    <th class="px-4 py-4 font-semibold">Jenis Kelamin</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($anggota as $a)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-4 py-4 text-slate-600">{{ $a->no_anggota }}</td>
                        <td class="px-4 py-4 text-slate-900 font-medium">{{ $a->nama_lengkap }}</td>
                        <td class="px-4 py-4 text-slate-600">{{ $a->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-slate-400">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection