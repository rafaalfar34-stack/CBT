<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::with(['kegiatan', 'user.role']);

        if ($request->has('kegiatan_id') && $request->kegiatan_id != '') {
            $query->where('kegiatan_id', $request->kegiatan_id);
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Jika user bukan admin, tampilkan hanya laporan milik sendiri
        $role = auth()->user()->role->name ?? 'anggota';
        if ($role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        $laporan = $query->latest()->paginate(10);
        $kegiatan = Kegiatan::all();

        return view('laporan.index', compact('laporan', 'kegiatan'));
    }

    public function create()
    {
        $kegiatan = Kegiatan::all();

        return view('laporan.create', compact('kegiatan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kegiatan_id' => 'required|exists:kegiatan,id',
            'judul_laporan' => 'required|string|max:255',
            'isi_laporan' => 'required|string',
        ]);

        $isAdmin = (auth()->user()->role->name ?? '') === 'admin';
        $validated['user_id'] = Auth::id();
        $validated['status'] = $isAdmin ? 'disetujui' : 'pending';

        Laporan::create($validated);

        $message = $isAdmin
            ? 'Laporan berhasil ditambahkan.'
            : 'Laporan berhasil dikirim dan sedang menunggu verifikasi admin.';

        return redirect()->route('laporan.index')->with('success', $message);
    }

    public function show($id)
    {
        $laporan = Laporan::with(['kegiatan', 'user.role'])->findOrFail($id);

        if ((auth()->user()->role->name ?? '') !== 'admin' && $laporan->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        return view('laporan.show', compact('laporan'));
    }

    public function edit($id)
    {
        $laporan = Laporan::findOrFail($id);
        $isAdmin = (auth()->user()->role->name ?? '') === 'admin';

        if (! $isAdmin && $laporan->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        if ($laporan->status === 'disetujui' && ! $isAdmin) {
            return redirect()->route('laporan.index')->with('error', 'Laporan yang sudah disetujui tidak dapat diubah.');
        }

        $kegiatan = Kegiatan::all();

        return view('laporan.edit', compact('laporan', 'kegiatan'));
    }

    public function update(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);
        $isAdmin = (auth()->user()->role->name ?? '') === 'admin';

        if (! $isAdmin && $laporan->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        if ($laporan->status === 'disetujui' && ! $isAdmin) {
            return redirect()->route('laporan.index')->with('error', 'Laporan yang sudah disetujui tidak dapat diubah.');
        }

        $validated = $request->validate([
            'kegiatan_id' => 'required|exists:kegiatan,id',
            'judul_laporan' => 'required|string|max:255',
            'isi_laporan' => 'required|string',
        ]);

        // Jika member mengedit laporan yang sebelumnya ditolak, kembalikan status ke pending untuk verifikasi ulang
        if (! $isAdmin) {
            $validated['status'] = 'pending';
            $validated['catatan_admin'] = null;
        }

        $laporan->update($validated);

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function verify(Request $request, $id)
    {
        if ((auth()->user()->role->name ?? '') !== 'admin') {
            abort(403, 'Hanya admin yang dapat memverifikasi laporan.');
        }

        $laporan = Laporan::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        $laporan->update($validated);

        $statusText = $validated['status'] === 'disetujui' ? 'disetujui' : 'ditolak';

        return redirect()->back()->with('success', "Laporan \"{$laporan->judul_laporan}\" berhasil {$statusText}.");
    }

    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);
        $isAdmin = (auth()->user()->role->name ?? '') === 'admin';

        if (! $isAdmin && $laporan->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        $laporan->delete();

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus.');
    }

    public function export()
    {
        $query = Laporan::with(['kegiatan', 'user']);
        if ((auth()->user()->role->name ?? '') !== 'admin') {
            $query->where('user_id', auth()->id());
        }
        $laporan = $query->get();

        return view('laporan.export', compact('laporan'));
    }
}
