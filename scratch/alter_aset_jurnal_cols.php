<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
$db = Database::getInstance();

$db->query("SHOW COLUMNS FROM aset_persediaan LIKE 'sumber_dana'");
if (!$db->single()) {
    $db->query("ALTER TABLE aset_persediaan ADD COLUMN sumber_dana VARCHAR(20) NOT NULL DEFAULT '112' AFTER harga_beli");
    $db->execute();
}

$db->query("SHOW COLUMNS FROM aset_persediaan LIKE 'id_jurnal_pembelian'");
if (!$db->single()) {
    $db->query("ALTER TABLE aset_persediaan ADD COLUMN id_jurnal_pembelian INT NULL DEFAULT NULL AFTER sumber_dana");
    $db->execute();
}

$db->query("SHOW COLUMNS FROM aset_persediaan");
print_r($db->resultSet());
