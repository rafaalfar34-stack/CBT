@extends('layouts.app')

@section('header', 'Data Absensi Kegiatan & Ekskul')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Form Tambah Absensi Langsung -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 sm:p-6">
        <div class="flex items-center gap-2 mb-4">
            <div class="h-8 w-8 rounded-lg bg-amber-100 flex items-center justify-center text-amber-700 font-bold">
                ✓
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-900">Catat Kehadiran / Absensi</h3>
                <p class="text-xs text-slate-500">Pilih kegiatan (Ekskul/Lomba/Kemah), nama anggota, dan status kehadirannya.</p>
            </div>
        </div>

        <form action="{{ route('absensi.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kegiatan / Ekskul</label>
                <select name="kegiatan_id" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
                    <option value="">-- Pilih Kegiatan --</option>
                    @foreach($kegiatan as $k)
                        <option value="{{ $k->id }}" {{ request('kegiatan_id') == $k->id ? 'selected' : '' }}>
                            [{{ $k->kategori ?? 'Ekskul' }}] {{ $k->nama_kegiatan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Anggota Pramuka</label>
                <select name="anggota_id" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
                    <option value="">-- Pilih Anggota --</option>
                    @foreach(\App\Models\Anggota::all() as $a)
                        <option value="{{ $a->id }}">{{ $a->nama_lengkap }} ({{ $a->no_anggota }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Status Kehadiran</label>
                <select name="status" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-sm">
                    <option value="hadir">Hadir</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="alpha">Alpha (Tanpa Keterangan)</option>
                </select>
            </div>
            <div>
                <button type="submit"
                    class="w-full py-2.5 px-4 rounded-xl bg-amber-600 text-white font-semibold hover:bg-amber-700 transition shadow-sm text-sm">
                    Simpan ke Database
                </button>
            </div>
        </form>
    </div>

    <!-- Data Absensi Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-slate-900 text-base">Riwayat Absensi Terdaftar</h3>
                <p class="text-xs text-slate-500">Seluruh data absensi tersimpan di database SQLite.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if(auth()->user()?->role?->name === 'admin')
                    <!-- Export Excel Button (Admin) -->
                    <a href="{{ route('absensi.export.excel') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition shadow-sm">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Export Excel
                    </a>
                @endif
                <a href="{{ route('absensi.export') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200 transition">
                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak
                </a>
                <form method="GET" action="{{ route('absensi.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                    <select name="kegiatan_id" onchange="this.form.submit()"
                        class="w-full sm:w-auto px-3 py-1.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-amber-500 outline-none">
                        <option value="">-- Semua Kegiatan --</option>
                        @foreach($kegiatan as $k)
                            <option value="{{ $k->id }}" {{ request('kegiatan_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kegiatan }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-xs text-slate-600 uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">No</th>
                        <th class="px-5 py-3.5 font-semibold">Nama Anggota</th>
                        <th class="px-5 py-3.5 font-semibold">Kegiatan / Ekskul</th>
                        <th class="px-5 py-3.5 font-semibold">Kategori</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold">Waktu Pencatatan</th>
                        <th class="px-5 py-3.5 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($absensi as $ab)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-4 text-slate-400 font-medium">{{ $loop->iteration }}</td>
                            <td class="px-5 py-4 font-semibold text-slate-900">
                                {{ $ab->anggota->nama_lengkap ?? '-' }}
                                <div class="text-xs text-slate-400 font-normal">{{ $ab->anggota->no_anggota ?? '' }}</div>
                            </td>
                            <td class="px-5 py-4 text-slate-700 font-medium">
                                {{ $ab->kegiatan->nama_kegiatan ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-xs">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">
                                    {{ $ab->kegiatan->kategori ?? 'Ekskul' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $statusColors = [
                                        'hadir' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                        'izin' => 'bg-amber-100 text-amber-800 border-amber-200',
                                        'sakit' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        'alpha' => 'bg-red-100 text-red-800 border-red-200',
                                    ];
                                @endphp
                                <span class="inline-block px-2.5 py-1 rounded-md text-xs font-semibold capitalize border {{ $statusColors[$ab->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $ab->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-slate-500 text-xs">
                                {{ $ab->tanggal_absensi ? date('d M Y, H:i', strtotime($ab->tanggal_absensi)) : '-' }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                <form method="POST" action="{{ route('absensi.destroy', $ab->id) }}"
                                      onsubmit="return confirm('Hapus data absensi ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 text-red-600 hover:bg-red-50 rounded-lg text-xs font-semibold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                                Belum ada data absensi untuk kegiatan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">
            {{ $absensi->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection