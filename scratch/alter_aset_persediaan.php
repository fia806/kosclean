<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
$db = Database::getInstance();
$db->query("ALTER TABLE aset_persediaan MODIFY COLUMN kondisi ENUM('baik','perlu_service','rusak','habis') NOT NULL DEFAULT 'baik'");
$db->execute();
$db->query("SHOW COLUMNS FROM aset_persediaan LIKE 'kondisi'");
print_r($db->single());
