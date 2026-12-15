@extends('layouts.app')

@section('title', 'Data Anggota')
@section('header', 'Manajemen Anggota Pramuka')

@section('content')
<div class="space-y-6" x-data="anggotaPage()" x-init="init()">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900">Daftar Anggota</h2>
            <p class="text-sm text-slate-500">Kelola informasi seluruh anggota pramuka gugus depan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <button @click="openTambah()"
                class="inline-flex items-center gap-2 rounded-full bg-amber-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-amber-200 hover:bg-amber-700 transition">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah Anggota
            </button>

            @if(auth()->user()?->role?->name === 'admin')
                <!-- Import Excel Button -->
                <button @click="modalImport = true"
                    class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-emerald-700 transition">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Import Excel
                </button>

                <!-- Export Excel Button -->
                <a href="{{ route('anggota.export.excel') }}"
                    class="inline-flex items-center gap-2 rounded-full bg-emerald-50 border border-emerald-200 px-4 py-2.5 text-sm font-bold text-emerald-700 shadow-sm hover:bg-emerald-100 transition">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Export Excel
                </a>
            @endif

            <!-- Print / View Export -->
            <a href="{{ route('anggota.export') }}"
                class="inline-flex items-center gap-2 rounded-full bg-white border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak / Print
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="p-4 border-b border-slate-100 bg-slate-50/50">
            <form action="{{ route('anggota.index') }}" method="GET" class="relative max-w-sm">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama atau nomor anggota..."
                    class="w-full rounded-xl border border-slate-200 bg-white py-2 pl-10 pr-4 text-sm outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition shadow-sm">
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Anggota</th>
                        <th class="px-6 py-4">Nomor Anggota</th>
                        <th class="px-6 py-4">Jabatan/Role</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($anggota as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 shrink-0 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-bold border border-amber-200">
                                    {{ strtoupper(substr($item->nama_lengkap, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-900 truncate">{{ $item->nama_lengkap }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $item->email ?? 'Tidak ada email' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-mono text-xs font-semibold text-slate-600 bg-slate-100 px-2 py-1 rounded">
                                {{ $item->no_anggota }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full {{ ($item->role->name ?? '') === 'pembina' ? 'bg-blue-500' : 'bg-emerald-500' }}"></span>
                                <span class="font-medium text-slate-700 capitalize">{{ $item->role->name ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700">Aktif</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <!-- Detail Button -->
                                <button type="button" title="Lihat Detail" @click="openDetail({{ $item->id }})"
                                    class="h-8 w-8 rounded-lg border border-slate-200 bg-white flex items-center justify-center text-slate-500 hover:bg-slate-50 hover:text-slate-900 shadow-sm transition">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>

                                <!-- Edit Button -->
                                <button type="button" title="Edit Data" @click="openEdit({{ $item->id }})"
                                    class="h-8 w-8 rounded-lg border border-slate-200 bg-white flex items-center justify-center text-blue-500 hover:bg-blue-50 hover:text-blue-700 shadow-sm transition">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                </button>

                                <!-- Delete Button -->
                                <form action="{{ route('anggota.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus Data"
                                        class="h-8 w-8 rounded-lg border border-slate-200 bg-white flex items-center justify-center text-red-500 hover:bg-red-50 hover:text-red-700 shadow-sm transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-slate-400">
                                <svg class="h-12 w-12 mb-3 opacity-20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <p class="text-sm font-medium">Belum ada data anggota ditemukan.</p>
                                <button type="button" @click="openTambah()" class="mt-4 text-xs font-bold text-amber-600 hover:underline">Tambah data pertama Anda</button>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($anggota->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $anggota->links() }}
        </div>
        @endif
    </div>

    <!-- Modal Tambah -->
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" aria-modal="true" role="dialog">
        <div class="absolute inset-0 bg-slate-900/50" @click="modalTambah = false"></div>
        <div class="relative w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden" @click.stop>
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Tambah Anggota</h3>
                    <p class="text-xs text-slate-500">Isi data anggota baru.</p>
                </div>
                <button type="button" @click="modalTambah = false" class="h-9 w-9 rounded-lg hover:bg-slate-100 text-slate-500 flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('anggota.store') }}" class="p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">No. Anggota <span class="text-red-500">*</span></label>
                        <input type="text" name="no_anggota" value="{{ old('no_anggota') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Role / Jabatan <span class="text-red-500">*</span></label>
                        <select name="role_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm bg-white">
                            <option value="">-- Pilih Role --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <select name="jenis_kelamin" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm bg-white">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Lahir <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">No. Telepon <span class="text-red-500">*</span></label>
                        <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Alamat <span class="text-red-500">*</span></label>
                        <textarea name="alamat" rows="3" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">{{ old('alamat') }}</textarea>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="modalTambah = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 text-white text-sm font-bold hover:bg-amber-700 shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Detail -->
    <div x-show="modalDetail" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" aria-modal="true" role="dialog">
        <div class="absolute inset-0 bg-slate-900/50" @click="modalDetail = false"></div>
        <div class="relative w-full max-w-xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden" @click.stop>
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Detail Anggota</h3>
                    <p class="text-xs text-slate-500">Informasi lengkap anggota.</p>
                </div>
                <button type="button" @click="modalDetail = false" class="h-9 w-9 rounded-lg hover:bg-slate-100 text-slate-500 flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6">
                <template x-if="loadingDetail">
                    <p class="text-sm text-slate-500">Memuat data...</p>
                </template>
                <template x-if="!loadingDetail && detail">
                    <div class="space-y-4">
                        <div class="flex items-center gap-4 pb-4 border-b border-slate-100">
                            <div class="h-14 w-14 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-xl border border-amber-200" x-text="(detail.nama_lengkap || 'U').charAt(0).toUpperCase()"></div>
                            <div>
                                <div class="text-lg font-bold text-slate-900" x-text="detail.nama_lengkap"></div>
                                <div class="text-sm text-slate-500" x-text="detail.email || 'Tidak ada email'"></div>
                            </div>
                        </div>
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-slate-500">No. Anggota</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5" x-text="detail.no_anggota || '-'"></dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">Role / Jabatan</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5 capitalize" x-text="detail.role ? detail.role.name : '-'"></dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">Jenis Kelamin</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5" x-text="detail.jenis_kelamin === 'L' ? 'Laki-laki' : (detail.jenis_kelamin === 'P' ? 'Perempuan' : '-')"></dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">Tanggal Lahir</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5" x-text="formatDate(detail.tanggal_lahir)"></dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">No. Telepon</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5" x-text="detail.no_telepon || '-'"></dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-slate-500">Alamat</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5" x-text="detail.alamat || '-'"></dd>
                            </div>
                        </dl>
                    </div>
                </template>
                <div class="mt-6 flex justify-end">
                    <button type="button" @click="modalDetail = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div x-show="modalEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" aria-modal="true" role="dialog">
        <div class="absolute inset-0 bg-slate-900/50" @click="modalEdit = false"></div>
        <div class="relative w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden" @click.stop>
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Edit Anggota</h3>
                    <p class="text-xs text-slate-500">Perbarui data anggota.</p>
                </div>
                <button type="button" @click="modalEdit = false" class="h-9 w-9 rounded-lg hover:bg-slate-100 text-slate-500 flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <template x-if="loadingEdit">
                <div class="p-6 text-sm text-slate-500">Memuat data...</div>
            </template>
            <form x-show="!loadingEdit" method="POST" :action="editAction" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lengkap" x-model="form.nama_lengkap" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">No. Anggota <span class="text-red-500">*</span></label>
                        <input type="text" name="no_anggota" x-model="form.no_anggota" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Role / Jabatan <span class="text-red-500">*</span></label>
                        <select name="role_id" x-model="form.role_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm bg-white">
                            <option value="">-- Pilih Role --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <select name="jenis_kelamin" x-model="form.jenis_kelamin" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm bg-white">
                            <option value="">-- Pilih --</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Lahir <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_lahir" x-model="form.tanggal_lahir" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">No. Telepon <span class="text-red-500">*</span></label>
                        <input type="text" name="no_telepon" x-model="form.no_telepon" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                        <input type="email" name="email" x-model="form.email" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Alamat <span class="text-red-500">*</span></label>
                        <textarea name="alamat" rows="3" x-model="form.alamat" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm"></textarea>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="modalEdit = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 text-white text-sm font-bold hover:bg-amber-700 shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Import Excel -->
    <div x-show="modalImport" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" aria-modal="true" role="dialog">
        <div class="absolute inset-0 bg-slate-900/50" @click="modalImport = false"></div>
        <div class="relative w-full max-w-lg rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden" @click.stop>
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Import Data Anggota (Excel/CSV)</h3>
                    <p class="text-xs text-slate-500">Upload file .xlsx atau .csv dengan format kolom sesuai template.</p>
                </div>
                <button type="button" @click="modalImport = false" class="h-9 w-9 rounded-lg hover:bg-slate-100 text-slate-500 flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <a href="{{ route('anggota.download.template') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 text-sm font-semibold hover:bg-emerald-100 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Download Template Import
                </a>

                <form method="POST" action="{{ route('anggota.import') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">File Excel / CSV <span class="text-red-500">*</span></label>
                        <input type="file" name="file" accept=".xlsx,.csv,.txt" required
                               class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-emerald-600 file:text-white file:font-semibold hover:file:bg-emerald-700 file:cursor-pointer cursor-pointer">
                        <p class="mt-2 text-[11px] text-slate-400">Kolom yang didukung: <code class="font-mono bg-slate-100 px-1.5 py-0.5 rounded">no_anggota</code>, <code class="font-mono bg-slate-100 px-1.5 py-0.5 rounded">nama_lengkap</code>, <code class="font-mono bg-slate-100 px-1.5 py-0.5 rounded">role</code>, <code class="font-mono bg-slate-100 px-1.5 py-0.5 rounded">jenis_kelamin</code> (L/P), <code class="font-mono bg-slate-100 px-1.5 py-0.5 rounded">tanggal_lahir</code>, <code class="font-mono bg-slate-100 px-1.5 py-0.5 rounded">no_telepon</code>, <code class="font-mono bg-slate-100 px-1.5 py-0.5 rounded">email</code>, <code class="font-mono bg-slate-100 px-1.5 py-0.5 rounded">alamat</code>. Baris dengan <strong>No Anggota</strong> yang sudah ada akan diperbarui.</p>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" @click="modalImport = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 shadow-sm">Proses Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function anggotaPage() {
        return {
            modalTambah: false,
            modalDetail: false,
            modalEdit: false,
            modalImport: false,
            loadingDetail: false,
            loadingEdit: false,
            detail: null,
            editAction: '',
            form: {
                nama_lengkap: '',
                no_anggota: '',
                role_id: '',
                jenis_kelamin: '',
                tanggal_lahir: '',
                no_telepon: '',
                email: '',
                alamat: '',
            },
            init() {
                // Buka modal tambah otomatis jika ada error validasi dari submit tambah
                @if($errors->any() && old('nama_lengkap') && !old('_method'))
                    this.modalTambah = true;
                @endif
            },
            openTambah() {
                this.modalTambah = true;
            },
            async openDetail(id) {
                this.modalDetail = true;
                this.loadingDetail = true;
                this.detail = null;
                try {
                    const res = await fetch(`{{ url('anggota') }}/${id}`, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    this.detail = await res.json();
                } catch (e) {
                    this.detail = { nama_lengkap: 'Gagal memuat data', email: '', no_anggota: '-', role: null, jenis_kelamin: '', tanggal_lahir: '', no_telepon: '-', alamat: '-' };
                } finally {
                    this.loadingDetail = false;
                }
            },
            async openEdit(id) {
                this.modalEdit = true;
                this.loadingEdit = true;
                try {
                    const res = await fetch(`{{ url('anggota') }}/${id}`, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const data = await res.json();
                    this.form.nama_lengkap = data.nama_lengkap || '';
                    this.form.no_anggota = data.no_anggota || '';
                    this.form.role_id = data.role_id ? String(data.role_id) : '';
                    this.form.jenis_kelamin = data.jenis_kelamin || '';
                    this.form.tanggal_lahir = this.normalizeDate(data.tanggal_lahir);
                    this.form.no_telepon = data.no_telepon || '';
                    this.form.email = data.email || '';
                    this.form.alamat = data.alamat || '';
                    this.editAction = `{{ url('anggota') }}/${id}`;
                } catch (e) {
                    alert('Gagal memuat data anggota untuk diedit.');
                    this.modalEdit = false;
                } finally {
                    this.loadingEdit = false;
                }
            },
            normalizeDate(value) {
                if (!value) return '';
                // handle "YYYY-MM-DD" or "YYYY-MM-DDTHH:mm:ss..."
                return String(value).substring(0, 10);
            },
            formatDate(value) {
                if (!value) return '-';
                const d = new Date(value);
                if (Number.isNaN(d.getTime())) return this.normalizeDate(value);
                return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
            }
        }
    }
</script>
@endsection
