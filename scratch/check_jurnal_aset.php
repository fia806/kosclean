<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
$db = Database::getInstance();
echo "=== ASET ===\n";
$db->query("SELECT * FROM aset_persediaan");
print_r($db->resultSet());
echo "=== JURNAL UMUM (last 5) ===\n";
$db->query("SELECT * FROM jurnal_umum ORDER BY id_jurnal DESC LIMIT 5");
print_r($db->resultSet());
echo "=== JURNAL DETAIL (last 10) ===\n";
$db->query("SELECT * FROM jurnal_detail ORDER BY id_detail DESC LIMIT 10");
print_r($db->resultSet());
