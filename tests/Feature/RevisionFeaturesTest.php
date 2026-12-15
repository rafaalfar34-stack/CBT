<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\Laporan;
use App\Models\Materi;
use App\Models\Role;
use App\Models\User;
use App\Services\ExcelService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class RevisionFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private Role $adminRole;

    private Role $pembinaRole;

    private Role $anggotaRole;

    private User $admin;

    private User $pembina;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::create(['name' => 'admin', 'deskripsi' => 'Admin']);
        $this->pembinaRole = Role::create(['name' => 'pembina', 'deskripsi' => 'Pembina']);
        $this->anggotaRole = Role::create(['name' => 'anggota', 'deskripsi' => 'Anggota']);

        $this->admin = User::factory()->create(['role_id' => $this->adminRole->id]);
        $this->pembina = User::factory()->create(['role_id' => $this->pembinaRole->id]);
        $this->member = User::factory()->create(['role_id' => $this->anggotaRole->id]);
    }

    public function test_sidebar_is_hidden_when_guest_and_visible_when_authenticated(): void
    {
        $guestHome = $this->get('/');
        $guestHome->assertStatus(200);
        $guestHome->assertDontSee('<aside', false);

        $guestLogin = $this->get('/login');
        $guestLogin->assertStatus(200);
        $guestLogin->assertDontSee('<aside', false);

        $authDashboard = $this->actingAs($this->member)->get('/dashboard');
        $authDashboard->assertStatus(200);
        $authDashboard->assertSee('<aside', false);
    }

    public function test_admin_can_export_and_import_anggota_excel(): void
    {
        Anggota::create([
            'role_id' => $this->anggotaRole->id,
            'nama_lengkap' => 'Budi Santoso',
            'no_anggota' => 'PRM-001',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2010-05-12',
            'alamat' => 'Jl. Merdeka 1',
            'no_telepon' => '08123456789',
            'email' => 'budi@example.com',
        ]);

        // Non-admin cannot export/import excel
        $this->actingAs($this->pembina)->get(route('anggota.export.excel'))->assertStatus(403);
        $this->actingAs($this->member)->get(route('anggota.export.excel'))->assertStatus(403);

        // Admin export excel
        $exportRes = $this->actingAs($this->admin)->get(route('anggota.export.excel'));
        $exportRes->assertStatus(200);
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $exportRes->headers->get('content-type')
        );

        // Admin download template
        $tplRes = $this->actingAs($this->admin)->get(route('anggota.download.template'));
        $tplRes->assertStatus(200);

        // Create real XLSX using ExcelService and test import
        $excelService = app(ExcelService::class);
        $xlsxPath = $excelService->createXlsx(
            ['no_anggota', 'nama_lengkap', 'role', 'jenis_kelamin', 'tanggal_lahir', 'no_telepon', 'email', 'alamat'],
            [
                ['PRM-099', 'Siti Nurhaliza', 'anggota', 'P', '2011-08-17', '081299998888', 'siti99@example.com', 'Jl. Nusantara 9'],
                ['PRM-001', 'Budi Santoso Updated', 'anggota', 'L', '2010-05-12', '08123456789', 'budi@example.com', 'Jl. Merdeka 1'],
            ]
        );

        $uploadedFile = new UploadedFile(
            $xlsxPath,
            'anggota.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );

        $importRes = $this->actingAs($this->admin)->post(route('anggota.import'), [
            'file' => $uploadedFile,
        ]);

        $importRes->assertRedirect(route('anggota.index'));
        $importRes->assertSessionHas('success');

        $this->assertDatabaseHas('anggota', [
            'no_anggota' => 'PRM-099',
            'nama_lengkap' => 'Siti Nurhaliza',
            'jenis_kelamin' => 'P',
        ]);
        $this->assertDatabaseHas('anggota', [
            'no_anggota' => 'PRM-001',
            'nama_lengkap' => 'Budi Santoso Updated',
        ]);
    }

    public function test_admin_can_export_absensi_excel(): void
    {
        $anggota = Anggota::create([
            'role_id' => $this->anggotaRole->id,
            'nama_lengkap' => 'Ahmad Fauzi',
            'no_anggota' => 'PRM-002',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Jl. Mawar 2',
            'no_telepon' => '081211112222',
        ]);

        $kegiatan = Kegiatan::create([
            'role_id' => $this->pembinaRole->id,
            'nama_kegiatan' => 'Latihan PBB',
            'kategori' => 'Ekskul Rutin',
            'deskripsi' => 'Baris berbaris',
            'tanggal_kegiatan' => '2026-12-10',
            'tempat' => 'Lapangan',
            'kuota' => 40,
        ]);

        Absensi::create([
            'anggota_id' => $anggota->id,
            'kegiatan_id' => $kegiatan->id,
            'status' => 'hadir',
        ]);

        $this->actingAs($this->pembina)->get(route('absensi.export.excel'))->assertStatus(403);
        $this->actingAs($this->member)->get(route('absensi.export.excel'))->assertStatus(403);

        $res = $this->actingAs($this->admin)->get(route('absensi.export.excel'));
        $res->assertStatus(200);
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $res->headers->get('content-type')
        );
    }

    public function test_laporan_member_waits_for_admin_verification_and_admin_bell_works(): void
    {
        $kegiatan = Kegiatan::create([
            'role_id' => $this->pembinaRole->id,
            'nama_kegiatan' => 'Persami',
            'kategori' => 'Perkemahan',
            'deskripsi' => 'Kemah',
            'tanggal_kegiatan' => '2026-12-15',
            'tempat' => 'Cibubur',
            'kuota' => 50,
        ]);

        // Member submits report -> status should be pending
        $this->actingAs($this->member)->post(route('laporan.store'), [
            'kegiatan_id' => $kegiatan->id,
            'judul_laporan' => 'Laporan Regu Rajawali',
            'isi_laporan' => 'Kegiatan berjalan lancar.',
        ])->assertRedirect(route('laporan.index'));

        $laporan = Laporan::firstOrFail();
        $this->assertSame('pending', $laporan->status);

        // Admin sees notification bell with pending report
        $adminDashboard = $this->actingAs($this->admin)->get(route('dashboard'));
        $adminDashboard->assertStatus(200);
        $adminDashboard->assertSee('Verifikasi Laporan Member');
        $adminDashboard->assertSee('Laporan Regu Rajawali');

        // Member cannot verify
        $this->actingAs($this->member)->post(route('laporan.verify', $laporan->id), [
            'status' => 'disetujui',
        ])->assertStatus(403);

        // Admin approves report
        $this->actingAs($this->admin)->post(route('laporan.verify', $laporan->id), [
            'status' => 'disetujui',
            'catatan_admin' => 'Bagus, laporan lengkap.',
        ])->assertRedirect();

        $laporan->refresh();
        $this->assertSame('disetujui', $laporan->status);
        $this->assertSame('Bagus, laporan lengkap.', $laporan->catatan_admin);

        // Member sees approved status and cannot edit approved report
        $memberIndex = $this->actingAs($this->member)->get(route('laporan.index'));
        $memberIndex->assertSee('disetujui');
        $this->actingAs($this->member)->get(route('laporan.edit', $laporan->id))->assertRedirect(route('laporan.index'));
    }

    public function test_admin_can_crud_materi_and_member_cannot(): void
    {
        // Member cannot access create/store
        $this->actingAs($this->member)->get(route('materi.create'))->assertStatus(403);
        $this->actingAs($this->member)->post(route('materi.store'), [
            'judul' => 'Test',
            'deskripsi_singkat' => 'Desc',
            'konten' => '<p>Isi</p>',
        ])->assertStatus(403);

        // Admin creates materi
        $storeRes = $this->actingAs($this->admin)->post(route('materi.store'), [
            'judul' => 'Kompas & Navigasi',
            'deskripsi_singkat' => 'Panduan membaca kompas bidik.',
            'konten' => '<p>Cara menggunakan kompas bidik di lapangan.</p>',
        ]);
        $storeRes->assertRedirect();

        $materi = Materi::where('judul', 'Kompas & Navigasi')->firstOrFail();

        // Member can view materi index
        $memberView = $this->actingAs($this->member)->get(route('materi.index', ['tab' => $materi->slug]));
        $memberView->assertStatus(200);
        $memberView->assertSee('Kompas &amp; Navigasi', false);
        $memberView->assertDontSee('Tambah Materi');

        // Admin updates materi
        $this->actingAs($this->admin)->put(route('materi.update', $materi->id), [
            'judul' => 'Kompas & Peta',
            'deskripsi_singkat' => 'Panduan navigasi darat.',
            'konten' => '<p>Konten diperbarui.</p>',
        ])->assertRedirect();

        $this->assertDatabaseHas('materi', [
            'id' => $materi->id,
            'judul' => 'Kompas & Peta',
        ]);

        // Admin deletes materi
        $this->actingAs($this->admin)->delete(route('materi.destroy', $materi->id))->assertRedirect(route('materi.index'));
        $this->assertDatabaseMissing('materi', ['id' => $materi->id]);
    }
}
