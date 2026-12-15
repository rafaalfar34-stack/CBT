@extends('layouts.app')

@section('title', 'Profil Saya')

@section('header', 'Profil & Pengaturan Akun')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Info User -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex items-center gap-6 shadow-sm">
        <div class="h-20 w-20 rounded-full bg-amber-100 flex items-center justify-center text-3xl font-bold text-amber-700">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div class="flex-1">
            <h2 class="text-2xl font-bold text-slate-900">{{ $user->name }}</h2>
            <p class="text-sm text-slate-500 mt-1">{{ $user->email }}</p>
            @php
                $profileRole = $user->role?->name ?? 'member';
            @endphp
            <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold uppercase {{ $profileRole === 'admin' ? 'bg-purple-100 text-purple-700' : ($profileRole === 'pembina' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700') }}">
                {{ $profileRole }}
            </span>
        </div>
        <div class="text-right hidden sm:block">
            <p class="text-xs text-slate-400">Bergabung sejak</p>
            <p class="font-medium text-slate-700">{{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}</p>
        </div>
    </div>

    <!-- Form Update Profil -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h3 class="text-lg font-bold text-slate-900 mb-4 border-b border-slate-100 pb-3">Update Informasi Profil</h3>
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none text-sm">
                </div>
            </div>
            <div class="pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-600 text-white font-semibold hover:bg-amber-700 transition shadow-sm text-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Form Ubah Password -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h3 class="text-lg font-bold text-slate-900 mb-4 border-b border-slate-100 pb-3">Keamanan Akun (Ganti Password)</h3>
        <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Password Saat Ini</label>
                <input type="password" name="current_password" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none text-sm">
                @error('current_password')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Password Baru</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none text-sm">
                </div>
            </div>
            <div class="pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800 transition shadow-sm text-sm">
                    Ubah Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection