<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
$db = Database::getInstance();
$db->query("SELECT id_aset, nama_barang, kategori, jumlah_stok, tanggal_pembelian, harga_beli, sumber_dana, id_jurnal_pembelian FROM aset_persediaan ORDER BY id_aset ASC");
$rows = $db->resultSet();
$totalAlat = 0;
$totalBhp = 0;
foreach ($rows as $r) {
    echo sprintf("#%2d | %-26s | %-17s | stok:%2d | %s | Rp %10s | sumber:%s | j:%s\n",
        $r['id_aset'], $r['nama_barang'], $r['kategori'], $r['jumlah_stok'],
        $r['tanggal_pembelian'], number_format((float)$r['harga_beli'], 0, ',', '.'),
        $r['sumber_dana'], $r['id_jurnal_pembelian'] ?? 'NULL');
    if ($r['kategori'] === 'alat_kebersihan') $totalAlat += (float)$r['harga_beli'];
    else $totalBhp += (float)$r['harga_beli'];
}
echo "Total Alat: " . number_format($totalAlat, 0, ',', '.') . "\n";
echo "Total BHP : " . number_format($totalBhp, 0, ',', '.') . "\n";
echo "Grand Total: " . number_format($totalAlat + $totalBhp, 0, ',', '.') . "\n";
