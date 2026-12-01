@extends('layouts.app')

@section('title', 'Daftar Tugas Divisi - SIM Monitoring SPMB')

@section('content')
<div class="flex flex-col w-full space-y-4 text-slate-900 font-sans">

    {{-- 1. Header Halaman (Tanpa Duplikasi Statistik & Filler Subjudul) --}}
    <div class="flex flex-col space-y-3">
        <div class="pb-3 border-b border-slate-200">
            <h1 class="text-xl font-semibold text-slate-900 tracking-tight m-0">Daftar Tugas Divisi</h1>
        </div>

        {{-- Toolbar Filter Satu Baris (Horizontal No-Wrap) --}}
        @php
            $tindakanTabCount = $tugas->filter(function ($t) {
                $latest = $t->pengumpulan->first();
                $isRejected = $latest && $latest->status_verifikasi === 'perlu_revisi';
                $isDraft = !$latest;

                return $isRejected || ($isDraft && $t->status !== 'selesai');
            })->count();

            $selesaiTabCount = $tugas->filter(function ($t) {
                $latest = $t->pengumpulan->first();
                $isApproved = $latest && $latest->status_verifikasi === 'disetujui';

                return $t->status === 'selesai' || $isApproved;
            })->count();

            $prosesTabCount = max(0, $totalTugas - $tindakanTabCount - $selesaiTabCount);
        @endphp
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="overflow-x-auto max-w-full">
                <div class="inline-flex flex-nowrap whitespace-nowrap items-center gap-1 p-1 bg-slate-100 border border-slate-200 rounded-md text-slate-600 text-[13px] font-medium" id="filter-tabs">
                    <button class="filter-tab px-2.5 py-1.5 bg-white text-slate-900 rounded font-semibold whitespace-nowrap shrink-0" data-filter="all" type="button">
                        <span>Semua Tugas</span>
                        <span class="font-mono tabular-nums text-xs text-slate-600 ml-1">{{ $totalTugas }}</span>
                    </button>
                    <button class="filter-tab px-2.5 py-1.5 text-slate-600 hover:text-slate-900 transition-colors whitespace-nowrap shrink-0" data-filter="tindakan" type="button">
                        <span>Perlu Tindakan</span>
                        <span class="font-mono tabular-nums text-xs text-slate-600 ml-1">{{ $tindakanTabCount }}</span>
                    </button>
                    <button class="filter-tab px-2.5 py-1.5 text-slate-600 hover:text-slate-900 transition-colors whitespace-nowrap shrink-0" data-filter="proses" type="button">
                        <span>Dalam Proses</span>
                        <span class="font-mono tabular-nums text-xs text-slate-600 ml-1">{{ $prosesTabCount }}</span>
                    </button>
                    <button class="filter-tab px-2.5 py-1.5 text-slate-600 hover:text-slate-900 transition-colors whitespace-nowrap shrink-0" data-filter="selesai" type="button">
                        <span>Selesai</span>
                        <span class="font-mono tabular-nums text-xs text-slate-600 ml-1">{{ $selesaiTabCount }}</span>
                    </button>
                </div>
            </div>

            {{-- Search & Panduan Modal Button --}}
            <div class="flex items-center gap-2 shrink-0">
                <div class="relative flex-1 sm:w-56">
                    <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-600 text-[17px]">search</span>
                    <input id="task-search-input"
                           class="w-full h-9 pl-9 pr-3 text-[13px] bg-white border border-slate-300 rounded-md text-slate-900 placeholder:text-slate-600 focus:outline-none focus:border-blue-700 transition-colors"
                           placeholder="Cari tugas atau kata kunci..." type="text"/>
                </div>
                <button class="h-9 px-3 inline-flex items-center gap-1.5 text-[13px] font-medium bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition-colors rounded-md whitespace-nowrap"
                        onclick="window.spmbUi.openModal('modalPanduanPelaporan')" type="button">
                    <span class="material-symbols-outlined text-[17px] text-slate-600">menu_book</span>
                    <span>Panduan</span>
                </button>
            </div>
        </div>
    </div>

    {{-- 2. Tabel Tugas Utama (Terintegrasi Ringkasan Capaian Divisi - Anti Card-ception) --}}
    <div class="border border-slate-200 bg-white rounded-lg overflow-hidden">
        {{-- Baris Ringkasan Capaian Divisi Terintegrasi --}}
        <div class="border-b border-slate-200 px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3 flex-1 min-w-0">
                <span class="text-[13px] font-semibold text-slate-900 whitespace-nowrap">Capaian {{ $divisi?->nama_divisi ?? 'Divisi Panitia' }}</span>
                <div class="w-40 sm:w-56 h-2 bg-slate-100 rounded-full overflow-hidden shrink-0">
                    <div class="h-full {{ $capaianDivisi >= 100 ? 'bg-emerald-600' : 'bg-blue-700' }} rounded-full" style="width: {{ min(100, $capaianDivisi) }}%;"></div>
                </div>
                <span class="font-mono tabular-nums text-[13px] font-semibold text-slate-900">{{ $capaianDivisi }}%</span>
            </div>

            @if($tugasPerluRevisi)
                <div class="font-sans text-xs font-semibold text-rose-700 shrink-0">
                    <span class="font-mono tabular-nums">{{ $perluRevisiCount }}</span> tugas perlu revisi
                    @if($tugasPerluRevisi->tenggat_waktu)
                        <span class="font-normal text-slate-600">(batas <span class="font-mono tabular-nums">{{ $tugasPerluRevisi->tenggat_waktu->format('d M Y') }}</span>)</span>
                    @endif
                </div>
            @endif
        </div>

        <div class="overflow-x-auto table-scroll">
            <table class="w-full text-left border-collapse" id="staff-tasks-table">
                <thead>
                    <tr class="bg-slate-50 text-slate-700 text-xs uppercase tracking-wider font-semibold border-b border-slate-200">
                        <th class="py-3 px-4 text-left">Tugas</th>
                        <th class="py-3 px-4 text-left w-44">Deadline</th>
                        <th class="py-3 px-4 font-sans text-right w-44">Target &amp; Capaian</th>
                        <th class="py-3 px-4 text-left w-48">Status Verifikasi</th>
                        <th class="py-3 px-4 text-right w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-[13px]">
                    @php
                        $taskDrawerData = [];
                    @endphp
                    @forelse($tugas as $t)
                    @php
                        $latestPengumpulan = $t->pengumpulan->first();
                        $isRejected = $latestPengumpulan && $latestPengumpulan->status_verifikasi === 'perlu_revisi';
                        $isPending = $latestPengumpulan && $latestPengumpulan->status_verifikasi === 'menunggu';
                        $isApproved = $latestPengumpulan && $latestPengumpulan->status_verifikasi === 'disetujui';
                        $isDraft = !$latestPengumpulan;

                        $category = 'proses';
                        if ($isRejected || ($isDraft && $t->status !== 'selesai')) {
                            $category = 'tindakan';
                        } elseif ($t->status === 'selesai' || $isApproved) {
                            $category = 'selesai';
                        }

                        $deadlineFormatted = $t->tenggat_waktu ? $t->tenggat_waktu->format('d M Y') : '—';
                        $deadlineDays = null;
                        $deadlineSub = '';
                        $deadlineOverdue = false;
                        if ($t->tenggat_waktu) {
                            if ($t->tenggat_waktu->isPast() && $t->status !== 'selesai') {
                                $deadlineDays = abs((int) $t->tenggat_waktu->diffInDays(now()));
                                $deadlineSub = 'Terlambat ' . $deadlineDays . ' Hari';
                                $deadlineOverdue = true;
                            } elseif ($t->status !== 'selesai') {
                                $deadlineDays = (int) ceil(now()->diffInDays($t->tenggat_waktu, false));
                                $deadlineSub = $deadlineDays . ' Hari Lagi';
                            }
                        }

                        $berkasUrl = null;
                        $berkasLabel = null;
                        if ($latestPengumpulan?->tautan_berkas) {
                            $berkasUrl = \Illuminate\Support\Str::startsWith($latestPengumpulan->tautan_berkas, ['http://', 'https://'])
                                ? $latestPengumpulan->tautan_berkas
                                : asset($latestPengumpulan->tautan_berkas);
                            $berkasLabel = basename($latestPengumpulan->tautan_berkas);
                        }

                        $taskDrawerData[$t->id] = [
                            'id'              => $t->id,
                            'judul'           => $t->judul_tugas,
                            'divisi'          => $t->divisi?->nama_divisi ?? ($divisi?->nama_divisi ?? 'Panitia SPMB'),
                            'deskripsi'       => $t->deskripsi ?: 'Belum ada rincian deskripsi untuk tugas ini.',
                            'tipe_target'     => ucfirst($t->tipe_target),
                            'prioritas'       => ucfirst($t->prioritas ?? 'sedang'),
                            'is_numerik'      => ($t->tipe_target === 'numerik' && $t->target_jumlah),
                            'jumlah_tercapai' => number_format($t->jumlah_tercapai, 0, ',', '.'),
                            'target_jumlah'   => number_format($t->target_jumlah ?? 0, 0, ',', '.'),
                            'progres_persen'  => min(100, (int) $t->progres_persen),
                            'deadline'        => $deadlineFormatted,
                            'deadline_sub'    => $deadlineSub,
                            'deadline_overdue'=> $deadlineOverdue,
                            'verifikasi'      => $isRejected ? 'ditolak' : ($isPending ? 'menunggu' : ($isApproved ? 'disetujui' : 'draft')),
                            'catatan_ketua'   => $latestPengumpulan?->catatan_ketua,
                            'catatan_kendala' => $latestPengumpulan?->catatan_kendala,
                            'dikirim_pada'    => $latestPengumpulan?->dikirim_pada ? $latestPengumpulan->dikirim_pada->format('d M Y, H:i') : null,
                            'dikirim_human'   => $latestPengumpulan?->dikirim_pada ? $latestPengumpulan->dikirim_pada->diffForHumans() : null,
                            'diverifikasi_at' => $latestPengumpulan?->updated_at ? $latestPengumpulan->updated_at->format('d M Y') : null,
                            'berkas_url'      => $berkasUrl,
                            'berkas_label'    => $berkasLabel,
                            'lapor_url'       => route('staff.lapor', $t),
                        ];
                    @endphp
                    <tr class="task-row hover:bg-slate-50/75 transition-colors"
                        data-category="{{ $category }}"
                        data-search="{{ strtolower($t->judul_tugas . ' ' . ($t->deskripsi ?? '')) }}">

                        {{-- Tugas --}}
                        <td class="py-3.5 px-4 align-middle">
                            <button type="button"
                                    onclick="openTaskDrawer({{ $t->id }})"
                                    class="group text-left font-semibold text-slate-900 hover:text-blue-700 text-[14px] leading-snug transition-colors bg-transparent border-0 p-0 cursor-pointer"
                                    title="Klik untuk melihat deskripsi &amp; detail tugas">
                                <span class="group-hover:underline underline-offset-2">{{ $t->judul_tugas }}</span><span class="material-symbols-outlined text-[16px] text-slate-600 group-hover:text-blue-700 align-middle ml-1.5" aria-hidden="true">info</span>
                            </button>
                        </td>

                        {{-- Deadline --}}
                        <td class="py-3.5 px-4 align-middle">
                            <div class="flex flex-col space-y-0.5">
                                <span class="font-mono tabular-nums text-slate-900 text-[13px] font-medium">
                                    {{ $deadlineFormatted }}
                                </span>
                                @if($deadlineDays !== null)
                                    <span class="text-xs font-sans {{ $deadlineOverdue ? 'font-semibold text-rose-800' : 'text-slate-600' }}">
                                        @if($deadlineOverdue)
                                            Terlambat <span class="font-mono tabular-nums">{{ $deadlineDays }}</span> Hari
                                        @else
                                            <span class="font-mono tabular-nums">{{ $deadlineDays }}</span> Hari Lagi
                                        @endif
                                    </span>
                                @endif
                            </div>
                        </td>

                        {{-- Target & Capaian --}}
                        <td class="py-3.5 px-4 text-right align-middle whitespace-nowrap">
                            <div class="flex flex-col items-end text-right">
                                <div class="font-mono tabular-nums text-[13px] leading-snug">
                                    @if($t->tipe_target === 'numerik' && $t->target_jumlah)
                                        <span class="font-semibold text-slate-900">{{ number_format($t->jumlah_tercapai, 0, ',', '.') }}</span><span class="text-slate-400">/{{ number_format($t->target_jumlah, 0, ',', '.') }}</span>
                                    @else
                                        <span class="font-semibold text-slate-900">{{ $t->progres_persen }}%</span>
                                    @endif
                                </div>
                                <div class="w-24 h-1.5 bg-slate-100 rounded-full overflow-hidden ml-auto mt-1.5">
                                    <div class="h-full {{ $t->progres_persen >= 100 ? 'bg-emerald-600' : 'bg-blue-600' }} rounded-full"
                                         style="width: {{ min(100, max(0, $t->progres_persen)) }}%;"></div>
                                </div>
                            </div>
                        </td>

                        {{-- Status Verifikasi --}}
                        <td class="py-3.5 px-4 text-left align-middle whitespace-nowrap">
                            @if($isRejected)
                                <span class="font-sans text-xs font-semibold text-rose-700 whitespace-nowrap">Perlu Revisi</span>
                            @elseif($isPending)
                                <span class="font-sans text-xs font-medium text-amber-700 whitespace-nowrap">Menunggu Verifikasi</span>
                            @elseif($isApproved)
                                <span class="font-sans text-xs font-medium text-emerald-700 whitespace-nowrap">Disetujui</span>
                            @else
                                <span class="font-sans text-xs font-normal text-slate-600 whitespace-nowrap">Draft / Belum Lapor</span>
                            @endif
                        </td>

                        {{-- Aksi --}}
                        <td class="py-3.5 px-4 align-middle text-right whitespace-nowrap">
                            @if($isRejected)
                                <a href="{{ route('staff.lapor', $t) }}"
                                   class="h-8 px-3 text-[13px] font-medium bg-blue-700 hover:bg-blue-800 text-white transition-colors rounded-md inline-flex items-center gap-1.5 whitespace-nowrap no-underline">
                                    <span class="material-symbols-outlined text-[15px]">edit_note</span>
                                    <span>Revisi Laporan</span>
                                </a>
                            @elseif($isPending)
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('staff.lapor', $t) }}"
                                       class="h-8 px-3 text-[13px] font-medium bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 transition-colors rounded-md inline-flex items-center gap-1 whitespace-nowrap no-underline">
                                        <span>Lihat Laporan</span>
                                    </a>
                                    <a href="{{ route('staff.lapor', $t) }}"
                                       class="h-8 w-8 inline-flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-slate-50 border border-transparent hover:border-slate-300 rounded-md transition-colors"
                                       title="Perbarui Berkas">
                                        <span class="material-symbols-outlined text-[17px]">sync</span>
                                    </a>
                                </div>
                            @elseif($isApproved)
                                @if($latestPengumpulan?->tautan_berkas)
                                    <a href="{{ Str::startsWith($latestPengumpulan->tautan_berkas, ['http://', 'https://']) ? $latestPengumpulan->tautan_berkas : asset($latestPengumpulan->tautan_berkas) }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="h-8 px-3 text-[13px] font-medium bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 transition-colors rounded-md inline-flex items-center gap-1.5 whitespace-nowrap no-underline">
                                        <span class="material-symbols-outlined text-[15px]">download</span>
                                        <span>Unduh Bukti</span>
                                    </a>
                                @else
                                    <a href="{{ route('staff.lapor', $t) }}"
                                       class="h-8 px-3 text-[13px] font-medium bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 transition-colors rounded-md inline-flex items-center gap-1.5 whitespace-nowrap no-underline">
                                        <span class="material-symbols-outlined text-[15px]">visibility</span>
                                        <span>Lihat Bukti</span>
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('staff.lapor', $t) }}"
                                   class="h-8 px-3 text-[13px] font-medium bg-blue-700 hover:bg-blue-800 text-white transition-colors rounded-md inline-flex items-center gap-1.5 whitespace-nowrap no-underline">
                                    <span class="material-symbols-outlined text-[15px]">send</span>
                                    <span>Kirim Laporan</span>
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-[13px] text-slate-600">
                            Belum ada tugas yang ditugaskan kepada akun Anda.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Table Footer --}}
        <div class="border-t border-slate-200 px-4 py-3 flex items-center justify-between text-[13px] text-slate-600 font-sans">
            <span id="table-count-label">
                Menampilkan <span class="font-mono tabular-nums font-medium text-slate-900">{{ $tugas->count() }}</span> dari <span class="font-mono tabular-nums font-medium text-slate-900">{{ $totalTugas }}</span> tugas aktif divisi
            </span>
        </div>
    </div>

