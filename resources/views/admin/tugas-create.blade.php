@extends('layouts.app')

@section('title', 'Buat Tugas - SIM Monitoring SPMB')

@section('content')
<div class="space-y-5 font-sans text-slate-900">

    <div class="flex items-center justify-between pb-3 border-b border-slate-200">
        <h1 class="text-xl font-semibold text-slate-900 tracking-tight m-0">Buat Tugas Baru</h1>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white rounded-lg border border-slate-200 p-5 sm:p-6">
            <form method="POST" action="{{ route('admin.tugas.store') }}" class="space-y-4">
                @csrf

                {{-- Divisi --}}
                <div>
                    <label for="divisi_id" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Divisi <span class="text-rose-700">*</span></label>
                    <select id="divisi_id" name="divisi_id" required
                        class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 focus:outline-none focus:border-blue-700 transition-colors">
                        <option value="">Pilih Divisi</option>
                        @foreach($divisiList as $d)
                            <option value="{{ $d->id }}" {{ old('divisi_id') == $d->id ? 'selected' : '' }}>{{ $d->nama_divisi }}</option>
                        @endforeach
                    </select>
                    @error('divisi_id')
                        <p class="text-xs text-rose-700 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PIC --}}
                <div>
                    <label for="ditugaskan_ke" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Ditugaskan Ke (PIC)</label>
                    <select id="ditugaskan_ke" name="ditugaskan_ke"
                        class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 focus:outline-none focus:border-blue-700 transition-colors">
                        <option value="">— Belum Ditentukan —</option>
                        @foreach($panitiaList as $p)
                            <option value="{{ $p->id }}" {{ old('ditugaskan_ke') == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_lengkap }} — {{ $p->divisi?->nama_divisi ?? 'Tanpa Divisi' }}
                            </option>
                        @endforeach
                    </select>
                    @error('ditugaskan_ke')
                        <p class="text-xs text-rose-700 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Judul --}}
                <div>
                    <label for="judul_tugas" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Judul Tugas <span class="text-rose-700">*</span></label>
                    <input id="judul_tugas" name="judul_tugas" type="text" value="{{ old('judul_tugas') }}" required maxlength="200"
                        class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 placeholder-slate-600 focus:outline-none focus:border-blue-700 transition-colors"
                        placeholder="Contoh: Verifikasi Berkas Pendaftar Gel. 1">
                    @error('judul_tugas')
                        <p class="text-xs text-rose-700 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Instruksi / Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                        class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 placeholder-slate-600 focus:outline-none focus:border-blue-700 transition-colors resize-none"
                        placeholder="Jelaskan apa yang harus dilakukan panitia...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-rose-700 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tipe Target & Prioritas --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tipe_target" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Tipe Target <span class="text-rose-700">*</span></label>
                        <select id="tipe_target" name="tipe_target" required
                            class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 focus:outline-none focus:border-blue-700 transition-colors">
                            <option value="numerik" {{ old('tipe_target') === 'numerik' ? 'selected' : '' }}>Numerik (Kuantitas)</option>
                            <option value="dokumen" {{ old('tipe_target') === 'dokumen' ? 'selected' : '' }}>Dokumen (File/Link)</option>
                            <option value="checklist" {{ old('tipe_target') === 'checklist' ? 'selected' : '' }}>Checklist</option>
                        </select>
                    </div>
                    <div>
                        <label for="prioritas" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Prioritas <span class="text-rose-700">*</span></label>
                        <select id="prioritas" name="prioritas" required
                            class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 focus:outline-none focus:border-blue-700 transition-colors">
                            <option value="rendah" {{ old('prioritas') === 'rendah' ? 'selected' : '' }}>Rendah</option>
                            <option value="sedang" {{ old('prioritas', 'sedang') === 'sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="tinggi" {{ old('prioritas') === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                            <option value="mendesak" {{ old('prioritas') === 'mendesak' ? 'selected' : '' }}>Mendesak</option>
                        </select>
                    </div>
                </div>

                {{-- Target Jumlah & Tenggat --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div id="target-jumlah-wrapper">
                        <label for="target_jumlah" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Kuota Target</label>
                        <input id="target_jumlah" name="target_jumlah" type="number" value="{{ old('target_jumlah') }}" min="1"
                            class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 placeholder-slate-600 focus:outline-none focus:border-blue-700 font-mono tabular-nums transition-colors"
                            placeholder="Contoh: 150">
                        <p class="text-xs text-slate-600 font-medium mt-1">Wajib diisi jika tipe target Numerik.</p>
                    </div>
                    <div>
                        <label for="tenggat_waktu" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Tenggat Waktu</label>
                        <input id="tenggat_waktu" name="tenggat_waktu" type="date" value="{{ old('tenggat_waktu') }}"
                            class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 focus:outline-none focus:border-blue-700 font-mono tabular-nums transition-colors">
                    </div>
                </div>

                {{-- Submit --}}
                <div class="flex items-center gap-2.5 pt-4 border-t border-slate-200">
                    <button type="submit"
                        class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-[13px] font-medium rounded-md transition-colors">
                        Buat Tugas
                    </button>
                    <a href="{{ route('admin.monitoring') }}"
                        class="px-3.5 py-2 text-[13px] font-medium text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 rounded-md transition-colors no-underline">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // Show/hide target_jumlah field based on tipe_target
    const tipeTargetSelect = document.getElementById('tipe_target');
    const targetJumlahWrapper = document.getElementById('target-jumlah-wrapper');

    function toggleTargetJumlah() {
        if (tipeTargetSelect.value === 'numerik') {
            targetJumlahWrapper.style.display = 'block';
        } else {
            targetJumlahWrapper.style.display = 'none';
        }
    }

    tipeTargetSelect.addEventListener('change', toggleTargetJumlah);
    toggleTargetJumlah();
</script>
@endpush
