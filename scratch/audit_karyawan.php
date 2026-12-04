<?php
/**
 * Cek struktur tabel absensi dan data duplikat
 */
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=db_jasabersih;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "=== ABSENSI TABLE STRUCTURE ===\n";
    $cols = $pdo->query('DESCRIBE absensi')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols as $c) {
        echo "  {$c['Field']} | {$c['Type']} | Key:{$c['Key']} | Default:{$c['Default']}\n";
    }

    echo "\n=== ALL ABSENSI RECORDS ===\n";
    $rows = $pdo->query('SELECT * FROM absensi ORDER BY tanggal DESC, jam_masuk DESC LIMIT 20')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        echo "  id={$r['id_absensi']} | karyawan={$r['id_karyawan']} | tanggal={$r['tanggal']} | masuk={$r['jam_masuk']} | keluar=" . ($r['jam_keluar'] ?? 'NULL') . " | status={$r['status_presensi']}\n";
    }

    echo "\n=== TUGAS_KARYAWAN TABLE STRUCTURE ===\n";
    $cols2 = $pdo->query('DESCRIBE tugas_karyawan')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols2 as $c) {
        echo "  {$c['Field']} | {$c['Type']}\n";
    }

    echo "\n=== ALL TUGAS RECORDS ===\n";
    $rows2 = $pdo->query('SELECT id_tugas, id_pesanan, id_karyawan, status_tugas, foto_sebelum, foto_sesudah FROM tugas_karyawan ORDER BY id_tugas DESC LIMIT 20')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows2 as $r) {
        echo "  id={$r['id_tugas']} | pesanan={$r['id_pesanan']} | karyawan={$r['id_karyawan']} | status={$r['status_tugas']}\n";
    }

    echo "\n=== UNIQUE CONSTRAINT CHECK (absensi) ===\n";
    $idx = $pdo->query('SHOW INDEX FROM absensi')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($idx as $i) {
        echo "  Key:{$i['Key_name']} | Col:{$i['Column_name']} | Unique:" . ($i['Non_unique'] == 0 ? 'YES' : 'NO') . "\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
