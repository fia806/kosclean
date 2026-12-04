<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Models/AsetModel.php';

$model = new AsetModel();
$okCreate = $model->create([
    'nama_barang'       => 'Test Vacuum Cleaner',
    'kategori'          => 'alat_kebersihan',
    'jumlah_stok'       => 1,
    'kondisi'           => 'perlu_service',
    'tanggal_pembelian' => '2026-11-29',
    'harga_beli'        => 3000000,
    'nilai_sisa'        => 0,
    'umur_ekonomis'     => 36,
]);

$all = $model->getAll();
$last = end($all);
$id = (int)($last['id_aset'] ?? 0);

$okUpdate = $id > 0 ? $model->update($id, [
    'nama_barang'       => 'Test Vacuum Cleaner Updated',
    'kategori'          => 'alat_kebersihan',
    'kondisi'           => 'baik',
    'tanggal_pembelian' => '2026-11-29',
    'harga_beli'        => 3600000,
    'nilai_sisa'        => 0,
    'umur_ekonomis'     => 36,
]) : false;

$updated = $id > 0 ? $model->getById($id) : null;
$okDelete = $id > 0 ? $model->delete($id) : false;

echo json_encode([
    'create' => $okCreate,
    'update' => $okUpdate,
    'updated_nama' => $updated['nama_barang'] ?? null,
    'delete' => $okDelete,
], JSON_PRETTY_PRINT) . PHP_EOL;
