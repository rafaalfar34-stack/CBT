@extends('layouts.app')

@section('header', 'Detail Laporan')

@section('content')
@php
    $userRole = auth()->user()?->role?->name ?? '';
    $isAdmin = $userRole === 'admin';
    $statusColors = [
        'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
        'disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'ditolak' => 'bg-red-100 text-red-800 border-red-200',
    ];
@endphp

<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-lg border border-slate-100">
    <div class="p-6">
        <div class="mb-6">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-2xl font-bold text-slate-900">{{ $laporan->judul_laporan }}</h2>
                <span class="shrink-0 px-2.5 py-1 rounded-md text-xs font-semibold border capitalize {{ $statusColors[$laporan->status] ?? $statusColors['pending'] }}">
                    {{ $laporan->status }}
                </span>
            </div>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-400">
                <span>Kegiatan: <strong class="text-slate-600">{{ $laporan->kegiatan->nama_kegiatan }}</strong></span>
                <span>Oleh: <strong class="text-slate-600">{{ $laporan->user->name }}</strong> ({{ $laporan->user->role->name ?? '-' }})</span>
                <span>{{ $laporan->created_at->translatedFormat('d M Y H:i') }}</span>
            </div>
        </div>

        <div class="text-slate-700 whitespace-pre-line mb-6 leading-relaxed">
            {{ $laporan->isi_laporan }}
        </div>

        @if($laporan->catatan_admin)
            <div class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm">
                <p class="font-bold text-slate-700 mb-1 flex items-center gap-2">
                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    Catatan / Keputusan Admin
                </p>
                <p class="text-slate-600">{{ $laporan->catatan_admin }}</p>
            </div>
        @endif

        @if($isAdmin && $laporan->status === 'pending')
            <div class="rounded-xl border border-indigo-200 bg-indigo-50 p-4">
                <p class="font-bold text-indigo-900 mb-3 text-sm">Form Verifikasi Laporan</p>
                <form method="POST" action="{{ route('laporan.verify', $laporan->id) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-indigo-800 mb-1">Catatan / Alasan (opsional)</label>
                        <textarea name="catatan_admin" rows="2"
                            class="w-full px-3 py-2 rounded-lg border border-indigo-300 focus:ring-2 focus:ring-indigo-500 outline-none text-sm resize-none bg-white"
                            placeholder="Tulis alasan atau catatan verifikasi..."></textarea>
                    </div>
                    <div class="flex items-center gap-3">
                        <button type="submit" name="status" value="disetujui"
                            class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition shadow-sm flex items-center gap-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Setujui
                        </button>
                        <button type="submit" name="status" value="ditolak"
                            class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-bold hover:bg-red-700 transition shadow-sm flex items-center gap-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Tolak
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>

    <div class="px-6 pb-6 pt-4 border-t border-slate-100 flex items-center gap-3">
        <a href="{{ route('laporan.index') }}"
            class="inline-block px-6 py-2.5 rounded-full bg-slate-200 text-slate-700 font-semibold hover:bg-slate-300 transition text-sm">Kembali</a>
        @if(($isAdmin || auth()->id() === $laporan->user_id) && in_array($laporan->status, ['pending', 'ditolak']))
            <a href="{{ route('laporan.edit', $laporan->id) }}"
               class="inline-block px-6 py-2.5 rounded-full bg-blue-50 text-blue-700 font-semibold hover:bg-blue-100 transition text-sm">Edit</a>
        @endif
    </div>
</div>
@endsection
