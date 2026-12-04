<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=db_jasabersih;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("DELETE FROM absensi WHERE id_absensi IN (15, 16)");
    $stmt->execute();
    echo "✅ Dihapus: " . $stmt->rowCount() . " baris (id 15 & 16)\n";

    echo "\n=== ABSENSI TERSISA ===\n";
    $rows = $pdo->query('SELECT id_absensi, id_karyawan, tanggal, jam_masuk, jam_keluar, status_presensi FROM absensi ORDER BY tanggal DESC')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        echo "  id={$r['id_absensi']} | tanggal={$r['tanggal']} | masuk={$r['jam_masuk']} | keluar=" . ($r['jam_keluar'] ?? 'NULL') . " | {$r['status_presensi']}\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
