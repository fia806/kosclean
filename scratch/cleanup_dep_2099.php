<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
$db = Database::getInstance();
$db->query("SELECT id_jurnal FROM jurnal_umum WHERE referensi LIKE 'DEP-2099-01-%'");
$rows = $db->resultSet();
foreach ($rows as $r) {
    $db->query("DELETE FROM jurnal_detail WHERE id_jurnal = :id");
    $db->bind(':id', $r['id_jurnal']);
    $db->execute();
    $db->query("DELETE FROM jurnal_umum WHERE id_jurnal = :id");
    $db->bind(':id', $r['id_jurnal']);
    $db->execute();
}
echo "Cleaned " . count($rows) . " test journal(s)\n";
