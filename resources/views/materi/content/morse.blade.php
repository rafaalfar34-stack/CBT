<div class="space-y-8">

    <!-- ── PENGANTAR ── -->
    <section>
        <h4 class="text-base font-bold text-slate-900 mb-1">1. Mengenal Sandi Morse</h4>
        <p class="text-sm text-slate-500 mb-3">Sandi Morse adalah sistem representasi huruf, angka, tanda baca, dan sinyal dengan menggunakan kode titik (.) dan garis (-) yang disusun sebagai pesan. Sandi ini diciptakan oleh Samuel Finley Breese Morse dan Alfred Vail pada tahun 1835.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                <p class="font-bold text-amber-900 text-sm mb-1">Titik (Dit / .)</p>
                <p class="text-xs text-amber-800">Dilambangkan dengan suara pendek atau cahaya singkat (durasi 1 satuan waktu).</p>
            </div>
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                <p class="font-bold text-amber-900 text-sm mb-1">Garis (Dah / -)</p>
                <p class="text-xs text-amber-800">Dilambangkan dengan suara panjang atau cahaya lama (durasi 3 satuan waktu).</p>
            </div>
        </div>
    </section>

    <div class="border-t border-slate-200"></div>

    <!-- ── ATURAN DASAR ── -->
    <section>
        <h4 class="text-base font-bold text-slate-900 mb-2">2. Aturan Penulisan &amp; Pengiriman</h4>
        <div class="bg-white border border-slate-200 rounded-xl p-4">
            <ul class="text-sm text-slate-600 list-disc list-inside space-y-2">
                <li><strong>Antar huruf</strong> dalam satu kata dipisah dengan spasi biasa.</li>
                <li><strong>Antar kata</strong> dipisah dengan tanda garis miring (/).</li>
                <li><strong>Kecepatan:</strong> Pengirim harus konsisten menjaga ritme antara titik dan garis.</li>
                <li><strong>Media:</strong> Bisa dikirim lewat peluit, lampu (senter), bendera, ketukan meja, atau cahaya cermin (heliograf).</li>
            </ul>
        </div>
    </section>

    <div class="border-t border-slate-200"></div>

    <!-- ── TABEL MORSE ── -->
    <section>
        <h4 class="text-base font-bold text-slate-900 mb-3">3. Tabel Kode Morse Internasional</h4>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-2">
            @php
                $morse = [
                    'A' => '.-', 'B' => '-...', 'C' => '-.-.', 'D' => '-..', 'E' => '.', 'F' => '..-.',
                    'G' => '--.', 'H' => '....', 'I' => '..', 'J' => '.---', 'K' => '-.-', 'L' => '.-..',
                    'M' => '--', 'N' => '-.', 'O' => '---', 'P' => '.--.', 'Q' => '--.-', 'R' => '.-.',
                    'S' => '...', 'T' => '-', 'U' => '..-', 'V' => '...-', 'W' => '.--', 'X' => '-..-',
                    'Y' => '-.--', 'Z' => '--..'
                ];
            @endphp
            @foreach($morse as $huruf => $kode)
            <div class="bg-white border border-slate-200 rounded-lg p-2 text-center hover:bg-amber-50">
                <span class="font-bold text-slate-900">{{ $huruf }}</span>
                <span class="block text-amber-600 font-mono text-sm">{{ $kode }}</span>
            </div>
            @endforeach
        </div>
    </section>

    <!-- ── TIPS MENGHAFAL ── -->
    <section class="bg-slate-50 border border-slate-200 rounded-xl p-5">
        <h4 class="font-bold text-slate-900 mb-2">Tips Cepat Hafal</h4>
        <p class="text-sm text-slate-600 leading-relaxed">Gunakan teknik pengelompokan huruf berdasarkan kesamaan kode (misalnya huruf kebalikan). Contoh: <strong>A</strong> (.-) adalah kebalikan dari <strong>N</strong> (-.), <strong>U</strong> (..-) kebalikan dari <strong>D</strong> (-..), dan seterusnya. Seringlah berlatih membuat pesan singkat nama sendiri atau kelompok.</p>
    </section>
</div>
