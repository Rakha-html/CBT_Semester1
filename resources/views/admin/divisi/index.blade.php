@extends('layouts.app')

@section('title', 'Master Divisi - SIM Monitoring SPMB')

@section('content')
<div class="space-y-4 font-sans text-slate-900">
    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-200">
        <h1 class="text-xl font-semibold text-slate-900 tracking-tight m-0">Master Divisi</h1>
        <button type="button"
                onclick="openDivisiCreateModal()"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-blue-700 hover:bg-blue-800 text-white text-[13px] font-medium rounded-md transition-colors self-start sm:self-auto">
            <span class="material-symbols-outlined text-[17px]">add</span>
            <span>Tambah Divisi</span>
        </button>
    </div>

    {{-- Toolbar Pencarian & Pengurutan (Rapat Kiri) --}}
    <form method="GET" action="{{ route('admin.divisi.index') }}" class="flex flex-wrap items-center gap-3">
        <select name="sort" onchange="this.form.submit()"
                class="h-9 px-3 text-[13px] text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-700">
            <option value="nama_asc" {{ $sort === 'nama_asc' || $sort === '' ? 'selected' : '' }}>Urutkan: Nama A–Z</option>
            <option value="nama_desc" {{ $sort === 'nama_desc' ? 'selected' : '' }}>Urutkan: Nama Z–A</option>
            <option value="tugas_terbanyak" {{ $sort === 'tugas_terbanyak' ? 'selected' : '' }}>Urutkan: Tugas Terbanyak</option>
            <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Urutkan: Terbaru</option>
        </select>

        <div class="flex items-center gap-2 flex-1 sm:flex-initial">
            <div class="relative flex-1 sm:w-64">
                <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-[17px] text-slate-600">search</span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama atau deskripsi divisi..."
                       class="w-full h-9 pl-9 pr-3 text-[13px] text-slate-900 bg-white border border-slate-300 rounded-md placeholder:text-slate-600 focus:outline-none focus:border-blue-700">
            </div>
            <button type="submit"
                    class="h-9 px-3.5 text-[13px] font-medium bg-blue-700 hover:bg-blue-800 text-white rounded-md transition-colors">
                Cari
            </button>
        </div>

        @if(request()->hasAny(['search', 'sort']))
            <a href="{{ route('admin.divisi.index') }}"
               class="h-9 px-3 inline-flex items-center gap-1 text-[13px] font-medium text-slate-700 bg-white border border-slate-300 rounded-md hover:bg-slate-50 transition-colors no-underline">
                <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                <span>Reset</span>
            </a>
        @endif
    </form>

    {{-- Tabel Data Master Divisi --}}
    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <div class="overflow-x-auto table-scroll">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 font-sans text-slate-600 text-xs uppercase tracking-wider font-semibold border-b border-slate-200">
                        <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left w-14">No</th>
                        <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left">Nama Divisi</th>
                        <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-left">Deskripsi</th>
                        <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-right w-28">Panitia</th>
                        <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-right w-28">Tugas</th>
                        <th class="py-3 px-4 font-sans font-semibold text-xs uppercase tracking-wider text-slate-600 text-right w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-[13px]">
                    @forelse($divisiList as $index => $divisi)
                        <tr class="hover:bg-slate-50/75 transition-colors">
                            <td class="py-3 px-4 font-mono tabular-nums text-xs text-slate-600">
                                {{ $divisiList->firstItem() + $index }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                {{ $divisi->nama_divisi }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                <span class="line-clamp-2 leading-relaxed" title="{{ $divisi->deskripsi }}">
                                    {{ $divisi->deskripsi ?: '—' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-mono tabular-nums font-semibold text-slate-900">
                                {{ $divisi->users_count }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono tabular-nums font-semibold text-slate-900">
                                {{ $divisi->tugas_count }}
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <button type="button"
                                            class="btn-edit-divisi inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 rounded-md transition-colors"
                                            data-action="{{ route('admin.divisi.update', $divisi) }}"
                                            data-nama="{{ $divisi->nama_divisi }}"
                                            data-deskripsi="{{ $divisi->deskripsi ?? '' }}">
                                        <span class="material-symbols-outlined text-[14px]">edit</span>
                                        <span>Ubah</span>
                                    </button>
                                    <button type="button"
                                            class="btn-delete-divisi inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-rose-700 bg-white hover:bg-rose-50 border border-slate-300 rounded-md transition-colors"
                                            data-action="{{ route('admin.divisi.destroy', $divisi) }}"
                                            data-nama="{{ $divisi->nama_divisi }}"
                                            data-terikat="{{ $divisi->tugas_count + $divisi->users_count }}">
                                        <span class="material-symbols-outlined text-[14px]">delete</span>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-4 text-center text-[13px] text-slate-600">
                                Belum ada data divisi yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($divisiList->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">
                {{ $divisiList->links() }}
            </div>
        @else
            <div class="border-t border-slate-200 px-4 py-3 text-[13px] text-slate-600 font-sans">
                Menampilkan <span class="font-mono tabular-nums font-medium text-slate-900">{{ $divisiList->count() }}</span> dari <span class="font-mono tabular-nums font-medium text-slate-900">{{ $divisiList->total() }}</span> divisi
            </div>
        @endif
    </div>
</div>

{{-- Modal Tambah / Ubah Divisi --}}
<div id="modalFormDivisi" data-ui-overlay data-ui-type="modal" tabindex="-1" aria-labelledby="modalFormDivisiTitle" aria-hidden="true"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4">
    <div class="w-full max-w-md bg-white border border-slate-200 rounded-lg overflow-hidden">
        <form id="formMasterDivisi" method="POST" action="{{ route('admin.divisi.store') }}">
            @csrf
            <input type="hidden" name="_method" id="divisiFormMethod" value="POST">

            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200">
                <h2 class="text-[15px] font-semibold text-slate-900 m-0" id="modalFormDivisiTitle">Tambah Divisi Baru</h2>
                <button type="button" data-modal-close aria-label="Tutup"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-md text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                    <span class="material-symbols-outlined text-[19px]">close</span>
                </button>
            </div>

            <div class="p-4 space-y-4">
                <div>
                    <label for="inputNamaDivisi" class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                        Nama Divisi <span class="text-rose-700">*</span>
                    </label>
                    <input type="text" name="nama_divisi" id="inputNamaDivisi" required maxlength="100"
                           placeholder="Contoh: Humas & Media"
                           class="w-full px-3 py-2 text-[14px] text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-700">
                </div>

                <div>
                    <label for="inputDeskripsiDivisi" class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                        Deskripsi Tugas Divisi
                    </label>
                    <textarea name="deskripsi" id="inputDeskripsiDivisi" rows="3" maxlength="500"
                              placeholder="Ringkasan ruang lingkup tanggung jawab divisi..."
                              class="w-full px-3 py-2 text-[14px] text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-700 resize-none"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 px-4 py-3 border-t border-slate-200 bg-slate-50">
                <button type="button" data-modal-close
                        class="px-3.5 py-1.5 text-[13px] font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-md transition-colors">
                    Batal
                </button>
                <button type="submit" id="btnSubmitDivisi"
                        class="px-3.5 py-1.5 text-[13px] font-medium text-white bg-blue-700 hover:bg-blue-800 rounded-md transition-colors">
                    Simpan Divisi
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Divisi --}}
<div id="modalHapusDivisi" data-ui-overlay data-ui-type="modal" tabindex="-1" aria-labelledby="modalHapusDivisiTitle" aria-hidden="true"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4">
    <div class="w-full max-w-md bg-white border border-slate-200 rounded-lg overflow-hidden">
        <form id="formHapusDivisi" method="POST" action="">
            @csrf
            @method('DELETE')

            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200">
                <h2 class="text-[15px] font-semibold text-slate-900 m-0" id="modalHapusDivisiTitle">Hapus Divisi</h2>
                <button type="button" data-modal-close aria-label="Tutup"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-md text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                    <span class="material-symbols-outlined text-[19px]">close</span>
                </button>
            </div>

            <div class="p-4 space-y-2 text-[13px] text-slate-600 leading-relaxed">
                <p class="m-0">
                    Anda yakin ingin menghapus divisi <strong class="text-slate-900" id="hapusNamaDivisi">-</strong>?
                </p>
                <p id="hapusPeringatanTerikat" class="hidden m-0 text-xs font-medium text-rose-700 bg-rose-50 border border-rose-200 rounded-md p-2.5">
                    Divisi ini masih memiliki tugas atau anggota panitia terkait. Sistem akan menolak penghapusan untuk menjaga keutuhan data.
                </p>
            </div>

            <div class="flex items-center justify-end gap-2 px-4 py-3 border-t border-slate-200 bg-slate-50">
                <button type="button" data-modal-close
                        class="px-3.5 py-1.5 text-[13px] font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-md transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="px-3.5 py-1.5 text-[13px] font-medium text-white bg-rose-700 hover:bg-rose-800 rounded-md transition-colors">
                    Ya, Hapus Divisi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openDivisiCreateModal() {
        const form = document.getElementById('formMasterDivisi');
        form.action = '{{ route("admin.divisi.store") }}';
        document.getElementById('divisiFormMethod').value = 'POST';
        document.getElementById('modalFormDivisiTitle').textContent = 'Tambah Divisi Baru';
        document.getElementById('btnSubmitDivisi').textContent = 'Simpan Divisi';
        document.getElementById('inputNamaDivisi').value = '';
        document.getElementById('inputDeskripsiDivisi').value = '';
        window.spmbUi.openModal('modalFormDivisi');
        setTimeout(() => document.getElementById('inputNamaDivisi').focus(), 100);
    }

    document.addEventListener('click', (event) => {
        const editBtn = event.target.closest('.btn-edit-divisi');
        if (editBtn) {
            const form = document.getElementById('formMasterDivisi');
            form.action = editBtn.dataset.action || '';
            document.getElementById('divisiFormMethod').value = 'PUT';
            document.getElementById('modalFormDivisiTitle').textContent = 'Ubah Data Divisi';
            document.getElementById('btnSubmitDivisi').textContent = 'Simpan Perubahan';
            document.getElementById('inputNamaDivisi').value = editBtn.dataset.nama || '';
            document.getElementById('inputDeskripsiDivisi').value = editBtn.dataset.deskripsi || '';
            window.spmbUi.openModal('modalFormDivisi');
            setTimeout(() => document.getElementById('inputNamaDivisi').focus(), 100);
            return;
        }

        const deleteBtn = event.target.closest('.btn-delete-divisi');
        if (deleteBtn) {
            document.getElementById('formHapusDivisi').action = deleteBtn.dataset.action || '';
            document.getElementById('hapusNamaDivisi').textContent = deleteBtn.dataset.nama || '-';
            const boundCount = parseInt(deleteBtn.dataset.terikat || '0', 10);
            const warnEl = document.getElementById('hapusPeringatanTerikat');
            warnEl.classList.toggle('hidden', boundCount <= 0);
            window.spmbUi.openModal('modalHapusDivisi');
        }
    });
</script>
@endpush
