@extends('layouts.app')

@section('title', ($tab === 'arsip' ? 'Arsip Publikasi' : 'Riwayat Laporan') . ' - SIM Monitoring SPMB')

@section('content')
<div class="flex flex-col w-full space-y-4 text-slate-900 font-sans">

    {{-- Header Section --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <h1 class="text-xl font-semibold text-slate-900 tracking-tight m-0">Riwayat &amp; Arsip Laporan</h1>

        {{-- Stat Counters (Menyesuaikan Tab Aktif) --}}
        <div class="inline-flex flex-nowrap items-center shrink-0 whitespace-nowrap divide-x divide-slate-200 bg-white border border-slate-200 rounded-md text-slate-600 text-[13px] self-start lg:self-auto overflow-x-auto max-w-full">
            @if($tab === 'arsip')
                <div class="flex items-center gap-1.5 px-3 py-1.5">
                    <span>Total Arsip:</span>
                    <span class="font-semibold text-slate-900 font-mono tabular-nums">{{ $stats['totalArsip'] }}</span>
                </div>
                <div class="flex items-center gap-1.5 px-3 py-1.5">
                    <span>Terverifikasi:</span>
                    <span class="font-semibold text-emerald-800 font-mono tabular-nums">{{ $stats['terverifikasiCount'] }}</span>
                </div>
                <div class="flex items-center gap-1.5 px-3 py-1.5">
                    <span class="material-symbols-outlined text-[15px] text-slate-600">link</span>
                    <span>Tautan Berkas:</span>
                    <span class="font-semibold text-slate-900 font-mono tabular-nums">{{ $stats['berkasCount'] }}</span>
                </div>
            @else
                <div class="flex items-center gap-1.5 px-3 py-1.5">
                    <span>Total:</span>
                    <span class="font-semibold text-slate-900 font-mono tabular-nums">{{ $stats['totalCount'] }}</span>
                </div>
                <div class="flex items-center gap-1.5 px-3 py-1.5">
                    <span>Disetujui:</span>
                    <span class="font-semibold text-emerald-800 font-mono tabular-nums">{{ $stats['disetujuiCount'] }}</span>
                </div>
                <div class="flex items-center gap-1.5 px-3 py-1.5">
                    <span>Menunggu:</span>
                    <span class="font-semibold text-amber-800 font-mono tabular-nums">{{ $stats['menungguCount'] }}</span>
                </div>
                <div class="flex items-center gap-1.5 px-3 py-1.5">
                    <span>Revisi:</span>
                    <span class="font-semibold text-rose-800 font-mono tabular-nums">{{ $stats['revisiCount'] }}</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Navigasi Tab --}}
    <div class="flex items-center gap-1 border-b border-slate-200">
        <a href="{{ route('staff.riwayat-laporan') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 text-[13px] font-medium border-b-2 transition-colors no-underline {{ $tab === 'riwayat' ? 'border-blue-700 text-blue-700 font-semibold' : 'border-transparent text-slate-600 hover:text-slate-900' }}">
            <span class="material-symbols-outlined text-[17px]">history</span>
            <span>Riwayat Laporan</span>
        </a>
        <a href="{{ route('staff.riwayat-laporan', ['tab' => 'arsip']) }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 text-[13px] font-medium border-b-2 transition-colors no-underline {{ $tab === 'arsip' ? 'border-blue-700 text-blue-700 font-semibold' : 'border-transparent text-slate-600 hover:text-slate-900' }}">
            <span class="material-symbols-outlined text-[17px]">folder_open</span>
            <span>Arsip Publikasi Divisi</span>
        </a>
    </div>

    {{-- Filter & Pencarian --}}
    <form method="GET" action="{{ route('staff.riwayat-laporan') }}" class="flex flex-wrap items-center gap-3">
        @if($tab === 'arsip')
            <input type="hidden" name="tab" value="arsip">
        @endif

        <select name="status_verifikasi" onchange="this.form.submit()"
                class="h-9 px-3 text-[13px] text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-700">
            <option value="">{{ $tab === 'arsip' ? 'Semua Arsip Deliverables' : 'Semua Status' }}</option>
            <option value="disetujui" {{ request('status_verifikasi') === 'disetujui' ? 'selected' : '' }}>{{ $tab === 'arsip' ? 'Terverifikasi (Disetujui)' : 'Disetujui' }}</option>
            <option value="menunggu" {{ request('status_verifikasi') === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
            <option value="perlu_revisi" {{ request('status_verifikasi') === 'perlu_revisi' ? 'selected' : '' }}>Perlu Revisi</option>
        </select>

        <div class="flex items-center gap-2 flex-1 sm:flex-initial">
            <div class="relative flex-1 sm:w-64">
                <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-600 text-[17px]">search</span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ $tab === 'arsip' ? 'Cari berkas, tugas, atau PIC...' : 'Cari judul tugas atau catatan...' }}"
                       class="w-full h-9 pl-9 pr-3 text-[13px] bg-white border border-slate-300 rounded-md text-slate-900 placeholder:text-slate-600 focus:outline-none focus:border-blue-700 transition-colors">
            </div>
            <button type="submit"
                    class="h-9 px-3.5 text-[13px] font-medium bg-blue-700 hover:bg-blue-800 text-white rounded-md transition-colors">
                Cari
            </button>
        </div>

        @if(request()->hasAny(['status_verifikasi', 'search']))
            <a href="{{ route('staff.riwayat-laporan', $tab === 'arsip' ? ['tab' => 'arsip'] : []) }}"
               class="h-9 px-3 inline-flex items-center gap-1 text-[13px] font-medium text-slate-700 bg-white border border-slate-300 rounded-md hover:bg-slate-50 transition-colors no-underline">
                <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                <span>Reset</span>
            </a>
        @endif
    </form>

    {{-- Tabel Gabungan --}}
    <div class="border border-slate-200 bg-white rounded-lg overflow-hidden">
        <div class="overflow-x-auto table-scroll">
            <table class="w-full text-left border-collapse">
                <thead>
                    @if($tab === 'arsip')
                        <tr class="bg-slate-50 text-slate-700 text-xs uppercase tracking-wider font-semibold border-b border-slate-200">
                            <th class="py-3 px-4 text-left">Tugas &amp; Deliverables</th>
                            <th class="py-3 px-4 text-left w-44">Pengirim</th>
                            <th class="py-3 px-4 text-left w-44">Berkas / Capaian</th>
                            <th class="py-3 px-4 text-left w-40">Status</th>
                            <th class="py-3 px-4 text-left w-36">Tanggal</th>
                            <th class="py-3 px-4 text-right w-40">Aksi</th>
                        </tr>
                    @else
                        <tr class="bg-slate-50 font-sans text-slate-600 text-xs uppercase tracking-wider font-semibold border-b border-slate-200">
                            <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left">Tugas</th>
                            <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left w-44">Capaian &amp; Berkas</th>
                            <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left w-44">Status Verifikasi</th>
                            <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left w-44">Waktu Kirim</th>
                            <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-right w-36">Aksi</th>
                        </tr>
                    @endif
                </thead>
                <tbody class="divide-y divide-slate-200 text-[13px]">
                    @if($tab === 'arsip')
                        @forelse($items as $item)
                        <tr class="hover:bg-slate-50/75 transition-colors">
                            <td class="py-3.5 px-4 align-middle">
                                <div class="font-semibold text-slate-900 text-[14px] leading-snug">
                                    {{ $item->tugas->judul_tugas }}
                                </div>
                                <div class="text-xs text-slate-600 mt-0.5">
                                    {{ $item->tugas->divisi->nama_divisi ?? ($divisi?->nama_divisi ?? 'Panitia SPMB') }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4 align-middle text-slate-900">
                                {{ $item->pengirim->nama_lengkap }}
                            </td>
                            <td class="py-3.5 px-4 align-middle font-sans">
                                @if($item->tautan_berkas)
                                    <div class="font-mono text-xs text-slate-900 truncate max-w-[180px]" title="{{ $item->tautan_berkas }}">
                                        {{ \Illuminate\Support\Str::startsWith($item->tautan_berkas, ['http://', 'https://']) ? parse_url($item->tautan_berkas, PHP_URL_HOST) ?? 'Tautan Eksternal' : basename($item->tautan_berkas) }}
                                    </div>
                                @elseif($item->jumlah_progres > 0)
                                    <span class="text-[13px] font-semibold text-slate-900">
                                        <span class="font-mono tabular-nums">+{{ number_format($item->jumlah_progres, 0, ',', '.') }}</span> capaian
                                    </span>
                                @else
                                    <span class="text-xs text-slate-600">Verifikasi checklist</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-left align-middle whitespace-nowrap">
                                @if($item->status_verifikasi === 'disetujui')
                                    <span class="font-sans text-xs font-medium text-emerald-700">Disetujui</span>
                                @elseif($item->status_verifikasi === 'perlu_revisi')
                                    <span class="font-sans text-xs font-semibold text-rose-700">Perlu Revisi</span>
                                @else
                                    <span class="font-sans text-xs font-medium text-amber-700">Menunggu</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 align-middle font-mono tabular-nums text-[13px] text-slate-600 whitespace-nowrap">
                                {{ $item->dikirim_pada ? $item->dikirim_pada->format('d M Y') : '—' }}
                            </td>
                            <td class="py-3.5 px-4 align-middle text-right whitespace-nowrap">
                                @if($item->tautan_berkas)
                                    <a href="{{ \Illuminate\Support\Str::startsWith($item->tautan_berkas, ['http://', 'https://']) ? $item->tautan_berkas : asset($item->tautan_berkas) }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="h-8 px-3 text-[13px] font-medium bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 transition-colors rounded-md inline-flex items-center gap-1.5 no-underline">
                                        <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                                        <span>Buka Berkas</span>
                                    </a>
                                @elseif($item->tugas->ditugaskan_ke === Auth::id())
                                    <a href="{{ route('staff.lapor', $item->tugas) }}"
                                       class="h-8 px-3 text-[13px] font-medium bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 transition-colors rounded-md inline-flex items-center gap-1.5 no-underline">
                                        <span class="material-symbols-outlined text-[15px]">visibility</span>
                                        <span>Lihat Bukti</span>
                                    </a>
                                @else
                                    <span class="text-xs text-slate-600">Terarsip</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-[13px] text-slate-600">
                                Belum ada dokumen atau arsip deliverables divisi yang tersedia.
                            </td>
                        </tr>
                        @endforelse
                    @else
                        @forelse($items as $p)
                        <tr class="hover:bg-slate-50/75 transition-colors">
                            <td class="py-3.5 px-4 align-middle">
                                <div class="font-semibold text-slate-900 text-[14px] leading-snug">
                                    {{ $p->tugas->judul_tugas }}
                                </div>
                                @if($p->catatan_ketua)
                                    <div class="text-xs text-slate-600 mt-1">
                                        Catatan verifikator: {{ $p->catatan_ketua }}
                                    </div>
                                @elseif($p->catatan_kendala)
                                    <div class="text-xs text-slate-600 mt-1">
                                        Catatan Anda: &ldquo;{{ $p->catatan_kendala }}&rdquo;
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 align-middle font-sans">
                                @if($p->jumlah_progres > 0)
                                    <div class="text-[13px]">
                                        <span class="font-mono tabular-nums font-semibold text-slate-900">+{{ number_format($p->jumlah_progres, 0, ',', '.') }}</span>
                                        <span class="font-sans font-normal text-slate-600">capaian</span>
                                    </div>
                                @endif

                                @if($p->tautan_berkas)
                                    @if(\Illuminate\Support\Str::startsWith($p->tautan_berkas, ['http://', 'https://']))
                                        <a href="{{ $p->tautan_berkas }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1 text-xs font-medium text-blue-700 hover:underline no-underline mt-0.5">
                                            <span>Buka Tautan</span>
                                            <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                        </a>
                                    @else
                                        <span class="font-mono text-xs text-slate-600">{{ basename($p->tautan_berkas) }}</span>
                                    @endif
                                @elseif($p->jumlah_progres <= 0)
                                    <span class="text-xs text-slate-600">Progres checklist</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-left align-middle whitespace-nowrap">
                                @if($p->status_verifikasi === 'disetujui')
                                    <span class="font-sans text-xs font-medium text-emerald-700">Disetujui</span>
                                @elseif($p->status_verifikasi === 'perlu_revisi')
                                    <span class="font-sans text-xs font-semibold text-rose-700">Perlu Revisi</span>
                                @else
                                    <span class="font-sans text-xs font-medium text-amber-700">Menunggu Verifikasi</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 align-middle">
                                <div class="font-mono tabular-nums text-[13px] text-slate-900">{{ $p->dikirim_pada ? $p->dikirim_pada->format('d M Y, H:i') : '—' }}</div>
                                @if($p->dikirim_pada)
                                    <div class="font-sans text-xs text-slate-600">{{ $p->dikirim_pada->diffForHumans() }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 align-middle text-right whitespace-nowrap">
                                <a href="{{ route('staff.lapor', $p->tugas) }}"
                                   class="h-8 px-3 text-[13px] font-medium {{ $p->status_verifikasi === 'perlu_revisi' ? 'bg-blue-700 hover:bg-blue-800 text-white' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-300' }} transition-colors rounded-md inline-flex items-center gap-1.5 no-underline">
                                    <span class="material-symbols-outlined text-[15px]">{{ $p->status_verifikasi === 'perlu_revisi' ? 'edit_note' : 'visibility' }}</span>
                                    <span>{{ $p->status_verifikasi === 'perlu_revisi' ? 'Revisi' : 'Lihat Tugas' }}</span>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-[13px] text-slate-600">
                                Belum ada riwayat pengiriman laporan yang tercatat.
                            </td>
                        </tr>
                        @endforelse
                    @endif
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">
                {{ $items->links() }}
            </div>
        @else
            <div class="border-t border-slate-200 px-4 py-3 text-[13px] text-slate-600 font-sans">
                Menampilkan <span class="font-mono tabular-nums font-medium text-slate-900">{{ $items->count() }}</span> dari
                <span class="font-mono tabular-nums font-medium text-slate-900">{{ $tab === 'arsip' ? $stats['totalArsip'] : $stats['totalCount'] }}</span>
                {{ $tab === 'arsip' ? 'arsip divisi' : 'riwayat laporan' }}
            </div>
        @endif
    </div>

</div>
@endsection
