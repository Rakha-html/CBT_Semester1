@extends('layouts.app')

@section('title', 'Review Tugas - SIM Monitoring SPMB')

@section('content')
<div class="space-y-5 font-sans text-slate-900">

    {{-- Breadcrumb & Page Heading --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pb-3 border-b border-slate-200">
        <div class="space-y-2">
            <nav class="flex items-center gap-2 text-[13px]">
                <a href="{{ route('admin.monitoring') }}" class="text-blue-700 hover:text-blue-800 font-medium transition-colors no-underline">Monitoring</a>
                <span class="material-symbols-outlined text-[16px] text-slate-600">chevron_right</span>
                <span class="text-slate-600 font-medium">Review Tugas</span>
            </nav>
            <h1 class="text-xl font-semibold text-slate-900 tracking-tight m-0">{{ $tugas->judul_tugas }}</h1>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('admin.tugas.edit', $tugas) }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[13px] font-medium text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 rounded-md transition-colors no-underline">
                <span class="material-symbols-outlined text-[16px]">edit</span>
                <span>Ubah Tugas</span>
            </a>
            <button type="button"
                    onclick="window.spmbUi.openModal('modalHapusTugas')"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[13px] font-medium text-rose-700 bg-white hover:bg-rose-50 border border-slate-300 rounded-md transition-colors">
                <span class="material-symbols-outlined text-[16px]">delete</span>
                <span>Hapus</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Detail Tugas (Left Col) --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Info Card --}}
            <div class="bg-white rounded-lg border border-slate-200 p-5 sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                    <h2 class="text-base font-semibold text-slate-900 m-0">Informasi &amp; Progres Tugas</h2>
                    <div class="flex items-center gap-3">
                        @if($tugas->status === 'selesai' || $tugas->status === 'sudah_dikerjakan')
                            <span class="font-sans text-xs font-medium text-emerald-700">{{ $tugas->badge_status['label'] }}</span>
                        @else
                            <span class="font-sans text-xs font-normal text-slate-600">{{ $tugas->badge_status['label'] }}</span>
                        @endif

                        <span class="text-slate-300" aria-hidden="true">&middot;</span>

                        @if($tugas->prioritas === 'mendesak')
                            <span class="font-sans text-xs font-semibold text-rose-700">{{ $tugas->badge_prioritas['label'] }}</span>
                        @elseif($tugas->prioritas === 'tinggi')
                            <span class="font-sans text-xs font-medium text-amber-700">{{ $tugas->badge_prioritas['label'] }}</span>
                        @else
                            <span class="font-sans text-xs font-normal text-slate-600">{{ $tugas->badge_prioritas['label'] }}</span>
                        @endif
                    </div>
                </div>

                @if($tugas->deskripsi)
                    <p class="text-[13px] text-slate-600 leading-relaxed mb-4">{{ $tugas->deskripsi }}</p>
                @endif

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-3.5 border-t border-slate-200">
                    <div>
                        <p class="text-xs text-slate-600 font-medium m-0">Divisi</p>
                        <p class="text-[13px] font-semibold text-slate-900 mt-0.5 m-0">{{ $tugas->divisi->nama_divisi }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-600 font-medium m-0">PIC</p>
                        <p class="text-[13px] font-semibold text-slate-900 mt-0.5 m-0">{{ $tugas->penanggungjawab?->nama_lengkap ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-600 font-medium m-0">Tipe Target</p>
                        <p class="text-[13px] font-semibold text-slate-900 mt-0.5 capitalize m-0">{{ $tugas->tipe_target }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-600 font-medium m-0">Tenggat Waktu</p>
                        <p class="text-[13px] font-mono tabular-nums font-semibold mt-0.5 m-0 {{ $tugas->tenggat_waktu?->isPast() && $tugas->status !== 'selesai' ? 'text-rose-800' : 'text-slate-900' }}">
                            {{ $tugas->tenggat_waktu?->format('d M Y') ?? '—' }}
                        </p>
                    </div>
                </div>

                <div class="mt-4 pt-3.5 border-t border-slate-200">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-xs font-semibold text-slate-700">
                            Progres Capaian Kerja (Satuan %)
                        </span>
                        <div class="flex items-center gap-2">
                            @if($tugas->tipe_target === 'numerik' && $tugas->target_jumlah)
                                <span class="text-xs text-slate-600 font-medium">Target: <span class="font-mono tabular-nums text-slate-900">{{ $tugas->jumlah_tercapai }}/{{ $tugas->target_jumlah }}</span></span>
                            @endif
                            <span class="text-xs font-mono tabular-nums font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200">
                                {{ $tugas->progres_persen }}%
                            </span>
                        </div>
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500 {{ $tugas->progres_persen >= 100 ? 'bg-emerald-600' : 'bg-blue-700' }}"
                             style="width: {{ $tugas->progres_persen }}%"></div>
                    </div>
                </div>
            </div>

            {{-- Pengumpulan / Submissions --}}
            <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200">
                    <h2 class="text-[15px] font-semibold text-slate-900 m-0">Pengumpulan Laporan</h2>
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse($tugas->pengumpulan->sortByDesc('dikirim_pada') as $p)
                    <div class="px-5 py-4">
                        <div class="flex items-start justify-between gap-3 mb-2.5">
                            <div class="flex items-center gap-2.5">
                                <div class="flex items-center justify-center w-8 h-8 rounded-md bg-slate-100 border border-slate-200 text-slate-900 font-mono text-xs font-semibold">
                                    {{ strtoupper(substr($p->pengirim->nama_lengkap, 0, 2)) }}
                                </div>
                                <div>
                                    <p class="text-[13px] font-semibold text-slate-900 m-0">{{ $p->pengirim->nama_lengkap }}</p>
                                    <p class="text-xs text-slate-600 font-mono tabular-nums m-0">{{ $p->dikirim_pada->format('d M Y, H:i') }}</p>
                                </div>
                            </div>
                            @if($p->status_verifikasi === 'disetujui')
                                <span class="font-sans text-xs font-medium text-emerald-700">{{ $p->badge_verifikasi['label'] }}</span>
                            @elseif($p->status_verifikasi === 'perlu_revisi')
                                <span class="font-sans text-xs font-semibold text-rose-700">{{ $p->badge_verifikasi['label'] }}</span>
                            @else
                                <span class="font-sans text-xs font-medium text-amber-700">{{ $p->badge_verifikasi['label'] }}</span>
                            @endif
                        </div>

                        {{-- Detail Pengumpulan (Flat tanpa Card-ception) --}}
                        <div class="pl-10 space-y-2">
                            @if($tugas->tipe_target === 'numerik' && $p->jumlah_progres > 0)
                                <p class="text-[13px] text-slate-600 m-0"><span class="font-medium text-slate-900">Jumlah progres:</span> <span class="font-mono tabular-nums">{{ $p->jumlah_progres }}</span></p>
                            @endif

                            @if($p->tautan_berkas)
                                <p class="text-[13px] text-slate-600 m-0">
                                    <span class="font-medium text-slate-900">Berkas:</span>
                                    <a href="{{ $p->tautan_berkas }}" target="_blank" class="text-blue-700 hover:text-blue-800 font-medium underline ml-1">{{ Str::limit($p->tautan_berkas, 50) }} &nearr;</a>
                                </p>
                            @endif

                            @if($p->catatan_kendala)
                                <div class="border-l-2 border-amber-500 pl-3 py-0.5 text-[13px]">
                                    <p class="font-semibold text-amber-800 mb-0.5 m-0">Catatan Kendala:</p>
                                    <p class="text-slate-900 m-0">{{ $p->catatan_kendala }}</p>
                                </div>
                            @endif

                            @if($p->catatan_ketua)
                                <div class="border-l-2 border-blue-700 pl-3 py-0.5 text-[13px]">
                                    <p class="font-semibold text-slate-900 mb-0.5 m-0">Catatan Ketua:</p>
                                    <p class="text-slate-700 m-0">{{ $p->catatan_ketua }}</p>
                                </div>
                            @endif

                            {{-- Aksi Verifikasi --}}
                            @if($p->status_verifikasi === 'menunggu')
                                <div class="pt-3 mt-3 border-t border-slate-200">
                                    <form method="POST" action="{{ route('admin.verifikasi', $p) }}" class="space-y-3">
                                        @csrf
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-900 mb-1.5">Catatan (Opsional)</label>
                                            <textarea name="catatan_ketua" rows="2" placeholder="Tulis catatan untuk panitia..."
                                                class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[13px] text-slate-900 placeholder-slate-600 focus:outline-none focus:border-blue-700 transition-colors resize-none"></textarea>
                                        </div>
                                        <div class="flex gap-2">
                                            <button type="submit" name="aksi" value="disetujui"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium rounded-md transition-colors">
                                                <span class="material-symbols-outlined text-[15px]">check</span>
                                                <span>Setujui</span>
                                            </button>
                                            <button type="submit" name="aksi" value="perlu_revisi"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-md transition-colors">
                                                <span class="material-symbols-outlined text-[15px]">replay</span>
                                                <span>Minta Revisi</span>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="px-5 py-8 text-center text-slate-600 font-medium text-[13px]">
                        Belum ada pengumpulan untuk tugas ini.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Sidebar: Riwayat Aktivitas --}}
        <div class="space-y-6">
            <div class="bg-white rounded-lg border border-slate-200 p-5">
                <h2 class="text-[15px] font-semibold text-slate-900 mb-4">Riwayat Aktivitas</h2>
                <div class="relative">
                    <div class="absolute left-2.5 top-0 bottom-0 w-px bg-slate-200"></div>
                    <div class="space-y-3.5">
                        @forelse($tugas->riwayatAktivitas->sortByDesc('created_at') as $r)
                        <div class="relative pl-7">
                            <div class="absolute left-1.5 top-1.5 w-2 h-2 rounded-sm bg-slate-400"></div>
                            <p class="text-xs text-slate-900 leading-snug m-0">{{ $r->keterangan }}</p>
                            <p class="text-xs text-slate-600 font-medium mt-0.5 m-0">{{ $r->created_at->diffForHumans() }}</p>
                        </div>
                        @empty
                        <p class="text-xs text-slate-600 font-medium pl-7">Belum ada riwayat.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Modal Konfirmasi Hapus Tugas --}}
