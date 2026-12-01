@extends('layouts.app')

@section('title', 'Arsip Publikasi - SIM Monitoring SPMB')

@section('content')
<div class="flex flex-col w-full space-y-4 text-slate-900 font-sans">

    {{-- Header Section (Tanpa Filler Subjudul) --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <h1 class="text-xl font-semibold text-slate-900 tracking-tight m-0">Arsip Publikasi &amp; Deliverables</h1>

        {{-- Stat Counters (Single Unified Strip) --}}
        <div class="inline-flex flex-nowrap items-center shrink-0 whitespace-nowrap divide-x divide-slate-200 bg-white border border-slate-200 rounded-md text-slate-600 text-[13px] self-start lg:self-auto overflow-x-auto max-w-full">
            <div class="flex items-center gap-1.5 px-3 py-1.5">
                <span>Total Arsip:</span>
                <span class="font-semibold text-slate-900 font-mono tabular-nums">{{ $totalArsip }}</span>
            </div>
            <div class="flex items-center gap-1.5 px-3 py-1.5">
                <span>Terverifikasi:</span>
                <span class="font-semibold text-emerald-800 font-mono tabular-nums">{{ $terverifikasiCount }}</span>
            </div>
            <div class="flex items-center gap-1.5 px-3 py-1.5">
                <span class="material-symbols-outlined text-[15px] text-slate-600">link</span>
                <span>Tautan Berkas:</span>
                <span class="font-semibold text-slate-900 font-mono tabular-nums">{{ $berkasCount }}</span>
            </div>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <form method="GET" action="{{ route('staff.arsip-publikasi') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2.5">
        <div class="flex flex-wrap items-center gap-2">
            <select name="status_verifikasi" onchange="this.form.submit()"
                    class="h-9 px-3 text-[13px] text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-700">
                <option value="">Semua Arsip Deliverables</option>
                <option value="disetujui" {{ request('status_verifikasi') === 'disetujui' ? 'selected' : '' }}>Terverifikasi (Disetujui)</option>
                <option value="menunggu" {{ request('status_verifikasi') === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="perlu_revisi" {{ request('status_verifikasi') === 'perlu_revisi' ? 'selected' : '' }}>Perlu Revisi</option>
            </select>

            @if(request()->hasAny(['status_verifikasi', 'search']))
                <a href="{{ route('staff.arsip-publikasi') }}"
                   class="h-9 px-3 inline-flex items-center gap-1 text-[13px] font-medium text-slate-700 bg-white border border-slate-300 rounded-md hover:bg-slate-50 transition-colors no-underline">
                    <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                    <span>Reset</span>
                </a>
            @endif
        </div>

        <div class="flex items-center gap-2">
            <div class="relative flex-1 sm:w-64">
                <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-600 text-[17px]">search</span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari berkas, tugas, atau PIC..."
                       class="w-full h-9 pl-9 pr-3 text-[13px] bg-white border border-slate-300 rounded-md text-slate-900 placeholder:text-slate-600 focus:outline-none focus:border-blue-700 transition-colors">
            </div>
            <button type="submit"
                    class="h-9 px-3.5 text-[13px] font-medium bg-blue-700 hover:bg-blue-800 text-white rounded-md transition-colors">
                Cari
            </button>
        </div>
    </form>

    {{-- Tabel Arsip Berkas --}}
    <div class="border border-slate-200 bg-white rounded-lg overflow-hidden">
        <div class="overflow-x-auto table-scroll">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-700 text-xs uppercase tracking-wider font-semibold border-b border-slate-200">
                        <th class="py-3 px-4 text-left">Tugas &amp; Deliverables</th>
                        <th class="py-3 px-4 text-left w-44">Pengirim</th>
                        <th class="py-3 px-4 text-left w-44">Berkas / Capaian</th>
                        <th class="py-3 px-4 text-left w-40">Status</th>
                        <th class="py-3 px-4 text-left w-36">Tanggal</th>
                        <th class="py-3 px-4 text-right w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-[13px]">
                    @forelse($arsip as $item)
                    <tr class="hover:bg-slate-50/75 transition-colors">
                        {{-- Tugas --}}
                        <td class="py-3.5 px-4 align-middle">
                            <div class="font-semibold text-slate-900 text-[14px] leading-snug">
                                {{ $item->tugas->judul_tugas }}
                            </div>
                            <div class="text-xs text-slate-600 mt-0.5">
                                {{ $item->tugas->divisi->nama_divisi ?? ($divisi?->nama_divisi ?? 'Panitia SPMB') }}
                            </div>
                        </td>

                        {{-- Pengirim --}}
                        <td class="py-3.5 px-4 align-middle text-slate-900">
                            {{ $item->pengirim->nama_lengkap }}
                        </td>

                        {{-- Berkas / Capaian --}}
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

                        {{-- Status --}}
                        <td class="py-3.5 px-4 text-left align-middle whitespace-nowrap">
                            @if($item->status_verifikasi === 'disetujui')
                                <span class="font-sans text-xs font-medium text-emerald-700">Disetujui</span>
                            @elseif($item->status_verifikasi === 'perlu_revisi')
                                <span class="font-sans text-xs font-semibold text-rose-700">Perlu Revisi</span>
                            @else
                                <span class="font-sans text-xs font-medium text-amber-700">Menunggu</span>
                            @endif
                        </td>

                        {{-- Tanggal --}}
                        <td class="py-3.5 px-4 align-middle font-mono tabular-nums text-[13px] text-slate-600 whitespace-nowrap">
                            {{ $item->dikirim_pada ? $item->dikirim_pada->format('d M Y') : '—' }}
                        </td>

                        {{-- Aksi --}}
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
                </tbody>
            </table>
        </div>

        @if($arsip->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">
                {{ $arsip->links() }}
            </div>
        @else
            <div class="border-t border-slate-200 px-4 py-3 text-[13px] text-slate-600 font-sans">
                Menampilkan <span class="font-mono tabular-nums font-medium text-slate-900">{{ $arsip->count() }}</span> dari <span class="font-mono tabular-nums font-medium text-slate-900">{{ $totalArsip }}</span> arsip divisi
            </div>
        @endif
    </div>

</div>
@endsection
