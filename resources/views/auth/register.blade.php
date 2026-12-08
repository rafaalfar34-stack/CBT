@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="flex flex-col lg:flex-row h-screen gap-8">
    <div class="w-full lg:w-1/2 lg:pr-12 lg:pt-20">
        <div class="text-center lg:text-left mb-8">
            <h1 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-4">Gabung dengan Kami</h1>
            <p class="text-lg text-slate-500">Buat akun pramuka untuk mulai berkembang bersama</p>
        </div>
    </div>

    <div class="w-full lg:w-1/2 p-8 lg:p-12 bg-white rounded-2xl shadow-lg max-w-md">
        <div class="text-center mb-8">
            <div class="h-12 w-12 rounded-full bg-amber-100 flex items-center justify-center mx-auto mb-4">
                <svg class="h-6 w-6 text-amber-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v-6a6 6 0 00-12 0v6m12 4h-3a2 2 0 01-2-2v-4a2 2 0 012-2h3a2 2 0 01-2 2v4a2 2 0 012 2h3zM9 9a3 3 0 006 0v6H9z"/></svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 mb-2">Daftar Akun Baru</h2>
            <p class="text-slate-500">Akun baru akan diberikan role <strong>Anggota</strong></p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                    class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition shadow-sm">
                @error('name')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition shadow-sm">
                @error('email')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition shadow-sm">
                @error('password')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                    class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition shadow-sm">
            </div>

            <div>
                <button type="submit"
                    class="w-full py-3 px-6 rounded-full bg-amber-600 text-white font-semibold hover:bg-amber-700 transition shadow-lg">
                    Buat Akun
                </button>
            </div>

            <div class="text-center text-sm">
                <p class="text-slate-500">Sudah punya akun?</p>
                <a href="{{ route('login') }}" class="font-medium text-amber-600 hover:underline">Login di sini</a>
            </div>
        </form>
    </div>
</div>

@if ($errors->any())
<div class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
    <p class="font-medium">Terjadi kesalahan:</p>
    <ul class="list-disc list-inside space-y-0.5">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@endsection
