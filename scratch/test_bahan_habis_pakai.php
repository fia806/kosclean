<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Models/AccountingModel.php';
require __DIR__ . '/../app/Models/AsetModel.php';

$db = Database::getInstance();
$asetModel = new AsetModel();

// 1. Create bahan_habis_pakai
$asetModel->create([
    'nama_barang'       => 'Test Sabun Lantai 5L',
    'kategori'          => 'bahan_habis_pakai',
    'jumlah_stok'       => 5,
    'kondisi'           => 'baik',
    'tanggal_pembelian' => '2026-11-29',
    'harga_beli'        => 250000,
    'nilai_sisa'        => 0,
    'umur_ekonomis'     => 0,
]);

$all = $asetModel->getAll();
$id = 0;
foreach ($all as $row) {
    if ($row['nama_barang'] === 'Test Sabun Lantai 5L') {
        $id = (int)$row['id_aset'];
        break;
    }
}

// 2. Ensure depreciation ignores bahan_habis_pakai
$dep = $asetModel->processMonthlyDepreciation('2099-01');

// 3. Record pemakaian
$idJurnal = $asetModel->recordPemakaian($id, 100000, 2, '2026-11-29', 'Uji pemakaian');
$after = $asetModel->getById($id);

$db->query("SELECT kode_akun, posisi, nominal FROM jurnal_detail WHERE id_jurnal = :id ORDER BY posisi ASC");
$db->bind(':id', $idJurnal);
$jurnalDetails = $db->resultSet();

// 4. Cleanup test rows
if ($idJurnal) {
    $db->query("DELETE FROM jurnal_detail WHERE id_jurnal = :id");
    $db->bind(':id', $idJurnal);
    $db->execute();
    $db->query("DELETE FROM jurnal_umum WHERE id_jurnal = :id");
    $db->bind(':id', $idJurnal);
    $db->execute();
}
if ($id > 0) {
    $asetModel->delete($id);
}

echo json_encode([
    'dep_total_aset_for_bhp_only' => $dep['total_aset'],
    'jurnal_created' => (bool)$idJurnal,
    'stok_after' => (int)($after['jumlah_stok'] ?? -1),
    'nilai_after' => (float)($after['harga_beli'] ?? -1),
    'jurnal_details' => $jurnalDetails,
], JSON_PRETTY_PRINT) . PHP_EOL;
