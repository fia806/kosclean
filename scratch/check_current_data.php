<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
$db = Database::getInstance();
$db->query("SELECT * FROM aset_persediaan");
print_r($db->resultSet());
$db->query("SELECT * FROM jurnal_umum ORDER BY id_jurnal ASC");
print_r($db->resultSet());
