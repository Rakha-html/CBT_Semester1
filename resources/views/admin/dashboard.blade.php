@extends('layouts.app')

@section('title', 'Dashboard - SIM Monitoring SPMB')

@section('content')
<div class="flex flex-col w-full font-sans text-slate-900">

    {{-- Header Halaman --}}
    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-slate-200">
        <div class="flex items-center gap-3">
            <h1 class="text-xl font-semibold text-slate-900 tracking-tight m-0">Ringkasan Operasional SPMB</h1>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-sans font-medium bg-slate-100 text-slate-700 border border-slate-200">
                TA <span class="font-mono tabular-nums ml-1">2025/2026</span>
            </span>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.monitoring') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-md text-[13px] font-medium transition-colors no-underline">
                <span class="material-symbols-outlined text-[16px] text-slate-600">tune</span>
                <span>Konfigurasi Indikator</span>
            </a>
        </div>
    </div>

    {{-- Row 1: 4 Compact KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Card 1: Total Tugas --}}
        <div class="bg-white border border-slate-200 rounded-lg p-4 flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <span class="text-xs font-semibold text-slate-600 tracking-wider uppercase">Total Tugas</span>
                <span class="material-symbols-outlined text-[19px] text-slate-600">assignment</span>
            </div>
            <div class="mt-3">
                <div class="text-3xl font-semibold text-slate-900 tracking-tight tabular-nums font-mono">{{ $totalTugas }}</div>
                <p class="text-[13px] text-slate-600 mt-1"><span class="font-mono tabular-nums font-medium text-slate-900">{{ count($divisiCapaian) }}</span> Divisi Aktif</p>
            </div>
        </div>

        {{-- Card 2: Rata-Rata Progres --}}
        <div class="bg-white border border-slate-200 rounded-lg p-4 flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <span class="text-xs font-semibold text-slate-600 tracking-wider uppercase">Rata-Rata Progres</span>
                <span class="material-symbols-outlined text-[19px] text-slate-600">trending_up</span>
            </div>
            <div class="mt-3">
                <div class="text-3xl font-semibold text-slate-900 tracking-tight tabular-nums font-mono">{{ $persentaseProgres }}%</div>
                <div class="w-full bg-slate-200 h-1.5 rounded-full mt-2 overflow-hidden">
                    <div class="bg-blue-700 h-full rounded-full" style="width: {{ $persentaseProgres }}%"></div>
                </div>
                <p class="text-[13px] text-slate-600 mt-1.5">Akumulasi dari <span class="font-mono tabular-nums font-medium text-slate-900">{{ $totalTugas }}</span> tugas</p>
            </div>
        </div>

        {{-- Card 3: Menunggu Review --}}
        <div class="bg-white border border-slate-200 rounded-lg p-4 flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <span class="text-xs font-semibold text-slate-600 tracking-wider uppercase">Menunggu Review</span>
                <span class="material-symbols-outlined text-[19px] text-slate-600">pending_actions</span>
            </div>
            <div class="mt-3">
                <div class="text-3xl font-semibold text-slate-900 tracking-tight tabular-nums font-mono">{{ $reviewPending }}</div>
                <div class="mt-1">
                    <span class="text-[13px] {{ $reviewPending > 0 ? 'text-amber-800' : 'text-emerald-800' }} font-medium">
                        {{ $reviewPending > 0 ? 'Memerlukan Verifikasi' : 'Semua Terverifikasi' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Card 4: Tugas Selesai --}}
        <div class="bg-white border border-slate-200 rounded-lg p-4 flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <span class="text-xs font-semibold text-slate-600 tracking-wider uppercase">Tugas Selesai</span>
                <span class="material-symbols-outlined text-[19px] text-slate-600">task_alt</span>
            </div>
            <div class="mt-3">
                <div class="text-3xl font-semibold text-slate-900 tracking-tight tabular-nums font-mono">{{ $tugasSelesai }}</div>
                <div class="mt-1">
                    <span class="text-[13px] text-emerald-800 font-medium">
                        <span class="font-mono tabular-nums">{{ $totalTugas > 0 ? round(($tugasSelesai / $totalTugas) * 100) : 0 }}%</span> dari target total
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 2: Division Progress Analytics Card (Chart.js + Breakdown) --}}
    <div class="bg-white border border-slate-200 rounded-lg p-5 mb-6">
        <div class="flex items-center justify-between pb-3.5 border-b border-slate-200 mb-4">
            <h2 class="text-base font-semibold text-slate-900 m-0">Progres Divisi Pelaksana</h2>
            <a class="inline-flex items-center gap-1 text-[13px] font-medium text-blue-700 hover:text-blue-800 transition-colors no-underline" href="{{ route('admin.monitoring') }}">
                <span>Detail Capaian</span>
                <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
            </a>
        </div>
        @if(count($divisiCapaian) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-7">
                    <div class="relative w-full h-56">
                        <canvas id="divisiProgressChart"></canvas>
                    </div>
                </div>
                <div class="lg:col-span-5 space-y-3.5">
                    @foreach($divisiCapaian as $dc)
                        <div>
                            <div class="flex items-center justify-between text-[13px] mb-1">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="font-medium text-slate-900 truncate">{{ $dc['nama'] }}</span>
                                    <span class="text-slate-600 font-mono tabular-nums text-xs shrink-0">{{ $dc['tugas_selesai'] }}/{{ $dc['jumlah_tugas'] }}</span>
                                </div>
                                <span class="font-semibold text-slate-900 tabular-nums font-mono shrink-0">{{ $dc['persentase'] }}%</span>
                            </div>
                            <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                <div class="{{ $dc['persentase'] >= 100 ? 'bg-emerald-600' : 'bg-blue-700' }} h-full rounded-full transition-all duration-500" style="width: {{ min(100, $dc['persentase']) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <p class="text-[13px] text-slate-600">Belum ada data divisi.</p>
        @endif
    </div>

    {{-- Row 3: Actionable Verification Queue Table --}}
    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        {{-- Header with Title & Filter Controls --}}
        <div class="p-4 border-b border-slate-200 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-2.5">
                <h2 class="text-base font-semibold text-slate-900 m-0">Antrean Verifikasi Laporan</h2>
                @if($reviewPending > 0)
                    <span class="font-sans text-xs font-medium text-amber-700">
                        <span class="font-mono tabular-nums">{{ $reviewPending }}</span> Laporan Baru
                    </span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-3">
                {{-- Filter Tabs Satu Baris --}}
                <div class="inline-flex flex-nowrap whitespace-nowrap p-1 bg-slate-100 rounded-md border border-slate-200 overflow-x-auto max-w-full">
                    <button type="button" onclick="filterTable('semua', this)" class="filter-tab-btn px-3 py-1 text-[13px] font-semibold text-slate-900 bg-white rounded whitespace-nowrap shrink-0">Semua</button>
                    <button type="button" onclick="filterTable('menunggu', this)" class="filter-tab-btn px-3 py-1 text-[13px] font-medium text-slate-600 hover:text-slate-900 rounded transition-colors whitespace-nowrap shrink-0">Menunggu</button>
                    <button type="button" onclick="filterTable('disetujui', this)" class="filter-tab-btn px-3 py-1 text-[13px] font-medium text-slate-600 hover:text-slate-900 rounded transition-colors whitespace-nowrap shrink-0">Disetujui</button>
                    <button type="button" onclick="filterTable('perlu_revisi', this)" class="filter-tab-btn px-3 py-1 text-[13px] font-medium text-slate-600 hover:text-slate-900 rounded transition-colors whitespace-nowrap shrink-0">Ditolak</button>
                </div>

                {{-- Search Input --}}
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-[16px] text-slate-600">search</span>
                    <input id="tableSearchInput" onkeyup="searchTable()" class="h-8 pl-8 pr-3 text-[13px] bg-white border border-slate-300 rounded-md text-slate-900 placeholder-slate-600 focus:outline-none focus:border-blue-700 w-52 transition-colors" placeholder="Cari tugas / PIC..." type="text"/>
                </div>
            </div>
        </div>

        {{-- Tabular Grid View --}}
        <div class="overflow-x-auto table-scroll">
            <table class="w-full text-left text-[13px] border-collapse" id="queueTable">
                <thead>
                    <tr class="bg-slate-50 text-slate-700 text-xs uppercase tracking-wider font-semibold border-b border-slate-200">
                        <th class="py-3 px-4 font-semibold">Divisi</th>
                        <th class="py-3 px-4 font-semibold">Judul Tugas</th>
                        <th class="py-3 px-4 font-semibold">PIC / Panitia</th>
                        <th class="py-3 px-4 font-sans font-semibold text-right">Target &amp; Capaian</th>
                        <th class="py-3 px-4 font-semibold text-center">Bukti</th>
                        <th class="py-3 px-4 font-semibold text-left">Status</th>
                        <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200" id="queueTableBody">
                    @forelse($antreanLaporan as $p)
                    <tr class="hover:bg-slate-50/75 transition-colors group queue-row" data-status="{{ $p->status_verifikasi }}">
                        {{-- Divisi --}}
                        <td class="py-3.5 px-4 font-medium text-slate-900 whitespace-nowrap">
                            {{ $p->tugas->divisi->nama_divisi }}
                        </td>

                        {{-- Judul Tugas --}}
                        <td class="py-3.5 px-4 text-slate-900 font-medium max-w-xs truncate" title="{{ $p->tugas->judul_tugas }}">
                            <a href="{{ route('admin.review', $p->tugas) }}" class="text-slate-900 hover:text-blue-700 hover:underline no-underline">
                                {{ $p->tugas->judul_tugas }}
                            </a>
                        </td>

                        {{-- PIC --}}
                        <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                            {{ $p->pengirim->nama_lengkap }}
                        </td>

                        {{-- Target & Capaian --}}
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="flex flex-col items-end text-right">
                                <div class="font-mono tabular-nums text-[13px] leading-snug">
                                    @if($p->tugas->tipe_target === 'numerik' && $p->tugas->target_jumlah)
                                        <span class="font-semibold text-slate-900">{{ $p->tugas->jumlah_tercapai }}</span><span class="text-slate-400">/{{ $p->tugas->target_jumlah }}</span>
                                    @else
                                        <span class="font-semibold text-slate-900">{{ $p->tugas->progres_persen }}%</span>
                                    @endif
                                </div>
                                <div class="w-24 h-1.5 bg-slate-100 rounded-full overflow-hidden ml-auto mt-1.5">
                                    <div class="h-full rounded-full {{ $p->tugas->progres_persen >= 100 ? 'bg-emerald-600' : 'bg-blue-600' }}"
                                         style="width: {{ min(100, max(0, $p->tugas->progres_persen)) }}%;"></div>
                                </div>
                            </div>
                        </td>

                        {{-- Bukti --}}
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            @if($p->tautan_berkas)
                                @if(Str::startsWith($p->tautan_berkas, ['http://', 'https://']))
                                    <a class="inline-flex items-center gap-1 text-xs font-medium text-blue-700 hover:text-blue-800 hover:underline underline-offset-2 no-underline" href="{{ $p->tautan_berkas }}" target="_blank" rel="noopener noreferrer">
                                        <span class="material-symbols-outlined text-[15px]">description</span>
                                        <span>Lampiran</span>
                                    </a>
                                @else
                                    <span class="text-xs text-slate-600 font-mono">{{ Str::limit($p->tautan_berkas, 15) }}</span>
                                @endif
                            @else
                                <span class="text-slate-600">—</span>
                            @endif
                        </td>

                        {{-- Status --}}
                        <td class="py-3.5 px-4 text-left whitespace-nowrap">
                            @if($p->status_verifikasi === 'menunggu')
                                <span class="font-sans text-xs font-medium text-amber-700">Menunggu</span>
                            @elseif($p->status_verifikasi === 'disetujui')
                                <span class="font-sans text-xs font-medium text-emerald-700">Disetujui</span>
                            @elseif($p->status_verifikasi === 'perlu_revisi')
                                <span class="font-sans text-xs font-semibold text-rose-700">Ditolak</span>
                            @else
                                <span class="font-sans text-xs font-normal text-slate-600">{{ $p->status_verifikasi }}</span>
                            @endif
                        </td>

                        {{-- Aksi --}}
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            @if($p->status_verifikasi === 'menunggu')
                                <div class="inline-flex items-center gap-1.5">
                                    <button class="btn-dashboard-modal bg-blue-700 hover:bg-blue-800 text-white px-2.5 py-1 rounded-md font-medium text-xs transition-colors"
                                            type="button"
                                            data-action="{{ route('admin.bukti-laporan.verifikasi', $p) }}"
                                            data-judul="{{ $p->tugas->judul_tugas }}"
                                            data-pengirim="{{ $p->pengirim->nama_lengkap }}"
                                            data-aksi="disetujui"
                                            data-catatan="{{ $p->catatan_ketua ?? '' }}">
                                        ACC
                                    </button>
                                    <button class="btn-dashboard-modal bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 px-2.5 py-1 rounded-md font-medium text-xs transition-colors"
                                            type="button"
                                            data-action="{{ route('admin.bukti-laporan.verifikasi', $p) }}"
                                            data-judul="{{ $p->tugas->judul_tugas }}"
                                            data-pengirim="{{ $p->pengirim->nama_lengkap }}"
                                            data-aksi="perlu_revisi"
                                            data-catatan="{{ $p->catatan_ketua ?? '' }}">
                                        Reject
                                    </button>
                                </div>
                            @elseif($p->status_verifikasi === 'disetujui')
                                <span class="text-xs text-slate-600 font-medium">Terverifikasi</span>
                            @elseif($p->status_verifikasi === 'perlu_revisi')
                                <button class="btn-dashboard-modal bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 px-2.5 py-1 rounded-md font-medium text-xs transition-colors"
                                        type="button"
                                        data-action="{{ route('admin.bukti-laporan.verifikasi', $p) }}"
                                        data-judul="{{ $p->tugas->judul_tugas }}"
                                        data-pengirim="{{ $p->pengirim->nama_lengkap }}"
                                        data-aksi="perlu_revisi"
                                        data-catatan="{{ $p->catatan_ketua ?? '' }}">
                                    Detail Catatan
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-600 text-[13px]">
                            Belum ada antrean bukti laporan yang masuk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Table Footer / Pagination --}}
        <div class="px-4 py-3 border-t border-slate-200 bg-slate-50 flex items-center justify-between text-[13px] text-slate-600 font-sans">
            <span id="tableSummaryText">
                Menampilkan <span class="font-mono tabular-nums font-medium text-slate-900">{{ $antreanLaporan->count() }}</span> laporan antrean
            </span>
            <div class="flex items-center gap-1.5">
                <a href="{{ route('admin.bukti-laporan') }}" class="px-3 py-1 bg-white border border-slate-300 text-slate-700 rounded-md font-medium hover:bg-slate-50 transition-colors no-underline">
                    Buka Seluruh Laporan &rarr;
                </a>
            </div>
        </div>
    </div>

