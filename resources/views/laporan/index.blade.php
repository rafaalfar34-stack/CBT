@extends('layouts.app')

@section('header', 'Data Laporan Kegiatan')

@section('content')
<div class="max-w-7xl mx-auto" x-data="laporanPage()">
    <!-- Banner Info / Filter -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Daftar Laporan Kegiatan</h2>
            <p class="text-sm text-slate-500">
                @if((auth()->user()?->role?->name ?? '') === 'admin')
                    Mode Admin: Anda dapat memantau, memverifikasi (setujui/tolak), dan mengelola seluruh laporan yang dibuat oleh anggota.
                @else
                    Mode Member: Buat laporan kegiatan Anda dan pantau status verifikasi dari admin.
                @endif
            </p>
        </div>
        <div class="flex flex-wrap gap-3 items-center">
            <!-- Status Filter -->
            <form method="GET" action="{{ route('laporan.index') }}" class="flex items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-medium focus:ring-2 focus:ring-amber-500 outline-none bg-white">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </form>
            <a href="{{ route('laporan.create') }}"
               class="flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-600 text-white font-semibold hover:bg-amber-700 transition shadow-sm text-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                + Buat Laporan Baru
            </a>
        </div>
    </div>

    <!-- Info Banner untuk Member -->
    @if((auth()->user()?->role?->name ?? '') === 'anggota')
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            <svg class="h-5 w-5 text-amber-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Laporan yang Anda buat akan melewati verifikasi admin sebelum dianggap selesai. Pantau status di kolom <strong>Status</strong>.</span>
        </div>
    @endif

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-xs text-slate-600 uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">No</th>
                        <th class="px-5 py-3.5 font-semibold">Judul Laporan</th>
                        <th class="px-5 py-3.5 font-semibold">Kegiatan</th>
                        <th class="px-5 py-3.5 font-semibold">Pembuat (Penulis)</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold">Tanggal</th>
                        <th class="px-5 py-3.5 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($laporan as $l)
                        @php
                            $userRole = auth()->user()?->role?->name ?? '';
                            $isAdmin = $userRole === 'admin';
                            $canManage = $isAdmin || auth()->id() === $l->user_id;
                            $statusColors = [
                                'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
                                'disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'ditolak' => 'bg-red-100 text-red-800 border-red-200',
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-4 text-slate-400 font-medium">{{ $loop->iteration }}</td>
                            <td class="px-5 py-4 font-semibold text-slate-900 max-w-xs">
                                <div class="truncate">{{ $l->judul_laporan }}</div>
                                @if($l->catatan_admin && $isAdmin)
                                    <div class="text-[11px] text-slate-400 mt-1 truncate" title="{{ $l->catatan_admin }}">Catatan: {{ $l->catatan_admin }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                <span class="px-2.5 py-1 rounded-md bg-amber-50 text-amber-700 text-xs font-medium border border-amber-200">
                                    {{ $l->kegiatan->nama_kegiatan ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-medium text-slate-800">{{ $l->user->name ?? 'Anonim' }}</div>
                                <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[11px] font-semibold uppercase {{ ($l->user->role->name ?? '') === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $l->user->role->name ?? 'Member' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-block px-2.5 py-1 rounded-md text-xs font-semibold border capitalize {{ $statusColors[$l->status] ?? $statusColors['pending'] }}">
                                    {{ $l->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-slate-500 text-xs whitespace-nowrap">{{ $l->created_at ? $l->created_at->translatedFormat('d M Y, H:i') : '-' }}</td>
                            <td class="px-5 py-4 text-center">
                                <div class="flex items-center justify-center gap-2 flex-wrap">
                                    <a href="{{ route('laporan.show', $l->id) }}"
                                       class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition">
                                        Lihat
                                    </a>

                                    @if($isAdmin && $l->status === 'pending')
                                        <button type="button"
                                                @click="openVerifikasi({{ $l->id }}, '{{ addslashes($l->judul_laporan) }}')"
                                                class="px-3 py-1 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 text-xs font-semibold transition shadow-sm">
                                            Verifikasi
                                        </button>
                                    @endif

                                    @if($canManage && in_array($l->status, ['pending', 'ditolak']))
                                        <a href="{{ route('laporan.edit', $l->id) }}"
                                           class="px-3 py-1 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold transition">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('laporan.destroy', $l->id) }}"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 text-xs font-semibold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @elseif($isAdmin)
                                        <form method="POST" action="{{ route('laporan.destroy', $l->id) }}"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 text-xs font-semibold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                                Belum ada laporan kegiatan yang ditampilkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">
            {{ $laporan->appends(request()->query())->links() }}
        </div>
    </div>

    <!-- Modal Verifikasi Laporan (Admin/Pembina) -->
    <div x-show="modalVerifikasi" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" aria-modal="true" role="dialog">
        <div class="absolute inset-0 bg-slate-900/50" @click="modalVerifikasi = false"></div>
        <div class="relative w-full max-w-md rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden" @click.stop>
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Verifikasi Laporan</h3>
                    <p class="text-xs text-slate-500 truncate" x-text="judulLaporan"></p>
                </div>
                <button type="button" @click="modalVerifikasi = false" class="h-9 w-9 rounded-lg hover:bg-slate-100 text-slate-500 flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" :action="verifikasiUrl" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Keputusan Verifikasi</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button"
                                @click="keputusan = 'disetujui'"
                                :class="keputusan === 'disetujui' ? 'border-emerald-500 bg-emerald-50 text-emerald-800' : 'border-slate-200 text-slate-500 hover:bg-slate-50'"
                                class="rounded-xl border px-4 py-3 text-sm font-semibold transition flex items-center justify-center gap-2">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Setujui
                        </button>
                        <button type="button"
                                @click="keputusan = 'ditolak'"
                                :class="keputusan === 'ditolak' ? 'border-red-500 bg-red-50 text-red-800' : 'border-slate-200 text-slate-500 hover:bg-slate-50'"
                                class="rounded-xl border px-4 py-3 text-sm font-semibold transition flex items-center justify-center gap-2">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Tolak
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Catatan / Alasan (opsional)</label>
                    <textarea name="catatan_admin" rows="3"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm resize-none"
                        placeholder="Tulis catatan untuk anggota terkait verifikasi ini..."></textarea>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="modalVerifikasi = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" :disabled="!keputusan"
                            :class="keputusan === 'ditolak' ? 'bg-red-600 hover:bg-red-700' : 'bg-emerald-600 hover:bg-emerald-700'"
                            class="px-5 py-2.5 rounded-xl text-white text-sm font-bold shadow-sm disabled:opacity-50 disabled:cursor-not-allowed transition">
                        <span x-text="keputusan === 'ditolak' ? 'Tolak Laporan' : 'Setujui Laporan'">Putuskan</span>
                    </button>
                </div>
                <input type="hidden" name="status" :value="keputusan">
            </form>
        </div>
    </div>
</div>

<script>
    function laporanPage() {
        const baseUrl = @json(url('laporan'));
        return {
            modalVerifikasi: false,
            judulLaporan: '',
            verifikasiUrl: '',
            keputusan: '',
            openVerifikasi(id, judul) {
                this.judulLaporan = judul;
                this.verifikasiUrl = baseUrl + '/' + id + '/verify';
                this.keputusan = '';
                this.modalVerifikasi = true;
            },
        }
    }
</script>
@endsection
