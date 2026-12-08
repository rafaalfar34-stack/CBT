@extends('layouts.app')

@section('header', 'Data Laporan Kegiatan')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Banner Info / Filter -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Daftar Laporan Kegiatan</h2>
            <p class="text-sm text-slate-500">
                @if(auth()->user()->role->name === 'admin' || auth()->user()->role->name === 'pembina')
                    Mode Admin: Anda dapat memantau dan mengelola seluruh laporan yang dibuat oleh anggota/pembina.
                @else
                    Mode Member: Buat laporan kegiatan Anda dan pantau status laporan yang telah Anda kirimkan.
                @endif
            </p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('laporan.create') }}"
               class="flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-600 text-white font-semibold hover:bg-amber-700 transition shadow-sm text-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                + Buat Laporan Baru
            </a>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-xs text-slate-600 uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">No</th>
                        <th class="px-5 py-3.5 font-semibold">Judul Laporan</th>
                        <th class="px-5 py-3.5 font-semibold">Kegiatan</th>
                        <th class="px-5 py-3.5 font-semibold">Pembuat (Penulis)</th>
                        <th class="px-5 py-3.5 font-semibold">Tanggal</th>
                        <th class="px-5 py-3.5 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($laporan as $l)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-4 text-slate-400 font-medium">{{ $loop->iteration }}</td>
                            <td class="px-5 py-4 font-semibold text-slate-900">{{ $l->judul_laporan }}</td>
                            <td class="px-5 py-4 text-slate-600">
                                <span class="px-2.5 py-1 rounded-md bg-amber-50 text-amber-700 text-xs font-medium border border-amber-200">
                                    {{ $l->kegiatan->nama_kegiatan ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-medium text-slate-800">{{ $l->user->name ?? 'Anonim' }}</div>
                                <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[11px] font-semibold uppercase {{ ($l->user->role->name ?? '') === 'admin' ? 'bg-purple-100 text-purple-700' : (($l->user->role->name ?? '') === 'pembina' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700') }}">
                                    {{ $l->user->role->name ?? 'Member' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-slate-500 text-xs">{{ $l->created_at ? $l->created_at->translatedFormat('d M Y, H:i') : '-' }}</td>
                            <td class="px-5 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('laporan.show', $l->id) }}"
                                       class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition">
                                        Lihat
                                    </a>
                                    @if(auth()->user()->role->name === 'admin' || auth()->user()->role->name === 'pembina' || auth()->id() === $l->user_id)
                                        <a href="{{ route('laporan.edit', $l->id) }}"
                                           class="px-3 py-1 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold transition">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('laporan.destroy', $l->id) }}"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 text-xs font-semibold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-400">
                                Belum ada laporan kegiatan yang dikirimkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">
            {{ $laporan->links() }}
        </div>
    </div>
</div>
@endsection