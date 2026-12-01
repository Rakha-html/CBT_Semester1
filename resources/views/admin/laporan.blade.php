@extends('layouts.app')

@section('title', 'Ekspor LPJ - SIM Monitoring SPMB')

@section('content')
<div class="space-y-5 font-sans text-slate-900">

    {{-- Header Halaman & Filter Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-200 print:hidden">
        <h1 class="text-xl font-semibold text-slate-900 tracking-tight m-0">Laporan Pertanggungjawaban</h1>

        <div class="flex flex-wrap items-center gap-2.5">
            <form method="GET" action="{{ route('admin.laporan') }}" class="flex items-center gap-2">
                <select name="divisi_id" class="h-9 px-3 rounded-md border border-slate-300 bg-white text-[13px] font-medium text-slate-900 focus:outline-none focus:border-blue-700">
                    <option value="">Semua Divisi</option>
                    @foreach($divisiList as $d)
                        <option value="{{ $d->id }}" {{ request('divisi_id') == $d->id ? 'selected' : '' }}>{{ $d->nama_divisi }}</option>
                    @endforeach
                </select>
                <button type="submit" class="h-9 px-4 bg-blue-700 hover:bg-blue-800 text-white text-[13px] font-medium rounded-md transition-colors shrink-0">
                    Filter
                </button>
            </form>
            <a href="{{ route('admin.laporan.pdf', request()->only('divisi_id')) }}"
               class="h-9 inline-flex items-center px-3.5 bg-blue-700 hover:bg-blue-800 text-white text-[13px] font-medium rounded-md transition-colors shrink-0 no-underline">
                Unduh PDF
            </a>
            <a href="{{ route('admin.laporan.excel', request()->only('divisi_id')) }}"
               class="h-9 inline-flex items-center px-3.5 bg-white hover:bg-slate-50 text-slate-700 text-[13px] font-medium rounded-md border border-slate-300 transition-colors shrink-0 no-underline">
                Unduh Excel
            </a>
            <button onclick="window.print()" type="button" class="h-9 inline-flex items-center gap-1.5 px-3.5 bg-white hover:bg-slate-50 text-slate-700 text-[13px] font-medium rounded-md border border-slate-300 transition-colors shrink-0">
                <span class="material-symbols-outlined text-[17px] text-slate-600">print</span>
                <span>Cetak</span>
            </button>
        </div>
    </div>

    {{-- Print Header --}}
    <div class="hidden print:block text-center mb-8">
        <h1 class="text-xl font-bold text-slate-900">LAPORAN PERTANGGUNGJAWABAN</h1>
        <h2 class="text-lg font-semibold text-slate-900">Panitia SPMB Tahun <span class="font-mono">{{ date('Y') }}</span></h2>
        <p class="text-sm text-slate-600 font-medium mt-1">Dicetak pada: <span class="font-mono">{{ now()->format('d F Y, H:i') }}</span></p>
        <hr class="mt-4 border-slate-300">
    </div>

    {{-- Strip Ringkasan Metrik (Terintegrasi, Anti Card-ception) --}}
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
        <div class="grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200">
            <div class="p-4 text-center">
                <p class="text-2xl font-semibold text-slate-900 font-mono tabular-nums tracking-tight m-0">{{ $totalTugas }}</p>
                <p class="text-xs text-slate-600 font-medium mt-1 m-0">Total Tugas</p>
            </div>
            <div class="p-4 text-center">
                <p class="text-2xl font-semibold text-emerald-800 font-mono tabular-nums tracking-tight m-0">{{ $tugasSelesai }}</p>
                <p class="text-xs text-slate-600 font-medium mt-1 m-0">Sudah Dikerjakan</p>
            </div>
            <div class="p-4 text-center">
                <p class="text-2xl font-semibold text-amber-800 font-mono tabular-nums tracking-tight m-0">{{ $tugasBerjalan }}</p>
                <p class="text-xs text-slate-600 font-medium mt-1 m-0">Sedang Dikerjakan</p>
            </div>
            <div class="p-4 text-center">
                <p class="text-2xl font-semibold text-slate-700 font-mono tabular-nums tracking-tight m-0">{{ $tugasBelum }}</p>
                <p class="text-xs text-slate-600 font-medium mt-1 m-0">Belum Dikerjakan</p>
            </div>
        </div>
    </div>

    {{-- Report Table --}}
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto table-scroll">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-700 text-xs uppercase tracking-wider font-semibold border-b border-slate-200">
                        <th class="py-3 px-4 text-left">No</th>
                        <th class="py-3 px-4 text-left">Tugas</th>
                        <th class="py-3 px-4 text-left">Divisi</th>
                        <th class="py-3 px-4 text-left">PIC</th>
                        <th class="py-3 px-4 text-left">Tipe</th>
                        <th class="py-3 px-4 font-sans text-right">Target</th>
                        <th class="py-3 px-4 font-sans text-right">Progres</th>
                        <th class="py-3 px-4 text-left">Kategori</th>
                        <th class="py-3 px-4 text-left">Prioritas</th>
                        <th class="py-3 px-4 text-left">Tenggat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-[13px]">
                    @forelse($tugas as $index => $t)
                    <tr class="hover:bg-slate-50/75 transition-colors print:hover:bg-transparent">
                        <td class="py-3.5 px-4 text-xs text-slate-600 font-medium font-mono tabular-nums">{{ $index + 1 }}</td>
                        <td class="py-3.5 px-4">
                            <p class="text-[13px] font-semibold text-slate-900 m-0">{{ $t->judul_tugas }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-600">{{ $t->divisi->nama_divisi }}</td>
                        <td class="py-3.5 px-4 text-xs text-slate-600">{{ $t->penanggungjawab?->nama_lengkap ?? '—' }}</td>
                        <td class="py-3.5 px-4 text-xs text-slate-600 capitalize">{{ $t->tipe_target }}</td>
                        <td class="py-3.5 px-4 text-xs text-slate-900 font-mono tabular-nums text-right">{{ $t->target_jumlah ?? '—' }}</td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="flex flex-col items-end text-right">
                                <div class="font-mono tabular-nums text-[13px] leading-snug">
                                    @if($t->tipe_target === 'numerik' && $t->target_jumlah)
                                        <span class="font-semibold text-slate-900">{{ $t->jumlah_tercapai }}</span><span class="text-slate-400">/{{ $t->target_jumlah }}</span>
                                    @else
                                        <span class="font-semibold text-slate-900">{{ $t->progres_persen }}%</span>
                                    @endif
                                </div>
                                <div class="w-24 h-1.5 bg-slate-100 rounded-full overflow-hidden ml-auto mt-1.5 print:hidden">
                                    <div class="h-full rounded-full {{ $t->progres_persen >= 100 ? 'bg-emerald-600' : 'bg-blue-600' }}"
                                         style="width: {{ min(100, max(0, $t->progres_persen)) }}%;"></div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-left whitespace-nowrap">
                            @if($t->status === 'selesai' || $t->status === 'sudah_dikerjakan')
                                <span class="font-sans text-xs font-medium text-emerald-700">{{ $t->badge_status['label'] }}</span>
                            @else
                                <span class="font-sans text-xs font-normal text-slate-600">{{ $t->badge_status['label'] }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-left whitespace-nowrap">
                            @if($t->prioritas === 'mendesak')
                                <span class="font-sans text-xs font-semibold text-rose-700">{{ $t->badge_prioritas['label'] }}</span>
                            @elseif($t->prioritas === 'tinggi')
                                <span class="font-sans text-xs font-medium text-amber-700">{{ $t->badge_prioritas['label'] }}</span>
                            @else
                                <span class="font-sans text-xs font-normal text-slate-600">{{ $t->badge_prioritas['label'] }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-600 font-mono tabular-nums whitespace-nowrap">{{ $t->tenggat_waktu?->format('d/m/Y') ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-4 py-8 text-center text-slate-600 font-medium text-[13px]">Tidak ada data tugas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Print Footer --}}
    <div class="hidden print:block mt-12">
        <div class="flex justify-between">
            <div class="text-center">
                <p class="text-sm">Mengetahui,</p>
                <p class="text-sm font-semibold mt-16">Kepala Sekolah</p>
                <p class="text-xs text-slate-600 font-medium">NIP. _______________</p>
            </div>
            <div class="text-center">
                <p class="text-sm font-mono">{{ now()->format('d F Y') }}</p>
                <p class="text-sm">Ketua Panitia SPMB,</p>
                <p class="text-sm font-semibold mt-14">{{ Auth::user()->nama_lengkap }}</p>
            </div>
        </div>
    </div>

</div>
@endsection
