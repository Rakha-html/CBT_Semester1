<?php

namespace App\Http\Controllers\Admin;

use App\Exports\LaporanTugasExport;
use App\Http\Controllers\Controller;
use App\Models\Divisi;
use App\Models\Tugas;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    /**
     * Halaman ekspor LPJ - rekapitulasi data siap cetak & ekspor PDF/Excel.
     */
    public function index(Request $request)
    {
        $data = $this->buildReportData($request);
        $data['divisiList'] = Divisi::orderBy('nama_divisi')->get();

        return view('admin.laporan', $data);
    }

    /**
     * Ekspor Laporan Pertanggungjawaban dalam format PDF menggunakan DomPDF.
     */
    public function exportPdf(Request $request)
    {
        $data = $this->buildReportData($request);
        $divisi = $request->filled('divisi_id')
            ? Divisi::find((int) $request->input('divisi_id'))
            : null;
        $data['divisiLabel'] = $divisi?->nama_divisi ?? 'Semua Divisi';

        return Pdf::loadView('admin.laporan-pdf', $data)
            ->setPaper('a4', 'landscape')
            ->download('laporan-pertanggungjawaban-spmb.pdf');
    }

    /**
     * Ekspor Laporan Pertanggungjawaban dalam format Excel (.xlsx) menggunakan Maatwebsite Excel.
     */
    public function exportExcel(Request $request)
    {
        $divisiId = $request->filled('divisi_id') ? (int) $request->input('divisi_id') : null;

        return Excel::download(
            new LaporanTugasExport($divisiId),
            'laporan-pertanggungjawaban-spmb.xlsx'
        );
    }

    /**
     * Query & agregasi ringkasan laporan bersama (DRY untuk view, PDF, dan Excel).
     */
    private function buildReportData(Request $request): array
    {
        $query = Tugas::with(['divisi', 'penanggungjawab', 'pengumpulan']);

        if ($request->filled('divisi_id')) {
            $query->where('divisi_id', (int) $request->input('divisi_id'));
        }

        $tugas = $query->orderBy('divisi_id')->orderBy('created_at', 'desc')->get();

        return [
            'tugas'         => $tugas,
            'totalTugas'    => $tugas->count(),
            'tugasSelesai'  => $tugas->filter(fn ($t) => in_array($t->status, ['selesai', 'sudah_dikerjakan']))->count(),
            'tugasBerjalan' => $tugas->where('status', 'sedang_dikerjakan')->count(),
            'tugasBelum'    => $tugas->where('status', 'belum_dikerjakan')->count(),
        ];
    }
}
