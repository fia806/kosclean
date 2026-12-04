<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<style>
    @media print {
        .no-print, nav, .navbar, footer, form, .btn { display: none !important; }
        body { font-size: 10.5pt; background: white !important; color: #000; }
        .card-custom { border: 1px solid #ccc !important; box-shadow: none !important; border-radius: 4px !important; }
        .container { max-width: 100% !important; }
    }
</style>

<div class="container py-4 my-3">

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <a href="<?= e($backUrl ?? (BASE_URL . '/laporan')) ?>" class="text-decoration-none small no-print" style="color: var(--color-dark);">
                <i class="bi bi-arrow-left me-1"></i><?= e($backLabel ?? 'Kembali ke Menu Laporan') ?>
            </a>
            <h2 class="display-6 font-sora mb-0 mt-1" style="color: var(--color-heading);">
                <i class="bi bi-journal-bookmark-fill me-2" style="color: var(--color-dark);"></i>Buku Besar (General Ledger)
            </h2>
            <p class="font-body small mb-0 mt-1" style="color: var(--color-muted);">
                Mutasi riwayat transaksi kronologis dan saldo berjalan per akun · Periode:
                <strong class="tabular-nums" style="color: var(--color-heading);">
                    <?= date('d/m/Y', strtotime($report['startDate'])) ?> &ndash; <?= date('d/m/Y', strtotime($report['endDate'])) ?>
                </strong>
            </p>
        </div>
        <div class="no-print d-flex flex-wrap gap-2">
            <button type="button" id="btnExportCsv" class="btn btn-brand-outline btn-sm">
                <i class="bi bi-download me-1"></i>Export CSV
            </button>
            <button type="button" onclick="window.print()" class="btn btn-brand-outline btn-sm">
                <i class="bi bi-printer me-1"></i>Cetak
            </button>
            <a href="<?= BASE_URL ?>/admin/jurnal?start=<?= urlencode($report['startDate']) ?>&end=<?= urlencode($report['endDate']) ?>" class="btn btn-brand-outline btn-sm">
                <i class="bi bi-journal-text me-1"></i>Jurnal Umum
            </a>
        </div>
    </div>

    <!-- Filter Akun & Periode -->
    <div class="card card-custom p-4 mb-4 no-print">
        <form action="<?= e($formAction ?? (BASE_URL . '/laporan/bukuBesar')) ?>" method="GET" class="row g-3 align-items-end font-body">
            <div class="col-md-5">
                <label for="filterAkun" class="form-label fw-bold small" style="color: var(--color-heading);">
                    Pilih Akun (COA)
                </label>
                <select name="akun" id="filterAkun" class="form-select" style="border-color: var(--color-sand);">
                    <option value="ALL" <?= ($report['selectedAkun'] === 'ALL') ? 'selected' : '' ?>>
                        Semua Akun (Yang Memiliki Saldo / Mutasi)
                    </option>
                    <?php foreach ($report['coaList'] as $coa): ?>
                        <option value="<?= e($coa['kode_akun']) ?>"
                            <?= ($report['selectedAkun'] === $coa['kode_akun']) ? 'selected' : '' ?>>
                            <?= e($coa['kode_akun']) ?> - <?= e($coa['nama_akun']) ?> (<?= e($coa['kategori']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filterStart" class="form-label fw-bold small" style="color: var(--color-heading);">
                    Dari Tanggal
                </label>
                <input type="date" id="filterStart" name="start" class="form-control"
                       value="<?= e($report['startDate']) ?>" style="border-color: var(--color-sand);">
            </div>
            <div class="col-md-2">
                <label for="filterEnd" class="form-label fw-bold small" style="color: var(--color-heading);">
                    Sampai Tanggal
                </label>
                <input type="date" id="filterEnd" name="end" class="form-control"
                       value="<?= e($report['endDate']) ?>" style="border-color: var(--color-sand);">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-brand-primary w-100 fw-semibold">
                    <i class="bi bi-search me-1"></i>Tampilkan
                </button>
            </div>
        </form>
    </div>

    <?php if (empty($report['ledgers'])): ?>
        <div class="card card-custom p-5 text-center">
            <i class="bi bi-inbox fs-1 d-block mb-2" style="color: var(--color-muted);"></i>
            <h5 class="font-sora mb-1" style="color: var(--color-heading);">Belum Ada Mutasi pada Periode Ini</h5>
            <p class="font-body small mb-0" style="color: var(--color-muted);">
                Silakan ubah filter rentang tanggal atau pilih akun tertentu untuk melihat riwayat transaksi.
            </p>
        </div>
    <?php else: ?>
        <?php foreach ($report['ledgers'] as $ledger):
            $akun         = $ledger['akun'];
            $isDebetNorm  = ($akun['saldo_normal'] === 'Debet');
            $saldoAwal    = (float)$ledger['saldo_awal'];
            $totalDebet   = (float)$ledger['total_debet'];
            $totalKredit  = (float)$ledger['total_kredit'];
            $saldoAkhir   = (float)$ledger['saldo_akhir'];
        ?>
        <div class="mb-5 ledger-block"
             data-kode="<?= e($akun['kode_akun']) ?>"
             data-nama="<?= e($akun['nama_akun']) ?>">

            <!-- Kartu Ringkasan Akun -->
            <div class="row g-3 mb-3">
                <div class="col-lg-5">
                    <div class="card card-custom p-3 h-100" style="background: linear-gradient(135deg, #3B3E52 0%, #282A37 100%) !important; color: #FFFFFF;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge rounded-pill mb-2" style="background-color: #F4ECE1; color: #282A37; font-weight: 600;">
                                    Akun <?= e($akun['kode_akun']) ?> &middot; <?= e($akun['kategori']) ?>
                                </span>
                                <h4 class="font-sora text-white mb-1"><?= e($akun['nama_akun']) ?></h4>
                                <small style="color: #D1D5DB;">
                                    Saldo Normal:
                                    <strong style="color: #F4ECE1;"><?= e($akun['saldo_normal']) ?></strong>
                                    (<?= $isDebetNorm ? 'Bertambah di Debet, Berkurang di Kredit' : 'Bertambah di Kredit, Berkurang di Debet' ?>)
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2">
                    <div class="card card-custom p-3 h-100">
                        <small class="font-body d-block mb-1" style="color: var(--color-muted);">Total Mutasi Debet</small>
                        <div class="fw-bold font-body tabular-nums fs-6" style="color: #1565C0;">
                            <?= format_rupiah($totalDebet) ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2">
                    <div class="card card-custom p-3 h-100">
                        <small class="font-body d-block mb-1" style="color: var(--color-muted);">Total Mutasi Kredit</small>
                        <div class="fw-bold font-body tabular-nums fs-6" style="color: #2E7D32;">
                            <?= format_rupiah($totalKredit) ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3">
                    <div class="card card-custom p-3 h-100" style="background-color: #F4ECE1 !important;">
                        <small class="font-body d-block mb-1" style="color: var(--color-dark);">Saldo Akhir</small>
                        <div class="fw-bold font-sora tabular-nums fs-5" style="color: <?= $saldoAkhir < 0 ? '#C62828' : 'var(--color-heading)' ?>;">
                            <?= format_rupiah($saldoAkhir) ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Buku Besar -->
            <div class="card card-custom p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 font-body small ledger-table">
                        <thead style="background-color: var(--color-cream); color: var(--color-heading);">
                            <tr>
                                <th class="py-3" style="width: 110px;">Tanggal</th>
                                <th class="py-3" style="width: 165px;">No. Bukti / Ref</th>
                                <th class="py-3">Keterangan Transaksi</th>
                                <th class="py-3 text-end" style="width: 145px;">Debet (Rp)</th>
                                <th class="py-3 text-end" style="width: 145px;">Kredit (Rp)</th>
                                <th class="py-3 text-end" style="width: 165px;">Saldo Berjalan (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Baris Saldo Awal -->
                            <tr style="background-color: #FAF6ED;">
                                <td class="tabular-nums" style="color: var(--color-muted);">
                                    <?= date('d/m/Y', strtotime($report['startDate'])) ?>
                                </td>
                                <td><span class="badge badge-palette-cream">SALDO-AWAL</span></td>
                                <td class="fw-semibold" style="color: var(--color-heading);">
                                    Saldo Awal sebelum <?= date('d/m/Y', strtotime($report['startDate'])) ?>
                                </td>
                                <td class="text-end tabular-nums" style="color: var(--color-muted);">-</td>
                                <td class="text-end tabular-nums" style="color: var(--color-muted);">-</td>
                                <td class="text-end fw-bold tabular-nums" style="color: var(--color-heading);">
                                    <?= number_format($saldoAwal, 0, ',', '.') ?>
                                </td>
                            </tr>

                            <?php if (empty($ledger['mutasi'])): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4" style="color: var(--color-muted);">
                                        Tidak ada transaksi mutasi pada rentang tanggal ini.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($ledger['mutasi'] as $row): ?>
                                <tr>
                                    <td class="tabular-nums fw-semibold" style="color: var(--color-heading);">
                                        <?= date('d/m/Y', strtotime($row['tanggal_transaksi'])) ?>
                                    </td>
                                    <td>
                                        <span class="badge badge-palette-cream" style="font-size: 0.72rem;">
                                            <?= e($row['referensi'] ?? ('JRN-' . $row['id_jurnal'])) ?>
                                        </span>
                                    </td>
                                    <td style="color: var(--color-body-text);">
                                        <?= e($row['deskripsi']) ?>
                                    </td>
                                    <td class="text-end fw-semibold tabular-nums" style="color: #1565C0;">
                                        <?= $row['debet'] > 0 ? number_format($row['debet'], 0, ',', '.') : '-' ?>
                                    </td>
                                    <td class="text-end fw-semibold tabular-nums" style="color: #2E7D32;">
                                        <?= $row['kredit'] > 0 ? number_format($row['kredit'], 0, ',', '.') : '-' ?>
                                    </td>
                                    <td class="text-end fw-bold tabular-nums" style="color: <?= $row['saldo_berjalan'] < 0 ? '#C62828' : 'var(--color-heading)' ?>;">
                                        <?= number_format($row['saldo_berjalan'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr style="background-color: var(--color-cream); border-top: 2px solid var(--color-sand);">
                                <td colspan="3" class="py-3 fw-bold font-sora text-end" style="color: var(--color-heading);">
                                    Total Mutasi &amp; Saldo Akhir (<?= e($akun['kode_akun']) ?>):
                                </td>
                                <td class="py-3 text-end fw-bold tabular-nums" style="color: #1565C0;">
                                    <?= number_format($totalDebet, 0, ',', '.') ?>
                                </td>
                                <td class="py-3 text-end fw-bold tabular-nums" style="color: #2E7D32;">
                                    <?= number_format($totalKredit, 0, ',', '.') ?>
                                </td>
                                <td class="py-3 text-end fw-bold font-sora tabular-nums" style="color: var(--color-dark); font-size: 1.02rem;">
                                    <?= format_rupiah($saldoAkhir) ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnExport = document.getElementById('btnExportCsv');
    if (!btnExport) return;

    btnExport.addEventListener('click', function () {
        const blocks = document.querySelectorAll('.ledger-block');
        if (!blocks.length) return;

        const csvRows = [];
        csvRows.push(['Kode Akun', 'Nama Akun', 'Tanggal', 'No. Bukti / Ref', 'Keterangan Transaksi', 'Debet (Rp)', 'Kredit (Rp)', 'Saldo Berjalan (Rp)'].join(','));

        blocks.forEach(block => {
            const kode = block.dataset.kode || '';
            const nama = block.dataset.nama || '';
            const rows = block.querySelectorAll('tbody tr');
            rows.forEach(tr => {
                const cells = tr.querySelectorAll('td');
                if (cells.length !== 6) return;
                const vals = [kode, nama];
                cells.forEach(td => {
                    const txt = (td.innerText || '').trim().replace(/"/g, '""');
                    vals.push('"' + txt + '"');
                });
                csvRows.push(vals.join(','));
            });
        });

        const blob = new Blob(["\uFEFF" + csvRows.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url  = URL.createObjectURL(blob);
        const a    = document.createElement('a');
        a.href     = url;
        a.download = 'buku-besar-kosclean-<?= e($report['selectedAkun']) ?>-<?= e($report['startDate']) ?>.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