</div>

{{-- Modal Verifikasi Dashboard --}}
<div id="modalDashboardVerifikasi" data-ui-overlay data-ui-type="modal" tabindex="-1" aria-hidden="true" aria-labelledby="dashModalTitle"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4">
    <div class="w-full max-w-md bg-white border border-slate-200 rounded-lg overflow-hidden">
        <form id="formDashboardVerifikasi" method="POST" action="">
            @csrf
            <div class="border-b border-slate-200 py-3 px-4 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900 text-[15px] m-0" id="dashModalTitle">Verifikasi Laporan Tugas</h2>
                <button type="button" data-modal-close aria-label="Tutup"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-md text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                    <span class="material-symbols-outlined text-[19px]">close</span>
                </button>
            </div>
            <div class="p-4 space-y-4">
                <div class="p-3 bg-slate-50 rounded-md border border-slate-200">
                    <div class="font-semibold text-[14px] text-slate-900 truncate" id="dashModalTugasJudul">-</div>
                    <div class="text-[13px] text-slate-600 mt-0.5" id="dashModalPengirim">-</div>
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-slate-900 mb-1.5">Keputusan Tindakan <span class="text-rose-700">*</span></label>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <input type="radio" class="peer sr-only" name="aksi" id="dashAksiDisetujui" value="disetujui" required>
                            <label for="dashAksiDisetujui"
                                   class="w-full flex items-center justify-center gap-1.5 py-2 px-3 text-[13px] font-medium text-emerald-800 bg-white border border-emerald-200 rounded-md hover:bg-emerald-50 cursor-pointer peer-checked:bg-emerald-700 peer-checked:text-white peer-checked:border-emerald-700 transition-colors">
                                <span class="material-symbols-outlined text-[16px]">check_circle</span>
                                <span>Setujui (ACC)</span>
                            </label>
                        </div>

                        <div>
                            <input type="radio" class="peer sr-only" name="aksi" id="dashAksiRevisi" value="perlu_revisi" required>
                            <label for="dashAksiRevisi"
                                   class="w-full flex items-center justify-center gap-1.5 py-2 px-3 text-[13px] font-medium text-rose-800 bg-white border border-rose-200 rounded-md hover:bg-rose-50 cursor-pointer peer-checked:bg-rose-700 peer-checked:text-white peer-checked:border-rose-700 transition-colors">
                                <span class="material-symbols-outlined text-[16px]">cancel</span>
                                <span>Tolak / Revisi</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="dashCatatanKetua" class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                        Catatan / Instruksi Revisi
                    </label>
                    <textarea name="catatan_ketua" id="dashCatatanKetua" rows="3"
                              class="w-full p-2.5 text-[14px] bg-white border border-slate-300 rounded-md text-slate-900 focus:outline-none focus:border-blue-700"
                              placeholder="Tuliskan catatan perbaikan jika meminta revisi, atau apresiasi jika disetujui..."></textarea>
                    <p class="text-slate-600 mt-1.5 text-xs m-0">Wajib diisi jika Anda memilih <strong>Tolak / Revisi</strong>.</p>
                </div>
            </div>
            <div class="border-t border-slate-200 py-3 px-4 flex justify-end gap-2 bg-slate-50">
                <button type="button" data-modal-close class="px-3.5 py-1.5 text-[13px] font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-md transition-colors">Batal</button>
                <button type="submit" class="px-3.5 py-1.5 text-[13px] font-medium text-white bg-blue-700 hover:bg-blue-800 rounded-md transition-colors">Simpan Keputusan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const canvas = document.getElementById('divisiProgressChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const divisiData = @json($divisiCapaian);
        if (!Array.isArray(divisiData) || divisiData.length === 0) return;

        new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: divisiData.map(item => item.nama),
                datasets: [{
                    label: 'Progres (%)',
                    data: divisiData.map(item => item.persentase),
                    backgroundColor: divisiData.map(item => item.persentase >= 100 ? '#059669' : '#1d4ed8'),
                    borderRadius: 4,
                    barThickness: 18,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => {
                                const row = divisiData[ctx.dataIndex];
                                return ` ${row.persentase}% (${row.tugas_selesai}/${row.jumlah_tugas} tugas selesai)`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        min: 0,
                        max: 100,
                        grid: { color: '#e2e8f0' },
                        ticks: {
                            color: '#475569',
                            font: { family: "'IBM Plex Mono', monospace", size: 11 },
                            callback: (val) => val + '%',
                        }
                    },
                    y: {
                        grid: { display: false },
                        ticks: {
                            color: '#0f172a',
                            font: { family: "'IBM Plex Sans', sans-serif", size: 12, weight: '500' },
                        }
                    }
                }
            }
        });
    })();
