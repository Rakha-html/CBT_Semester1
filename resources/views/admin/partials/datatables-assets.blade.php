@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css"/>
    <style>
        /* Override DataTables agar selaras dengan standar desain SIM Monitoring SPMB */
        div.dt-container,
        div.dataTables_wrapper {
            font-family: 'IBM Plex Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            position: relative;
            width: 100%;
        }
        div.dt-container table.dataTable,
        div.dataTables_wrapper table.dataTable,
        table.dataTable {
            width: 100% !important;
            max-width: 100%;
            border-collapse: collapse !important;
            margin: 0 !important;
            table-layout: auto !important;
        }
        /* Cegah kolom menumpuk vertikal per huruf jika DataTables menyuntikkan width: 0px */
        table.dataTable thead th,
        table.dataTable thead td {
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 0.75rem 0.75rem !important;
            background-color: #f8fafc !important;
            color: #475569 !important;
            font-family: 'IBM Plex Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
            font-size: 0.75rem !important;
            font-weight: 600 !important;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            white-space: nowrap;
            box-sizing: border-box !important;
        }
        table.dataTable thead th[style*="width: 0px"],
        table.dataTable thead th[style*="width:0px"],
        table.dataTable col[style*="width: 0px"],
        table.dataTable col[style*="width:0px"] {
            width: auto !important;
        }
        table.dataTable thead th.dt-orderable-asc,
        table.dataTable thead th.dt-orderable-desc {
            padding-right: 1.125rem !important;
            cursor: pointer;
        }
        table.dataTable thead th.text-right {
            text-align: right !important;
        }
        table.dataTable thead th.text-right .dt-column-header {
            justify-content: flex-end;
        }
        table.dataTable tbody td {
            border-bottom: 1px solid #e2e8f0 !important;
            box-shadow: none !important;
            vertical-align: top;
            white-space: normal;
            word-break: normal;
            overflow-wrap: break-word;
            box-sizing: border-box !important;
        }
        table.dataTable tbody tr:last-child > td {
            border-bottom: 0 !important;
        }
        table.dataTable.no-footer {
            border-bottom: 0 !important;
        }
        div.dt-container .dt-info,
        div.dataTables_wrapper .dataTables_info {
            font-size: 13px;
            color: #475569;
            padding: 0 !important;
            margin: 0 !important;
            border: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            background: transparent !important;
        }
        div.dt-container .dt-paging,
        div.dataTables_wrapper .dataTables_paginate {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.25rem;
            padding: 0 !important;
            margin: 0 !important;
            border: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            background: transparent !important;
        }
        div.dt-container .dt-paging .dt-paging-button,
        div.dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 0.375rem !important;
            font-size: 0.875rem !important;
            line-height: 1.25rem !important;
            font-family: 'IBM Plex Mono', ui-monospace, SFMono-Regular, monospace !important;
            font-variant-numeric: tabular-nums;
            padding: 0.25rem 0.625rem !important;
            margin: 0 !important;
            border: 1px solid #cbd5e1 !important;
            background: #ffffff !important;
            color: #334155 !important;
            box-shadow: none !important;
            text-decoration: none !important;
        }
        div.dt-container .dt-paging .dt-paging-button.previous,
        div.dt-container .dt-paging .dt-paging-button.next,
        div.dataTables_wrapper .dataTables_paginate .paginate_button.previous,
        div.dataTables_wrapper .dataTables_paginate .paginate_button.next {
            font-family: 'IBM Plex Sans', sans-serif !important;
            font-weight: 500;
        }
        div.dt-container .dt-paging .dt-paging-button.current,
        div.dt-container .dt-paging .dt-paging-button.current:hover,
        div.dataTables_wrapper .dataTables_paginate .paginate_button.current,
        div.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #1d4ed8 !important;
            color: #ffffff !important;
            border-color: #1d4ed8 !important;
            font-weight: 600;
        }
        div.dt-container .dt-paging .dt-paging-button:hover:not(.disabled):not(.current),
        div.dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled):not(.current) {
            background: #f1f5f9 !important;
            color: #0f172a !important;
            border-color: #94a3b8 !important;
        }
        div.dt-container .dt-paging .dt-paging-button.disabled,
        div.dt-container .dt-paging .dt-paging-button.disabled:hover,
        div.dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        div.dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            opacity: 1 !important;
            color: #64748b !important;
            border-color: #e2e8f0 !important;
            cursor: not-allowed !important;
            background: #f8fafc !important;
        }
        div.dt-container .dt-empty,
        table.dataTable tbody td.dataTables_empty {
            padding: 2.5rem 1rem !important;
            text-align: center;
            color: #475569;
            font-size: 14px;
        }
        div.dt-container div.dt-processing,
        div.dataTables_wrapper div.dataTables_processing {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 0.5rem;
            color: #0f172a;
            font-size: 13px;
            font-weight: 500;
            padding: 0.65rem 1rem;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
            z-index: 20;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script>
        window.spmbDataTableLang = function (emptyMessage) {
            return {
                processing: 'Memuat data...',
                emptyTable: emptyMessage || 'Tidak ada data yang tersedia.',
                zeroRecords: emptyMessage || 'Tidak ada data yang sesuai kriteria filter.',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                infoEmpty: 'Menampilkan 0 data',
                infoFiltered: '(disaring dari _MAX_ total data)',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya',
                },
            };
        };

        window.spmbSyncUrlFilters = function (params) {
            const url = new URL(window.location.href);
            Object.entries(params).forEach(([key, val]) => {
                if (val !== undefined && val !== null && String(val).trim() !== '') {
                    url.searchParams.set(key, String(val).trim());
                } else {
                    url.searchParams.delete(key);
                }
            });
            window.history.replaceState({}, '', url.toString());
        };
    </script>
@endpush
