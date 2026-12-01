<?php

namespace Tests\Feature;

use App\Models\Divisi;
use App\Models\PengumpulanTugas;
use App\Models\RiwayatAktivitas;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SasRubricFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $ketua;
    private User $panitia;
    private Divisi $divisi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->divisi = Divisi::create([
            'nama_divisi' => 'Publikasi & Media',
            'deskripsi' => 'Mengelola publikasi SPMB',
        ]);

        $this->ketua = User::create([
            'divisi_id' => null,
            'nama_lengkap' => 'Ketua SPMB',
            'email' => 'ketua-rubric@example.test',
            'password' => Hash::make('password'),
            'peran' => 'ketua_spmb',
        ]);

        $this->panitia = User::create([
            'divisi_id' => $this->divisi->id,
            'nama_lengkap' => 'Staf Publikasi',
            'email' => 'staf-rubric@example.test',
            'password' => Hash::make('password'),
            'peran' => 'panitia',
        ]);
    }

    public function test_master_divisi_full_crud_and_relational_delete_protection(): void
    {
        $this->actingAs($this->panitia)
            ->get(route('admin.divisi.index'))
            ->assertStatus(403);

        // Create
        $this->actingAs($this->ketua)
            ->post(route('admin.divisi.store'), [
                'nama_divisi' => 'Divisi Dokumentasi',
                'deskripsi' => 'Foto & Video',
            ])
            ->assertRedirect(route('admin.divisi.index'))
            ->assertSessionHas('success');

        $newDivisi = Divisi::where('nama_divisi', 'Divisi Dokumentasi')->firstOrFail();

        // Read + Search + Sort
        $this->actingAs($this->ketua)
            ->get(route('admin.divisi.index', ['search' => 'Dokumentasi', 'sort' => 'tugas_terbanyak']))
            ->assertOk()
            ->assertSee('Divisi Dokumentasi');

        // Update
        $this->actingAs($this->ketua)
            ->put(route('admin.divisi.update', $newDivisi), [
                'nama_divisi' => 'Divisi Dokumentasi Visual',
                'deskripsi' => 'Liputan acara SPMB',
            ])
            ->assertRedirect(route('admin.divisi.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('divisi', ['id' => $newDivisi->id, 'nama_divisi' => 'Divisi Dokumentasi Visual']);

        // Delete unprotected empty divisi
        $this->actingAs($this->ketua)
            ->delete(route('admin.divisi.destroy', $newDivisi))
            ->assertRedirect(route('admin.divisi.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('divisi', ['id' => $newDivisi->id]);

        // Delete divisi still bound to user/task -> neat warning without SQL crash
        $this->actingAs($this->ketua)
            ->delete(route('admin.divisi.destroy', $this->divisi))
            ->assertRedirect(route('admin.divisi.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('divisi', ['id' => $this->divisi->id]);
    }

    public function test_tugas_full_crud_and_database_trigger_logs_riwayat(): void
    {
        // Create Tugas -> DB trigger logs tugas_dibuat
        $this->actingAs($this->ketua)
            ->post(route('admin.tugas.store'), [
                'divisi_id' => $this->divisi->id,
                'ditugaskan_ke' => $this->panitia->id,
                'judul_tugas' => 'Pasang Baliho Utama',
                'deskripsi' => 'Di gerbang sekolah',
                'tipe_target' => 'numerik',
                'prioritas' => 'tinggi',
                'target_jumlah' => 10,
                'tenggat_waktu' => now()->addDays(5)->format('Y-m-d'),
            ])
            ->assertRedirect(route('admin.monitoring'));

        $tugas = Tugas::where('judul_tugas', 'Pasang Baliho Utama')->firstOrFail();

        $this->assertDatabaseHas('riwayat_aktivitas', [
            'tugas_id' => $tugas->id,
            'jenis_aktivitas' => 'tugas_dibuat',
        ]);

        // Edit & Update
        $this->actingAs($this->ketua)
            ->get(route('admin.tugas.edit', $tugas))
            ->assertOk()
            ->assertSee('Pasang Baliho Utama');

        $this->actingAs($this->ketua)
            ->put(route('admin.tugas.update', $tugas), [
                'divisi_id' => $this->divisi->id,
                'ditugaskan_ke' => $this->panitia->id,
                'judul_tugas' => 'Pasang Baliho Utama Revisi',
                'deskripsi' => 'Gerbang depan dan belakang',
                'tipe_target' => 'numerik',
                'prioritas' => 'mendesak',
                'target_jumlah' => 20,
            ])
            ->assertRedirect(route('admin.review', $tugas));

        $this->assertDatabaseHas('tugas', [
            'id' => $tugas->id,
            'judul_tugas' => 'Pasang Baliho Utama Revisi',
            'target_jumlah' => 20,
        ]);

        $this->assertDatabaseHas('riwayat_aktivitas', [
            'tugas_id' => $tugas->id,
            'jenis_aktivitas' => 'tugas_diperbarui',
        ]);

        // Delete
        $this->actingAs($this->ketua)
            ->delete(route('admin.tugas.destroy', $tugas))
            ->assertRedirect(route('admin.monitoring'));

        $this->assertDatabaseMissing('tugas', ['id' => $tugas->id]);
        $this->assertDatabaseHas('riwayat_aktivitas', ['jenis_aktivitas' => 'tugas_dihapus']);
    }

    public function test_transaction_rollback_and_verifikasi_trigger_audit_trail(): void
    {
        $tugas = Tugas::create([
            'divisi_id' => $this->divisi->id,
            'dibuat_oleh' => $this->ketua->id,
            'ditugaskan_ke' => $this->panitia->id,
            'judul_tugas' => 'Sebar Poster Digital',
            'tipe_target' => 'numerik',
            'prioritas' => 'sedang',
            'status' => 'belum_dikerjakan',
            'target_jumlah' => 50,
            'jumlah_tercapai' => 0,
            'progres_persen' => 0,
        ]);

        // Ensure DB::transaction rolls back completely if exception happens mid-operation
        try {
            DB::transaction(function () use ($tugas) {
                PengumpulanTugas::create([
                    'tugas_id' => $tugas->id,
                    'dikirim_oleh' => $this->panitia->id,
                    'jumlah_progres' => 15,
                    'status_verifikasi' => 'menunggu',
                    'dikirim_pada' => now(),
                ]);

                throw new \RuntimeException('Simulated failure for transaction rollback');
            });
        } catch (\RuntimeException) {
            // expected
        }

        $this->assertSame(0, PengumpulanTugas::where('tugas_id', $tugas->id)->count());

        // Real staff submission + admin verification -> trigger logs verifikasi_disetujui once
        $this->actingAs($this->panitia)
            ->post(route('staff.submit-laporan', $tugas), [
                'jumlah_progres' => 25,
                'catatan_kendala' => 'Batch 1 terkirim',
            ])
            ->assertRedirect(route('staff.tugas-saya'));

        $submission = PengumpulanTugas::where('tugas_id', $tugas->id)->firstOrFail();

        $this->actingAs($this->ketua)
            ->post(route('admin.bukti-laporan.verifikasi', $submission), [
                'aksi' => 'disetujui',
                'catatan_ketua' => 'Mantap, lanjutkan',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('tugas', [
            'id' => $tugas->id,
            'jumlah_tercapai' => 25,
            'progres_persen' => 50,
            'status' => 'sedang_dikerjakan',
        ]);

        $this->assertSame(
            1,
            RiwayatAktivitas::where('tugas_id', $tugas->id)
                ->where('jenis_aktivitas', 'verifikasi_disetujui')
                ->count()
        );
    }

    public function test_dashboard_chartjs_and_laporan_pdf_and_excel_exports(): void
    {
        Tugas::create([
            'divisi_id' => $this->divisi->id,
            'dibuat_oleh' => $this->ketua->id,
            'ditugaskan_ke' => $this->panitia->id,
            'judul_tugas' => 'Rekap Pendaftar Gelombang 1',
            'tipe_target' => 'numerik',
            'prioritas' => 'tinggi',
            'status' => 'selesai',
            'target_jumlah' => 100,
            'jumlah_tercapai' => 100,
            'progres_persen' => 100,
        ]);

        $this->actingAs($this->ketua)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('divisiProgressChart')
            ->assertSee('chart.umd.min.js');

        $this->actingAs($this->panitia)
            ->get(route('admin.laporan.pdf'))
            ->assertStatus(403);

        $pdfResponse = $this->actingAs($this->ketua)
            ->get(route('admin.laporan.pdf', ['divisi_id' => $this->divisi->id]));

        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', (string) $pdfResponse->getContent());

        $excelResponse = $this->actingAs($this->ketua)
            ->get(route('admin.laporan.excel', ['divisi_id' => $this->divisi->id]));

        $excelResponse->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $excelResponse->headers->get('content-disposition'));

        // Pastikan laporan blade tidak menampilkan ikon pada Unduh PDF / Unduh Excel
        $this->actingAs($this->ketua)
            ->get(route('admin.laporan'))
            ->assertOk()
            ->assertDontSee('picture_as_pdf')
            ->assertDontSee('table_view');

        // Verifikasi style bold + border tipis (1px) pada header Excel
        $filePath = $excelResponse->getFile()->getPathname();
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $this->assertTrue($sheet->getStyle('A1')->getFont()->getBold());
        $this->assertSame(
            \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            $sheet->getStyle('A1')->getBorders()->getBottom()->getBorderStyle()
        );
    }
}