</script>
<script>
    function filterTable(status, btn) {
        document.querySelectorAll('.filter-tab-btn').forEach(b => {
            b.className = 'filter-tab-btn px-3 py-1 text-[13px] font-medium text-slate-600 hover:text-slate-900 rounded transition-colors whitespace-nowrap shrink-0';
        });
        btn.className = 'filter-tab-btn px-3 py-1 text-[13px] font-semibold text-slate-900 bg-white rounded whitespace-nowrap shrink-0';

        const rows = document.querySelectorAll('.queue-row');
        rows.forEach(row => {
            const rowStatus = row.getAttribute('data-status');
            if (status === 'semua' || rowStatus === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Client-side Search filter
    function searchTable() {
        const input = document.getElementById('tableSearchInput').value.toLowerCase();
        const rows = document.querySelectorAll('.queue-row');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            if (text.includes(input)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Modal Verifikasi Dashboard
    function openDashboardModal(actionUrl, taskTitle, senderName, defaultAksi, existingNote) {
        const form = document.getElementById('formDashboardVerifikasi');
        form.action = actionUrl;

        document.getElementById('dashModalTugasJudul').textContent = taskTitle;
        document.getElementById('dashModalPengirim').textContent = 'Pengirim: ' + senderName;

        const radioSetuju = document.getElementById('dashAksiDisetujui');
        const radioRevisi = document.getElementById('dashAksiRevisi');
        const textarea = document.getElementById('dashCatatanKetua');

        textarea.value = existingNote || '';

        if (defaultAksi === 'perlu_revisi') {
            radioRevisi.checked = true;
            textarea.required = true;
            setTimeout(() => textarea.focus(), 300);
        } else {
            radioSetuju.checked = true;
            textarea.required = false;
        }

        radioRevisi.onchange = function() {
            if (this.checked) textarea.required = true;
        };
        radioSetuju.onchange = function() {
            if (this.checked) textarea.required = false;
        };

        window.spmbUi.openModal('modalDashboardVerifikasi');
    }

    document.addEventListener('click', (event) => {
        const btn = event.target.closest('.btn-dashboard-modal');
        if (!btn) return;
        openDashboardModal(
            btn.dataset.action || '',
            btn.dataset.judul || '-',
            btn.dataset.pengirim || '-',
            btn.dataset.aksi || 'disetujui',
            btn.dataset.catatan || ''
        );
    });
</script>
@endpush
