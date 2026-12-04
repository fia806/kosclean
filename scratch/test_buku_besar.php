<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Models/AccountingModel.php';

$acc = new AccountingModel();

// 1. Akun 112 (Debet normal) bulan Desember 2026 (saldo awal dari November)
$dec112 = $acc->getBukuBesar('112', '2026-12-01', '2026-12-31');
$bDec112 = $dec112['ledgers'][0];

// 2. Akun 112 (Debet normal) Nov-Des 2026 (running balance dari 0)
$all112 = $acc->getBukuBesar('112', '2026-11-01', '2026-12-31');
$bAll112 = $all112['ledgers'][0];

// 3. Akun 411 (Kredit normal) Nov-Des 2026
$all411 = $acc->getBukuBesar('411', '2026-11-01', '2026-12-31');
$bAll411 = $all411['ledgers'][0];

// 4. Mode ALL
$modeAll = $acc->getBukuBesar('ALL', '2026-11-01', '2026-12-31');
$activeCodes = array_map(fn($l) => $l['akun']['kode_akun'], $modeAll['ledgers']);

echo json_encode([
    'dec_112' => [
        'saldo_awal' => $bDec112['saldo_awal'],
        'mutasi_count' => count($bDec112['mutasi']),
        'saldo_akhir' => $bDec112['saldo_akhir'],
    ],
    'nov_dec_112' => [
        'saldo_awal' => $bAll112['saldo_awal'],
        'mutasi_count' => count($bAll112['mutasi']),
        'total_debet' => $bAll112['total_debet'],
        'total_kredit' => $bAll112['total_kredit'],
        'saldo_akhir' => $bAll112['saldo_akhir'],
        'first_row_running' => $bAll112['mutasi'][0]['saldo_berjalan'] ?? null,
        'last_row_running' => end($bAll112['mutasi'])['saldo_berjalan'] ?? null,
    ],
    'nov_dec_411' => [
        'saldo_normal' => $bAll411['akun']['saldo_normal'],
        'total_kredit' => $bAll411['total_kredit'],
        'saldo_akhir' => $bAll411['saldo_akhir'],
    ],
    'mode_all_active_codes' => $activeCodes,
], JSON_PRETTY_PRINT) . PHP_EOL;
