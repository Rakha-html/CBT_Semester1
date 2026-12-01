@extends('layouts.app')

@section('title', 'Bukti Laporan Tugas - SIM Monitoring SPMB')

@include('admin.partials.datatables-assets')

@section('content')
<div class="space-y-5 font-sans text-slate-900">

    {{-- Header Halaman (Tanpa Filler Subjudul Panjang) --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-200">
        <h1 class="text-xl font-semibold text-slate-900 tracking-tight m-0">Bukti Laporan Tugas</h1>
        <span class="inline-flex items-center gap-1.5 self-start sm:self-auto px-3 py-1.5 rounded-md text-xs font-medium bg-white text-slate-700 border border-slate-300 shrink-0">
            <span class="material-symbols-outlined text-[16px] text-blue-700">verified_user</span>
            <span>Panel Verifikasi Ketua</span>
        </span>
    </div>

    {{-- 1. Strip Ringkasan Metrik (Terintegrasi, Tanpa Nested Card) --}}
    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-slate-200">
            <div class="p-4 sm:px-5">
                <div class="text-xs font-semibold text-slate-600 mb-2">Total Laporan Masuk</div>
                <div class="flex items-baseline gap-2 flex-wrap">
                    <span class="font-mono tabular-nums text-[26px] font-semibold text-slate-900 leading-tight">{{ $totalLaporan }}</span>
                    <span class="text-[13px] text-slate-600">seluruh panitia</span>
                </div>
            </div>

            <div class="p-4 sm:px-5 {{ $menungguVerifikasi > 0 ? 'bg-amber-50/60' : '' }}">
                <div class="text-xs font-semibold mb-2 {{ $menungguVerifikasi > 0 ? 'text-amber-800' : 'text-slate-600' }}">
                    Menunggu Verifikasi
                </div>
                <div class="flex items-baseline gap-2 flex-wrap">
                    <span class="font-mono tabular-nums text-[26px] font-semibold leading-tight {{ $menungguVerifikasi > 0 ? 'text-amber-800' : 'text-slate-900' }}">{{ $menungguVerifikasi }}</span>
                    <span class="text-[13px] {{ $menungguVerifikasi > 0 ? 'text-amber-800 font-semibold' : 'text-slate-600' }}">
                        {{ $menungguVerifikasi > 0 ? 'perlu tindakan' : 'selesai' }}
                    </span>
                </div>
            </div>

            <div class="p-4 sm:px-5">
                <div class="text-xs font-semibold text-slate-600 mb-2">Telah Disetujui</div>
                <div class="flex items-baseline gap-2 flex-wrap">
                    <span class="font-mono tabular-nums text-[26px] font-semibold text-emerald-800 leading-tight">{{ $disetujuiCount }}</span>
                    <span class="text-[13px] text-slate-600">laporan valid</span>
                </div>
            </div>

            <div class="p-4 sm:px-5">
                <div class="text-xs font-semibold text-slate-600 mb-2">Perlu Revisi</div>
                <div class="flex items-baseline gap-2 flex-wrap">
                    <span class="font-mono tabular-nums text-[26px] font-semibold leading-tight {{ $perluRevisiCount > 0 ? 'text-rose-800' : 'text-slate-900' }}">{{ $perluRevisiCount }}</span>
                    <span class="text-[13px] text-slate-600">dikembalikan</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Bar Filter & Pencarian --}}
    <form id="buktiFilterForm" method="GET" action="{{ route('admin.bukti-laporan') }}" class="grid grid-cols-1 md:grid-cols-12 gap-2.5 items-center">
        <div class="md:col-span-3">
            <select id="filterStatusVerifikasi" name="status_verifikasi"
                    class="w-full h-9 px-3 text-[13px] text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-700">
                <option value="">Semua Status Verifikasi</option>
                <option value="menunggu" {{ request('status_verifikasi') === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="disetujui" {{ request('status_verifikasi') === 'disetujui' ? 'selected' : '' }}>Telah Disetujui</option>
                <option value="perlu_revisi" {{ request('status_verifikasi') === 'perlu_revisi' ? 'selected' : '' }}>Perlu Revisi</option>
            </select>
        </div>

        <div class="md:col-span-3">
            <select id="filterDivisiId" name="divisi_id"
                    class="w-full h-9 px-3 text-[13px] text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-700">
                <option value="">Semua Divisi</option>
                @foreach($divisiList as $d)
                    <option value="{{ $d->id }}" {{ request('divisi_id') == $d->id ? 'selected' : '' }}>{{ $d->nama_divisi }}</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-4 relative">
            <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-[17px] text-slate-600">search</span>
            <input id="filterSearchInput" type="text" name="search" value="{{ request('search') }}" placeholder="Cari panitia / tugas..."
                   class="w-full h-9 pl-9 pr-3 text-[13px] text-slate-900 bg-white border border-slate-300 rounded-md placeholder:text-slate-600 focus:outline-none focus:border-blue-700">
        </div>

        <div class="md:col-span-2 flex items-center gap-1.5">
            <button type="submit"
                    class="flex-1 h-9 px-3 inline-flex items-center justify-center gap-1.5 text-[13px] font-medium text-white bg-blue-700 hover:bg-blue-800 rounded-md transition-colors">
                <span class="material-symbols-outlined text-[16px]">filter_alt</span>
                <span>Filter</span>
            </button>
            <button id="btnResetBuktiFilter" type="button"
                    class="{{ request()->hasAny(['status_verifikasi', 'divisi_id', 'search']) ? 'inline-flex' : 'hidden' }} h-9 px-2.5 items-center justify-center text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-md transition-colors"
                    title="Reset Filter">
                <span class="material-symbols-outlined text-[17px]">restart_alt</span>
            </button>
        </div>
    </form>

    {{-- 3. Tabel Bukti Laporan --}}
    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200">
            <h2 class="text-[15px] font-semibold text-slate-900 m-0">Daftar Bukti Laporan</h2>
        </div>

        <table id="bukti-laporan-table" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 font-sans text-slate-600 text-xs uppercase tracking-wider font-semibold border-b border-slate-200">
                    <th class="py-3 px-3 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left">Pengirim &amp; Divisi</th>
                    <th class="py-3 px-3 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left">Tugas Terkait</th>
                    <th class="py-3 px-3 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left">Bukti Deliverables</th>
                    <th class="py-3 px-3 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left">Status Verifikasi</th>
                    <th class="py-3 px-3 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left">Waktu Kirim</th>
                    <th class="py-3 px-3 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-right">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-[13px] text-slate-900"></tbody>
        </table>
    </div>
</div>

{{-- Modal Verifikasi --}}
<div id="modalVerifikasiLaporan" data-ui-overlay data-ui-type="modal" tabindex="-1" aria-labelledby="modalVerifikasiLaporanTitle" aria-hidden="true"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4">
    <div class="w-full max-w-md bg-white border border-slate-200 rounded-lg overflow-hidden">
        <form id="formVerifikasiLaporan" method="POST" action="">
            @csrf
            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200">
                <h2 class="text-[15px] font-semibold text-slate-900 m-0" id="modalVerifikasiLaporanTitle">Verifikasi Bukti Laporan</h2>
                <button type="button" data-modal-close aria-label="Tutup"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-md text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                    <span class="material-symbols-outlined text-[19px]">close</span>
                </button>
            </div>

            <div class="p-4 space-y-4">
                <div class="p-3 rounded-md bg-slate-50 border border-slate-200">
                    <div class="text-[14px] font-semibold text-slate-900 truncate" id="modalTugasJudul">-</div>
                    <div class="text-[13px] text-slate-600 mt-0.5" id="modalPengirimText">-</div>
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-slate-900 mb-2">
                        Keputusan Verifikasi <span class="text-rose-700">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <input type="radio" class="peer sr-only" name="aksi" id="modalAksiDisetujui" value="disetujui" required>
                            <label for="modalAksiDisetujui"
                                   class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 text-[13px] font-medium text-emerald-800 bg-white border border-emerald-200 rounded-md hover:bg-emerald-50 cursor-pointer peer-checked:bg-emerald-700 peer-checked:text-white peer-checked:border-emerald-700 transition-colors">
                                <span class="material-symbols-outlined text-[17px]">check_circle</span>
                                <span>Setujui (ACC)</span>
                            </label>
                        </div>

                        <div>
                            <input type="radio" class="peer sr-only" name="aksi" id="modalAksiRevisi" value="perlu_revisi" required>
                            <label for="modalAksiRevisi"
                                   class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 text-[13px] font-medium text-rose-800 bg-white border border-rose-200 rounded-md hover:bg-rose-50 cursor-pointer peer-checked:bg-rose-700 peer-checked:text-white peer-checked:border-rose-700 transition-colors">
                                <span class="material-symbols-outlined text-[17px]">replay</span>
                                <span>Tolak / Revisi</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="modalCatatanKetua" class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                        Catatan / Instruksi Revisi
                    </label>
                    <textarea name="catatan_ketua" id="modalCatatanKetua" rows="4"
                              class="w-full p-2.5 text-[14px] text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-700"
                              placeholder="Tuliskan catatan perbaikan jika meminta revisi, atau feedback apresiasi jika disetujui..."></textarea>
                    <div class="text-xs text-slate-600 mt-1.5">
                        Wajib diisi dengan jelas jika Anda memilih <strong>Tolak / Revisi</strong>.
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 px-4 py-3 border-t border-slate-200 bg-slate-50">
                <button type="button" data-modal-close
                        class="px-3.5 py-1.5 text-[13px] font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-md transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="px-3.5 py-1.5 text-[13px] font-medium text-white bg-blue-700 hover:bg-blue-800 rounded-md transition-colors">
                    Simpan Keputusan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openVerifikasiModal(actionUrl, taskTitle, senderInfo, defaultAksi, existingNote) {
        const form = document.getElementById('formVerifikasiLaporan');
        form.action = actionUrl;

        document.getElementById('modalTugasJudul').textContent = taskTitle;
        document.getElementById('modalPengirimText').textContent = 'Pengirim: ' + senderInfo;

        const radioSetuju = document.getElementById('modalAksiDisetujui');
        const radioRevisi = document.getElementById('modalAksiRevisi');
        const textareaCatatan = document.getElementById('modalCatatanKetua');

        textareaCatatan.value = existingNote || '';

        if (defaultAksi === 'perlu_revisi') {
            radioRevisi.checked = true;
            textareaCatatan.required = true;
            setTimeout(() => textareaCatatan.focus(), 150);
        } else {
            radioSetuju.checked = true;
            textareaCatatan.required = false;
        }

        radioRevisi.onchange = function() {
            if (this.checked) textareaCatatan.required = true;
        };
        radioSetuju.onchange = function() {
            if (this.checked) textareaCatatan.required = false;
        };

        window.spmbUi.openModal('modalVerifikasiLaporan');
    }

    $(function () {
        const statusEl = $('#filterStatusVerifikasi');
        const divisiEl = $('#filterDivisiId');
        const searchEl = $('#filterSearchInput');
        const resetBtn = $('#btnResetBuktiFilter');

        const toggleResetBtn = () => {
            const hasFilter = Boolean(statusEl.val() || divisiEl.val() || searchEl.val().trim());
            resetBtn.toggleClass('hidden', !hasFilter).toggleClass('inline-flex', hasFilter);
        };

        const table = $('#bukti-laporan-table').DataTable({
            processing: true,
            serverSide: true,
            autoWidth: false,
            pageLength: 12,
            pagingType: 'simple_numbers',
            order: [],
            dom: 'r<"overflow-x-auto table-scroll"t><"border-t border-slate-200 px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[13px] text-slate-600"ip>',
            language: window.spmbDataTableLang('Tidak ada bukti laporan yang sesuai kriteria filter.'),
            ajax: {
                url: '{{ route("admin.bukti-laporan.data") }}',
                data: function (d) {
                    d.status_verifikasi = statusEl.val();
                    d.divisi_id = divisiEl.val();
                    d.search_keyword = searchEl.val().trim();
                }
            },
            columnDefs: [
                { targets: 0, width: '16%' },
                { targets: 1, width: '20%' },
                { targets: 2, width: '22%' },
                { targets: 3, width: '16%' },
                { targets: 4, width: '12%' },
                { targets: 5, width: '14%' },
            ],
            columns: [
                { data: 'pengirim_info', name: 'pengirim.nama_lengkap', orderable: true, searchable: false, className: 'py-3 px-3 align-top' },
                { data: 'tugas_info', name: 'tugas.judul_tugas', orderable: true, searchable: false, className: 'py-3 px-3 align-top' },
                { data: 'deliverables_info', name: 'deliverables_info', orderable: false, searchable: false, className: 'py-3 px-3 align-top' },
                { data: 'status_badge', name: 'pengumpulan_tugas.status_verifikasi', orderable: true, searchable: false, className: 'py-3 px-3 align-top text-left' },
                { data: 'waktu_kirim', name: 'pengumpulan_tugas.dikirim_pada', orderable: true, searchable: false, className: 'py-3 px-3 align-top text-slate-700 whitespace-nowrap' },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'py-3 px-3 align-top text-right whitespace-nowrap' },
            ],
            createdRow: function (row) {
                $(row).addClass('hover:bg-slate-50/75 transition-colors');
            }
        });

        const applyFilters = () => {
            toggleResetBtn();
            window.spmbSyncUrlFilters({
                status_verifikasi: statusEl.val(),
                divisi_id: divisiEl.val(),
                search: searchEl.val(),
            });
            table.draw();
        };

        $('#buktiFilterForm').on('submit', function (e) {
            e.preventDefault();
            applyFilters();
        });

        statusEl.on('change', applyFilters);
        divisiEl.on('change', applyFilters);

        let searchTimer = null;
        searchEl.on('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(applyFilters, 300);
        });

        resetBtn.on('click', function () {
            statusEl.val('');
            divisiEl.val('');
            searchEl.val('');
            applyFilters();
        });

        $(document).on('click', '.btn-verifikasi-modal', function () {
            const btn = this;
            openVerifikasiModal(
                btn.dataset.action || '',
                btn.dataset.judul || '-',
                btn.dataset.pengirim || '-',
                btn.dataset.aksi || 'disetujui',
                btn.dataset.catatan || ''
            );
        });
    });
</script>
@endpush
