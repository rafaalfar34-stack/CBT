<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kegiatan;
use App\Services\ExcelService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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

    public function exportExcel(ExcelService $excelService): BinaryFileResponse
    {
        $absensi = Absensi::with(['anggota', 'kegiatan'])->get();

        $headers = [
            'No',
            'No Anggota',
            'Nama Anggota',
            'Kegiatan',
            'Kategori',
            'Status',
            'Tanggal Absensi',
        ];

        $rows = $absensi->values()->map(function (Absensi $item, int $index) {
            return [
                $index + 1,
                $item->anggota->no_anggota ?? '',
                $item->anggota->nama_lengkap ?? '',
                $item->kegiatan->nama_kegiatan ?? '',
                $item->kegiatan->kategori ?? '',
                ucfirst($item->status ?? ''),
                $item->tanggal_absensi ? date('Y-m-d H:i:s', strtotime((string) $item->tanggal_absensi)) : '',
            ];
        })->all();

        $path = $excelService->createXlsx($headers, $rows, 'Data Absensi');
        $fileName = 'data-absensi-'.now()->format('Y-m-d').'.xlsx';

        return response()->download($path, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
