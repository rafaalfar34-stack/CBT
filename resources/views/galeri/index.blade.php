@extends('layouts.app')

@section('title', 'Galeri Kegiatan')

@section('header', 'Galeri Dokumentasi Pramuka')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Dokumentasi & Foto Kegiatan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Koleksi foto kegiatan kepramukaan, perkemahan, latihan rutin, dan prestasi.</p>
        </div>
        <a href="{{ route('galeri.create') }}"
           class="flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-600 text-white font-semibold hover:bg-amber-700 transition shadow-sm text-sm shrink-0">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Unggah Foto
        </a>
    </div>

    <!-- Gallery Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($galeri as $item)
            @php
                $imageUrl = $item->gambar 
                    ? (str_starts_with($item->gambar, 'http') ? $item->gambar : asset('storage/' . $item->gambar))
                    : 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?w=600&auto=format&fit=crop&q=80';
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition duration-200 group flex flex-col">
                <div class="relative aspect-video w-full overflow-hidden bg-slate-100">
                    <img src="{{ $imageUrl }}" alt="{{ $item->judul }}"
                         class="h-full w-full object-cover group-hover:scale-105 transition duration-300"
                         onerror="this.src='https://images.unsplash.com/photo-1510312305653-8ed496efae75?w=600&auto=format&fit=crop&q=80'">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-900/75 text-white backdrop-blur">
                        {{ $item->kategori }}
                    </span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 text-base mb-1 group-hover:text-amber-600 transition">{{ $item->judul }}</h3>
                        <p class="text-xs text-slate-500 line-clamp-2 mb-3">{{ $item->deskripsi ?? 'Dokumentasi kegiatan pramuka SMP.' }}</p>
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs text-slate-400">
                        <span>{{ $item->tanggal ? date('d M Y', strtotime($item->tanggal)) : $item->created_at->format('d M Y') }}</span>
                        @if((auth()->user()?->role?->name ?? '') === 'admin' || auth()->id() === $item->user_id)
                            <form method="POST" action="{{ route('galeri.destroy', $item->id) }}" onsubmit="return confirm('Hapus foto dokumentasi ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-medium">Hapus</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-white rounded-2xl border border-slate-200">
                <div class="mx-auto h-16 w-16 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-slate-600 font-semibold mb-1">Belum ada foto kegiatan di galeri</p>
                <p class="text-slate-400 text-xs mb-5">Unggah foto kegiatan pertama Anda untuk mengisi dokumentasi pramuka.</p>
                <a href="{{ route('galeri.create') }}" class="px-5 py-2.5 rounded-xl bg-amber-600 text-white font-semibold text-sm hover:bg-amber-700 transition shadow-sm">
                    Unggah Foto Pertama
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $galeri->links() }}
    </div>
</div>
@endsection
