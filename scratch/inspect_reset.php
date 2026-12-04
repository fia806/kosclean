<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
$db = Database::getInstance();
echo "=== COA COLUMNS ===\n";
$db->query("SHOW COLUMNS FROM coa");
print_r($db->resultSet());
echo "=== PESANAN / TESTIMONI / PENGGAJIAN / TUGAS ===\n";
foreach (['jurnal_detail','jurnal_umum','pesanan_detail','pesanan','tugas_karyawan','testimoni','ulasan','absensi','penggajian','aset_persediaan'] as $t) {
    $db->query("SELECT COUNT(*) AS cnt FROM `$t`");
    $r = $db->single();
    echo "$t: {$r['cnt']}\n";
}
