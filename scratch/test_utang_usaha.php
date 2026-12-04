<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Models/AccountingModel.php';
require __DIR__ . '/../app/Models/UtangUsahaModel.php';
require __DIR__ . '/../app/Models/AsetModel.php';

$db         = Database::getInstance();
$acc        = new AccountingModel();
$asetModel  = new AsetModel();
$utangModel = new UtangUsahaModel();

$init    = $acc->getKasBankBalances();
$init111 = $init['111']['saldo'];
$init112 = $init['112']['saldo'];

// Scenario A: Pembelian Kredit Aset Tetap DP = 0 (Total 2.000.000)
$resA = $asetModel->create([
    'nama_barang'       => 'Uji Mesin Poles Kredit',
    'kategori'          => 'alat_kebersihan',
    'jumlah_stok'       => 2,
    'satuan'            => 'Unit',
    'kondisi'           => 'baik',
    'tanggal_pembelian' => '2026-12-03',
    'harga_satuan'      => 1000000,
    'harga_beli'        => 2000000,
    'sumber_dana'       => '211',
    'supplier'          => 'PT Bersih Abadi',
    'jatuh_tempo'       => '2027-01-03',
    'uang_muka'         => 0,
    'sumber_kas_dp'     => '112',
    'umur_ekonomis'     => 24,
    'nilai_sisa'        => 0,
], 1);

$balAfterA_buy = $acc->getKasBankBalances();
$utangA_0      = $utangModel->getById((int)$resA['id_utang']);

// Cicilan 1: 500.000 via 111
$payA1 = $utangModel->bayarUtang((int)$resA['id_utang'], 500000, '111', '2026-12-03', 'Cicilan 1', 1);
$utangA_1 = $utangModel->getById((int)$resA['id_utang']);

// Pelunasan sisa: 1.500.000 via 112
$payA2 = $utangModel->bayarUtang((int)$resA['id_utang'], 1500000, '112', '2026-12-03', 'Pelunasan', 1);
$utangA_2 = $utangModel->getById((int)$resA['id_utang']);
$balAfterA_paid = $acc->getKasBankBalances();
$neracaA = $acc->getNeracaKeuangan('2026-12-31');

// Scenario B: Pembelian Kredit BHP DP > 0 (3 Jerigen @ 100.000 = 300.000, DP = 100.000 via 111)
$resB = $asetModel->create([
    'nama_barang'       => 'Uji Deterjen Kredit',
    'kategori'          => 'bahan_habis_pakai',
    'jumlah_stok'       => 3,
    'satuan'            => 'Jerigen',
    'kondisi'           => 'baik',
    'tanggal_pembelian' => '2026-12-03',
    'harga_satuan'      => 100000,
    'harga_beli'        => 300000,
    'sumber_dana'       => '211',
    'supplier'          => 'CV Kimia Jaya',
    'jatuh_tempo'       => '2027-01-15',
    'uang_muka'         => 100000,
    'sumber_kas_dp'     => '111',
    'umur_ekonomis'     => 0,
    'nilai_sisa'        => 0,
], 1);

$db->query("SELECT kode_akun, posisi, nominal FROM jurnal_detail WHERE id_jurnal = :jid ORDER BY posisi ASC, kode_akun ASC");
$db->bind(':jid', $resB['id_jurnal']);
$jurnalB_details = $db->resultSet();
$utangB = $utangModel->getById((int)$resB['id_utang']);
$neracaB = $acc->getNeracaKeuangan('2026-12-31');

// Cleanup Scenario A & B
$asetModel->delete($resA['created_ids'][0]); // sibling #2 still exists, so delete both
$asetModel->delete($resA['created_ids'][1]);
$asetModel->delete($resB['id_aset']);

$finalBal = $acc->getKasBankBalances();
$finalUtang = $utangModel->getSummary();
$neracaFinal = $acc->getNeracaKeuangan('2026-12-31');

echo json_encode([
    'scenario_A_dp0' => [
        'kas_unchanged_on_credit_buy' => ($balAfterA_buy['111']['saldo'] == $init111 && $balAfterA_buy['112']['saldo'] == $init112),
        'initial_status' => $utangA_0['status'],
        'initial_sisa' => (float)$utangA_0['sisa_utang'],
        'after_cicilan_1' => ['status' => $utangA_1['status'], 'sisa' => (float)$utangA_1['sisa_utang']],
        'after_pelunasan' => ['status' => $utangA_2['status'], 'sisa' => (float)$utangA_2['sisa_utang']],
        '111_delta_after_pay1' => $balAfterA_paid['111']['saldo'] - $init111,
        '112_delta_after_pay2' => $balAfterA_paid['112']['saldo'] - $init112,
        'neraca_balanced' => $neracaA['is_balanced'],
    ],
    'scenario_B_dp_gt0' => [
        'jurnal_details' => $jurnalB_details,
        'utang_status' => $utangB['status'],
        'utang_dibayar_dp' => (float)$utangB['jumlah_dibayar'],
        'utang_sisa' => (float)$utangB['sisa_utang'],
        'neraca_balanced' => $neracaB['is_balanced'],
    ],
    'cleanup' => [
        '111_restored' => ($finalBal['111']['saldo'] == $init111),
        '112_restored' => ($finalBal['112']['saldo'] == $init112),
        'remaining_utang_count' => $finalUtang['count_aktif'],
        'neraca_balanced' => $neracaFinal['is_balanced'],
    ],
], JSON_PRETTY_PRINT) . PHP_EOL;
