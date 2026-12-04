<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
$db = Database::getInstance();

$db->query("SHOW COLUMNS FROM aset_persediaan LIKE 'satuan'");
if (!$db->single()) {
    $db->query("ALTER TABLE aset_persediaan ADD COLUMN satuan VARCHAR(30) NOT NULL DEFAULT 'Unit' AFTER jumlah_stok");
    $db->execute();
}

$db->query("SHOW COLUMNS FROM aset_persediaan");
print_r($db->resultSet());
