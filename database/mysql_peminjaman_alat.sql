-- Ekspor/rutin MySQL untuk tugas (impor ke MariaDB/MySQL setelah menyesuaikan nama database).
-- Aplikasi Laravel utama memakai migrasi; file ini melengkapi persyaratan stored procedure, function, trigger, dan transaksi.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Contoh: CREATE DATABASE peminjaman_alat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE peminjaman_alat;

-- FUNCTION: hitung denda keterlambatan (per hari kalender setelah tanggal jatuh tempo)
DROP FUNCTION IF EXISTS fn_hitung_denda;
DELIMITER //
CREATE FUNCTION fn_hitung_denda(
    tanggal_jatuh_tempo DATE,
    tanggal_kembali DATE,
    tarif_per_hari BIGINT UNSIGNED
) RETURNS BIGINT UNSIGNED
DETERMINISTIC
BEGIN
    DECLARE hari_terlambat INT UNSIGNED DEFAULT 0;
    IF tanggal_kembali <= tanggal_jatuh_tempo THEN
        RETURN 0;
    END IF;
    SET hari_terlambat = DATEDIFF(tanggal_kembali, tanggal_jatuh_tempo);
    RETURN hari_terlambat * tarif_per_hari;
END//
DELIMITER ;

-- TRIGGER: catat perubahan stok alat saat peminjaman disetujui (contoh integrasi DB)
-- Catatan: logika utama tetap di aplikasi; ini ilustrasi trigger audit.
DROP TABLE IF EXISTS stok_audit;
CREATE TABLE stok_audit (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    alat_id BIGINT UNSIGNED NOT NULL,
    delta INT NOT NULL,
    peminjaman_id BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TRIGGER (butuh tabel peminjamans dengan kolom status — sesuaikan dengan migrasi Anda):
-- DELIMITER //
-- CREATE TRIGGER trg_peminjaman_setelah_update
-- AFTER UPDATE ON peminjamans
-- FOR EACH ROW
-- BEGIN
--   IF OLD.status = 'menunggu' AND NEW.status = 'disetujui' THEN
--     INSERT INTO stok_audit (alat_id, delta, peminjaman_id)
--     VALUES (NEW.alat_id, -NEW.jumlah, NEW.id);
--   END IF;
-- END//
-- DELIMITER ;

-- STORED PROCEDURE dengan START TRANSACTION / COMMIT / ROLLBACK
DROP PROCEDURE IF EXISTS sp_demo_transaksi;
DELIMITER //
CREATE PROCEDURE sp_demo_transaksi(IN should_commit TINYINT(1))
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;
    -- contoh operasi dummy
    DO 1;
    IF should_commit = 1 THEN
        COMMIT;
    ELSE
        ROLLBACK;
    END IF;
END//
DELIMITER ;

SET FOREIGN_KEY_CHECKS = 1;
