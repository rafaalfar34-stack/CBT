@extends('layouts.app')

@section('content')
<div class="flex flex-col lg:flex-row items-center gap-8 py-24">
    <div class="w-full lg:w-1/2">
        <div class="text-center lg:text-left">
            <h1 class="text-5xl lg:text-6xl font-extrabold text-slate-900 mb-4">Sistem Informasi Pramuka</h1>
            <p class="text-lg text-slate-500 mb-8 max-w-lg mx-auto">Sistem modern untuk mengelola anggota, kegiatan, absensi, dan laporan Pramuka SMP.</p>
            @auth
                <a href="{{ url('dashboard') }}" class="inline-flex items-center gap-2 px-8 py-3 rounded-full bg-amber-600 text-white font-semibold hover:bg-amber-700 transition">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l10-10a2 2 0 012 0l-6 6m7-3a5 5 0 11-10 0 5 5 0 0110 0z"/></svg>
                    Mulai
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-8 py-3 rounded-full bg-slate-900 text-white font-semibold hover:bg-slate-800 transition">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2h2m2-4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2h2"/></svg>
                    Masuk
                </a>
            @endauth
        </div>
    </div>
    <div class="w-full lg:w-1/2 lg:pr-20">
        <div class="p-6 rounded-2xl bg-white shadow-lg max-w-md mx-auto">
            <h2 class="text-xl font-semibold text-slate-900 mb-4">Fitur Utama</h2>
            <ul class="space-y-3 text-left">
                <li class="flex items-start gap-3">
                    <div class="flex-shrink-0 h-5 w-5 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 font-bold">1</div>
                    <div>
                        <h3 class="font-medium text-slate-900">Pengelolaan Anggota</h3>
                        <p class="text-slate-500 text-sm">Daftar, edit, dan hapus anggota pramuka secara lengkap.</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <div class="flex-shrink-0 h-5 w-5 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 font-bold">2</div>
                    <div>
                        <h3 class="font-medium text-slate-900">Pengelolaan Kegiatan</h3>
                        <p class="text-slate-500 text-sm">Buat dan kelola kegiatan pramuka dengan kuota dan tempat.</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <div class="flex-shrink-0 h-5 w-5 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 font-bold">3</div>
                    <div>
                        <h3 class="font-medium text-slate-900">Absensi</h3>
                        <p class="text-slate-500 text-sm">Catat kehadiran, izin, sakit, atau alpha anggota per kegiatan.</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <div class="flex-shrink-0 h-5 w-5 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 font-bold">4</div>
                    <div>
                        <h3 class="font-medium text-slate-900">Laporan</h3>
                        <p class="text-slate-500 text-sm">Buat dan tampilkan laporan kegiatan kepada pembina.</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>

<div class="mt-16 lg:mt-0 grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="col-span-full lg:col-span-1">
        <div class="rounded-2xl bg-white shadow-lg overflow-hidden">
            <div class="p-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-semibold text-slate-900">Statistik</h3>
                <a href="{{ route('dashboard') }}" class="text-sm text-amber-600 hover:text-amber-500 font-medium">Lihat Semua</a>
            </div>
            <div class="grid grid-cols-3 gap-2 px-4 pb-4">
                <div>
                    <p class="text-3xl font-bold text-amber-600">{{ App\Models\Anggota::count() }}</p>
                    <p class="text-sm text-slate-500">Anggota</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-amber-600">{{ App\Models\Kegiatan::count() }}</p>
                    <p class="text-sm text-slate-500">Kegiatan</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-amber-600">{{ App\Models\Absensi::count() }}</p>
                    <p class="text-sm text-slate-500">Absensi</p>
                </div>
            </div>
        </div>
    </div>
    <div class="rounded-2xl bg-white shadow-lg overflow-hidden">
        <div class="p-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="font-semibold text-slate-900">Aktivitas Terbaru</h3>
        </div>
        <div class="p-4">
            @php $latestAbsensi = App\Models\Absensi::with(['anggota', 'kegiatan'])->latest('tanggal_absensi')->take(5)->get(); @endphp
            @if($latestAbsensi->isEmpty())
                <p class="text-slate-400 text-sm">Belum ada data absensi</p>
            @else
                <ul class="space-y-2 text-sm">
                    @foreach($latestAbsensi as $a)
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span class="font-medium">{{ $a->anggota->nama_lengkap }}</span>
                            <span class="text-slate-400"> ke {{$a->kegiatan->nama_kegiatan}} </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection