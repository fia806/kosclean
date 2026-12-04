<?php
require __DIR__ . '/../config/config.php';
$pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Buat tabel
$pdo->exec("CREATE TABLE IF NOT EXISTS `ulasan` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_pelanggan` VARCHAR(120) NOT NULL,
    `teks_ulasan`    TEXT NOT NULL,
    `rating`         TINYINT(1) UNSIGNED DEFAULT NULL,
    `foto_before`    VARCHAR(255) DEFAULT NULL,
    `foto_after`     VARCHAR(255) DEFAULT NULL,
    `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

echo "Tabel 'ulasan' berhasil dibuat.\n";

// Cek apakah sudah ada data
$existing = $pdo->query('SELECT COUNT(*) FROM ulasan')->fetchColumn();
if ($existing == 0) {
    // Seed data contoh
    $seeds = [
        ['Dina Rahmawati',   'Kamar kos saya bersih banget setelah pakai KosClean! Cleanernya ramah dan teliti. Bau apek langsung hilang, sangat puas!', 5],
        ['Bagas Firmansyah', 'Layanan Deep Cleaning-nya recommended. Noda membandel di kamar mandi yang sudah berbulan-bulan akhirnya bersih. Worth it!', 5],
        ['Siti Nurhaliza',   'Pertama kali pakai, hasilnya memuaskan. Cleaner datang tepat waktu dan bekerja cepat. Pasti akan pesan lagi bulan depan.', 4],
        ['Andi Prasetyo',    'Lumayan bagus, tapi ada sedikit sudut yang terlewat. Overall OK dan harga terjangkau untuk kualitasnya.', 3],
        ['Mega Anggraini',   'Sangat profesional! Foto before-after-nya bikin kaget, kamar jadi seperti baru. Highly recommended untuk anak kos!', 5],
    ];
    $stmt = $pdo->prepare('INSERT INTO ulasan (nama_pelanggan, teks_ulasan, rating) VALUES (?, ?, ?)');
    foreach ($seeds as $s) { $stmt->execute($s); }
    echo count($seeds) . " data seed berhasil dimasukkan.\n";
} else {
    echo "Tabel sudah berisi {$existing} data, seed dilewati.\n";
}

// Verifikasi
$rows = $pdo->query('SELECT id, nama_pelanggan, rating FROM ulasan ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
echo "\nVerifikasi isi tabel:\n";
foreach ($rows as $r) {
    echo "  ID={$r['id']} | {$r['nama_pelanggan']} | Rating=" . ($r['rating'] ?? 'NULL') . "\n";
}
