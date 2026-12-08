<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\Laporan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DataSeeder extends Seeder
{
    public function run(): void
    {
        $roleAdmin = Role::firstOrCreate(['name' => 'admin'], ['deskripsi' => 'Administrator']);
        $rolePembina = Role::firstOrCreate(['name' => 'pembina'], ['deskripsi' => 'Pembina Pramuka']);
        $roleAnggota = Role::firstOrCreate(['name' => 'anggota'], ['deskripsi' => 'Anggota Pramuka']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@pramuka.smp'],
            ['name' => 'Administrator Pramuka', 'password' => bcrypt('password'), 'role_id' => $roleAdmin->id]
        );

        $pembina = User::firstOrCreate(
            ['email' => 'pembina@pramuka.smp'],
            ['name' => 'Kak Pembina (Budiarto)', 'password' => bcrypt('password'), 'role_id' => $rolePembina->id]
        );

        $member = User::firstOrCreate(
            ['email' => 'member@pramuka.smp'],
            ['name' => 'Siti Rahmawati (Member)', 'password' => bcrypt('password'), 'role_id' => $roleAnggota->id]
        );

        $anggotaData = [
            ['nama_lengkap' => 'Budi Santoso', 'no_anggota' => 'PRM-001', 'jenis_kelamin' => 'L', 'tanggal_lahir' => '2010-05-12', 'alamat' => 'Jl. Merdeka No. 1', 'no_telepon' => '081234567001', 'email' => 'budi@example.com'],
            ['nama_lengkap' => 'Siti Aminah', 'no_anggota' => 'PRM-002', 'jenis_kelamin' => 'P', 'tanggal_lahir' => '2010-08-21', 'alamat' => 'Jl. Melati No. 2', 'no_telepon' => '081234567002', 'email' => 'siti@example.com'],
            ['nama_lengkap' => 'Ahmad Fauzi', 'no_anggota' => 'PRM-003', 'jenis_kelamin' => 'L', 'tanggal_lahir' => '2009-11-03', 'alamat' => 'Jl. Mawar No. 3', 'no_telepon' => '081234567003', 'email' => 'ahmad@example.com'],
            ['nama_lengkap' => 'Dewi Lestari', 'no_anggota' => 'PRM-004', 'jenis_kelamin' => 'P', 'tanggal_lahir' => '2011-02-17', 'alamat' => 'Jl. Anggrek No. 4', 'no_telepon' => '081234567004', 'email' => 'dewi@example.com'],
            ['nama_lengkap' => 'Rizky Pratama', 'no_anggota' => 'PRM-005', 'jenis_kelamin' => 'L', 'tanggal_lahir' => '2010-07-09', 'alamat' => 'Jl. Kenanga No. 5', 'no_telepon' => '081234567005', 'email' => 'rizky@example.com'],
        ];

        foreach ($anggotaData as $data) {
            Anggota::firstOrCreate(
                ['no_anggota' => $data['no_anggota']],
                array_merge($data, ['role_id' => $roleAnggota->id])
            );
        }

        $kegiatanData = [
            ['nama_kegiatan' => 'Ekskul Rutin - Latihan PBB', 'kategori' => 'Ekskul Rutin', 'deskripsi' => 'Latihan baris berbaris dan kode kehormatan.', 'tanggal_kegiatan' => '2026-11-07', 'tempat' => 'Lapangan Utama Sekolah', 'kuota' => 60],
            ['nama_kegiatan' => 'Ekskul Rutin - Tali Temali & Sandi', 'kategori' => 'Ekskul Rutin', 'deskripsi' => 'Materi pioneering dan semaphore.', 'tanggal_kegiatan' => '2026-11-14', 'tempat' => 'Aula SMP', 'kuota' => 50],
            ['nama_kegiatan' => 'Persami (Perkemahan Sabtu Minggu)', 'kategori' => 'Perkemahan', 'deskripsi' => 'Kegiatan perkemahan penggalang.', 'tanggal_kegiatan' => '2026-11-21', 'tempat' => 'Bumi Perkemahan Cibubur', 'kuota' => 45],
            ['nama_kegiatan' => 'Lomba Tingkat Regu (LT II)', 'kategori' => 'Lomba', 'deskripsi' => 'Lomba ketangkasan dan pengetahuan kepramukaan.', 'tanggal_kegiatan' => '2026-12-05', 'tempat' => 'Kwartir Ranting', 'kuota' => 30],
        ];

        foreach ($kegiatanData as $data) {
            Kegiatan::firstOrCreate(
                ['nama_kegiatan' => $data['nama_kegiatan']],
                array_merge($data, ['role_id' => $rolePembina->id])
            );
        }

        $anggota = Anggota::all();
        $kegiatan = Kegiatan::all();

        foreach ($kegiatan as $k) {
            foreach ($anggota as $i => $a) {
                $status = ['hadir', 'hadir', 'izin', 'sakit', 'alpha'][$i % 5];
                Absensi::updateOrCreate(
                    ['anggota_id' => $a->id, 'kegiatan_id' => $k->id],
                    ['status' => $status, 'tanggal_absensi' => now()]
                );
            }
        }

        $kegiatanList = Kegiatan::all();
        Laporan::firstOrCreate(
            ['judul_laporan' => 'Laporan Hasil Latihan PBB dari Regu Melati'],
            [
                'kegiatan_id' => $kegiatanList[0]->id,
                'isi_laporan' => 'Alhamdulillah seluruh anggota regu Melati hadir tepat waktu dan berhasil menguasai gerakan PBB dasar dan formasi barisan.',
                'user_id' => $member->id,
            ]
        );

        Laporan::firstOrCreate(
            ['judul_laporan' => 'Laporan Evaluasi Tali Temali - Regu Rajawali'],
            [
                'kegiatan_id' => $kegiatanList[1]->id,
                'isi_laporan' => 'Sebagian anggota sudah mahir membuat simpul pangkal dan jangkar. Namun masih butuh latihan tambahan untuk simpul tarik.',
                'user_id' => $member->id,
            ]
        );

        Laporan::firstOrCreate(
            ['judul_laporan' => 'Laporan Pelaksanaan Persami 2026'],
            [
                'kegiatan_id' => $kegiatanList[2]->id,
                'isi_laporan' => 'Kegiatan Persami terlaksana dengan baik, tenda terpasang rapi dan api unggun berjalan lancar.',
                'user_id' => $admin->id,
            ]
        );
    }
}
