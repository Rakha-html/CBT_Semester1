<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use App\Models\RiwayatAktivitas;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TugasController extends Controller
{
    /**
     * Form buat tugas baru.
     */
    public function create()
    {
        $divisiList = Divisi::orderBy('nama_divisi')->get();
        $panitiaList = User::with('divisi')->where('peran', 'panitia')->orderBy('nama_lengkap')->get();

        return view('admin.tugas-create', compact('divisiList', 'panitiaList'));
    }

    /**
     * Simpan tugas baru ke database (wrapped dengan DB::transaction; log dicatat trigger).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'divisi_id'      => 'required|exists:divisi,id',
            'ditugaskan_ke'  => 'nullable|exists:users,id',
            'judul_tugas'    => 'required|string|max:200',
            'deskripsi'      => 'nullable|string',
            'tipe_target'    => 'required|in:numerik,dokumen,checklist',
            'prioritas'      => 'required|in:rendah,sedang,tinggi,mendesak',
            'target_jumlah'  => 'nullable|integer|min:1',
            'tenggat_waktu'  => 'nullable|date|after_or_equal:today',
        ]);

        DB::transaction(function () use ($validated) {
            Tugas::create([
                ...$validated,
                'dibuat_oleh'     => Auth::id(),
                'status'          => 'belum_dikerjakan',
                'jumlah_tercapai' => 0,
            ]);
        });

        return redirect()->route('admin.monitoring')
            ->with('success', 'Tugas berhasil dibuat.');
    }

    /**
     * Form ubah data tugas yang ada.
     */
    public function edit(Tugas $tugas)
    {
        $divisiList = Divisi::orderBy('nama_divisi')->get();
        $panitiaList = User::with('divisi')->where('peran', 'panitia')->orderBy('nama_lengkap')->get();

        return view('admin.tugas-edit', compact('tugas', 'divisiList', 'panitiaList'));
    }

    /**
     * Perbarui data tugas beserta pencatatan riwayat aktivitas secara atomik.
     */
    public function update(Request $request, Tugas $tugas)
    {
        $validated = $request->validate([
            'divisi_id'      => 'required|exists:divisi,id',
            'ditugaskan_ke'  => 'nullable|exists:users,id',
            'judul_tugas'    => 'required|string|max:200',
            'deskripsi'      => 'nullable|string',
            'tipe_target'    => 'required|in:numerik,dokumen,checklist',
            'prioritas'      => 'required|in:rendah,sedang,tinggi,mendesak',
            'target_jumlah'  => 'nullable|integer|min:1',
            'tenggat_waktu'  => 'nullable|date',
        ]);

        if ($validated['tipe_target'] !== 'numerik') {
            $validated['target_jumlah'] = null;
        }

        DB::transaction(function () use ($tugas, $validated) {
            $tugas->update($validated);

            RiwayatAktivitas::create([
                'tugas_id'        => $tugas->id,
                'admin_id'        => Auth::id(),
                'jenis_aktivitas' => 'tugas_diperbarui',
                'keterangan'      => 'Tugas "' . $tugas->judul_tugas . '" diperbarui oleh ' . Auth::user()->nama_lengkap . '.',
                'created_at'      => now(),
            ]);
        });

        return redirect()->route('admin.review', $tugas)
            ->with('success', 'Data tugas berhasil diperbarui.');
    }

    /**
     * Hapus tugas secara aman dalam transaksi database.
     */
    public function destroy(Tugas $tugas)
    {
        $judul = $tugas->judul_tugas;

        DB::transaction(function () use ($tugas, $judul) {
            RiwayatAktivitas::create([
                'tugas_id'        => null,
                'admin_id'        => Auth::id(),
                'jenis_aktivitas' => 'tugas_dihapus',
                'keterangan'      => 'Tugas "' . $judul . '" dihapus oleh ' . Auth::user()->nama_lengkap . '.',
                'created_at'      => now(),
            ]);

            $tugas->delete();
        });

        return redirect()->route('admin.monitoring')
            ->with('success', 'Tugas "' . $judul . '" berhasil dihapus.');
    }
}
