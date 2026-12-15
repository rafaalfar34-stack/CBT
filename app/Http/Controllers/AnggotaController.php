<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Role;
use App\Services\ExcelService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = Anggota::with('role');

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_lengkap', 'like', '%'.$request->search.'%')
                ->orWhere('no_anggota', 'like', '%'.$request->search.'%');
        }

        $anggota = $query->paginate(10);
        $roles = Role::all();

        return view('anggota.index', compact('anggota', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_anggota' => 'required|string|unique:anggota,no_anggota',
            'role_id' => 'required|exists:roles,id',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string',
            'email' => 'nullable|email',
        ]);

        Anggota::create($validated);

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil ditambahkan.');
    }

    public function show($id)
    {
        $anggota = Anggota::with('role')->findOrFail($id);

        return response()->json($anggota);
    }

    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_anggota' => 'required|string|unique:anggota,no_anggota,'.$id,
            'role_id' => 'required|exists:roles,id',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string',
            'email' => 'nullable|email',
        ]);

        $anggota->update($validated);

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diubah.');
    }

    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil dihapus.');
    }

    public function export()
    {
        $anggota = Anggota::with('role')->get();

        return view('anggota.export', compact('anggota'));
    }

    public function exportExcel(ExcelService $excelService): BinaryFileResponse
    {
        $anggota = Anggota::with('role')->orderBy('no_anggota')->get();

        $headers = [
            'No Anggota',
            'Nama Lengkap',
            'Role',
            'Jenis Kelamin',
            'Tanggal Lahir',
            'No Telepon',
            'Email',
            'Alamat',
        ];

        $rows = $anggota->map(function (Anggota $item) {
            return [
                $item->no_anggota,
                $item->nama_lengkap,
                $item->role->name ?? 'anggota',
                $item->jenis_kelamin,
                $item->tanggal_lahir,
                $item->no_telepon,
                $item->email ?? '',
                $item->alamat,
            ];
        })->all();

        $path = $excelService->createXlsx($headers, $rows, 'Data Anggota');
        $fileName = 'data-anggota-'.now()->format('Y-m-d').'.xlsx';

        return response()->download($path, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function downloadTemplate(ExcelService $excelService): BinaryFileResponse
    {
        $headers = [
            'no_anggota',
            'nama_lengkap',
            'role',
            'jenis_kelamin',
            'tanggal_lahir',
            'no_telepon',
            'email',
            'alamat',
        ];

        $sampleRows = [
            [
                'PRM-101',
                'Contoh Nama Anggota',
                'anggota',
                'L',
                '2011-05-15',
                '081234567890',
                'contoh@example.com',
                'Jl. Pramuka No. 10',
            ],
        ];

        $path = $excelService->createXlsx($headers, $sampleRows, 'Template Anggota');

        return response()->download($path, 'template-import-anggota.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function import(Request $request, ExcelService $excelService)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv,txt|max:5120',
        ], [
            'file.required' => 'Silakan pilih file Excel (.xlsx) atau CSV untuk diimpor.',
            'file.mimes' => 'Format file harus berupa .xlsx atau .csv.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();

        try {
            $rows = $excelService->readSpreadsheet($file->getRealPath(), $extension);
        } catch (\Throwable $e) {
            return redirect()->route('anggota.index')->withErrors(['file' => $e->getMessage()]);
        }

        if (count($rows) < 2) {
            return redirect()->route('anggota.index')->withErrors(['file' => 'File tidak berisi data baris (minimal harus ada baris header dan 1 baris data).']);
        }

        $rawHeaders = array_shift($rows);
        $headerMap = [];
        foreach ($rawHeaders as $idx => $h) {
            $normalized = strtolower(trim(str_replace([' ', '-', '.'], '_', $h)));
            $normalized = preg_replace('/_+/', '_', $normalized) ?? $normalized;
            $headerMap[$normalized] = $idx;
        }

        $rolesByName = Role::all()->keyBy(fn (Role $r) => strtolower($r->name));
        $defaultRole = $rolesByName->get('anggota') ?? Role::firstOrCreate(['name' => 'anggota'], ['deskripsi' => 'Anggota Pramuka']);

        $imported = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            $getValue = function (array $keys) use ($row, $headerMap): string {
                foreach ($keys as $key) {
                    if (isset($headerMap[$key]) && isset($row[$headerMap[$key]])) {
                        return trim((string) $row[$headerMap[$key]]);
                    }
                }

                return '';
            };

            $noAnggota = $getValue(['no_anggota', 'nomor_anggota', 'no']);
            $namaLengkap = $getValue(['nama_lengkap', 'nama', 'anggota']);
            $roleName = strtolower($getValue(['role', 'jabatan', 'jabatan_role']));
            $jkRaw = strtoupper($getValue(['jenis_kelamin', 'jk', 'kelamin']));
            $tglRaw = $getValue(['tanggal_lahir', 'tgl_lahir']);
            $noTelepon = $getValue(['no_telepon', 'telepon', 'no_hp', 'hp']);
            $email = $getValue(['email']);
            $alamat = $getValue(['alamat']);

            if ($noAnggota === '' || $namaLengkap === '') {
                $skipped++;

                continue;
            }

            $jenisKelamin = match (true) {
                in_array($jkRaw, ['L', 'LAKI-LAKI', 'LAKI', 'PRIA', 'M']) => 'L',
                in_array($jkRaw, ['P', 'PEREMPUAN', 'WANITA', 'F']) => 'P',
                default => 'L',
            };

            $tanggalLahir = $excelService->parseDate($tglRaw) ?? '2010-01-01';
            $role = $rolesByName->get($roleName) ?? $defaultRole;

            Anggota::updateOrCreate(
                ['no_anggota' => $noAnggota],
                [
                    'nama_lengkap' => $namaLengkap,
                    'role_id' => $role->id,
                    'jenis_kelamin' => $jenisKelamin,
                    'tanggal_lahir' => $tanggalLahir,
                    'no_telepon' => $noTelepon !== '' ? $noTelepon : '-',
                    'email' => filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null,
                    'alamat' => $alamat !== '' ? $alamat : '-',
                ]
            );

            $imported++;
        }

        $message = "Berhasil mengimpor {$imported} data anggota.";
        if ($skipped > 0) {
            $message .= " ({$skipped} baris dilewati karena No Anggota atau Nama kosong.)";
        }

        return redirect()->route('anggota.index')->with('success', $message);
    }
}
