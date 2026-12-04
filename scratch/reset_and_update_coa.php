<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Models/AccountingModel.php';

$db = Database::getInstance();

// 1. Kosongkan tabel transaksi & operasional (reset AUTO_INCREMENT = 1)
$tablesToReset = [
    'jurnal_detail',
    'jurnal_umum',
    'tugas_karyawan',
    'testimoni',
    'ulasan',
    'pesanan_detail',
    'pesanan',
    'absensi',
    'penggajian',
    'aset_persediaan',
];

$db->query("SET FOREIGN_KEY_CHECKS = 0");
$db->execute();

foreach ($tablesToReset as $table) {
    $db->query("TRUNCATE TABLE `{$table}`");
    $db->execute();
}

// 2. Sinkronisasi & Update Tabel COA
$db->query("TRUNCATE TABLE `coa`");
$db->execute();

$db->query("SET FOREIGN_KEY_CHECKS = 1");
$db->execute();

$coaRows = [
    ['111', 'Kas Tunai / Kas Kecil', 'Harta', 'Debet'],
    ['112', 'Kas Bank', 'Harta', 'Debet'],
    ['113', 'Piutang Usaha', 'Harta', 'Debet'],
    ['114', 'Perlengkapan Kebersihan', 'Harta', 'Debet'],
    ['115', 'Sewa Dibayar di Muka', 'Harta', 'Debet'],
    ['121', 'Peralatan Kebersihan', 'Harta', 'Debet'],
    ['122', 'Akumulasi Penyusutan Peralatan', 'Harta', 'Kredit'],
    ['211', 'Utang Usaha', 'Kewajiban', 'Kredit'],
    ['212', 'Utang Gaji', 'Kewajiban', 'Kredit'],
    ['213', 'Pendapatan Diterima di Muka', 'Kewajiban', 'Kredit'],
    ['311', 'Modal Pemilik', 'Modal', 'Kredit'],
    ['312', 'Prive Pemilik', 'Modal', 'Debet'],
    ['411', 'Pendapatan Jasa Kebersihan', 'Pendapatan', 'Kredit'],
    ['412', 'Pendapatan Tambahan', 'Pendapatan', 'Kredit'],
    ['511', 'Beban Gaji & Upah Cleaner', 'Beban', 'Debet'],
    ['512', 'Beban Perlengkapan Kebersihan', 'Beban', 'Debet'],
    ['513', 'Beban Penyusutan Peralatan', 'Beban', 'Debet'],
    ['514', 'Beban Transportasi & BBM', 'Beban', 'Debet'],
    ['515', 'Beban Pemeliharaan & Servis Alat', 'Beban', 'Debet'],
    ['516', 'Beban Listrik, Air & Internet', 'Beban', 'Debet'],
    ['517', 'Beban Promosi & Iklan', 'Beban', 'Debet'],
    ['518', 'Beban Sewa Tempat', 'Beban', 'Debet'],
    ['519', 'Beban Operasional Lain-lain', 'Beban', 'Debet'],
];

$sqlCoa = "INSERT INTO coa (kode_akun, nama_akun, kategori, saldo_normal)
           VALUES (:kode, :nama, :kategori, :saldo_normal)";
foreach ($coaRows as [$kode, $nama, $kategori, $saldoNormal]) {
    $db->query($sqlCoa);
    $db->bind(':kode', $kode);
    $db->bind(':nama', $nama);
    $db->bind(':kategori', $kategori);
    $db->bind(':saldo_normal', $saldoNormal);
    $db->execute();
}

// Cari ID admin pertama untuk created_by
$db->query("SELECT id_user FROM users WHERE role = 'admin' ORDER BY id_user ASC LIMIT 1");
$adminRow = $db->single();
$adminId  = $adminRow ? (int)$adminRow['id_user'] : null;

// 3. Input Jurnal Saldo Awal (2026-11-29)
$accountingModel = new AccountingModel();

$j1 = $accountingModel->createJurnalEntry(
    '2026-11-29',
    'Setoran Modal Awal Perusahaan KosClean',
    'SALDO-AWAL-MODAL',
    $adminId,
    [
        ['kode_akun' => '112', 'posisi' => 'Debet',  'nominal' => 25000000],
        ['kode_akun' => '311', 'posisi' => 'Kredit', 'nominal' => 25000000],
    ]
);

$j2 = $accountingModel->createJurnalEntry(
    '2026-11-29',
    'Pengisian saldo awal Kas Tunai / Kas Kecil operasional',
    'SALDO-AWAL-KAS',
    $adminId,
    [
        ['kode_akun' => '111', 'posisi' => 'Debet',  'nominal' => 2500000],
        ['kode_akun' => '112', 'posisi' => 'Kredit', 'nominal' => 2500000],
    ]
);

// Verifikasi counts
$db->query("SELECT COUNT(*) AS cnt FROM users");
$usersCount = $db->single()['cnt'];
$db->query("SELECT COUNT(*) AS cnt FROM layanan");
$layananCount = $db->single()['cnt'];
$db->query("SELECT COUNT(*) AS cnt FROM coa");
$coaCount = $db->single()['cnt'];

echo json_encode([
    'coa_count' => (int)$coaCount,
    'users_preserved' => (int)$usersCount,
    'layanan_preserved' => (int)$layananCount,
    'jurnal_1_id' => $j1,
    'jurnal_2_id' => $j2,
], JSON_PRETTY_PRINT) . PHP_EOL;
