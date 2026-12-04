<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
$db = Database::getInstance();
$db->query("INSERT IGNORE INTO coa (kode_akun, nama_akun, kategori, saldo_normal) VALUES ('113', 'Perlengkapan Kebersihan', 'Harta', 'Debet')");
$db->execute();
$db->query("SELECT * FROM coa WHERE kode_akun IN ('113', '512') ORDER BY kode_akun ASC");
print_r($db->resultSet());
