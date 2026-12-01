<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\Tugas;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * @implements WithMapping<Tugas>
 */
class LaporanTugasExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    private int $rowNumber = 0;

    public function __construct(
        private readonly ?int $divisiId = null,
    ) {}

    public function collection(): Enumerable
    {
        $query = Tugas::with(['divisi', 'penanggungjawab']);

        if ($this->divisiId !== null) {
            $query->where('divisi_id', $this->divisiId);
        }

        return $query->orderBy('divisi_id')->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Judul Tugas',
            'Divisi',
            'PIC / Penanggung Jawab',
            'Tipe Target',
            'Kuota Target',
            'Jumlah Tercapai',
            'Progres (%)',
            'Kategori Status',
            'Prioritas',
            'Tenggat Waktu',
        ];
    }

    /**
     * @param  Tugas  $row
     */
    public function map(mixed $row): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $row->judul_tugas,
            $row->divisi?->nama_divisi ?? '—',
            $row->penanggungjawab?->nama_lengkap ?? '—',
            ucfirst($row->tipe_target),
            $row->target_jumlah ?? '—',
            $row->jumlah_tercapai ?? 0,
            $row->progres_persen . '%',
            $row->badge_status['label'],
            $row->badge_prioritas['label'],
            $row->tenggat_waktu?->format('d/m/Y') ?? '—',
        ];
    }

    public function styles(Worksheet $sheet): ?array
    {
        $highestRow = max(1, $sheet->getHighestRow());
        $sheet->getRowDimension(1)->setRowHeight(24);

        return [
            "A1:K{$highestRow}" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CBD5E1'],
                    ],
                ],
            ],
            'A1:K1' => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '0F172A'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F1F5F9'],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'indent' => 1,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '94A3B8'],
                    ],
                ],
            ],
        ];
    }
}
