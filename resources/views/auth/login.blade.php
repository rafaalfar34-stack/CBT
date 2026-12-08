@extends('layouts.guest')

@section('content')
<div class="w-full max-w-4xl">
    <div class="flex flex-col lg:flex-row lg:gap-10">
    <div class="hidden lg:flex w-1/2 flex-col justify-center">
        <div class="mb-8">
            <div class="h-14 w-14 rounded-2xl bg-amber-500 flex items-center justify-center mb-5 shadow-sm">
                <svg class="h-7 w-7 text-slate-900" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2h2m2-4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2h2"/></svg>
            </div>
            <h1 class="text-4xl font-extrabold text-slate-900 mb-4">Selamat Datang</h1>
            <p class="text-lg text-slate-500">Masuk untuk melanjutkan ke dashboard sistem pramuka</p>
        </div>
    </div>

    <div class="w-full lg:w-1/2 p-6 sm:p-8 lg:p-10 bg-white rounded-2xl shadow-lg">
        <div class="text-center mb-8">
            <div class="h-12 w-12 rounded-full bg-amber-100 flex items-center justify-center mx-auto mb-4">
                <svg class="h-6 w-6 text-amber-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2h2m2-4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2h2"/></svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 mb-2">Login ke Akun</h2>
            <p class="text-slate-500">Masuk dengan kredensial pembina</p>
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