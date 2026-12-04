<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Models/AccountingModel.php';
require __DIR__ . '/../app/Models/AsetModel.php';

$acc = new AccountingModel();
$asetModel = new AsetModel();

$init = $acc->getKasBankBalances();
$init111 = $init['111']['saldo'];
$init112 = $init['112']['saldo'];

// 1. Bulk Peralatan Tetap Qty = 2
$resAlat = $asetModel->create([
    'nama_barang'       => 'Uji Vacuum Mini',
    'kategori'          => 'alat_kebersihan',
    'jumlah_stok'       => 2,
    'satuan'            => 'Unit',
    'kondisi'           => 'baik',
    'tanggal_pembelian' => '2026-12-03',
    'harga_satuan'      => 250000,
    'harga_beli'        => 500000,
    'sumber_dana'       => '112',
    'umur_ekonomis'     => 12,
    'nilai_sisa'        => 0,
], 1);

$u1 = $asetModel->getById($resAlat['created_ids'][0]);
$u2 = $asetModel->getById($resAlat['created_ids'][1]);
$balAfterBulkAlat = $acc->getKasBankBalances()['112']['saldo'];

// Hapus unit #1 -> unit #2 tetap ada & jurnal tersisa 250rb
$asetModel->delete($resAlat['created_ids'][0]);
$balAfterDelUnit1 = $acc->getKasBankBalances()['112']['saldo'];

// Hapus unit #2 -> jurnal terhapus penuh & saldo 112 kembali awal
$asetModel->delete($resAlat['created_ids'][1]);
$balAfterDelUnit2 = $acc->getKasBankBalances()['112']['saldo'];

// 2. Bahan Habis Pakai awal (3 Jerigen @ 20.000 = 60.000 via 111)
$resBhp1 = $asetModel->create([
    'nama_barang'       => 'Uji Sabun Pel',
    'kategori'          => 'bahan_habis_pakai',
    'jumlah_stok'       => 3,
    'satuan'            => 'Jerigen',
    'kondisi'           => 'baik',
    'tanggal_pembelian' => '2026-12-03',
    'harga_satuan'      => 20000,
    'harga_beli'        => 60000,
    'sumber_dana'       => '111',
    'umur_ekonomis'     => 0,
    'nilai_sisa'        => 0,
], 1);

// 3. Restock Bahan Habis Pakai nama sama (+2 Jerigen @ 25.000 = +50.000 via 111)
$resBhp2 = $asetModel->create([
    'nama_barang'       => 'Uji Sabun Pel',
    'kategori'          => 'bahan_habis_pakai',
    'jumlah_stok'       => 2,
    'satuan'            => 'Jerigen',
    'kondisi'           => 'baik',
    'tanggal_pembelian' => '2026-12-03',
    'harga_satuan'      => 25000,
    'harga_beli'        => 50000,
    'sumber_dana'       => '111',
    'umur_ekonomis'     => 0,
    'nilai_sisa'        => 0,
], 1);

$bhpAfterRestock = $asetModel->getById($resBhp1['id_aset']);
$balAfterRestock = $acc->getKasBankBalances()['111']['saldo'];

// 4. Catat Pemakaian 2 Jerigen senilai 44.000
$jPakai = $asetModel->recordPemakaian($resBhp1['id_aset'], 44000, 2, '2026-12-03', 'Test pakai', 1);
$bhpAfterPakai = $asetModel->getById($resBhp1['id_aset']);

// 5. Hapus item BHP -> bersihkan semua jurnal terkait & kembalikan saldo 111
$asetModel->delete($resBhp1['id_aset']);
$final = $acc->getKasBankBalances();
$neracaFinal = $acc->getNeracaKeuangan('2026-12-31');

echo json_encode([
    'bulk_alat' => [
        'names' => [$u1['nama_barang'], $u2['nama_barang']],
        'created_count' => count($resAlat['created_ids']),
        '112_delta_after_create' => $balAfterBulkAlat - $init112,
        '112_delta_after_del_1'  => $balAfterDelUnit1 - $init112,
        '112_restored_after_del_2' => ($balAfterDelUnit2 == $init112),
    ],
    'bhp' => [
        'same_id_on_restock' => ($resBhp1['id_aset'] === $resBhp2['id_aset']),
        'restocked_flag' => $resBhp2['restocked'],
        'stok_after_restock' => (int)$bhpAfterRestock['jumlah_stok'] . ' ' . $bhpAfterRestock['satuan'],
        'nilai_after_restock' => (float)$bhpAfterRestock['harga_beli'],
        '111_delta_after_restock' => $balAfterRestock - $init111,
        'pemakaian_jurnal_ok' => (bool)$jPakai,
        'stok_after_pakai' => (int)$bhpAfterPakai['jumlah_stok'] . ' ' . $bhpAfterPakai['satuan'],
        'nilai_after_pakai' => (float)$bhpAfterPakai['harga_beli'],
        '111_restored_after_delete' => ($final['111']['saldo'] == $init111),
    ],
    'neraca_balanced' => $neracaFinal['is_balanced'],
], JSON_PRETTY_PRINT) . PHP_EOL;
