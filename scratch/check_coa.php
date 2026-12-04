<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
$db = Database::getInstance();
$db->query("SELECT * FROM coa ORDER BY kode_akun ASC");
print_r($db->resultSet());
