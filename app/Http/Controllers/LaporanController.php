<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::with(['kegiatan', 'user']);

        if ($request->has('kegiatan_id') && $request->kegiatan_id != '') {
            $query->where('kegiatan_id', $request->kegiatan_id);
        }

        // Jika user bukan admin, tampilkan hanya laporan milik sendiri
        if (auth()->user()->role->name !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        $laporan = $query->paginate(10);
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

        $validated['user_id'] = Auth::id();

        Laporan::create($validated);

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $laporan = Laporan::with(['kegiatan', 'user'])->findOrFail($id);
        return view('laporan.show', compact('laporan'));
    }

    public function edit($id)
    {
        $laporan = Laporan::findOrFail($id);
        $kegiatan = Kegiatan::all();
        return view('laporan.edit', compact('laporan', 'kegiatan'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'kegiatan_id' => 'required|exists:kegiatan,id',
            'judul_laporan' => 'required|string|max:255',
            'isi_laporan' => 'required|string',
        ]);

        Laporan::findOrFail($id)->update($validated);

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Laporan::findOrFail($id)->delete();

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus.');
    }

    public function export()
    {
        $laporan = Laporan::with(['kegiatan', 'user'])->get();
        return view('laporan.export', compact('laporan'));
    }
}
