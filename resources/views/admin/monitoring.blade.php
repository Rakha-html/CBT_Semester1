@extends('layouts.app')

@section('title', 'Monitoring Capaian - SIM Monitoring SPMB')

@include('admin.partials.datatables-assets')

@section('content')
<div class="space-y-4 font-sans text-slate-900">
    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-200">
        <div class="flex items-center gap-3">
            <h1 class="text-xl font-semibold text-slate-900 tracking-tight m-0">Monitoring Capaian</h1>
            <span class="px-2.5 py-0.5 rounded-md text-xs font-sans font-medium bg-slate-100 text-slate-700 border border-slate-200">
                TA <span class="font-mono tabular-nums ml-0.5">2025/2026</span>
            </span>
        </div>
        <div class="flex items-center gap-3 text-[13px] text-slate-600">
            <span>Total: <strong id="monitoring-total-count" class="text-slate-900 font-mono tabular-nums">{{ $totalTugas }}</strong> Tugas Terpantau</span>
            <a href="{{ route('admin.tugas.create') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-blue-700 hover:bg-blue-800 text-white text-[13px] font-medium rounded-md transition-colors no-underline">
                <span class="material-symbols-outlined text-[17px]">add</span>
                <span>Buat Tugas Baru</span>
            </a>
        </div>
    </div>

    {{-- Filter Toolbar --}}
    <form id="monitoringFilterForm" method="GET" action="{{ route('admin.monitoring') }}" class="flex flex-wrap items-center gap-2.5 bg-white border border-slate-200 rounded-lg p-3.5">
        <div class="w-full sm:w-48">
            <select id="monFilterDivisi" name="divisi_id"
                    class="w-full h-9 px-3 text-[13px] text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-700">
                <option value="">Semua Divisi</option>
                @foreach($divisiList as $d)
                    <option value="{{ $d->id }}" {{ request('divisi_id') == $d->id ? 'selected' : '' }}>{{ $d->nama_divisi }}</option>
                @endforeach
            </select>
        </div>

        <div class="w-full sm:w-48">
            <select id="monFilterStatus" name="status"
                    class="w-full h-9 px-3 text-[13px] text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-700">
                <option value="">Semua Status</option>
                <option value="belum_dikerjakan" {{ request('status') === 'belum_dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                <option value="sedang_dikerjakan" {{ request('status') === 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                <option value="selesai" {{ request('status') === 'selesai' || request('status') === 'sudah_dikerjakan' ? 'selected' : '' }}>Sudah Dikerjakan</option>
            </select>
        </div>

        <div class="flex-1 min-w-[200px] relative">
            <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-[17px] text-slate-600">search</span>
            <input id="monFilterSearch" type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari tugas / deskripsi / PIC..."
                   class="w-full h-9 pl-9 pr-3 text-[13px] text-slate-900 bg-white border border-slate-300 rounded-md placeholder:text-slate-600 focus:outline-none focus:border-blue-700">
        </div>

        <div class="flex items-center gap-1.5 shrink-0">
            <button type="submit"
                    class="h-9 px-3.5 text-[13px] font-medium bg-blue-700 hover:bg-blue-800 text-white rounded-md transition-colors flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">filter_list</span>
                <span>Terapkan</span>
            </button>
            <button id="btnResetMonFilter" type="button"
                    class="{{ request()->hasAny(['divisi_id', 'status', 'search']) ? 'flex' : 'hidden' }} h-9 px-3 text-[13px] font-medium text-slate-700 bg-white border border-slate-300 rounded-md hover:bg-slate-50 transition-colors items-center justify-center"
                    title="Reset Filter">
                <span class="material-symbols-outlined text-[16px]">restart_alt</span>
            </button>
        </div>
    </form>

    {{-- Data Table --}}
    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <table id="monitoring-table" class="w-full text-left border-collapse font-sans">
            <thead>
                <tr class="bg-slate-50/80 text-slate-500 text-[12.5px] font-medium border-b border-slate-200">
                    <th class="py-3 px-4 font-medium text-left">Tugas</th>
                    <th class="py-3 px-4 font-medium text-left">PIC</th>
                    <th class="py-3 px-4 font-medium text-left">Status</th>
                    <th class="py-3 px-4 font-medium text-right">Progres</th>
                    <th class="py-3 px-4 font-medium text-left">Tenggat</th>
                    <th class="py-3 px-4 font-medium text-left">Verifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-[13px]"></tbody>
        </table>
    </div>
</div>

{{-- Modal Verifikasi --}}
<div id="modalVerifikasiMonitoring" data-ui-overlay data-ui-type="modal" tabindex="-1" aria-labelledby="modalVerifikasiMonitoringTitle" aria-hidden="true"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4">
    <div class="w-full max-w-md bg-white border border-slate-200 rounded-lg overflow-hidden">
        <form id="formVerifikasiMonitoring" method="POST" action="">
            @csrf
            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200 bg-slate-50">
                <h2 class="text-[15px] font-semibold text-slate-900 m-0" id="modalVerifikasiMonitoringTitle">Verifikasi Laporan Tugas</h2>
                <button type="button" data-modal-close aria-label="Tutup"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-md text-slate-600 hover:bg-slate-200/75 hover:text-slate-900">
                    <span class="material-symbols-outlined text-[19px]">close</span>
                </button>
            </div>
            <div class="p-4 space-y-4">
                <div class="p-3 bg-slate-50 rounded-md border border-slate-200">
                    <div class="text-[14px] font-semibold text-slate-900 truncate" id="monModalTugasJudul">-</div>
                    <div class="text-[13px] text-slate-600 mt-0.5" id="monModalPengirimText">-</div>
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                        Keputusan Verifikasi <span class="text-rose-700">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <input type="radio" class="peer sr-only" name="aksi" id="monModalAksiDisetujui" value="disetujui" required>
                            <label class="w-full flex items-center justify-center gap-1.5 py-2 px-3 text-[13px] font-medium text-emerald-800 bg-white border border-emerald-200 rounded-md hover:bg-emerald-50 cursor-pointer peer-checked:bg-emerald-700 peer-checked:text-white peer-checked:border-emerald-700 transition-colors" for="monModalAksiDisetujui">
                                <span class="material-symbols-outlined text-[17px]">check_circle</span>
                                <span>Setujui (ACC)</span>
                            </label>
                        </div>
                        <div>
                            <input type="radio" class="peer sr-only" name="aksi" id="monModalAksiRevisi" value="perlu_revisi" required>
                            <label class="w-full flex items-center justify-center gap-1.5 py-2 px-3 text-[13px] font-medium text-rose-800 bg-white border border-rose-200 rounded-md hover:bg-rose-50 cursor-pointer peer-checked:bg-rose-700 peer-checked:text-white peer-checked:border-rose-700 transition-colors" for="monModalAksiRevisi">
                                <span class="material-symbols-outlined text-[17px]">cancel</span>
                                <span>Perlu Revisi</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="monModalCatatanKetua" class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                        Catatan / Instruksi
                    </label>
                    <textarea name="catatan_ketua" id="monModalCatatanKetua" rows="3"
                              class="w-full p-2.5 text-[14px] text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-700"
                              placeholder="Catatan perbaikan jika revisi, atau apresiasi jika disetujui..."></textarea>
                    <div class="text-xs text-slate-600 mt-1.5">
                        Wajib diisi jika Anda memilih <strong>Perlu Revisi</strong>.
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 px-4 py-3 border-t border-slate-200 bg-slate-50">
                <button type="button" data-modal-close class="px-3.5 py-1.5 text-[13px] font-medium text-slate-700 bg-white border border-slate-300 rounded-md hover:bg-slate-50 transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-3.5 py-1.5 text-[13px] font-medium text-white bg-blue-700 hover:bg-blue-800 rounded-md transition-colors">
                    Simpan Keputusan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openMonitoringVerifikasiModal(actionUrl, taskTitle, senderName, defaultAksi, existingNote) {
        const form = document.getElementById('formVerifikasiMonitoring');
        form.action = actionUrl;

        document.getElementById('monModalTugasJudul').textContent = taskTitle;
        document.getElementById('monModalPengirimText').textContent = 'Pengirim: ' + senderName;

        const radioSetuju = document.getElementById('monModalAksiDisetujui');
        const radioRevisi = document.getElementById('monModalAksiRevisi');
        const textareaCatatan = document.getElementById('monModalCatatanKetua');

        textareaCatatan.value = existingNote || '';

        if (defaultAksi === 'perlu_revisi') {
            radioRevisi.checked = true;
            textareaCatatan.required = true;
            setTimeout(() => textareaCatatan.focus(), 300);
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

        window.spmbUi.openModal('modalVerifikasiMonitoring');
    }

    $(function () {
        const divisiEl = $('#monFilterDivisi');
        const statusEl = $('#monFilterStatus');
        const searchEl = $('#monFilterSearch');
        const resetBtn = $('#btnResetMonFilter');
        const totalEl = $('#monitoring-total-count');

        const toggleResetBtn = () => {
            const hasFilter = Boolean(divisiEl.val() || statusEl.val() || searchEl.val().trim());
            resetBtn.toggleClass('hidden', !hasFilter).toggleClass('flex', hasFilter);
        };

        const table = $('#monitoring-table').DataTable({
            processing: true,
            serverSide: true,
            autoWidth: false,
            pageLength: 15,
            pagingType: 'simple_numbers',
            order: [],
            dom: 'r<"overflow-x-auto table-scroll"t><"border-t border-slate-200 px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[13px] text-slate-600"ip>',
            language: window.spmbDataTableLang('Tidak ada tugas yang ditemukan sesuai kriteria filter.'),
            ajax: {
                url: '{{ route("admin.monitoring.data") }}',
                data: function (d) {
                    d.divisi_id = divisiEl.val();
                    d.status = statusEl.val();
                    d.search_keyword = searchEl.val().trim();
                }
            },
            columnDefs: [
                { targets: 0, width: '34%' },
                { targets: 1, width: '14%' },
                { targets: 2, width: '13%' },
                { targets: 3, width: '15%' },
                { targets: 4, width: '12%' },
                { targets: 5, width: '12%' },
            ],
            columns: [
                {
                    data: 'tugas_info',
                    name: 'tugas.judul_tugas',
                    orderable: true,
                    searchable: false,
                    className: 'py-3.5 px-4 align-middle max-w-xs',
                    render: function (data, type, row) {
                        const tmpAksi = $('<div>').html(row.aksi || '');
                        const detailUrl = tmpAksi.find('a').attr('href') || '#';
                        const tmpDivisi = $('<div>').html(row.divisi_badge || '');
                        const divisiText = $.trim(tmpDivisi.text()) || '-';
                        const judul = row.judul_tugas || $.trim($('<div>').html(data || '').find('a, span').first().text()) || '-';
                        const escapedJudul = $('<div>').text(judul).html();

                        const tipeMap = { numerik: 'Numerik', dokumen: 'Dokumen', checklist: 'Checklist' };
                        const tipeText = tipeMap[row.tipe_target] || (row.tipe_target || '-');

                        let prioritasBadge = '';
                        if (row.prioritas === 'mendesak') {
                            prioritasBadge = '<span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-medium bg-amber-100 text-amber-800 shrink-0">Mendesak</span>';
                        } else if (row.prioritas === 'tinggi') {
                            prioritasBadge = '<span class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-600 shrink-0"><span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>Tinggi</span>';
                        }

                        return `
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 min-w-0">
                                    <a href="${detailUrl}" title="${escapedJudul}"
                                       class="font-semibold text-slate-900 hover:text-blue-700 truncate block focus:outline-none focus:ring-2 focus:ring-blue-600 rounded no-underline">
                                        ${escapedJudul}
                                    </a>
                                    ${prioritasBadge}
                                </div>
                                <div class="text-xs text-slate-500 mt-0.5 truncate">${$('<div>').text(divisiText).html()} &middot; ${$('<div>').text(tipeText).html()}</div>
                            </div>
                        `;
                    }
                },
                {
                    data: 'pic_nama',
                    name: 'pic.nama_lengkap',
                    orderable: false,
                    searchable: false,
                    className: 'py-3.5 px-4 align-middle text-slate-700 whitespace-nowrap',
                    render: function (data) {
                        const text = $.trim($('<div>').html(data || '').text()) || '-';
                        return $('<div>').text(text).html();
                    }
                },
                {
                    data: 'status_badge',
                    name: 'tugas.status',
                    orderable: false,
                    searchable: false,
                    className: 'py-3.5 px-4 align-middle whitespace-nowrap',
                    render: function (data, type, row) {
                        const s = row.status || '';
                        if (s === 'selesai') {
                            return '<span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700">Selesai</span>';
                        }
                        if (s === 'sedang_dikerjakan') {
                            return '<span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-blue-50 text-blue-700">Sedang Dikerjakan</span>';
                        }
                        return '<span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700">Belum Dikerjakan</span>';
                    }
                },
                {
                    data: 'progres_bar',
                    name: 'tugas.progres_persen',
                    orderable: true,
                    searchable: false,
                    className: 'py-3.5 px-4 align-middle whitespace-nowrap',
                    render: function (data, type, row) {
                        const pct = Math.min(100, Math.max(0, parseInt(row.progres_persen ?? 0, 10) || 0));
                        const barColor = pct >= 100 ? 'bg-emerald-600' : 'bg-blue-600';
                        const numerikSub = (row.tipe_target === 'numerik' && row.target_jumlah)
                            ? `<div class="text-[11px] text-slate-500 mt-1 text-right" style="font-variant-numeric: tabular-nums;">${row.jumlah_tercapai ?? 0} / ${row.target_jumlah}</div>`
                            : '';

                        return `
                            <div class="w-28 ml-auto">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full ${barColor}" style="width: ${pct}%;"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-slate-800 w-9 text-right" style="font-variant-numeric: tabular-nums;">${pct}%</span>
                                </div>
                                ${numerikSub}
                            </div>
                        `;
                    }
                },
                {
                    data: 'tenggat_info',
                    name: 'tugas.tenggat_waktu',
                    orderable: true,
                    searchable: false,
                    className: 'py-3.5 px-4 align-middle whitespace-nowrap',
                    render: function (data, type, row) {
                        if (!row.tenggat_waktu) {
                            return '<span class="text-slate-400">-</span>';
                        }
                        const d = new Date(row.tenggat_waktu);
                        if (isNaN(d.getTime())) {
                            return '<span class="text-slate-400">-</span>';
                        }
                        const dd = String(d.getDate()).padStart(2, '0');
                        const mm = String(d.getMonth() + 1).padStart(2, '0');
                        const yyyy = d.getFullYear();
                        const formatted = `${dd}/${mm}/${yyyy}`;

                        const isLate = d.getTime() < Date.now() && row.status !== 'selesai';
                        if (isLate) {
                            return `
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[13px] font-medium text-rose-700" style="font-variant-numeric: tabular-nums;">${formatted}</span>
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-medium bg-rose-50 text-rose-700">Terlambat</span>
                                </div>
                            `;
                        }
                        return `<span class="text-[13px] text-slate-600" style="font-variant-numeric: tabular-nums;">${formatted}</span>`;
                    }
                },
                {
                    data: 'verifikasi_cell',
                    name: 'verifikasi_cell',
                    orderable: false,
                    searchable: false,
                    className: 'py-3.5 px-4 align-middle whitespace-nowrap',
                    render: function (data) {
                        const tmp = $('<div>').html(data || '');
                        const btns = tmp.find('.btn-verifikasi-monitoring');
                        if (btns.length > 0) {
                            let groupHtml = '<div class="inline-flex items-center gap-1.5" onclick="event.stopPropagation()">';
                            groupHtml += '<span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700 mr-1">Menunggu</span>';
                            btns.each(function () {
                                const btn = $(this);
                                const aksi = btn.data('aksi');
                                const cls = aksi === 'disetujui'
                                    ? 'btn-verifikasi-monitoring px-2 py-1 rounded text-xs font-medium bg-blue-700 hover:bg-blue-800 text-white focus:outline-none focus:ring-2 focus:ring-blue-600 transition-colors'
                                    : 'btn-verifikasi-monitoring px-2 py-1 rounded text-xs font-medium bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 transition-colors';
                                btn.attr('class', cls);
                                groupHtml += btn.prop('outerHTML');
                            });
                            groupHtml += '</div>';
                            return groupHtml;
                        }

                        const text = $.trim(tmp.text()).toLowerCase();
                        if (text.includes('disetujui')) {
                            return '<span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700">Disetujui</span>';
                        }
                        if (text.includes('ditolak') || text.includes('revisi')) {
                            return '<span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-rose-50 text-rose-700">Ditolak</span>';
                        }
                        if (text.includes('menunggu')) {
                            return '<span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700">Menunggu</span>';
                        }
                        return '<span class="text-slate-400">-</span>';
                    }
                },
            ],
            createdRow: function (row, data) {
                const tmpAksi = $('<div>').html(data.aksi || '');
                const detailUrl = tmpAksi.find('a').attr('href');
                $(row).addClass('hover:bg-slate-50 transition-colors cursor-pointer');
                if (detailUrl) {
                    $(row).on('click', function (e) {
                        if ($(e.target).closest('a, button').length) return;
                        window.location.href = detailUrl;
                    });
                }
            }
        });

        table.on('xhr.dt', function (e, settings, json) {
            if (!json || typeof json.recordsFiltered === 'undefined') return;
            totalEl.text(json.recordsFiltered);
        });

        const applyFilters = () => {
            toggleResetBtn();
            window.spmbSyncUrlFilters({
                divisi_id: divisiEl.val(),
                status: statusEl.val(),
                search: searchEl.val(),
            });
            table.draw();
        };

        $('#monitoringFilterForm').on('submit', function (e) {
            e.preventDefault();
            applyFilters();
        });

        divisiEl.on('change', applyFilters);
        statusEl.on('change', applyFilters);

        let searchTimer = null;
        searchEl.on('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(applyFilters, 300);
        });

        resetBtn.on('click', function () {
            divisiEl.val('');
            statusEl.val('');
            searchEl.val('');
            applyFilters();
        });

        $(document).on('click', '.btn-monitoring-verifikasi', function () {
            const btn = this;
            openMonitoringVerifikasiModal(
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
