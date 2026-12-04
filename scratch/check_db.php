<?php
require __DIR__ . '/../config/config.php';
$pdo = new PDO(
    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
    DB_USER,
    DB_PASS
);
echo "=== LAYANAN (gambar_ikon) ===\n";
$rows = $pdo->query('SELECT id_layanan, nama_layanan, gambar_ikon FROM layanan ORDER BY id_layanan')->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    echo $r['id_layanan'] . ' | ' . $r['nama_layanan'] . ' | ' . ($r['gambar_ikon'] ?? 'NULL') . "\n";
}

echo "\n=== PESANAN TERBARU (snap token) ===\n";
$rows2 = $pdo->query('SELECT id_pesanan, status_pembayaran, midtrans_snap_token FROM pesanan ORDER BY created_at DESC LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows2 as $r2) {
    $token = $r2['midtrans_snap_token'] ?? 'NULL';
    echo $r2['id_pesanan'] . ' | ' . $r2['status_pembayaran'] . ' | token=' . substr($token, 0, 40) . "\n";
}

echo "\n=== ENV Midtrans ===\n";
require __DIR__ . '/../vendor/autoload.php';
if (file_exists(__DIR__ . '/../.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->safeLoad();
}
echo 'SERVER_KEY=' . ($_ENV['MIDTRANS_SERVER_KEY'] ?? 'NOT_SET') . "\n";
echo 'CLIENT_KEY=' . ($_ENV['MIDTRANS_CLIENT_KEY'] ?? 'NOT_SET') . "\n";
echo 'IS_PRODUCTION=' . ($_ENV['MIDTRANS_IS_PRODUCTION'] ?? 'NOT_SET') . "\n";