<div id="modalHapusTugas" data-ui-overlay data-ui-type="modal" tabindex="-1" aria-labelledby="modalHapusTugasTitle" aria-hidden="true"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4">
    <div class="w-full max-w-md bg-white border border-slate-200 rounded-lg overflow-hidden">
        <form method="POST" action="{{ route('admin.tugas.destroy', $tugas) }}">
            @csrf
            @method('DELETE')
            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200">
                <h2 class="text-[15px] font-semibold text-slate-900 m-0" id="modalHapusTugasTitle">Hapus Tugas</h2>
                <button type="button" data-modal-close aria-label="Tutup"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-md text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                    <span class="material-symbols-outlined text-[19px]">close</span>
                </button>
            </div>
            <div class="p-4 text-[13px] text-slate-600 leading-relaxed">
                Anda yakin ingin menghapus tugas <strong class="text-slate-900">{{ $tugas->judul_tugas }}</strong> beserta seluruh riwayat pengumpulannya?
            </div>
            <div class="flex items-center justify-end gap-2 px-4 py-3 border-t border-slate-200 bg-slate-50">
                <button type="button" data-modal-close
                        class="px-3.5 py-1.5 text-[13px] font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-md transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="px-3.5 py-1.5 text-[13px] font-medium text-white bg-rose-700 hover:bg-rose-800 rounded-md transition-colors">
                    Ya, Hapus Tugas
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