</div>

{{-- Slide-over Drawer Detail Tugas --}}
<div id="drawerDetailTugas" data-ui-overlay data-ui-type="drawer" tabindex="-1" aria-labelledby="drawerDetailTugasTitle" aria-hidden="true"
     class="fixed inset-0 z-50 hidden bg-slate-900/45 flex justify-end">
    <div data-drawer-panel class="w-full max-w-[480px] h-full bg-white border-l border-slate-200 flex flex-col translate-x-full transition-transform duration-200">
        <div class="flex items-start justify-between gap-3 px-5 py-4 border-b border-slate-200">
            <div class="min-w-0 pr-2">
                <div class="font-sans text-xs font-semibold text-slate-600 mb-1" id="drawerDivisiLabel">Detail Tugas</div>
                <h2 class="text-base font-bold text-slate-900 leading-snug m-0" id="drawerDetailTugasTitle">Judul Tugas</h2>
            </div>
            <button type="button" data-drawer-close aria-label="Tutup"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-md text-slate-600 hover:bg-slate-100 hover:text-slate-900 shrink-0">
                <span class="material-symbols-outlined text-[19px]">close</span>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-5 py-2 divide-y divide-slate-200 font-sans">
            <div class="py-3.5 flex flex-wrap items-center gap-x-3 gap-y-2" id="drawerBadgesRow"></div>

            <div class="py-4 space-y-1.5">
                <div class="text-xs font-semibold text-slate-600">Deskripsi &amp; Instruksi Tugas</div>
                <p class="text-[14px] text-slate-900 leading-relaxed m-0" id="drawerDeskripsi">-</p>
            </div>

            <div class="py-4 grid grid-cols-2 gap-6">
                <div>
                    <div class="text-xs font-semibold text-slate-600 mb-1">Target &amp; Capaian</div>
                    <div class="text-[14px] font-semibold text-slate-900" id="drawerTargetText">-</div>
                    <div class="w-full h-1.5 bg-slate-200 rounded-full overflow-hidden mt-2">
                        <div class="h-full bg-blue-700 rounded-full transition-all" id="drawerProgressBar" style="width: 0%;"></div>
                    </div>
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-600 mb-1">Deadline</div>
                    <div class="font-mono tabular-nums text-[14px] font-semibold text-slate-900" id="drawerDeadlineText">-</div>
                    <div class="mt-1" id="drawerDeadlineSub"></div>
                </div>
            </div>

            <div id="drawerVerifikasiBox" class="py-4 space-y-1.5"></div>
            <div id="drawerLampiranBox" class="hidden py-4 space-y-2"></div>
        </div>

        <div class="px-5 py-3.5 border-t border-slate-200 flex items-center justify-between gap-2 bg-white">
            <button type="button" data-drawer-close
                    class="px-3.5 py-2 text-[13px] font-medium text-slate-700 bg-white border border-slate-300 rounded-md hover:bg-slate-50 transition-colors">
                Tutup
            </button>
            <a href="#" id="drawerActionBtn" class="px-4 py-2 text-[13px] font-medium text-white bg-blue-700 hover:bg-blue-800 rounded-md transition-colors inline-flex items-center gap-1.5 no-underline">
                <span class="material-symbols-outlined text-[16px]" id="drawerActionIcon">send</span>
                <span id="drawerActionLabel">Kirim Laporan</span>
            </a>
        </div>
    </div>
