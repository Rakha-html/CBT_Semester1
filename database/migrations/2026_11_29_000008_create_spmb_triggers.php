<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Membuat database trigger untuk mencatat audit trail ke riwayat_aktivitas secara otomatis
     * saat tugas dibuat dan saat status verifikasi pengumpulan_tugas berubah.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_tugas_after_insert_log');
            DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_tugas_after_insert_log
AFTER INSERT ON tugas
FOR EACH ROW
BEGIN
    INSERT INTO riwayat_aktivitas (tugas_id, admin_id, jenis_aktivitas, keterangan, created_at)
    VALUES (
        NEW.id,
        NEW.dibuat_oleh,
        'tugas_dibuat',
        CONCAT('Tugas "', NEW.judul_tugas, '" dibuat.'),
        NOW()
    );
END
SQL);

            DB::unprepared('DROP TRIGGER IF EXISTS trg_pengumpulan_after_update_log');
            DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_pengumpulan_after_update_log
AFTER UPDATE ON pengumpulan_tugas
FOR EACH ROW
BEGIN
    DECLARE v_admin_id BIGINT UNSIGNED;
    DECLARE v_pengirim VARCHAR(150);

    IF NEW.status_verifikasi <> OLD.status_verifikasi AND NEW.status_verifikasi IN ('disetujui', 'perlu_revisi') THEN
        SELECT COALESCE(t.dibuat_oleh, NEW.dikirim_oleh)
          INTO v_admin_id
          FROM tugas t
         WHERE t.id = NEW.tugas_id
         LIMIT 1;

        SELECT COALESCE(u.nama_lengkap, 'Panitia')
          INTO v_pengirim
          FROM users u
         WHERE u.id = NEW.dikirim_oleh
         LIMIT 1;

        INSERT INTO riwayat_aktivitas (tugas_id, admin_id, jenis_aktivitas, keterangan, created_at)
        VALUES (
            NEW.tugas_id,
            COALESCE(v_admin_id, NEW.dikirim_oleh),
            IF(NEW.status_verifikasi = 'disetujui', 'verifikasi_disetujui', 'verifikasi_revisi'),
            IF(
                NEW.status_verifikasi = 'disetujui',
                CONCAT('Bukti laporan dari ', v_pengirim, ' disetujui.'),
                CONCAT('Ketua SPMB meminta revisi laporan dari ', v_pengirim, '.')
            ),
            NOW()
        );
    END IF;
END
SQL);
        } elseif ($driver === 'sqlite') {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_tugas_after_insert_log');
            DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_tugas_after_insert_log
AFTER INSERT ON tugas
FOR EACH ROW
BEGIN
    INSERT INTO riwayat_aktivitas (tugas_id, admin_id, jenis_aktivitas, keterangan, created_at)
    VALUES (
        NEW.id,
        NEW.dibuat_oleh,
        'tugas_dibuat',
        'Tugas "' || NEW.judul_tugas || '" dibuat.',
        CURRENT_TIMESTAMP
    );
END;
SQL);

            DB::unprepared('DROP TRIGGER IF EXISTS trg_pengumpulan_after_update_log');
            DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_pengumpulan_after_update_log
AFTER UPDATE OF status_verifikasi ON pengumpulan_tugas
FOR EACH ROW
WHEN NEW.status_verifikasi <> OLD.status_verifikasi AND NEW.status_verifikasi IN ('disetujui', 'perlu_revisi')
BEGIN
    INSERT INTO riwayat_aktivitas (tugas_id, admin_id, jenis_aktivitas, keterangan, created_at)
    VALUES (
        NEW.tugas_id,
        COALESCE((SELECT dibuat_oleh FROM tugas WHERE id = NEW.tugas_id LIMIT 1), NEW.dikirim_oleh),
        CASE WHEN NEW.status_verifikasi = 'disetujui' THEN 'verifikasi_disetujui' ELSE 'verifikasi_revisi' END,
        CASE WHEN NEW.status_verifikasi = 'disetujui'
            THEN 'Bukti laporan dari ' || COALESCE((SELECT nama_lengkap FROM users WHERE id = NEW.dikirim_oleh LIMIT 1), 'Panitia') || ' disetujui.'
            ELSE 'Ketua SPMB meminta revisi laporan dari ' || COALESCE((SELECT nama_lengkap FROM users WHERE id = NEW.dikirim_oleh LIMIT 1), 'Panitia') || '.'
        END,
        CURRENT_TIMESTAMP
    );
END;
SQL);
        }
    }

    /**
     * Menghapus trigger saat rollback migrasi.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_pengumpulan_after_update_log');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_tugas_after_insert_log');
    }
};
