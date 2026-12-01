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
use Yajra\DataTables\Facades\DataTables;

class MonitoringController extends Controller
{
    /**
     * Tabel pantau capaian tugas.
     * Mendukung filter divisi, status, dan pencarian keyword via Yajra DataTables.
     */
    public function index(Request $request)
    {
        $totalTugas = Tugas::count();
        $divisiList = Divisi::orderBy('nama_divisi')->get();

        return view('admin.monitoring', compact('totalTugas', 'divisiList'));
    }

    /**
     * Endpoint JSON server-side Yajra DataTables untuk tabel monitoring capaian tugas.
     */
    public function data(Request $request): JsonResponse
    {
        $query = Tugas::query()
            ->leftJoin('divisi', 'tugas.divisi_id', '=', 'divisi.id')
            ->leftJoin('users as pic', 'tugas.ditugaskan_ke', '=', 'pic.id')
            ->with(['divisi', 'penanggungjawab', 'pembuat', 'pengumpulan.pengirim'])
            ->select('tugas.*');

        if (!$request->filled('order.0.column')) {
            $query->latest('tugas.created_at');
        }

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request) {
                if ($request->filled('divisi_id')) {
                    $q->where('tugas.divisi_id', (int) $request->input('divisi_id'));
                }

                if ($request->filled('status')) {
                    $status = $request->string('status')->toString();
                    if ($status === 'selesai' || $status === 'sudah_dikerjakan') {
                        $q->whereIn('tugas.status', ['selesai', 'sudah_dikerjakan']);
                    } else {
                        $q->where('tugas.status', $status);
                    }
                }

                $keyword = trim((string) ($request->input('search_keyword') ?? $request->input('search.value') ?? ''));
                if ($keyword === '') {
                    return;
                }

                $q->where(function ($sub) use ($keyword) {
                    $like = '%' . $keyword . '%';
                    $sub->where('tugas.judul_tugas', 'like', $like)
                        ->orWhere('tugas.deskripsi', 'like', $like)
                        ->orWhere('divisi.nama_divisi', 'like', $like)
                        ->orWhere('pic.nama_lengkap', 'like', $like);
                });
            })
            ->addColumn('tugas_info', function (Tugas $t): string {
                $reviewUrl = e(route('admin.review', $t));
                $judul = e($t->judul_tugas);
                $tipe = e($t->tipe_target);

                return '<a href="' . $reviewUrl . '"'
                    . ' class="font-sans font-semibold text-[13px] text-slate-900 hover:text-blue-700 hover:underline line-clamp-2 whitespace-normal leading-snug no-underline"'
                    . ' title="' . $judul . '">'
                    . $judul
                    . '</a>'
                    . '<span class="font-sans text-xs text-slate-600 capitalize block mt-1 whitespace-normal leading-snug">'
                    . 'Target: ' . $tipe
                    . '</span>';
            })
            ->addColumn('divisi_badge', function (Tugas $t): string {
                $namaDivisi = e($t->divisi?->nama_divisi ?? 'Umum');

                return '<span class="font-sans text-sm text-slate-700 leading-snug whitespace-normal">'
                    . $namaDivisi
                    . '</span>';
            })
            ->addColumn('pic_nama', function (Tugas $t): string {
                return '<span class="font-sans text-[13px] text-slate-900 whitespace-normal leading-snug">'
                    . e($t->penanggungjawab?->nama_lengkap ?? '—')
                    . '</span>';
            })
            ->addColumn('status_badge', function (Tugas $t): string {
                if ($t->status === 'selesai' || $t->status === 'sudah_dikerjakan') {
                    return '<span class="font-sans text-xs font-medium text-emerald-700 whitespace-nowrap">Sudah Dikerjakan</span>';
                }
                if ($t->status === 'sedang_dikerjakan') {
                    return '<span class="font-sans text-xs font-normal text-slate-600 whitespace-nowrap">Sedang Dikerjakan</span>';
                }

                return '<span class="font-sans text-xs font-normal text-slate-600 whitespace-nowrap">Belum Dikerjakan</span>';
            })
            ->addColumn('prioritas_badge', function (Tugas $t): string {
                return match ($t->prioritas) {
                    'mendesak' => '<span class="font-sans text-xs font-semibold text-rose-700 whitespace-nowrap">Mendesak</span>',
                    'tinggi' => '<span class="font-sans text-xs font-medium text-amber-700 whitespace-nowrap">Tinggi</span>',
                    'sedang' => '<span class="font-sans text-xs font-normal text-slate-600 whitespace-nowrap">Sedang</span>',
                    default => '<span class="font-sans text-xs font-normal text-slate-600 whitespace-nowrap">Rendah</span>',
                };
            })
            ->addColumn('progres_bar', function (Tugas $t): string {
                $persen = (int) $t->progres_persen;
                $barWidth = min(100, max(0, $persen));
                $barColor = $persen >= 100 ? 'bg-emerald-600' : 'bg-blue-600';

                if ($t->tipe_target === 'numerik' && $t->target_jumlah) {
                    $label = '<span class="font-semibold text-slate-900">' . (int) $t->jumlah_tercapai . '</span>'
                        . '<span class="text-slate-400">/' . (int) $t->target_jumlah . '</span>';
                } else {
                    $label = '<span class="font-semibold text-slate-900">' . $persen . '%</span>';
                }

                return '<div class="flex flex-col items-end text-right">'
                    . '<div class="font-mono tabular-nums text-[13px] leading-snug whitespace-nowrap">' . $label . '</div>'
                    . '<div class="w-24 h-1.5 bg-slate-100 rounded-full overflow-hidden ml-auto mt-1.5">'
                    . '<div class="h-full ' . $barColor . ' rounded-full" style="width: ' . $barWidth . '%;"></div>'
                    . '</div>'
                    . '</div>';
            })
            ->addColumn('tenggat_info', function (Tugas $t): string {
                if (!$t->tenggat_waktu) {
                    return '<span class="text-slate-600">—</span>';
                }

                $isDone = in_array($t->status, ['selesai', 'sudah_dikerjakan'], true);
                $today = now()->startOfDay();
                $deadlineDay = $t->tenggat_waktu->copy()->startOfDay();
                $diffDays = (int) $today->diffInDays($deadlineDay, false);

                if (!$isDone && $diffDays <= 0) {
                    $dateClass = 'text-rose-700 font-semibold';
                } elseif (!$isDone && $diffDays <= 3) {
                    $dateClass = 'text-amber-700 font-semibold';
                } else {
                    $dateClass = 'text-slate-600';
                }

                $html = '<div class="font-mono tabular-nums ' . $dateClass . '">'
                    . e($t->tenggat_waktu->format('d/m/Y'))
                    . '</div>';

                if (!$isDone && ($t->tenggat_waktu->isPast() || $diffDays < 0)) {
                    $html .= '<div class="font-sans text-xs font-semibold text-rose-700 mt-0.5 whitespace-nowrap">Terlambat</div>';
                }

                return $html;
            })
            ->addColumn('verifikasi_cell', function (Tugas $t): string {
                $pendingSub = $t->pengumpulan->where('status_verifikasi', 'menunggu')->last();
                $latestSub = $t->pengumpulan->sortByDesc('dikirim_pada')->first();

                if ($pendingSub) {
                    $commonAttrs = sprintf(
                        'data-action="%s" data-judul="%s" data-pengirim="%s" data-catatan="%s"',
                        e(route('admin.verifikasi', $pendingSub)),
                        e($t->judul_tugas),
                        e($pendingSub->pengirim?->nama_lengkap ?? 'Panitia'),
                        e($pendingSub->catatan_ketua ?? '')
                    );

                    return '<div class="flex flex-col gap-1">'
                        . '<span class="font-sans text-xs font-medium text-amber-700 whitespace-nowrap">Menunggu</span>'
                        . '<div class="inline-flex items-center gap-1">'
                        . '<button type="button" ' . $commonAttrs . ' data-aksi="disetujui"'
                        . ' class="btn-monitoring-verifikasi px-1.5 py-0.5 text-[11px] font-medium text-white bg-blue-700 hover:bg-blue-800 rounded transition-colors"'
                        . ' title="ACC Laporan Ini">ACC</button>'
                        . '<button type="button" ' . $commonAttrs . ' data-aksi="perlu_revisi"'
                        . ' class="btn-monitoring-verifikasi px-1.5 py-0.5 text-[11px] font-medium text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 rounded transition-colors"'
                        . ' title="Tolak / Revisi">Revisi</button>'
                        . '</div>'
                        . '</div>';
                }

                if ($latestSub) {
                    if ($latestSub->status_verifikasi === 'disetujui') {
                        return '<span class="font-sans text-xs font-medium text-emerald-700 whitespace-nowrap">Disetujui</span>';
                    }
                    if ($latestSub->status_verifikasi === 'perlu_revisi') {
                        return '<span class="font-sans text-xs font-semibold text-rose-700 whitespace-nowrap">Ditolak</span>';
                    }
                }

                return '<span class="text-slate-600 text-xs">—</span>';
            })
            ->addColumn('aksi', function (Tugas $t): string {
                return '<a href="' . e(route('admin.review', $t)) . '"'
                    . ' class="inline-flex items-center gap-0.5 px-2 py-1 text-xs font-sans font-medium text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 rounded-md transition-colors no-underline whitespace-nowrap">'
                    . '<span>Detail</span>'
                    . '<span class="material-symbols-outlined text-[14px]">arrow_forward</span>'
                    . '</a>';
            })
            ->rawColumns(['tugas_info', 'divisi_badge', 'pic_nama', 'status_badge', 'prioritas_badge', 'progres_bar', 'tenggat_info', 'verifikasi_cell', 'aksi'])
            ->toJson();
    }

    /**
     * Menampilkan detail tugas beserta semua pengumpulan/submission.
     */
    public function review(Tugas $tugas)
    {
        $tugas->load(['divisi', 'penanggungjawab', 'pembuat', 'pengumpulan.pengirim', 'riwayatAktivitas.user']);

        return view('admin.review', compact('tugas'));
    }

    /**
     * Proses verifikasi pengumpulan tugas secara atomik dengan DB::transaction:
     * - disetujui: akumulasi jumlah_tercapai, update status tugas jika target terpenuhi
     * - perlu_revisi: simpan catatan_ketua
     * Log riwayat_aktivitas dicatat otomatis oleh trigger saat status_verifikasi berubah.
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

                // Akumulasi jumlah_tercapai pada tugas
                if ($tugas->tipe_target === 'numerik' && $pengumpulan->jumlah_progres > 0) {
                    $totalCapaian = PengumpulanTugas::where('tugas_id', $tugas->id)
                        ->where('status_verifikasi', 'disetujui')
                        ->sum('jumlah_progres');

                    $tugas->jumlah_tercapai = $totalCapaian;
                }

                // Cek apakah target terpenuhi untuk auto-selesai
                if ($tugas->tipe_target === 'numerik' && $tugas->target_jumlah) {
                    if ($tugas->jumlah_tercapai >= $tugas->target_jumlah) {
                        $tugas->status = 'selesai';
                        $tugas->progres_persen = 100;
                    } else {
                        $tugas->progres_persen = min(100, (int) round(($tugas->jumlah_tercapai / $tugas->target_jumlah) * 100));
                    }
                } elseif (in_array($tugas->tipe_target, ['dokumen', 'checklist'])) {
                    // Untuk dokumen/checklist, disetujui = selesai
                    $tugas->status = 'selesai';
                    $tugas->progres_persen = 100;
                }

                if ($tugas->status !== 'selesai' && $tugas->status === 'belum_dikerjakan') {
                    $tugas->status = 'sedang_dikerjakan';
                }

                $tugas->save();
            } else {
                $pengumpulan->update([
                    'status_verifikasi' => 'perlu_revisi',
                    'catatan_ketua'     => $request->catatan_ketua,
                ]);
            }

            if ($statusLama === $aksi) {
                RiwayatAktivitas::create([
                    'tugas_id'        => $tugas->id,
                    'admin_id'        => Auth::id(),
                    'jenis_aktivitas' => $aksi === 'disetujui' ? 'verifikasi_disetujui' : 'verifikasi_revisi',
                    'keterangan'      => 'Ketua memperbarui catatan verifikasi laporan dari ' . ($pengumpulan->pengirim?->nama_lengkap ?? 'Panitia') . '.',
                    'created_at'      => now(),
                ]);
            }
        });

        return redirect()->route('admin.review', $tugas)
            ->with('success', $aksi === 'disetujui'
                ? 'Laporan berhasil disetujui.'
                : 'Revisi telah diminta.');
    }
}
