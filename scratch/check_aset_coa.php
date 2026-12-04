<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
$db = Database::getInstance();
$db->query("SHOW COLUMNS FROM aset_persediaan");
print_r($db->resultSet());
$db->query("SELECT kode_akun, nama_akun, kategori, saldo_normal FROM coa ORDER BY kode_akun ASC");
print_r($db->resultSet());
