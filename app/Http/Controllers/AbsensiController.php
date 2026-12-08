<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Anggota;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $query = Absensi::with(['anggota', 'kegiatan']);

        if ($request->has('kegiatan_id') && $request->kegiatan_id != '') {
            $query->where('kegiatan_id', $request->kegiatan_id);
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $absensi = $query->paginate(15);
        $kegiatan = Kegiatan::all();

        return view('absensi.index', compact('absensi', 'kegiatan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'kegiatan_id' => 'required|exists:kegiatan,id',
            'status' => 'required|in:hadir,izin,sakit,alpha',
        ]);

        Absensi::updateOrCreate(
            [
                'anggota_id' => $validated['anggota_id'],
                'kegiatan_id' => $validated['kegiatan_id'],
            ],
            $validated
        );

        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil dicatat.');
    }

    public function show($id)
    {
        $absensi = Absensi::with(['anggota', 'kegiatan'])->findOrFail($id);
        return view('absensi.show', compact('absensi'));
    }

    public function update(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:hadir,izin,sakit,alpha',
        ]);

        $absensi->update($validated);

        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Absensi::findOrFail($id)->delete();

        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil dihapus.');
    }

    public function export()
    {
        $absensi = Absensi::with(['anggota', 'kegiatan'])->get();
        return view('absensi.export', compact('absensi'));
    }
}
