@extends('layouts.app')

@section('content')
<div class="w-full max-w-5xl mx-auto">
    <div class="flex flex-col xl:flex-row xl:items-center gap-8 xl:gap-12">
        <div class="w-full xl:w-1/2">
            <div class="text-center xl:text-left">
                <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-500 text-slate-900 shadow-sm mb-5 xl:mb-6">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-3">Selamat Datang</h1>
                <p class="text-base sm:text-lg text-slate-500 max-w-md mx-auto xl:mx-0">Masuk untuk melanjutkan ke dashboard sistem pramuka.</p>
            </div>
        </div>

        <div class="w-full xl:w-1/2">
            <div class="w-full max-w-md mx-auto bg-white rounded-2xl shadow-lg p-6 sm:p-8">
                <div class="text-center mb-8">
                    <div class="h-12 w-12 rounded-full bg-amber-100 flex items-center justify-center mx-auto mb-4">
                        <svg class="h-6 w-6 text-amber-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 mb-2">Login ke Akun</h2>
                    <p class="text-slate-500">Masuk dengan kredensial Anda</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf 
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                        <input type="password" name="password" required
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition shadow-sm">
                    </div>

                    <div>
                        <button type="submit"
                            class="w-full py-3 px-6 rounded-full bg-amber-600 text-white font-semibold hover:bg-amber-700 transition shadow-lg">
                            Masuk ke Dashboard
                        </button>
                    </div>

                    <div class="text-center text-sm">
                        <p class="text-slate-500">Belum punya akun?</p>
                        <a href="{{ route('register') }}" class="font-medium text-amber-600 hover:underline">Daftar akun baru</a>
                    </div>
                </form>
            </div>
        </div>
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