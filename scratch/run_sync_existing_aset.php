<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Models/AccountingModel.php';
require __DIR__ . '/../app/Models/AsetModel.php';

$acc = new AccountingModel();
$asetModel = new AsetModel();

$before = $acc->getKasBankBalances();
$syncRes = $asetModel->syncUnjournaledPurchases(1);
$after = $acc->getKasBankBalances();
$remainingUnjournaled = $asetModel->countUnjournaledPurchases();
$neraca = $acc->getNeracaKeuangan('2026-12-31');

$hartaAkun = [];
foreach ($neraca['harta'] as $h) {
    if ($h['saldo'] != 0) {
        $hartaAkun[$h['kode_akun'] . ' ' . $h['nama_akun']] = $h['saldo'];
    }
}

echo json_encode([
    'before' => [
        '111' => $before['111']['saldo'],
        '112' => $before['112']['saldo'],
    ],
    'sync' => $syncRes,
    'after' => [
        '111' => $after['111']['saldo'],
        '112' => $after['112']['saldo'],
        'remaining_unjournaled' => $remainingUnjournaled,
    ],
    'neraca_harta' => $hartaAkun,
    'neraca_total_harta' => $neraca['totalHarta'],
    'neraca_total_passiva' => $neraca['totalPassiva'],
    'neraca_is_balanced' => $neraca['is_balanced'],
], JSON_PRETTY_PRINT) . PHP_EOL;
