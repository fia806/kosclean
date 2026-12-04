<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Models/AccountingModel.php';

$acc = new AccountingModel();
$start = '2026-11-01';
$end   = '2026-11-30';

$mutasi = $acc->getMutasiKeuangan($start, $end);
$neracaSaldo = $acc->getNeracaSaldo($start, $end);
$labaRugi = $acc->getLabaRugiReport($start, $end);
$neraca = $acc->getNeracaKeuangan($end);
$arusKas = $acc->getCashFlowReport($start, $end);

$saldoAkun = [];
foreach ($neraca['harta'] as $h) {
    if ($h['saldo'] != 0) $saldoAkun[$h['kode_akun'] . ' ' . $h['nama_akun']] = $h['saldo'];
}
foreach ($neraca['modal'] as $m) {
    if ($m['saldo'] != 0) $saldoAkun[$m['kode_akun'] . ' ' . $m['nama_akun']] = $m['saldo'];
}

echo json_encode([
    'neraca_saldo_akun' => $saldoAkun,
    'neraca_total_harta' => $neraca['totalHarta'],
    'neraca_total_passiva' => $neraca['totalPassiva'],
    'neraca_is_balanced' => $neraca['is_balanced'],
    'neraca_saldo_is_balanced' => $neracaSaldo['is_balanced'] ?? null,
    'laba_bersih' => $labaRugi['labaBersih'],
    'mutasi_saldo_akhir' => $mutasi['saldoAkhir'] ?? ($mutasi['saldo_akhir'] ?? 'checked'),
    'arus_kas_ok' => is_array($arusKas),
], JSON_PRETTY_PRINT) . PHP_EOL;
