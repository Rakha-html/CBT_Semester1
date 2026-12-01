<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use App\Models\PengumpulanTugas;
use App\Models\RiwayatAktivitas;
use App\Models\Tugas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class BuktiLaporanController extends Controller
{
    /**
     * Halaman bukti laporan tugas dari seluruh panitia divisi.
     */
    public function index(Request $request)
    {
        // Statistik laporan
        $totalLaporan = PengumpulanTugas::count();
        $menungguVerifikasi = PengumpulanTugas::where('status_verifikasi', 'menunggu')->count();
        $disetujuiCount = PengumpulanTugas::where('status_verifikasi', 'disetujui')->count();
        $perluRevisiCount = PengumpulanTugas::where('status_verifikasi', 'perlu_revisi')->count();

        $divisiList = Divisi::orderBy('nama_divisi')->get();

        return view('admin.bukti-laporan', compact(
            'divisiList',
            'totalLaporan',
            'menungguVerifikasi',
            'disetujuiCount',
            'perluRevisiCount'
        ));
    }

    /**
     * Endpoint JSON server-side Yajra DataTables untuk tabel bukti laporan.
     */
    public function data(Request $request): JsonResponse
    {
        $query = PengumpulanTugas::query()
            ->leftJoin('tugas', 'pengumpulan_tugas.tugas_id', '=', 'tugas.id')
            ->leftJoin('divisi', 'tugas.divisi_id', '=', 'divisi.id')
            ->leftJoin('users as pengirim', 'pengumpulan_tugas.dikirim_oleh', '=', 'pengirim.id')
            ->with(['tugas.divisi', 'pengirim'])
            ->select('pengumpulan_tugas.*');

        if (!$request->filled('order.0.column')) {
            $query->latest('pengumpulan_tugas.dikirim_pada');
        }

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request) {
                if ($request->filled('status_verifikasi')) {
                    $q->where('pengumpulan_tugas.status_verifikasi', $request->string('status_verifikasi')->toString());
                }

                if ($request->filled('divisi_id')) {
                    $q->where('tugas.divisi_id', (int) $request->input('divisi_id'));
                }

                $keyword = trim((string) ($request->input('search_keyword') ?? $request->input('search.value') ?? ''));
                if ($keyword === '') {
                    return;
                }

                $q->where(function ($sub) use ($keyword) {
                    $like = '%' . $keyword . '%';
                    $sub->where('tugas.judul_tugas', 'like', $like)
                        ->orWhere('pengirim.nama_lengkap', 'like', $like)
                        ->orWhere('divisi.nama_divisi', 'like', $like)
                        ->orWhere('pengumpulan_tugas.catatan_kendala', 'like', $like)
                        ->orWhere('pengumpulan_tugas.catatan_ketua', 'like', $like);
                });
            })
            ->addColumn('pengirim_info', function (PengumpulanTugas $p): string {
                $namaPengirim = $p->pengirim?->nama_lengkap ?? 'Panitia';
                $namaDivisi = $p->tugas?->divisi?->nama_divisi ?? 'Umum';

                return '<div class="min-w-0">'
                    . '<div class="font-semibold text-slate-900 text-[13px] leading-snug whitespace-normal break-words">' . e($namaPengirim) . '</div>'
                    . '<div class="mt-0.5 text-xs font-sans text-slate-500 whitespace-normal leading-snug">' . e($namaDivisi) . '</div>'
                    . '</div>';
            })
            ->addColumn('tugas_info', function (PengumpulanTugas $p): string {
                $tugas = $p->tugas;
                if (!$tugas) {
                    return '<span class="text-slate-600">—</span>';
                }

                $reviewUrl = e(route('admin.review', $tugas));
                $judul = e($tugas->judul_tugas);
                $tipe = e($tugas->tipe_target);
                $persen = (int) $tugas->progres_persen;

                return '<a href="' . $reviewUrl . '" class="font-semibold text-[13px] text-slate-900 hover:text-blue-700 hover:underline line-clamp-2 whitespace-normal leading-snug no-underline">'
                    . $judul
                    . '</a>'
                    . '<div class="mt-1 text-xs font-sans text-slate-600 whitespace-normal leading-snug">'
                    . '<span class="capitalize">' . $tipe . '</span> &middot; '
                    . '<span>Progres: <strong class="font-mono text-slate-900 tabular-nums">' . $persen . '%</strong></span>'
                    . '</div>';
            })
            ->addColumn('deliverables_info', function (PengumpulanTugas $p): string {
                $parts = [];

                if ($p->tugas?->tipe_target === 'numerik' && $p->jumlah_progres) {
                    $parts[] = '<div class="mb-1.5">'
                        . '<span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-sans font-medium bg-slate-50 text-slate-900 border border-slate-200">'
                        . '<span class="font-mono tabular-nums mr-1">+' . (int) $p->jumlah_progres . '</span>'
                        . '<span class="font-sans">capaian</span>'
                        . '</span>'
                        . '</div>';
                }

                if ($p->tautan_berkas) {
                    $tautan = e($p->tautan_berkas);
                    if (Str::startsWith($p->tautan_berkas, ['http://', 'https://'])) {
                        $parts[] = '<a href="' . $tautan . '" target="_blank" rel="noopener noreferrer"'
                            . ' class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-medium text-blue-700 bg-white border border-slate-300 hover:bg-slate-50 no-underline">'
                            . '<span class="material-symbols-outlined text-[15px] shrink-0">open_in_new</span>'
                            . '<span>Buka Tautan</span>'
                            . '</a>';
                    } else {
                        $parts[] = '<span class="font-mono block break-all text-xs text-slate-900 line-clamp-2 leading-snug" title="' . $tautan . '">'
                            . $tautan
                            . '</span>';
                    }
                }

                if ($p->catatan_kendala) {
                    $catatan = e($p->catatan_kendala);
                    $parts[] = '<p class="not-italic line-clamp-2 text-xs text-slate-600 leading-relaxed mt-1.5 m-0" title="' . $catatan . '">'
                        . $catatan
                        . '</p>';
                }

                return $parts !== [] ? implode('', $parts) : '<span class="text-slate-600 text-xs">—</span>';
            })
            ->addColumn('status_badge', function (PengumpulanTugas $p): string {
                $badge = match ($p->status_verifikasi) {
                    'disetujui' => '<span class="font-sans text-xs font-medium text-emerald-700 whitespace-nowrap">Disetujui</span>',
                    'perlu_revisi' => '<span class="font-sans text-xs font-semibold text-rose-700 whitespace-nowrap">Ditolak</span>',
                    default => '<span class="font-sans text-xs font-medium text-amber-700 whitespace-nowrap">Menunggu</span>',
                };

                if ($p->catatan_ketua) {
                    $catatanKetua = e($p->catatan_ketua);
                    $badge .= '<div class="mt-1.5 flex items-start gap-1" title="' . $catatanKetua . '">'
                        . '<span class="material-symbols-outlined text-[14px] text-blue-700 shrink-0 mt-0.5">chat</span>'
                        . '<span class="line-clamp-2 text-xs text-slate-600 leading-relaxed">' . $catatanKetua . '</span>'
                        . '</div>';
                }

                return $badge;
            })
            ->addColumn('waktu_kirim', function (PengumpulanTugas $p): string {
                if (!$p->dikirim_pada) {
                    return '<div class="font-mono tabular-nums text-xs leading-snug text-slate-700">—</div>';
                }

                return '<div class="font-mono tabular-nums text-xs text-slate-700 leading-snug whitespace-nowrap">'
                    . e($p->dikirim_pada->format('d/m/Y')) . ' &middot; ' . e($p->dikirim_pada->format('H:i'))
                    . '</div>'
                    . '<div class="text-xs font-sans text-slate-500 mt-0.5 leading-snug">'
                    . e($p->dikirim_pada->diffForHumans())
                    . '</div>';
            })
            ->addColumn('aksi', function (PengumpulanTugas $p): string {
                $namaPengirim = $p->pengirim?->nama_lengkap ?? 'Panitia';
                $namaDivisi = $p->tugas?->divisi?->nama_divisi ?? 'Umum';
                $commonAttrs = sprintf(
                    'data-action="%s" data-judul="%s" data-pengirim="%s" data-catatan="%s"',
                    e(route('admin.bukti-laporan.verifikasi', $p)),
                    e($p->tugas?->judul_tugas ?? '-'),
                    e($namaPengirim . ' (' . $namaDivisi . ')'),
                    e($p->catatan_ketua ?? '')
                );

                if ($p->status_verifikasi === 'menunggu') {
                    return '<div class="inline-flex items-center justify-end gap-1.5 flex-nowrap">'
                        . '<button type="button" ' . $commonAttrs . ' data-aksi="disetujui"'
                        . ' class="btn-verifikasi-modal inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-medium whitespace-nowrap bg-blue-700 hover:bg-blue-800 text-white transition-colors"'
                        . ' title="Setujui (ACC)">'
                        . '<span class="material-symbols-outlined text-[14px]">check</span>'
                        . '<span>ACC</span>'
                        . '</button>'
                        . '<button type="button" ' . $commonAttrs . ' data-aksi="perlu_revisi"'
                        . ' class="btn-verifikasi-modal inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-medium whitespace-nowrap bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 transition-colors"'
                        . ' title="Tolak / Minta Revisi">'
                        . '<span class="material-symbols-outlined text-[14px]">replay</span>'
                        . '<span>Revisi</span>'
                        . '</button>'
                        . '</div>';
                }

                return '<button type="button" ' . $commonAttrs . ' data-aksi="' . e($p->status_verifikasi) . '"'
                    . ' class="btn-verifikasi-modal inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-medium whitespace-nowrap bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 transition-colors"'
                    . ' title="Ubah Status Verifikasi">'
                    . '<span class="material-symbols-outlined text-[14px]">edit</span>'
                    . '<span>Ubah Status</span>'
                    . '</button>';
            })
            ->rawColumns(['pengirim_info', 'tugas_info', 'deliverables_info', 'status_badge', 'waktu_kirim', 'aksi'])
            ->toJson();
    }

    /**
     * Verifikasi laporan tugas (Setujui / Minta Revisi) secara atomik dengan DB::transaction.
     * Log riwayat_aktivitas dicatat otomatis oleh database trigger saat status_verifikasi berubah.
     */
    public function verifikasi(Request $request, PengumpulanTugas $pengumpulan)
    {
        $request->validate([
            'aksi'          => 'required|in:disetujui,perlu_revisi',
            'catatan_ketua' => 'nullable|string|max:1000',
        ]);

        $tugas = $pengumpulan->tugas;
        $aksi = $request->aksi;
        $statusLama = $pengumpulan->status_verifikasi;

        DB::transaction(function () use ($request, $pengumpulan, $tugas, $aksi, $statusLama) {
            if ($aksi === 'disetujui') {
                $pengumpulan->update([
                    'status_verifikasi' => 'disetujui',
                    'catatan_ketua'     => $request->catatan_ketua,
                ]);

                // Akumulasi progres numerik
                if ($tugas->tipe_target === 'numerik' && $pengumpulan->jumlah_progres > 0) {
                    $totalCapaian = PengumpulanTugas::where('tugas_id', $tugas->id)
                        ->where('status_verifikasi', 'disetujui')
                        ->sum('jumlah_progres');

                    $tugas->jumlah_tercapai = $totalCapaian;
                }

                // Update status & progres persen
                if ($tugas->tipe_target === 'numerik' && $tugas->target_jumlah > 0) {
                    if ($tugas->jumlah_tercapai >= $tugas->target_jumlah) {
                        $tugas->status = 'selesai';
                        $tugas->progres_persen = 100;
                    } else {
                        $tugas->progres_persen = min(100, (int) round(($tugas->jumlah_tercapai / $tugas->target_jumlah) * 100));
                        if ($tugas->status === 'belum_dikerjakan') {
                            $tugas->status = 'sedang_dikerjakan';
                        }
                    }
                } else {
                    // Untuk dokumen / checklist, persetujuan menandakan tugas selesai
                    $tugas->status = 'selesai';
                    $tugas->progres_persen = 100;
                }

                $tugas->save();
            } else {
                $pengumpulan->update([
                    'status_verifikasi' => 'perlu_revisi',
                    'catatan_ketua'     => $request->catatan_ketua,
                ]);
            }

            // Jika hanya memperbarui catatan pada status yang sama, catat manual (perubahan status dicatat trigger)
            if ($statusLama === $aksi) {
                RiwayatAktivitas::create([
                    'tugas_id'        => $tugas->id,
                    'admin_id'        => Auth::id(),
                    'jenis_aktivitas' => $aksi === 'disetujui' ? 'verifikasi_disetujui' : 'verifikasi_revisi',
                    'keterangan'      => 'Ketua SPMB memperbarui catatan verifikasi laporan dari ' . ($pengumpulan->pengirim?->nama_lengkap ?? 'Panitia') . '.',
                    'created_at'      => now(),
                ]);
            }
        });

        return redirect()->back()->with(
            'success',
            $aksi === 'disetujui'
                ? 'Bukti laporan berhasil disetujui.'
                : 'Permintaan revisi berhasil dikirim ke panitia.'
        );
    }
}
