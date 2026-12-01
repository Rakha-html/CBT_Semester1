@extends('layouts.app')

@section('title', 'Edit Tugas - SIM Monitoring SPMB')

@section('content')
<div class="space-y-5 font-sans text-slate-900">

    <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-200">
        <div>
            <nav class="flex items-center gap-2 text-[13px] mb-1">
                <a href="{{ route('admin.monitoring') }}" class="text-blue-700 hover:text-blue-800 font-medium no-underline">Monitoring</a>
                <span class="material-symbols-outlined text-[16px] text-slate-600">chevron_right</span>
                <a href="{{ route('admin.review', $tugas) }}" class="text-blue-700 hover:text-blue-800 font-medium no-underline">Review Tugas</a>
                <span class="material-symbols-outlined text-[16px] text-slate-600">chevron_right</span>
                <span class="text-slate-600 font-medium">Edit</span>
            </nav>
            <h1 class="text-xl font-semibold text-slate-900 tracking-tight m-0">Ubah Tugas</h1>
        </div>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white rounded-lg border border-slate-200 p-5 sm:p-6">
            <form method="POST" action="{{ route('admin.tugas.update', $tugas) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="divisi_id" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Divisi <span class="text-rose-700">*</span></label>
                    <select id="divisi_id" name="divisi_id" required
                        class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 focus:outline-none focus:border-blue-700 transition-colors">
                        <option value="">Pilih Divisi</option>
                        @foreach($divisiList as $d)
                            <option value="{{ $d->id }}" {{ old('divisi_id', $tugas->divisi_id) == $d->id ? 'selected' : '' }}>{{ $d->nama_divisi }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="ditugaskan_ke" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Ditugaskan Ke (PIC)</label>
                    <select id="ditugaskan_ke" name="ditugaskan_ke"
                        class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 focus:outline-none focus:border-blue-700 transition-colors">
                        <option value="">— Belum Ditentukan —</option>
                        @foreach($panitiaList as $p)
                            <option value="{{ $p->id }}" {{ old('ditugaskan_ke', $tugas->ditugaskan_ke) == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_lengkap }} — {{ $p->divisi?->nama_divisi ?? 'Tanpa Divisi' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="judul_tugas" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Judul Tugas <span class="text-rose-700">*</span></label>
                    <input id="judul_tugas" name="judul_tugas" type="text" value="{{ old('judul_tugas', $tugas->judul_tugas) }}" required maxlength="200"
                        class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 focus:outline-none focus:border-blue-700 transition-colors">
                </div>

                <div>
                    <label for="deskripsi" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Instruksi / Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                        class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 focus:outline-none focus:border-blue-700 transition-colors resize-none">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tipe_target" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Tipe Target <span class="text-rose-700">*</span></label>
                        <select id="tipe_target" name="tipe_target" required
                            class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 focus:outline-none focus:border-blue-700 transition-colors">
                            <option value="numerik" {{ old('tipe_target', $tugas->tipe_target) === 'numerik' ? 'selected' : '' }}>Numerik (Kuantitas)</option>
                            <option value="dokumen" {{ old('tipe_target', $tugas->tipe_target) === 'dokumen' ? 'selected' : '' }}>Dokumen (File/Link)</option>
                            <option value="checklist" {{ old('tipe_target', $tugas->tipe_target) === 'checklist' ? 'selected' : '' }}>Checklist</option>
                        </select>
                    </div>
                    <div>
                        <label for="prioritas" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Prioritas <span class="text-rose-700">*</span></label>
                        <select id="prioritas" name="prioritas" required
                            class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 focus:outline-none focus:border-blue-700 transition-colors">
                            <option value="rendah" {{ old('prioritas', $tugas->prioritas) === 'rendah' ? 'selected' : '' }}>Rendah</option>
                            <option value="sedang" {{ old('prioritas', $tugas->prioritas) === 'sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="tinggi" {{ old('prioritas', $tugas->prioritas) === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                            <option value="mendesak" {{ old('prioritas', $tugas->prioritas) === 'mendesak' ? 'selected' : '' }}>Mendesak</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div id="edit-target-jumlah-wrapper">
                        <label for="target_jumlah" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Kuota Target</label>
                        <input id="target_jumlah" name="target_jumlah" type="number" value="{{ old('target_jumlah', $tugas->target_jumlah) }}" min="1"
                            class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 focus:outline-none focus:border-blue-700 font-mono tabular-nums transition-colors">
                    </div>
                    <div>
                        <label for="tenggat_waktu" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Tenggat Waktu</label>
                        <input id="tenggat_waktu" name="tenggat_waktu" type="date" value="{{ old('tenggat_waktu', $tugas->tenggat_waktu?->format('Y-m-d')) }}"
                            class="w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-[14px] text-slate-900 focus:outline-none focus:border-blue-700 font-mono tabular-nums transition-colors">
                    </div>
                </div>

                <div class="flex items-center gap-2.5 pt-4 border-t border-slate-200">
                    <button type="submit"
                        class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-[13px] font-medium rounded-md transition-colors">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.review', $tugas) }}"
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
    const editTipeTargetSelect = document.getElementById('tipe_target');
    const editTargetWrapper = document.getElementById('edit-target-jumlah-wrapper');

    function toggleEditTargetJumlah() {
        editTargetWrapper.style.display = editTipeTargetSelect.value === 'numerik' ? 'block' : 'none';
    }

    editTipeTargetSelect.addEventListener('change', toggleEditTargetJumlah);
    toggleEditTargetJumlah();
</script>
@endpush
