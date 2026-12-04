<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
$db = Database::getInstance();

$sql = "CREATE TABLE IF NOT EXISTS `utang_usaha` (
    `id_utang` INT(11) NOT NULL AUTO_INCREMENT,
    `id_aset` INT(11) NULL DEFAULT NULL,
    `id_jurnal_pembelian` INT(11) NULL DEFAULT NULL,
    `supplier` VARCHAR(150) NOT NULL,
    `keterangan_barang` VARCHAR(255) NOT NULL,
    `tanggal_transaksi` DATE NOT NULL,
    `jatuh_tempo` DATE NULL DEFAULT NULL,
    `total_tagihan` DECIMAL(12,2) NOT NULL,
    `jumlah_dibayar` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `sisa_utang` DECIMAL(12,2) NOT NULL,
    `status` ENUM('belum_lunas','cicilan','lunas') NOT NULL DEFAULT 'belum_lunas',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_utang`),
    KEY `idx_utang_aset` (`id_aset`),
    KEY `idx_utang_jurnal` (`id_jurnal_pembelian`),
    KEY `idx_utang_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

$db->query($sql);
$db->execute();

$db->query("SHOW COLUMNS FROM utang_usaha");
print_r($db->resultSet());
