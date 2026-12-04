<?php
/**
 * Fix absensi: 
 * 1. Hapus duplikat — pertahankan hanya record terbaru per (id_karyawan, tanggal)
 * 2. Tambah UNIQUE KEY (id_karyawan, tanggal) agar tidak bisa double clock-in lagi
 */
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=db_jasabersih;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Step 1: Simpan hanya id_absensi tertinggi per (id_karyawan, tanggal)
    // — ini adalah record paling akhir yang di-clock-in
    $keep = $pdo->query(
        "SELECT MAX(id_absensi) AS id FROM absensi GROUP BY id_karyawan, tanggal"
    )->fetchAll(PDO::FETCH_COLUMN);

    if (!empty($keep)) {
        $placeholders = implode(',', array_fill(0, count($keep), '?'));
        $stmt = $pdo->prepare("DELETE FROM absensi WHERE id_absensi NOT IN ($placeholders)");
        $stmt->execute($keep);
        $deleted = $stmt->rowCount();
        echo "✅ Duplikat dihapus: {$deleted} baris\n";
    }

    // Step 2: Cek apakah unique key sudah ada
    $indexes = $pdo->query("SHOW INDEX FROM absensi WHERE Key_name = 'uq_karyawan_tanggal'")->fetchAll();
    if (empty($indexes)) {
        $pdo->exec("ALTER TABLE absensi ADD UNIQUE KEY uq_karyawan_tanggal (id_karyawan, tanggal)");
        echo "✅ UNIQUE KEY (id_karyawan, tanggal) berhasil ditambahkan\n";
    } else {
        echo "ℹ️  UNIQUE KEY sudah ada, skip\n";
    }

    // Step 3: Verifikasi hasil akhir
    echo "\n=== ABSENSI SETELAH CLEANUP ===\n";
    $rows = $pdo->query('SELECT id_absensi, id_karyawan, tanggal, jam_masuk, jam_keluar, status_presensi FROM absensi ORDER BY tanggal DESC')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        echo "  id={$r['id_absensi']} | karyawan={$r['id_karyawan']} | tanggal={$r['tanggal']} | masuk={$r['jam_masuk']} | keluar=" . ($r['jam_keluar'] ?? 'NULL') . " | {$r['status_presensi']}\n";
    }

    echo "\n=== INDEXES ===\n";
    $idx = $pdo->query('SHOW INDEX FROM absensi')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($idx as $i) {
        echo "  {$i['Key_name']} | {$i['Column_name']} | Unique:" . ($i['Non_unique'] == 0 ? 'YES' : 'NO') . "\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
