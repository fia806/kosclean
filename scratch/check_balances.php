<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
$db = Database::getInstance();
$db->query("SELECT c.kode_akun, c.nama_akun, c.saldo_normal,
            COALESCE(SUM(CASE WHEN jd.posisi='Debet' THEN jd.nominal ELSE 0 END),0) AS d,
            COALESCE(SUM(CASE WHEN jd.posisi='Kredit' THEN jd.nominal ELSE 0 END),0) AS k
            FROM coa c LEFT JOIN jurnal_detail jd ON c.kode_akun = jd.kode_akun
            GROUP BY c.kode_akun, c.nama_akun, c.saldo_normal
            HAVING d > 0 OR k > 0
            ORDER BY c.kode_akun");
print_r($db->resultSet());
