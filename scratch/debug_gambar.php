<?php
// Debug: simulasi output view layanan untuk cek URL gambar
define('BASE_URL', 'http://localhost:8000');
require __DIR__ . '/../config/config.php';
$pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS);
$rows = $pdo->query('SELECT id_layanan, nama_layanan, gambar_ikon FROM layanan ORDER BY id_layanan')->fetchAll(PDO::FETCH_ASSOC);

echo "=== URL GAMBAR yang akan dirender di tabel ===\n";
foreach ($rows as $r) {
    $gambar = $r['gambar_ikon'];
    if (!empty($gambar)) {
        $url   = BASE_URL . '/uploads/layanan/' . $gambar;
        $local = __DIR__ . '/../public/uploads/layanan/' . $gambar;
        $exists = file_exists($local) ? 'FILE ADA' : 'FILE TIDAK ADA';
        echo "ID={$r['id_layanan']} | {$r['nama_layanan']}\n";
        echo "  URL  : $url\n";
        echo "  Local: $local\n";
        echo "  Status: $exists\n\n";
    } else {
        echo "ID={$r['id_layanan']} | {$r['nama_layanan']} | gambar_ikon = NULL (placeholder)\n\n";
    }
}

