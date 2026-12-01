@extends('layouts.app')

@section('title', 'Riwayat Laporan - SIM Monitoring SPMB')

@section('content')
<div class="flex flex-col w-full space-y-4 text-slate-900 font-sans">

    {{-- Header Section (Tanpa Filler Subjudul) --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <h1 class="text-xl font-semibold text-slate-900 tracking-tight m-0">Riwayat Laporan</h1>

        {{-- Stat Counters (Single Unified Strip) --}}
        <div class="inline-flex flex-nowrap items-center shrink-0 whitespace-nowrap divide-x divide-slate-200 bg-white border border-slate-200 rounded-md text-slate-600 text-[13px] self-start lg:self-auto overflow-x-auto max-w-full">
            <div class="flex items-center gap-1.5 px-3 py-1.5">
                <span>Total:</span>
                <span class="font-semibold text-slate-900 font-mono tabular-nums">{{ $totalCount }}</span>
            </div>
            <div class="flex items-center gap-1.5 px-3 py-1.5">
                <span>Disetujui:</span>
                <span class="font-semibold text-emerald-800 font-mono tabular-nums">{{ $disetujuiCount }}</span>
            </div>
            <div class="flex items-center gap-1.5 px-3 py-1.5">
                <span>Menunggu:</span>
                <span class="font-semibold text-amber-800 font-mono tabular-nums">{{ $menungguCount }}</span>
            </div>
            <div class="flex items-center gap-1.5 px-3 py-1.5">
                <span>Revisi:</span>
                <span class="font-semibold text-rose-800 font-mono tabular-nums">{{ $revisiCount }}</span>
            </div>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <form method="GET" action="{{ route('staff.riwayat-laporan') }}" class="flex flex-wrap items-center gap-3">
        <select name="status_verifikasi" onchange="this.form.submit()"
                class="h-9 px-3 text-[13px] text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-700">
            <option value="">Semua Status</option>
            <option value="menunggu" {{ request('status_verifikasi') === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
            <option value="disetujui" {{ request('status_verifikasi') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
            <option value="perlu_revisi" {{ request('status_verifikasi') === 'perlu_revisi' ? 'selected' : '' }}>Perlu Revisi</option>
        </select>

        <div class="flex items-center gap-2 flex-1 sm:flex-initial">
            <div class="relative flex-1 sm:w-64">
                <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-600 text-[17px]">search</span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari judul tugas atau catatan..."
                       class="w-full h-9 pl-9 pr-3 text-[13px] bg-white border border-slate-300 rounded-md text-slate-900 placeholder:text-slate-600 focus:outline-none focus:border-blue-700 transition-colors">
            </div>
            <button type="submit"
                    class="h-9 px-3.5 text-[13px] font-medium bg-blue-700 hover:bg-blue-800 text-white rounded-md transition-colors">
                Cari
            </button>
        </div>

        @if(request()->hasAny(['status_verifikasi', 'search']))
            <a href="{{ route('staff.riwayat-laporan') }}"
               class="h-9 px-3 inline-flex items-center gap-1 text-[13px] font-medium text-slate-700 bg-white border border-slate-300 rounded-md hover:bg-slate-50 transition-colors no-underline">
                <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                <span>Reset</span>
            </a>
        @endif
    </form>

    {{-- Tabel Riwayat Laporan --}}
    <div class="border border-slate-200 bg-white rounded-lg overflow-hidden">
        <div class="overflow-x-auto table-scroll">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 font-sans text-slate-600 text-xs uppercase tracking-wider font-semibold border-b border-slate-200">
                        <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left">Tugas</th>
                        <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left w-44">Capaian &amp; Berkas</th>
                        <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left w-44">Status Verifikasi</th>
                        <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left w-44">Waktu Kirim</th>
                        <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-right w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-[13px]">
                    @forelse($riwayat as $p)
                    <tr class="hover:bg-slate-50/75 transition-colors">
                        {{-- Tugas --}}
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

                        {{-- Capaian & Berkas --}}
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

                        {{-- Status Verifikasi --}}
                        <td class="py-3.5 px-4 text-left align-middle whitespace-nowrap">
                            @if($p->status_verifikasi === 'disetujui')
                                <span class="font-sans text-xs font-medium text-emerald-700">Disetujui</span>
                            @elseif($p->status_verifikasi === 'perlu_revisi')
                                <span class="font-sans text-xs font-semibold text-rose-700">Perlu Revisi</span>
                            @else
                                <span class="font-sans text-xs font-medium text-amber-700">Menunggu Verifikasi</span>
                            @endif
                        </td>

                        {{-- Waktu Kirim --}}
                        <td class="py-3.5 px-4 align-middle">
                            <div class="font-mono tabular-nums text-[13px] text-slate-900">{{ $p->dikirim_pada ? $p->dikirim_pada->format('d M Y, H:i') : '—' }}</div>
                            @if($p->dikirim_pada)
                                <div class="font-sans text-xs text-slate-600">{{ $p->dikirim_pada->diffForHumans() }}</div>
                            @endif
                        </td>

                        {{-- Aksi --}}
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
                </tbody>
            </table>
        </div>

        @if($riwayat->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">
                {{ $riwayat->links() }}
            </div>
        @else
            <div class="border-t border-slate-200 px-4 py-3 text-[13px] text-slate-600 font-sans">
                Menampilkan <span class="font-mono tabular-nums font-medium text-slate-900">{{ $riwayat->count() }}</span> dari <span class="font-mono tabular-nums font-medium text-slate-900">{{ $totalCount }}</span> riwayat laporan
            </div>
        @endif
    </div>

</div>
@endsection
