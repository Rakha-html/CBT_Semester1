<?php

namespace Tests\Feature;

use App\Models\Divisi;
use App\Models\PengumpulanTugas;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDataTablesTest extends TestCase
{
    use RefreshDatabase;

    private User $ketua;
    private User $panitiaA;
    private User $panitiaB;
    private Divisi $divisiPublikasi;
    private Divisi $divisiLogistik;

    protected function setUp(): void
    {
        parent::setUp();

        $this->divisiPublikasi = Divisi::create([
            'nama_divisi' => 'Publikasi & Dokumentasi',
            'deskripsi' => 'Divisi publikasi',
        ]);

        $this->divisiLogistik = Divisi::create([
            'nama_divisi' => 'Logistik & Perlengkapan',
            'deskripsi' => 'Divisi logistik',
        ]);

        $this->ketua = User::create([
            'divisi_id' => null,
            'nama_lengkap' => 'Ketua SPMB',
            'email' => 'ketua@example.test',
            'password' => Hash::make('password'),
            'peran' => 'ketua_spmb',
        ]);

        $this->panitiaA = User::create([
            'divisi_id' => $this->divisiPublikasi->id,
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'password' => Hash::make('password'),
            'peran' => 'panitia',
        ]);

        $this->panitiaB = User::create([
            'divisi_id' => $this->divisiLogistik->id,
            'nama_lengkap' => 'Ani Wijaya',
            'email' => 'ani@example.test',
            'password' => Hash::make('password'),
            'peran' => 'panitia',
        ]);
    }

    public function test_panitia_cannot_access_admin_datatables_endpoints(): void
    {
        $this->actingAs($this->panitiaA)
            ->get(route('admin.bukti-laporan.data'))
            ->assertStatus(403);

        $this->actingAs($this->panitiaA)
            ->get(route('admin.monitoring.data'))
            ->assertStatus(403);
    }

    public function test_bukti_laporan_page_and_datatables_ajax_filter_sort_and_xss_escaping(): void
    {
        $tugasA = Tugas::create([
            'divisi_id' => $this->divisiPublikasi->id,
            'dibuat_oleh' => $this->ketua->id,
            'ditugaskan_ke' => $this->panitiaA->id,
            'judul_tugas' => 'Sebar Brosur <script>alert("xss")</script>',
            'deskripsi' => 'Target sekolah',
            'tipe_target' => 'numerik',
            'prioritas' => 'tinggi',
            'status' => 'sedang_dikerjakan',
            'progres_persen' => 50,
            'target_jumlah' => 100,
            'jumlah_tercapai' => 50,
        ]);

        $tugasB = Tugas::create([
            'divisi_id' => $this->divisiLogistik->id,
            'dibuat_oleh' => $this->ketua->id,
            'ditugaskan_ke' => $this->panitiaB->id,
            'judul_tugas' => 'Siapkan Spanduk Utama',
            'deskripsi' => 'Area gerbang',
            'tipe_target' => 'dokumen',
            'prioritas' => 'sedang',
            'status' => 'selesai',
            'progres_persen' => 100,
        ]);

        PengumpulanTugas::create([
            'tugas_id' => $tugasA->id,
            'dikirim_oleh' => $this->panitiaA->id,
            'jumlah_progres' => 25,
            'tautan_berkas' => 'javascript:alert(1)',
            'catatan_kendala' => 'Kendala "hujan" & <img src=x onerror=alert(1)>',
            'status_verifikasi' => 'menunggu',
            'dikirim_pada' => now()->subHour(),
        ]);

        PengumpulanTugas::create([
            'tugas_id' => $tugasB->id,
            'dikirim_oleh' => $this->panitiaB->id,
            'jumlah_progres' => 0,
            'tautan_berkas' => 'https://example.test/bukti.pdf',
            'catatan_kendala' => 'Terpasang rapi',
            'status_verifikasi' => 'disetujui',
            'catatan_ketua' => 'Bagus',
            'dikirim_pada' => now(),
        ]);

        $this->actingAs($this->ketua)
            ->get(route('admin.bukti-laporan'))
            ->assertOk()
            ->assertSee('bukti-laporan-table')
            ->assertSee('dataTables.min.js');

        $response = $this->actingAs($this->ketua)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->getJson(route('admin.bukti-laporan.data', [
                'draw' => 1,
                'start' => 0,
                'length' => 12,
                'status_verifikasi' => 'menunggu',
                'divisi_id' => $this->divisiPublikasi->id,
                'search_keyword' => 'Brosur',
                'columns' => [
                    ['data' => 'pengirim_info', 'name' => 'pengirim.nama_lengkap', 'orderable' => 'true'],
                    ['data' => 'tugas_info', 'name' => 'tugas.judul_tugas', 'orderable' => 'true'],
                ],
                'order' => [
                    ['column' => 0, 'dir' => 'asc'],
                ],
            ]));

        $response->assertOk()
            ->assertJsonPath('draw', 1)
            ->assertJsonPath('recordsTotal', 2)
            ->assertJsonPath('recordsFiltered', 1);

        $row = $response->json('data.0');
        $this->assertStringContainsString('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', $row['tugas_info']);
        $this->assertStringNotContainsString('<script>', $row['tugas_info']);
        $this->assertStringNotContainsString('w-7 h-7', $row['pengirim_info']);
        $this->assertStringNotContainsString('<img src=x', $row['deliverables_info']);
        $this->assertStringNotContainsString('<a href="javascript:', $row['deliverables_info']);
        $this->assertStringContainsString('line-clamp-2 text-xs text-slate-600 leading-relaxed', $row['deliverables_info']);
        $this->assertStringContainsString('&middot;', $row['waktu_kirim']);
        $this->assertStringContainsString('ACC', $row['aksi']);
        $this->assertStringContainsString('Revisi', $row['aksi']);
    }

    public function test_monitoring_page_and_datatables_ajax_relational_sort_and_filter(): void
    {
        Tugas::create([
            'divisi_id' => $this->divisiPublikasi->id,
            'dibuat_oleh' => $this->ketua->id,
            'ditugaskan_ke' => $this->panitiaA->id,
            'judul_tugas' => 'Kampanye Media Sosial',
            'deskripsi' => 'Instagram dan TikTok',
            'tipe_target' => 'numerik',
            'prioritas' => 'mendesak',
            'status' => 'sedang_dikerjakan',
            'progres_persen' => 40,
            'target_jumlah' => 10,
            'jumlah_tercapai' => 4,
            'tenggat_waktu' => now()->subDay(),
        ]);

        Tugas::create([
            'divisi_id' => $this->divisiLogistik->id,
            'dibuat_oleh' => $this->ketua->id,
            'ditugaskan_ke' => $this->panitiaB->id,
            'judul_tugas' => 'Cetak Kartu Peserta',
            'deskripsi' => 'Batch 1',
            'tipe_target' => 'checklist',
            'prioritas' => 'rendah',
            'status' => 'selesai',
            'progres_persen' => 100,
        ]);

        $this->actingAs($this->ketua)
            ->get(route('admin.monitoring'))
            ->assertOk()
            ->assertSee('monitoring-table')
            ->assertSee('dataTables.min.js');

        $response = $this->actingAs($this->ketua)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->getJson(route('admin.monitoring.data', [
                'draw' => 2,
                'start' => 0,
                'length' => 15,
                'divisi_id' => $this->divisiPublikasi->id,
                'status' => 'sedang_dikerjakan',
                'search_keyword' => 'Budi',
                'columns' => [
                    ['data' => 'tugas_info', 'name' => 'tugas.judul_tugas', 'orderable' => 'true'],
                    ['data' => 'divisi_badge', 'name' => 'divisi.nama_divisi', 'orderable' => 'true'],
                    ['data' => 'pic_nama', 'name' => 'pic.nama_lengkap', 'orderable' => 'true'],
                ],
                'order' => [
                    ['column' => 2, 'dir' => 'desc'],
                ],
            ]));

        $response->assertOk()
            ->assertJsonPath('draw', 2)
            ->assertJsonPath('recordsTotal', 2)
            ->assertJsonPath('recordsFiltered', 1);

        $row = $response->json('data.0');
        $this->assertStringContainsString('Kampanye Media Sosial', $row['tugas_info']);
        $this->assertStringContainsString('Budi Santoso', $row['pic_nama']);
        $this->assertStringContainsString('text-rose-700 font-semibold', $row['tenggat_info']);
        $this->assertStringContainsString('Terlambat', $row['tenggat_info']);
        $this->assertStringNotContainsString('border-slate-200', $row['divisi_badge']);
    }
}
