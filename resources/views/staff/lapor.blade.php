@extends('layouts.app')

@section('title', 'Lapor Progres - SIM Monitoring SPMB')

@section('content')
<div class="flex flex-col w-full space-y-5 text-slate-900 font-sans">

    {{-- Breadcrumb & Header Halaman --}}
    <div class="flex flex-col space-y-2 pb-1">
        <nav aria-label="breadcrumb">
            <ol class="flex items-center gap-2 text-[13px] text-slate-600 m-0 p-0 list-none">
                <li>
                    <a href="{{ route('staff.tugas-saya') }}" class="inline-flex items-center gap-1.5 font-medium text-blue-700 hover:text-blue-800 hover:underline no-underline">
                        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                        <span>Tugas Saya</span>
                    </a>
                </li>
                <li class="text-slate-600">/</li>
                <li class="text-slate-600 font-medium" aria-current="page">Kirim Laporan</li>
            </ol>
        </nav>

        <div class="flex flex-col space-y-1">
            <h1 class="text-xl font-semibold text-slate-900 tracking-tight m-0">Lapor Progres Tugas</h1>
            <p class="text-[14px] text-slate-600 font-medium m-0">{{ $tugas->judul_tugas }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- Kolom Kiri: Alert Revisi + Formulir Pelaporan --}}
        <div class="lg:col-span-8 flex flex-col space-y-5">

            {{-- Alert Catatan Revisi Jika Ditolak --}}
            @if($pengumpulanRevisi)
                <div class="bg-rose-50 border border-rose-200 rounded-lg p-4 flex items-start gap-3" role="alert">
                    <span class="material-symbols-outlined text-[20px] text-rose-700 shrink-0 mt-0.5">warning</span>
                    <div class="flex-1 min-w-0">
                        <h2 class="text-[14px] font-semibold text-rose-800 mb-1">Perlu Revisi Laporan</h2>
                        <p class="text-[13px] text-slate-900 leading-relaxed m-0">
                            {{ $pengumpulanRevisi->catatan_ketua ?: 'Laporan sebelumnya ditolak atau membutuhkan perbaikan. Harap lengkapi sesuai instruksi ketua.' }}
                        </p>
                        @if($pengumpulanRevisi->updated_at)
                            <div class="text-xs text-rose-800 font-medium mt-1.5">
                                Dikirim kembali oleh ketua {{ $pengumpulanRevisi->updated_at->diffForHumans() }}
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Card Form Pelaporan --}}
            <div class="bg-white border border-slate-200 rounded-lg">
                <div class="px-5 py-3.5 border-b border-slate-200">
                    <h2 class="text-[15px] font-semibold text-slate-900 m-0">Formulir Pengiriman Laporan</h2>
                </div>

                <div class="p-5 sm:p-6">
                    <form method="POST" action="{{ route('staff.submit-laporan', $tugas) }}" class="space-y-5">
                        @csrf

                        {{-- Input Dinamis Berdasarkan Tipe Target --}}
                        @if($tugas->tipe_target === 'numerik')
                            <div>
                                <label for="jumlah_progres" class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                                    Jumlah Tambahan Progres / Capaian Baru <span class="text-rose-700">*</span>
                                </label>
                                <div class="flex items-stretch">
                                    <input type="number" id="jumlah_progres" name="jumlah_progres" min="1" required
                                           value="{{ old('jumlah_progres') }}"
                                           class="flex-1 min-w-0 px-3 py-2 text-[14px] text-slate-900 bg-white border border-slate-300 rounded-l-md focus:outline-none focus:border-blue-700 font-mono tabular-nums @error('jumlah_progres') border-rose-600 @enderror"
                                           placeholder="Contoh: 15">
                                    <span class="inline-flex items-center px-3 py-2 text-[13px] font-medium text-slate-600 bg-slate-50 border border-l-0 border-slate-300 rounded-r-md shrink-0">
                                        item / berkas
                                    </span>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mt-2 text-xs text-slate-600">
                                    <span>Kuantitas saat ini: <strong class="text-slate-900 font-mono tabular-nums">{{ $tugas->jumlah_tercapai }}</strong> / <strong class="text-slate-900 font-mono tabular-nums">{{ $tugas->target_jumlah ?? '—' }}</strong></span>
                                    @if($tugas->target_jumlah)
                                        <span>Sisa target: <strong class="text-slate-900 font-mono tabular-nums">{{ max(0, $tugas->target_jumlah - $tugas->jumlah_tercapai) }}</strong></span>
                                    @endif
                                </div>
                                @error('jumlah_progres')
                                    <div class="text-rose-700 text-xs font-medium mt-1.5">{{ $message }}</div>
                                @enderror
                            </div>
                        @elseif($tugas->tipe_target === 'dokumen')
                            <div>
                                <label for="tautan_berkas" class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                                    Link Dokumen / Berkas Bukti <span class="text-rose-700">*</span>
                                </label>
                                <div class="flex items-stretch">
                                    <span class="inline-flex items-center px-3 py-2 text-slate-600 bg-slate-50 border border-r-0 border-slate-300 rounded-l-md shrink-0">
                                        <span class="material-symbols-outlined text-[18px]">link</span>
                                    </span>
                                    <input type="text" id="tautan_berkas" name="tautan_berkas" required
                                           value="{{ old('tautan_berkas') }}"
                                           class="flex-1 min-w-0 px-3 py-2 text-[14px] text-slate-900 bg-white border border-slate-300 rounded-r-md focus:outline-none focus:border-blue-700 @error('tautan_berkas') border-rose-600 @enderror"
                                           placeholder="https://drive.google.com/... atau tautan dokumen terkait">
                                </div>
                                <div class="text-xs text-slate-600 mt-2 leading-relaxed">
                                    Cantumkan link Google Drive, Docs, Sheets, atau cloud storage yang dapat diakses oleh Ketua SPMB.
                                </div>
                                @error('tautan_berkas')
                                    <div class="text-rose-700 text-xs font-medium mt-1.5">{{ $message }}</div>
                                @enderror
                            </div>
                        @elseif($tugas->tipe_target === 'checklist')
                            <div>
                                <span class="block text-[13px] font-semibold text-slate-900 mb-2">Checklist Verifikasi Kesiapan</span>
                                <div class="divide-y divide-slate-200 border-y border-slate-200">
                                    <label class="flex items-start gap-2.5 py-2.5 cursor-pointer select-none" for="check1">
                                        <input class="mt-1 h-4 w-4 rounded border-slate-300 text-blue-700 checklist-item shrink-0" type="checkbox" id="check1" onchange="updateChecklistStatus()">
                                        <span class="text-[13px] text-slate-900">Seluruh berkas / instrumen telah diperiksa dan divalidasi</span>
                                    </label>
                                    <label class="flex items-start gap-2.5 py-2.5 cursor-pointer select-none" for="check2">
                                        <input class="mt-1 h-4 w-4 rounded border-slate-300 text-blue-700 checklist-item shrink-0" type="checkbox" id="check2" onchange="updateChecklistStatus()">
                                        <span class="text-[13px] text-slate-900">Dokumentasi pendukung dan arsip telah lengkap</span>
                                    </label>
                                    <label class="flex items-start gap-2.5 py-2.5 cursor-pointer select-none" for="check3">
                                        <input class="mt-1 h-4 w-4 rounded border-slate-300 text-blue-700 checklist-item shrink-0" type="checkbox" id="check3" onchange="updateChecklistStatus()">
                                        <span class="text-[13px] text-slate-900">Tidak ada kendala yang belum teratasi pada tahapan ini</span>
                                    </label>
                                </div>
                                <input type="hidden" name="tautan_berkas" id="checklist_status" value="">
                            </div>
                        @endif

                        {{-- Pengaturan Status & Persentase Progres --}}
                        <div class="pt-5 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="lapor_status" class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                                    Status Tugas
                                </label>
                                <select id="lapor_status" name="status" onchange="handleLaporStatusChange(this.value)"
                                        class="w-full px-3 py-2 text-[14px] text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-700">
                                    <option value="belum_dikerjakan" {{ old('status', $tugas->status) === 'belum_dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                                    <option value="sedang_dikerjakan" {{ old('status', $tugas->status) === 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                                    <option value="selesai" {{ old('status', $tugas->status) === 'selesai' || old('status', $tugas->status) === 'sudah_dikerjakan' ? 'selected' : '' }}>Sudah Dikerjakan (Selesai)</option>
                                </select>
                            </div>
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <label for="lapor_progres_persen" class="text-[13px] font-semibold text-slate-900">
                                        Estimasi Progres (%)
                                    </label>
                                    <span class="text-xs text-slate-600"><span class="font-mono tabular-nums">100%</span> = Selesai</span>
                                </div>
                                <div class="flex items-stretch">
                                    <input id="lapor_progres_persen" name="progres_persen" type="number" min="0" max="100"
                                           value="{{ old('progres_persen', $tugas->progres_persen) }}"
                                           oninput="handleLaporProgresInput(this.value)"
                                           class="flex-1 min-w-0 px-3 py-2 text-[14px] text-slate-900 text-right bg-white border border-slate-300 rounded-l-md focus:outline-none focus:border-blue-700 font-mono tabular-nums"
                                           placeholder="0-100">
                                    <span class="inline-flex items-center px-3 py-2 text-[13px] font-medium text-slate-600 bg-slate-50 border border-l-0 border-slate-300 rounded-r-md shrink-0">%</span>
                                </div>
                            </div>
                        </div>

                        {{-- Catatan Kendala / Penjelasan --}}
                        <div class="pt-1">
                            <label for="catatan_kendala" class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                                Catatan Panitia / Kendala yang Ditemui
                            </label>
                            <textarea id="catatan_kendala" name="catatan_kendala" rows="3"
                                      class="w-full px-3 py-2 text-[14px] text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-700 @error('catatan_kendala') border-rose-600 @enderror"
                                      placeholder="Tuliskan keterangan detail bukti, link alternatif, atau kendala lapangan jika ada...">{{ old('catatan_kendala') }}</textarea>
                            @error('catatan_kendala')
                                <div class="text-rose-700 text-xs font-medium mt-1.5">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex flex-wrap items-center gap-2.5 pt-4 border-t border-slate-200">
                            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 text-[13px] font-medium text-white bg-blue-700 hover:bg-blue-800 rounded-md transition-colors">
                                <span class="material-symbols-outlined text-[17px]">send</span>
                                <span>Kirim Laporan</span>
                            </button>
                            <a href="{{ route('staff.tugas-saya') }}" class="inline-flex items-center px-4 py-2 text-[13px] font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-md transition-colors no-underline">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Informasi Tugas & Riwayat Pengumpulan --}}
        <div class="lg:col-span-4 flex flex-col space-y-5">

            {{-- Informasi Tugas --}}
            <div class="bg-white border border-slate-200 rounded-lg">
                <div class="px-4 py-3 border-b border-slate-200">
                    <h2 class="text-[14px] font-semibold text-slate-900 m-0">Informasi Tugas</h2>
                </div>
                <div class="p-4 space-y-4">
                    <div>
                        <span class="block text-xs font-medium text-slate-600 mb-1">Divisi Panitia</span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-sans font-medium bg-slate-50 text-slate-900 border border-slate-200">
                            {{ $tugas->divisi->nama_divisi }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-xs font-medium text-slate-600 mb-1.5">Tipe &amp; Prioritas</span>
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-sans font-medium bg-slate-50 text-slate-900 border border-slate-200 capitalize">
                                {{ $tugas->tipe_target }}
                            </span>
                            @if($tugas->prioritas === 'mendesak')
                                <span class="font-sans text-xs font-semibold text-rose-700">Mendesak</span>
                            @elseif($tugas->prioritas === 'tinggi')
                                <span class="font-sans text-xs font-medium text-amber-700">Tinggi</span>
                            @elseif($tugas->prioritas === 'sedang')
                                <span class="font-sans text-xs font-normal text-slate-600">Sedang</span>
                            @else
                                <span class="font-sans text-xs font-normal text-slate-600">Rendah</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5 text-[13px]">
                            <span class="text-slate-600 font-medium">Progres Saat Ini</span>
                            <div class="flex items-center gap-1.5">
                                @if($tugas->tipe_target === 'numerik' && $tugas->target_jumlah)
                                    <span class="text-xs text-slate-600 font-mono tabular-nums">
                                        ({{ $tugas->jumlah_tercapai }}/{{ $tugas->target_jumlah }})
                                    </span>
                                @endif
                                <span class="font-bold font-mono tabular-nums text-slate-900">{{ $tugas->progres_persen }}%</span>
                            </div>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-200 overflow-hidden" role="progressbar" aria-valuenow="{{ $tugas->progres_persen }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="h-full rounded-full {{ $tugas->progres_persen >= 100 ? 'bg-emerald-600' : 'bg-blue-700' }}"
                                 style="width: {{ min(100, max(0, $tugas->progres_persen)) }}%;"></div>
                        </div>
                    </div>

                    @if($tugas->tenggat_waktu)
                        <div>
                            <span class="block text-xs font-medium text-slate-600 mb-1">Batas Waktu</span>
                            <div class="flex flex-wrap items-center gap-2 text-[13px] {{ $tugas->tenggat_waktu->isPast() && $tugas->status !== 'selesai' ? 'text-rose-800 font-semibold' : 'text-slate-900 font-medium' }}">
                                <span class="inline-flex items-center gap-1.5 font-mono tabular-nums">
                                    <span class="material-symbols-outlined text-[16px]">event</span>
                                    <span>{{ $tugas->tenggat_waktu->format('d/m/Y') }}</span>
                                </span>
                                @if($tugas->tenggat_waktu->isPast() && $tugas->status !== 'selesai')
                                    <span class="font-sans text-xs font-semibold text-rose-700">Terlambat</span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Riwayat Pengumpulan --}}
            <div class="bg-white border border-slate-200 rounded-lg">
                <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between gap-2">
                    <h2 class="text-[14px] font-semibold text-slate-900 m-0">Riwayat Laporan</h2>
                    <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-xs font-mono font-semibold bg-slate-50 text-slate-900 border border-slate-200 tabular-nums">
                        {{ $tugas->pengumpulan->count() }}
                    </span>
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse($tugas->pengumpulan->sortByDesc('dikirim_pada') as $p)
                        <div class="p-4 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs text-slate-600 font-mono tabular-nums">
                                    {{ $p->dikirim_pada ? $p->dikirim_pada->format('d/m/Y H:i') : '—' }}
                                </span>
                                @if($p->status_verifikasi === 'disetujui')
                                    <span class="font-sans text-xs font-medium text-emerald-700">Disetujui</span>
                                @elseif($p->status_verifikasi === 'perlu_revisi')
                                    <span class="font-sans text-xs font-semibold text-rose-700">Ditolak</span>
                                @else
                                    <span class="font-sans text-xs font-medium text-amber-700">Menunggu</span>
                                @endif
                            </div>

                            @if($p->jumlah_progres > 0)
                                <div class="text-[13px] text-slate-900 font-sans">
                                    Progres ditambah: <strong class="font-mono tabular-nums text-emerald-800">+{{ $p->jumlah_progres }}</strong>
                                </div>
                            @endif

                            @if($p->tautan_berkas)
                                <div class="truncate">
                                    @if(Str::startsWith($p->tautan_berkas, ['http://', 'https://']))
                                        <a href="{{ $p->tautan_berkas }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[13px] font-medium text-blue-700 hover:underline no-underline">
                                            <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                                            <span>Lihat Dokumen</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-600 font-mono">{{ $p->tautan_berkas }}</span>
                                    @endif
                                </div>
                            @endif

                            @if($p->catatan_ketua)
                                <div class="border-l-2 border-blue-700 pl-3 mt-1.5 text-xs text-slate-600 leading-relaxed">
                                    <strong class="block text-slate-900 font-semibold mb-0.5">Feedback Ketua:</strong>
                                    {{ $p->catatan_ketua }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="p-5 text-center text-[13px] text-slate-600">
                            Belum ada riwayat pengumpulan.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateChecklistStatus() {
        const checkboxes = document.querySelectorAll('.checklist-item');
        const checked = Array.from(checkboxes).filter(cb => cb.checked).length;
        const total = checkboxes.length;
        document.getElementById('checklist_status').value = `Checklist: ${checked}/${total} terverifikasi`;
    }

    function handleLaporProgresInput(val) {
        let num = parseInt(val, 10);
        if (isNaN(num)) num = 0;
        if (num < 0) num = 0;
        if (num > 100) {
            num = 100;
            document.getElementById('lapor_progres_persen').value = 100;
        }

        const statusSelect = document.getElementById('lapor_status');
        if (num >= 100) {
            statusSelect.value = 'selesai';
        } else if (num === 0) {
            if (statusSelect.value === 'selesai') {
                statusSelect.value = 'belum_dikerjakan';
            }
        } else if (num > 0 && num < 100) {
            statusSelect.value = 'sedang_dikerjakan';
        }
    }

    function handleLaporStatusChange(status) {
        const input = document.getElementById('lapor_progres_persen');
        let currentVal = parseInt(input.value, 10) || 0;
        if (status === 'selesai') {
            input.value = 100;
        } else if (status === 'belum_dikerjakan') {
            input.value = 0;
        } else if (status === 'sedang_dikerjakan') {
            if (currentVal === 0 || currentVal === 100) {
                input.value = 50;
            }
        }
    }
</script>
@endpush
