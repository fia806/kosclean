<?php
// Rename file gambar lama (nama multi-dot) ke nama baru (single-dot) agar kompatibel dengan PHP built-in server
// dan update DB accordingly

require __DIR__ . '/../config/config.php';
$pdo = new PDO(
    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
    DB_USER,
    DB_PASS
);

$uploadDir = __DIR__ . '/../public/uploads/layanan/';
$rows = $pdo->query('SELECT id_layanan, nama_layanan, gambar_ikon FROM layanan WHERE gambar_ikon IS NOT NULL ORDER BY id_layanan')->fetchAll(PDO::FETCH_ASSOC);

foreach ($rows as $r) {
    $oldName = $r['gambar_ikon'];
    $oldPath = $uploadDir . $oldName;

    if (!file_exists($oldPath)) {
        echo "SKIP: ID={$r['id_layanan']} - file '{$oldName}' tidak ditemukan\n";
        continue;
    }

    // Hitung jumlah dot — nama bermasalah punya lebih dari 1 dot sebelum extension
    // contoh: img_6ae4de4c2b0da4.35107265.jpeg → 2 dot → bermasalah
    $dotCount = substr_count($oldName, '.');

    if ($dotCount <= 1) {
        echo "OK : ID={$r['id_layanan']} | '{$oldName}' (tidak perlu di-rename)\n";
        continue;
    }

    // Ambil extension terakhir yang benar
    $ext = strtolower(pathinfo($oldName, PATHINFO_EXTENSION));

    // Buat nama baru yang aman (tanpa multi-dot)
    $newName = 'img_' . bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;
    $newPath = $uploadDir . $newName;

    if (rename($oldPath, $newPath)) {
        // Update DB
        $stmt = $pdo->prepare('UPDATE layanan SET gambar_ikon = :newName WHERE id_layanan = :id');
        $stmt->execute([':newName' => $newName, ':id' => $r['id_layanan']]);
        echo "RENAMED: ID={$r['id_layanan']} | '{$oldName}'\n";
        echo "      -> '{$newName}'\n";
    } else {
        echo "ERROR: Gagal rename '{$oldName}'\n";
    }
}

echo "\nSelesai! Verifikasi DB:\n";
$check = $pdo->query('SELECT id_layanan, nama_layanan, gambar_ikon FROM layanan ORDER BY id_layanan')->fetchAll(PDO::FETCH_ASSOC);
foreach ($check as $c) {
    echo "  ID={$c['id_layanan']} | {$c['nama_layanan']} | " . ($c['gambar_ikon'] ?? 'NULL') . "\n";
}

