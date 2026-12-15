@extends('layouts.app')

@section('header', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
        <!-- Total Anggota -->
        <div class="rounded-2xl bg-white shadow-lg p-6 border-l-4 border-amber-600 hover:border-amber-500 transition">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-lg bg-amber-100 flex items-center justify-center text-amber-600 font-bold text-xl">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857"/></svg>
                </div>
                <div>
                    <div class="text-2xl font-bold text-slate-900">{{ $total_anggota }}</div>
                    <p class="text-slate-500 text-sm">Total Anggota</p>
                </div>
            </div>
        </div>

        <!-- Total Kegiatan -->
        <div class="rounded-2xl bg-white shadow-lg p-6 border-l-4 border-amber-600 hover:border-amber-500 transition">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-lg bg-amber-100 flex items-center justify-center text-amber-600 font-bold text-xl">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <div class="text-2xl font-bold text-slate-900">{{ $total_kegiatan }}</div>
                    <p class="text-slate-500 text-sm">Total Kegiatan</p>
                </div>
            </div>
        </div>

        <!-- Total Absensi -->
        <div class="rounded-2xl bg-white shadow-lg p-6 border-l-4 border-amber-600 hover:border-amber-500 transition">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-lg bg-amber-100 flex items-center justify-center text-amber-600 font-bold text-xl">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <div>
                    <div class="text-2xl font-bold text-slate-900">{{ $total_absensi }}</div>
                    <p class="text-slate-500 text-sm">Total Absensi</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Actions -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('anggota.index') }}" class="rounded-lg bg-white shadow-lg p-4 hover:bg-amber-50 transition duration-300 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-lg bg-amber-100 flex items-center justify-center text-amber-600 font-bold">A</div>
                <h3 class="font-medium text-slate-900">Data Anggota</h3>
            </div>
            <svg class="h-4 w-4 text-amber-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </a>
        <a href="{{ route('kegiatan.index') }}" class="rounded-lg bg-white shadow-lg p-4 hover:bg-amber-50 transition duration-300 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-lg bg-amber-100 flex items-center justify-center text-amber-600 font-bold">K</div>
                <h3 class="font-medium text-slate-900">Kegiatan</h3>
            </div>
            <svg class="h-4 w-4 text-amber-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </a>
        <a href="{{ route('absensi.index') }}" class="rounded-lg bg-white shadow-lg p-4 hover:bg-amber-50 transition duration-300 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-lg bg-amber-100 flex items-center justify-center text-amber-600 font-bold">A</div>
                <h3 class="font-medium text-slate-900">Absensi</h3>
            </div>
            <svg class="h-4 w-4 text-amber-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </a>
        <a href="{{ route('laporan.index') }}" class="rounded-lg bg-white shadow-lg p-4 hover:bg-amber-50 transition duration-300 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-lg bg-amber-100 flex items-center justify-center text-amber-600 font-bold">L</div>
                <h3 class="font-medium text-slate-900">Laporan</h3>
            </div>
            <svg class="h-4 w-4 text-amber-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    @auth
    <div class="mt-8 p-6 rounded-2xl bg-white shadow-lg max-w-2xl mx-auto">
        <h2 class="text-xl font-bold text-slate-900 mb-4">Selamat Datang, {{ auth()->user()->name }}</h2>
        <p class="text-slate-500">Anda berhasil login sebagai <strong>{{ auth()->user()?->role?->name ?? 'anggota' }}</strong>. Sistem ini dirancang untuk memudahkan pengelolaan seluruh kegiatan pramuka.</p>
        <div class="mt-6 pt-6 border-t border-slate-200">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full py-3 px-6 rounded-full bg-red-600 text-white font-semibold hover:bg-red-700 transition flex items-center justify-center">
                    <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-1a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </div>
    @else
        <p class="text-slate-500 text-center">Silakan login terlebih dahulu.</p>
    @endauth
</div>
@endsection