</div>

{{-- Modal Panduan Pelaporan (Berisi Alur Verifikasi & Ketentuan Deliverables) --}}
<div id="modalPanduanPelaporan" data-ui-overlay data-ui-type="modal" tabindex="-1" aria-labelledby="modalPanduanPelaporanTitle" aria-hidden="true"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4">
    <div class="w-full max-w-lg bg-white border border-slate-200 rounded-lg overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-blue-700">menu_book</span>
                <h2 class="text-[15px] font-semibold text-slate-900 m-0" id="modalPanduanPelaporanTitle">Panduan Pelaporan Panitia</h2>
            </div>
            <button type="button" data-modal-close aria-label="Tutup"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-md text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                <span class="material-symbols-outlined text-[19px]">close</span>
            </button>
        </div>
        <div class="p-4 divide-y divide-slate-200 text-[13px] text-slate-900 font-sans">
            <div class="pb-3.5 space-y-2">
                <div class="font-semibold text-slate-900">Alur Verifikasi Pelaporan:</div>
                <div class="flex flex-wrap items-center gap-2 text-slate-700">
                    <span><span class="font-mono tabular-nums font-semibold text-slate-900">01</span> Kirim Laporan</span>
                    <span class="material-symbols-outlined text-[16px] text-slate-600">arrow_forward</span>
                    <span><span class="font-mono tabular-nums font-semibold text-slate-900">02</span> Reviewer Cek Bukti</span>
                    <span class="material-symbols-outlined text-[16px] text-slate-600">arrow_forward</span>
                    <span><span class="font-mono tabular-nums font-semibold text-slate-900">03</span> Disetujui / Revisi</span>
                </div>
            </div>

            <div class="py-3.5 space-y-1.5">
                <div class="font-semibold text-slate-900">Ketentuan Bukti Deliverables:</div>
                <ul class="list-disc list-inside text-slate-600 space-y-1 pl-1 m-0">
                    <li>Format file yang didukung: PDF, JPG, PNG, atau tautan Google Drive / Cloud.</li>
                    <li>Pastikan izin share tautan Google Drive disetel ke <em>"Anyone with the link can view"</em>.</li>
                    <li>Untuk dokumentasi lapangan, sertakan foto beresolusi jelas atau metadata geotagging.</li>
                </ul>
            </div>

            <div class="pt-3.5 space-y-1">
                <div class="font-semibold text-slate-900">Penanganan Catatan Revisi:</div>
                <p class="text-slate-600 leading-relaxed m-0">
                    Jika laporan berstatus <strong>Perlu Revisi</strong>, klik tombol <strong>Revisi Laporan</strong> untuk membaca catatan reviewer dan mengunggah perbaikan sebelum tenggat.
                </p>
            </div>
        </div>
        <div class="flex items-center justify-end px-4 py-3 border-t border-slate-200 bg-slate-50">
            <button type="button" data-modal-close class="px-3.5 py-1.5 text-[13px] font-medium text-white bg-blue-700 hover:bg-blue-800 rounded-md transition-colors">
                Mengerti &amp; Tutup
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const taskDetailsMap = @json($taskDrawerData ?? []);

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text || '';
        return div.innerHTML;
    }

    function openTaskDrawer(taskId) {
        const task = taskDetailsMap[taskId];
        if (!task) return;

        document.getElementById('drawerDivisiLabel').textContent = `Detail Tugas • ${task.divisi}`;
        document.getElementById('drawerDetailTugasTitle').textContent = task.judul;
        document.getElementById('drawerDeskripsi').textContent = task.deskripsi;

        let statusBadge = `<span class="font-sans text-xs font-normal text-slate-600">Draft / Belum Lapor</span>`;
        if (task.verifikasi === 'ditolak') {
            statusBadge = `<span class="font-sans text-xs font-semibold text-rose-700">Perlu Revisi</span>`;
        } else if (task.verifikasi === 'menunggu') {
            statusBadge = `<span class="font-sans text-xs font-medium text-amber-700">Menunggu Verifikasi</span>`;
        } else if (task.verifikasi === 'disetujui') {
            statusBadge = `<span class="font-sans text-xs font-medium text-emerald-700">Disetujui</span>`;
        }
        const metaTags = `
            ${statusBadge}
            <span class="text-xs font-sans text-slate-600">Prioritas: <strong class="text-slate-900">${escapeHtml(task.prioritas)}</strong> &bull; Tipe: <strong class="text-slate-900">${escapeHtml(task.tipe_target)}</strong></span>
        `;
        document.getElementById('drawerBadgesRow').innerHTML = metaTags;

        document.getElementById('drawerTargetText').innerHTML = task.is_numerik
            ? `<span class="font-mono tabular-nums">${escapeHtml(task.jumlah_tercapai)} / ${escapeHtml(task.target_jumlah)}</span> <span class="font-sans font-medium text-slate-600">Unit</span> (<span class="font-mono tabular-nums">${task.progres_persen}%</span>)`
            : `<span class="font-mono tabular-nums">${task.progres_persen}%</span> <span class="font-sans font-medium text-slate-600">Capaian</span>`;
        const bar = document.getElementById('drawerProgressBar');
        bar.style.width = `${task.progres_persen}%`;
        bar.className = `h-full rounded-full transition-all ${task.progres_persen >= 100 ? 'bg-emerald-600' : 'bg-blue-700'}`;

        document.getElementById('drawerDeadlineText').textContent = task.deadline;
        document.getElementById('drawerDeadlineSub').innerHTML = task.deadline_sub
            ? `<span class="text-xs font-sans ${task.deadline_overdue ? 'font-semibold text-rose-800' : 'text-slate-600'}">${escapeHtml(task.deadline_sub)}</span>`
            : '';

        const verifBox = document.getElementById('drawerVerifikasiBox');
        if (task.verifikasi === 'ditolak') {
            verifBox.innerHTML = `
                <div class="text-xs font-semibold text-rose-800">Catatan Reviewer</div>
                <div class="pl-3 border-l-2 border-rose-600 space-y-1 text-[13px] text-slate-900 leading-relaxed">
                    <div class="flex items-center gap-1.5 font-semibold text-rose-800">
                        <span class="material-symbols-outlined text-[16px]">warning</span>
                        <span>Perlu Revisi Segera</span>
                    </div>
                    <p class="mb-0">${escapeHtml(task.catatan_ketua || 'Lampiran belum memenuhi kriteria. Harap lengkapi dan kirim ulang bukti pelaporan.')}</p>
                </div>
            `;
        } else if (task.verifikasi === 'disetujui') {
            verifBox.innerHTML = `
                <div class="text-xs font-semibold text-slate-600">Status Verifikasi</div>
                <div class="space-y-1.5 text-[13px]">
                    <div class="flex items-center gap-1.5 font-semibold text-emerald-800">
                        <span class="material-symbols-outlined text-[17px] text-emerald-700">check_circle</span>
                        <span>Diverifikasi oleh Ketua SPMB &bull; <span class="font-mono tabular-nums">${escapeHtml(task.diverifikasi_at || 'Valid')}</span></span>
                    </div>
                    ${task.catatan_ketua ? `<p class="mb-0 text-slate-600 leading-relaxed">Catatan: ${escapeHtml(task.catatan_ketua)}</p>` : ''}
                </div>
            `;
        } else if (task.verifikasi === 'menunggu') {
            verifBox.innerHTML = `
                <div class="text-xs font-semibold text-slate-600">Status Pengiriman</div>
                <p class="mb-0 text-[13px] text-amber-800 leading-relaxed">
                    Laporan telah dikirim ${task.dikirim_pada ? `pada <span class="font-mono tabular-nums font-semibold">${escapeHtml(task.dikirim_pada)}</span>` : ''} dan sedang menunggu peninjauan Ketua SPMB.
                </p>
            `;
        } else {
            verifBox.innerHTML = `
                <div class="text-xs font-semibold text-slate-600">Status Pengiriman</div>
                <p class="mb-0 text-[13px] text-slate-600 leading-relaxed">
                    Belum ada bukti atau laporan progres yang dikirim untuk tugas ini.
                </p>
            `;
        }

        const lampiranBox = document.getElementById('drawerLampiranBox');
        if (task.berkas_url || task.catatan_kendala) {
            lampiranBox.classList.remove('hidden');
            lampiranBox.innerHTML = `
                <div class="text-xs font-semibold text-slate-600">Lampiran &amp; Catatan Panitia</div>
                <div class="space-y-2 text-[13px]">
                    ${task.berkas_url ? `
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5 min-w-0 text-slate-900">
                                <span class="material-symbols-outlined text-[16px] text-slate-600 shrink-0">attachment</span>
                                <span class="font-mono text-xs truncate">${escapeHtml(task.berkas_label)}</span>
                            </div>
                            <a href="${escapeHtml(task.berkas_url)}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-blue-700 hover:underline shrink-0 no-underline">Buka Berkas &nearr;</a>
                        </div>
                    ` : ''}
                    ${task.catatan_kendala ? `<p class="mb-0 text-slate-600 italic leading-relaxed">&ldquo;${escapeHtml(task.catatan_kendala)}&rdquo;</p>` : ''}
                </div>
            `;
        } else {
            lampiranBox.classList.add('hidden');
            lampiranBox.innerHTML = '';
        }

        const actionBtn = document.getElementById('drawerActionBtn');
        const actionIcon = document.getElementById('drawerActionIcon');
        const actionLabel = document.getElementById('drawerActionLabel');
        actionBtn.href = task.lapor_url;

        if (task.verifikasi === 'ditolak') {
            actionIcon.textContent = 'edit_note';
            actionLabel.textContent = 'Revisi Laporan';
        } else if (task.verifikasi === 'menunggu') {
            actionIcon.textContent = 'visibility';
            actionLabel.textContent = 'Lihat / Perbarui Laporan';
        } else if (task.verifikasi === 'disetujui') {
            actionIcon.textContent = 'visibility';
            actionLabel.textContent = 'Lihat Detail Pelaporan';
        } else {
            actionIcon.textContent = 'send';
            actionLabel.textContent = 'Kirim Laporan';
        }

        window.spmbUi.openDrawer('drawerDetailTugas');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('.filter-tab');
        const rows = document.querySelectorAll('.task-row');
        const searchInput = document.getElementById('task-search-input');
        const countLabel = document.getElementById('table-count-label');
        let currentFilter = 'all';

        function filterRows() {
            const query = (searchInput.value || '').toLowerCase().trim();
            let visibleCount = 0;

            rows.forEach(row => {
                const category = row.getAttribute('data-category');
                const searchData = row.getAttribute('data-search') || '';

                const matchesFilter = (currentFilter === 'all') || (category === currentFilter);
                const matchesSearch = !query || searchData.includes(query);

                if (matchesFilter && matchesSearch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (countLabel) {
                countLabel.innerHTML = `Menampilkan <span class="font-mono tabular-nums font-medium text-slate-900">${visibleCount}</span> tugas aktif divisi`;
            }
        }

        tabs.forEach(tab => {
            tab.addEventListener('click', function () {
                tabs.forEach(t => {
                    t.className = 'filter-tab px-2.5 py-1.5 text-slate-600 hover:text-slate-900 transition-colors whitespace-nowrap shrink-0';
                });
                this.className = 'filter-tab px-2.5 py-1.5 bg-white text-slate-900 rounded font-semibold whitespace-nowrap shrink-0';
                currentFilter = this.getAttribute('data-filter');
                filterRows();
            });
        });

        searchInput.addEventListener('input', filterRows);
    });
</script>
@endpush
