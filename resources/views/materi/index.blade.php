@extends('layouts.app')

@section('title', 'Materi Pramuka')

@section('header', 'Materi Pembelajaran Kepramukaan')

@php
    $userRole = auth()->user()?->role?->name;
    $canManageMateri = $userRole === 'admin';
@endphp

@section('content')
<div class="max-w-6xl mx-auto">
    @if($canManageMateri)
        <div class="mb-6 flex items-center justify-between">
            <p class="text-sm text-slate-500">Mode {{ ucfirst($userRole) }}: Anda dapat menambah, mengedit, atau menghapus materi di bawah ini.</p>
            <a href="{{ route('materi.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-600 text-white text-sm font-bold hover:bg-amber-700 transition shadow-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah Materi
            </a>
        </div>
    @endif

    <!-- Tab Navigation -->
    <div class="flex flex-wrap gap-2 mb-8">
        @foreach($materiList as $materi)
            <a href="{{ route('materi.index', ['tab' => $materi->slug]) }}"
               data-tab="{{ $materi->slug }}"
               class="tab-btn px-5 py-2.5 rounded-xl text-sm font-semibold transition shadow-sm
                      {{ $activeMateri->slug === $materi->slug ? 'bg-amber-600 text-white shadow-md' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                {{ $materi->judul }}
            </a>
        @endforeach
    </div>

    @if($activeMateri)
        <!-- Active Materi Content -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="h-12 w-12 rounded-xl bg-amber-100 flex items-center justify-center text-amber-700 shrink-0">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $activeMateri->icon }}"/></svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-lg font-bold text-slate-900 truncate">{{ $activeMateri->judul }}</h3>
                        <p class="text-sm text-slate-500 truncate">{{ $activeMateri->deskripsi_singkat }}</p>
                    </div>
                </div>

                @if($canManageMateri)
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('materi.edit', $activeMateri->id) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            Edit
                        </a>
                        <form method="POST" action="{{ route('materi.destroy', $activeMateri->id) }}"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus materi ini?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100 transition">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <div class="p-6 text-slate-700 leading-relaxed">
                {!! $activeMateri->konten !!}
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-400">
            <p class="text-base font-medium">Belum ada materi pramuka yang tersedia.</p>
            @if($canManageMateri)
                <p class="text-sm mt-2">Klik <strong>Tambah Materi</strong> untuk membuat materi pertama Anda.</p>
            @endif
        </div>
    @endif
</div>
@endsection
