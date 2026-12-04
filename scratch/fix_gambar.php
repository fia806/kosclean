<?php
// Fix: Set gambar_ikon = NULL untuk layanan yang file-nya tidak ada secara fisik
require __DIR__ . '/../config/config.php';
$pdo = new PDO(
    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
    DB_USER,
    DB_PASS
);

$uploadDir = __DIR__ . '/../public/uploads/layanan/';
$rows = $pdo->query('SELECT id_layanan, nama_layanan, gambar_ikon FROM layanan ORDER BY id_layanan')->fetchAll(PDO::FETCH_ASSOC);

$fixed = 0;
foreach ($rows as $r) {
    $gambar = $r['gambar_ikon'];
    if (!empty($gambar) && !file_exists($uploadDir . $gambar)) {
        echo "FIX: ID={$r['id_layanan']} | {$r['nama_layanan']} | file '{$gambar}' TIDAK ADA -> set NULL\n";
        $stmt = $pdo->prepare('UPDATE layanan SET gambar_ikon = NULL WHERE id_layanan = :id');
        $stmt->execute([':id' => $r['id_layanan']]);
        $fixed++;
    } else {
        $exists = !empty($gambar) ? 'FILE ADA' : 'NULL';
        echo "OK : ID={$r['id_layanan']} | {$r['nama_layanan']} | {$exists}\n";
    }
}
echo "\nSelesai. {$fixed} baris diperbaiki.\n";

