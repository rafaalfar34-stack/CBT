@extends('layouts.app')

@section('title', 'Export Data Anggota')

@section('header', 'Export Data Anggota')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Export Data Anggota</h2>
            <p class="text-sm text-slate-500">Mengunduh data lengkap seluruh anggota pramuka.</p>
        </div>
        <a href="{{ route('anggota.index') }}"
           class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-semibold text-sm hover:bg-slate-200 transition">
            <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="p-6 border-b border-slate-100">
            <h3 class="font-bold text-slate-900">Data Anggota untuk Ekspor</h3>
            <p class="text-sm text-slate-500">Total: {{ $anggota->count() }} anggota</p>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-xs text-slate-600 uppercase border-b border-slate-100">
                        <tr>
                            <th class="px-4 py-3 font-semibold">No</th>
                            <th class="px-4 py-3 font-semibold">No Anggota</th>
                            <th class="px-4 py-3 font-semibold">Nama Lengkap</th>
                            <th class="px-4 py-3 font-semibold">Jenis Kelamin</th>
                            <th class="px-4 py-3 font-semibold">Role</th>
                            <th class="px-4 py-3 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($anggota as $a)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-4 py-4 text-slate-400 font-medium">{{ $loop->iteration }}</td>
                                <td class="px-4 py-4">
                                    <span class="px-2 py-1 rounded-md bg-amber-100 text-amber-700 text-xs font-medium">{{ $a->no_anggota }}</span>
                                </td>
                                <td class="px-4 py-4 text-slate-900 font-medium">{{ $a->nama_lengkap }}</td>
                                <td class="px-4 py-4">
                                    <span class="px-2 py-1 rounded-md text-xs font-medium {{ $a->jenis_kelamin === 'L' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                                        {{ $a->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-slate-500 text-sm">{{ $a->role->name ?? '-' }}</td>
                                <td class="px-4 py-4 text-center">
                                    <button onclick="window.print()" class="px-3 py-1 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 text-sm font-medium transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7l5 5m-5-5l5-5"/></svg>
                                        Print
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada data anggota.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection