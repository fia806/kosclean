-- ============================================================
-- SQL Schema: Tabel ulasan (Customer Reviews)
-- Database: db_jasabersih
-- Jalankan di phpMyAdmin atau MySQL CLI
-- ============================================================

CREATE TABLE IF NOT EXISTS `ulasan` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_pelanggan` VARCHAR(120) NOT NULL COMMENT 'Nama pelanggan yang memberikan ulasan',
    `teks_ulasan`    TEXT NOT NULL COMMENT 'Isi teks ulasan pelanggan',
    `rating`         TINYINT(1) UNSIGNED DEFAULT NULL COMMENT 'Rating 1-5 bintang (NULL = tidak diisi)',
    `foto_before`    VARCHAR(255) DEFAULT NULL COMMENT 'Nama file foto kondisi sebelum dibersihkan',
    `foto_after`     VARCHAR(255) DEFAULT NULL COMMENT 'Nama file foto kondisi setelah dibersihkan',
    `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    CHECK (`rating` IS NULL OR (`rating` >= 1 AND `rating` <= 5))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Ulasan dan foto before-after dari pelanggan KosClean';

-- ============================================================
-- Data Contoh (Seed) — opsional, hapus jika tidak diperlukan
-- ============================================================

INSERT INTO `ulasan` (`nama_pelanggan`, `teks_ulasan`, `rating`, `created_at`) VALUES
('Dina Rahmawati',    'Kamar kos saya bersih banget setelah pakai KosClean! Cleanernya ramah dan teliti. Bau apek langsung hilang, sangat puas!', 5, NOW() - INTERVAL 2 DAY),
('Bagas Firmansyah',  'Layanan Deep Cleaning-nya recommended. Noda membandel di kamar mandi yang sudah berbulan-bulan akhirnya bersih. Worth it!', 5, NOW() - INTERVAL 5 DAY),
('Siti Nurhaliza',    'Pertama kali pakai, hasilnya memuaskan. Cleaner datang tepat waktu dan bekerja cepat. Pasti akan pesan lagi bulan depan.', 4, NOW() - INTERVAL 10 DAY),
('Andi Prasetyo',     'Lumayan bagus, tapi ada sedikit sudut yang terlewat. Overall OK dan harga terjangkau untuk kualitasnya.',                 3, NOW() - INTERVAL 14 DAY),
('Mega Anggraini',    'Sangat profesional! Foto before-after-nya bikin kaget, kamar jadi seperti baru. Highly recommended untuk anak kos!',       5, NOW() - INTERVAL 20 DAY);

