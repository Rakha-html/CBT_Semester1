<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DivisiController extends Controller
{
    /**
     * Menampilkan daftar data master divisi dengan pencarian & pengurutan ORM.
     */
    public function index(Request $request): View
    {
        $query = Divisi::withCount(['users', 'tugas']);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama_divisi', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $sort = $request->string('sort')->toString();
        match ($sort) {
            'nama_desc' => $query->orderBy('nama_divisi', 'desc'),
            'tugas_terbanyak' => $query->orderBy('tugas_count', 'desc')->orderBy('nama_divisi'),
            'terbaru' => $query->latest(),
            default => $query->orderBy('nama_divisi', 'asc'),
        };

        $divisiList = $query->paginate(10)->withQueryString();

        return view('admin.divisi.index', compact('divisiList', 'sort'));
    }

    /**
     * Menyimpan divisi baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_divisi' => 'required|string|max:100|unique:divisi,nama_divisi',
            'deskripsi'   => 'nullable|string|max:500',
        ], [
            'nama_divisi.required' => 'Nama divisi wajib diisi.',
            'nama_divisi.unique'   => 'Nama divisi tersebut sudah terdaftar.',
            'nama_divisi.max'      => 'Nama divisi maksimal 100 karakter.',
        ]);

        DB::transaction(function () use ($validated) {
            Divisi::create($validated);
        });

        return redirect()->route('admin.divisi.index')
            ->with('success', 'Divisi baru berhasil ditambahkan.');
    }

    /**
     * Memperbarui data divisi yang sudah ada.
     */
    public function update(Request $request, Divisi $divisi): RedirectResponse
    {
        $validated = $request->validate([
            'nama_divisi' => 'required|string|max:100|unique:divisi,nama_divisi,' . $divisi->id,
            'deskripsi'   => 'nullable|string|max:500',
        ], [
            'nama_divisi.required' => 'Nama divisi wajib diisi.',
            'nama_divisi.unique'   => 'Nama divisi tersebut sudah digunakan divisi lain.',
            'nama_divisi.max'      => 'Nama divisi maksimal 100 karakter.',
        ]);

        DB::transaction(function () use ($divisi, $validated) {
            $divisi->update($validated);
        });

        return redirect()->route('admin.divisi.index')
            ->with('success', 'Data divisi berhasil diperbarui.');
    }

    /**
     * Menghapus data master divisi secara aman tanpa error SQL mentah.
     */
    public function destroy(Divisi $divisi): RedirectResponse
    {
        $tugasCount = $divisi->tugas()->count();
        $usersCount = $divisi->users()->count();

        if ($tugasCount > 0 || $usersCount > 0) {
            return redirect()->route('admin.divisi.index')->with(
                'error',
                "Divisi \"{$divisi->nama_divisi}\" tidak dapat dihapus karena masih terikat pada {$tugasCount} tugas dan {$usersCount} anggota panitia."
            );
        }

        try {
            DB::transaction(function () use ($divisi) {
                $divisi->pemantau()->detach();
                $divisi->delete();
            });
        } catch (\Throwable $e) {
            return redirect()->route('admin.divisi.index')
                ->with('error', 'Divisi gagal dihapus karena masih memiliki keterkaitan data di sistem.');
        }

        return redirect()->route('admin.divisi.index')
            ->with('success', "Divisi \"{$divisi->nama_divisi}\" berhasil dihapus.");
    }
}
