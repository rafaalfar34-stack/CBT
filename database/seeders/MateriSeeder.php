<?php

namespace Database\Seeders;

use App\Models\Materi;
use Illuminate\Database\Seeder;

class MateriSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'judul' => 'Dasa Darma & Tri Satya',
                'slug' => 'dasa-darma',
                'deskripsi_singkat' => 'Kode kehormatan dan pedoman moral seorang Pramuka Indonesia.',
                'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                'file' => 'dasa-darma.blade.php',
            ],
            [
                'judul' => 'Sandi Semaphore',
                'slug' => 'semaphore',
                'deskripsi_singkat' => 'Metode pengiriman sinyal visual menggunakan sepasang bendera.',
                'icon' => 'M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9',
                'file' => 'semaphore.blade.php',
            ],
            [
                'judul' => 'Sandi Morse',
                'slug' => 'morse',
                'deskripsi_singkat' => 'Sistem representasi huruf dan angka melalui kombinasi titik (.) dan garis (-).',
                'icon' => 'M13 10V3L4 14h7v7l9-11h-7z',
                'file' => 'morse.blade.php',
            ],
            [
                'judul' => 'Pengetahuan & Sejarah Pramuka',
                'slug' => 'pramuka',
                'deskripsi_singkat' => 'Sejarah Lord Baden Powell, lambang tunas kelapa, dan tingkatan Pramuka Penggalang.',
                'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                'file' => 'pramuka.blade.php',
            ],
            [
                'judul' => 'Tali Temali & Simpul',
                'slug' => 'tali-simpul',
                'deskripsi_singkat' => 'Kumpulan teknik membuat simpul penting dalam kepramukaan dan pioneering.',
                'icon' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1',
                'file' => 'tali-simpul.blade.php',
            ],
        ];

        foreach ($items as $item) {
            $path = resource_path('views/materi/content/'.$item['file']);
            $konten = is_file($path) ? (string) file_get_contents($path) : '<p>Konten belum tersedia.</p>';

            Materi::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'judul' => $item['judul'],
                    'deskripsi_singkat' => $item['deskripsi_singkat'],
                    'icon' => $item['icon'],
                    'konten' => $konten,
                ]
            );
        }
    }
}
