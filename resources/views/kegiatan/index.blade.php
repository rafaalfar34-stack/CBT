@extends('layouts.app')

@section('header', 'Data Kegiatan & Ekskul')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div class="w-full sm:max-w-md">
            <form method="GET" action="{{ route('kegiatan.index') }}">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kegiatan atau ekskul..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm transition">
                    <svg class="absolute left-3.5 top-3 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </form>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('kegiatan.create') }}"
               class="flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-600 text-white font-semibold hover:bg-amber-700 transition shadow-sm text-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                + Tambah Kegiatan
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-xs text-slate-600 uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">No</th>
                        <th class="px-5 py-3.5 font-semibold">Nama Kegiatan / Ekskul</th>
                        <th class="px-5 py-3.5 font-semibold">Kategori</th>
                        <th class="px-5 py-3.5 font-semibold">Tanggal</th>
                        <th class="px-5 py-3.5 font-semibold">Tempat</th>
                        <th class="px-5 py-3.5 font-semibold">Kuota</th>
                        <th class="px-5 py-3.5 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($kegiatan as $k)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-4 text-slate-400 font-medium">{{ $loop->iteration }}</td>
                            <td class="px-5 py-4 font-semibold text-slate-900">{{ $k->nama_kegiatan }}</td>
                            <td class="px-5 py-4">
                                @php
                                    $kat = strtolower($k->kategori ?? '');
                                    $badge = 'bg-slate-100 text-slate-700 border-slate-200';
                                    if (str_contains($kat, 'ekskul')) {
                                        $badge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                                    } elseif (str_contains($kat, 'kemah') || str_contains($kat, 'persami')) {
                                        $badge = 'bg-blue-50 text-blue-700 border-blue-200';
                                    } elseif (str_contains($kat, 'lomba')) {
                                        $badge = 'bg-purple-50 text-purple-700 border-purple-200';
                                    }
                                @endphp
                                <span class="px-2.5 py-1 rounded-md text-xs font-semibold border {{ $badge }}">
                                    {{ $k->kategori ?? 'Ekskul Rutin' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ date('d M Y', strtotime($k->tanggal_kegiatan)) }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $k->tempat ?? '-' }}</td>
                            <td class="px-5 py-4 text-slate-600 font-medium">{{ $k->kuota }} orang</td>
                            <td class="px-5 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('kegiatan.show', $k->id) }}"
                                       class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition">
                                        Detail
                                    </a>
                                    <a href="{{ route('kegiatan.edit', $k->id) }}"
                                       class="px-3 py-1 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('kegiatan.destroy', $k->id) }}"
                                          onsubmit="return confirm('Hapus kegiatan ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 text-xs font-semibold transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                                Belum ada data kegiatan atau ekskul.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">
            {{ $kegiatan->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection