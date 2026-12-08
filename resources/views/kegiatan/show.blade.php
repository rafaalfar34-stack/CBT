@extends('layouts.app')

@section('header', 'Detail Kegiatan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-slate-100">
        <h2 class="text-2xl font-bold text-slate-900 mb-2">{{ $kegiatan->nama_kegiatan }}</h2>
        <div class="grid grid-cols-2 gap-4 text-sm text-slate-600 my-4 bg-slate-50 p-4 rounded-xl">
            <div>Kategori: <strong>{{ $kegiatan->kategori ?? 'Ekskul Rutin' }}</strong></div>
            <div>Tanggal: <strong>{{ date('d F Y', strtotime($kegiatan->tanggal_kegiatan)) }}</strong></div>
            <div>Tempat: <strong>{{ $kegiatan->tempat ?? '-' }}</strong></div>
            <div>Kuota: <strong>{{ $kegiatan->kuota }}</strong></div>
        </div>
        <div class="prose max-w-none text-slate-700">
            <h3 class="text-base font-semibold text-slate-800 mb-1">Deskripsi</h3>
            <p>{{ $kegiatan->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-slate-100">
        <div class="p-6 border-b border-slate-100 font-bold text-slate-900">Daftar Anggota</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-xs text-slate-600 uppercase border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-4 font-semibold">Nama</th>
                        <th class="px-4 py-4 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($kegiatan->anggota as $a)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-4 text-slate-900">{{ $a->nama_lengkap }}</td>
                            <td class="px-4 py-4 text-sm capitalize font-medium text-slate-600">{{ $a->pivot->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-4 py-4 text-center text-slate-400">Belum ada anggota.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection