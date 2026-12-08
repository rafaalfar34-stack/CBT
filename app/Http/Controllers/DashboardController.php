<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\Absensi;
use App\Models\Laporan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $total_anggota = Anggota::count();
        $total_kegiatan = Kegiatan::count();
        $total_absensi = Absensi::count();
        $total_laporan = Laporan::count();

        $kegiatan_terbaru = Kegiatan::orderBy('tanggal_kegiatan', 'desc')->take(5)->get();

        return view('dashboard.index', compact(
            'total_anggota',
            'total_kegiatan',
            'total_absensi',
            'total_laporan',
            'kegiatan_terbaru'
        ));
    }
}
