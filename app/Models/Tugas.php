<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $fillable = [
        'divisi_id',
        'dibuat_oleh',
        'ditugaskan_ke',
        'judul_tugas',
        'deskripsi',
        'tipe_target',
        'prioritas',
        'status',
        'progres_persen',
        'target_jumlah',
        'jumlah_tercapai',
        'tenggat_waktu',
    ];

    protected function casts(): array
    {
        return [
            'tenggat_waktu' => 'datetime',
            'progres_persen' => 'integer',
            'target_jumlah' => 'integer',
            'jumlah_tercapai' => 'integer',
        ];
    }

    /**
     * Divisi pemilik tugas ini.
     */
    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    /**
     * User yang membuat tugas ini.
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    /**
     * User PIC (Person In Charge) yang ditugaskan.
     */
    public function penanggungjawab(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditugaskan_ke');
    }

    /**
     * Pengumpulan/submission terkait tugas ini.
     */
    public function pengumpulan(): HasMany
    {
        return $this->hasMany(PengumpulanTugas::class, 'tugas_id');
    }

    /**
     * Riwayat aktivitas terkait tugas ini.
     */
    public function riwayatAktivitas(): HasMany
    {
        return $this->hasMany(RiwayatAktivitas::class, 'tugas_id');
    }

    /**
     * Hitung persentase capaian tugas (dalam satuan %).
     */
    public function getPersentaseCapaianAttribute(): float
    {
        if ($this->status === 'selesai' || $this->status === 'sudah_dikerjakan') {
            return 100.0;
        }

        if ($this->progres_persen !== null && $this->progres_persen > 0) {
            return (float) $this->progres_persen;
        }

        if ($this->target_jumlah && $this->target_jumlah > 0) {
            return min(100.0, round(($this->jumlah_tercapai / $this->target_jumlah) * 100, 1));
        }

        return 0.0;
    }

    /**
     * Label prioritas dengan warna badge.
     */
    public function getBadgePrioritasAttribute(): array
    {
        return match ($this->prioritas) {
            'rendah'   => ['label' => 'Rendah', 'class' => 'font-sans text-xs font-normal text-slate-600'],
            'sedang'   => ['label' => 'Sedang', 'class' => 'font-sans text-xs font-normal text-slate-600'],
            'tinggi'   => ['label' => 'Tinggi', 'class' => 'font-sans text-xs font-medium text-amber-700'],
            'mendesak' => ['label' => 'Mendesak', 'class' => 'font-sans text-xs font-semibold text-rose-700'],
            default    => ['label' => $this->prioritas, 'class' => 'font-sans text-xs font-normal text-slate-600'],
        };
    }

    /**
     * Label status kategori dengan tipografi semantik.
     * Sesuai kebutuhan: Belum Dikerjakan, Sedang Dikerjakan, Sudah Dikerjakan.
     */
    public function getBadgeStatusAttribute(): array
    {
        return match ($this->status) {
            'belum_dikerjakan'            => ['label' => 'Belum Dikerjakan', 'class' => 'font-sans text-xs font-normal text-slate-600'],
            'sedang_dikerjakan'           => ['label' => 'Sedang Dikerjakan', 'class' => 'font-sans text-xs font-normal text-slate-600'],
            'selesai', 'sudah_dikerjakan' => ['label' => 'Sudah Dikerjakan', 'class' => 'font-sans text-xs font-medium text-emerald-700'],
            default                       => ['label' => $this->status, 'class' => 'font-sans text-xs font-normal text-slate-600'],
        };
    }
}
