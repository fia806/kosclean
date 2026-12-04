<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Models/AccountingModel.php';
require __DIR__ . '/../app/Models/AsetModel.php';

$acc = new AccountingModel();
$asetModel = new AsetModel();

$initial = $acc->getKasBankBalances();
$init111 = $initial['111']['saldo'];
$init112 = $initial['112']['saldo'];

// 1. Create Aset Tetap via Kas Bank (112)
$resAset = $asetModel->create([
    'nama_barang'       => 'Test Mesin Poles',
    'kategori'          => 'alat_kebersihan',
    'jumlah_stok'       => 1,
    'kondisi'           => 'baik',
    'tanggal_pembelian' => '2026-12-03',
    'harga_beli'        => 500000,
    'sumber_dana'       => '112',
    'nilai_sisa'        => 0,
    'umur_ekonomis'     => 24,
], 1);

// 2. Create Bahan Habis Pakai via Kas Tunai (111)
$resBhp = $asetModel->create([
    'nama_barang'       => 'Test Pewangi Kos',
    'kategori'          => 'bahan_habis_pakai',
    'jumlah_stok'       => 4,
    'kondisi'           => 'baik',
    'tanggal_pembelian' => '2026-12-03',
    'harga_beli'        => 100000,
    'sumber_dana'       => '111',
    'nilai_sisa'        => 0,
    'umur_ekonomis'     => 0,
], 1);

$afterCreate = $acc->getKasBankBalances();
$neracaAfterCreate = $acc->getNeracaKeuangan('2026-12-31');

// 3. Update Bahan Habis Pakai: pindah ke Kas Bank (112) & harga 150000
$okUpdate = $asetModel->update($resBhp['id_aset'], [
    'nama_barang'       => 'Test Pewangi Kos Edited',
    'kategori'          => 'bahan_habis_pakai',
    'jumlah_stok'       => 6,
    'kondisi'           => 'baik',
    'tanggal_pembelian' => '2026-12-03',
    'harga_beli'        => 150000,
    'sumber_dana'       => '112',
    'nilai_sisa'        => 0,
    'umur_ekonomis'     => 0,
]);

$afterUpdate = $acc->getKasBankBalances();

// 4. Delete both test items
$okDel1 = $asetModel->delete($resAset['id_aset']);
$okDel2 = $asetModel->delete($resBhp['id_aset']);

$afterDelete = $acc->getKasBankBalances();
$neracaFinal = $acc->getNeracaKeuangan('2026-12-31');

echo json_encode([
    'init' => ['111' => $init111, '112' => $init112],
    'after_create' => [
        '111_delta' => $afterCreate['111']['saldo'] - $init111,
        '112_delta' => $afterCreate['112']['saldo'] - $init112,
        'neraca_balanced' => $neracaAfterCreate['is_balanced'],
        'id_jurnal_aset' => $resAset['id_jurnal'],
        'id_jurnal_bhp' => $resBhp['id_jurnal'],
    ],
    'after_update' => [
        'ok' => $okUpdate,
        '111_delta' => $afterUpdate['111']['saldo'] - $init111,
        '112_delta' => $afterUpdate['112']['saldo'] - $init112,
    ],
    'after_delete' => [
        'ok_del_1' => $okDel1,
        'ok_del_2' => $okDel2,
        '111_restored' => ($afterDelete['111']['saldo'] == $init111),
        '112_restored' => ($afterDelete['112']['saldo'] == $init112),
        'neraca_balanced' => $neracaFinal['is_balanced'],
    ],
], JSON_PRETTY_PRINT) . PHP_EOL;
