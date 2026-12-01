<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <title>Laporan Pertanggungjawaban SPMB</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #0f172a;
            margin: 20px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header h1 {
            font-size: 16px;
            margin: 0 0 4px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 2px 0;
            color: #475569;
            font-size: 10px;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .summary-table td {
            width: 25%;
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: center;
            background-color: #f8fafc;
        }
        .summary-val {
            font-size: 15px;
            font-weight: bold;
            color: #0f172a;
        }
        .summary-lbl {
            font-size: 9px;
            color: #475569;
            margin-top: 2px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            text-align: left;
            padding: 7px 6px;
            border: 1px solid #cbd5e1;
        }
        .data-table td {
            padding: 6px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
            font-size: 10px;
        }
        .text-right {
            text-align: right !important;
        }
        .status-done { color: #047857; font-weight: bold; }
        .status-warn { color: #b45309; font-weight: bold; }
        .status-crit { color: #be123c; font-weight: bold; }
        .status-mute { color: #475569; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Pertanggungjawaban Panitia SPMB</h1>
        <p>Tahun Anggaran 2025/2026 &bull; Filter Divisi: {{ $divisiLabel }}</p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-val">{{ $totalTugas }}</div>
                <div class="summary-lbl">Total Tugas</div>
            </td>
            <td>
                <div class="summary-val" style="color:#047857;">{{ $tugasSelesai }}</div>
                <div class="summary-lbl">Sudah Dikerjakan</div>
            </td>
            <td>
                <div class="summary-val" style="color:#b45309;">{{ $tugasBerjalan }}</div>
                <div class="summary-lbl">Sedang Dikerjakan</div>
            </td>
            <td>
                <div class="summary-val" style="color:#475569;">{{ $tugasBelum }}</div>
                <div class="summary-lbl">Belum Dikerjakan</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 24%;">Judul Tugas</th>
                <th style="width: 15%;">Divisi</th>
                <th style="width: 14%;">PIC</th>
                <th style="width: 8%;">Tipe</th>
                <th style="width: 10%;" class="text-right">Progres</th>
                <th style="width: 11%;">Status</th>
                <th style="width: 7%;">Prioritas</th>
                <th style="width: 7%;">Tenggat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tugas as $index => $t)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $t->judul_tugas }}</strong></td>
                    <td>{{ $t->divisi?->nama_divisi ?? '—' }}</td>
                    <td>{{ $t->penanggungjawab?->nama_lengkap ?? '—' }}</td>
                    <td style="text-transform: capitalize;">{{ $t->tipe_target }}</td>
                    <td class="text-right">
                        @if($t->tipe_target === 'numerik' && $t->target_jumlah)
                            <strong>{{ $t->jumlah_tercapai }}</strong>/{{ $t->target_jumlah }}
                        @else
                            <strong>{{ $t->progres_persen }}%</strong>
                        @endif
                    </td>
                    <td>
                        @if($t->status === 'selesai' || $t->status === 'sudah_dikerjakan')
                            <span class="status-done">{{ $t->badge_status['label'] }}</span>
                        @else
                            <span class="status-mute">{{ $t->badge_status['label'] }}</span>
                        @endif
                    </td>
                    <td>
                        @if($t->prioritas === 'mendesak')
                            <span class="status-crit">{{ $t->badge_prioritas['label'] }}</span>
                        @elseif($t->prioritas === 'tinggi')
                            <span class="status-warn">{{ $t->badge_prioritas['label'] }}</span>
                        @else
                            <span class="status-mute">{{ $t->badge_prioritas['label'] }}</span>
                        @endif
                    </td>
                    <td>{{ $t->tenggat_waktu?->format('d/m/Y') ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center; padding: 18px; color: #475569;">Tidak ada data tugas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
