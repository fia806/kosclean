<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<style>
    #asetUtangTabs .nav-link {
        color: var(--color-dark) !important;
        background-color: var(--color-cream);
        border: 1.5px solid var(--color-sand);
    }
    #asetUtangTabs .nav-link.active {
        background-color: var(--color-dark) !important;
        color: #FFFFFF !important;
        border-color: var(--color-dark) !important;
    }
    @media print {
        .no-print, nav, .navbar, footer, form, .btn { display: none !important; }
        body { font-size: 11pt; background: white !important; }
        .card-custom { border: 1px solid #ccc !important; box-shadow: none !important; border-radius: 4px !important; }
        .container { max-width: 100% !important; }
    }
</style>

<div class="container py-4 my-3">

    <!-- Breadcrumb & Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item">
                        <a href="<?= BASE_URL ?>/admin" class="text-decoration-none" style="color: var(--color-dark);">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" style="color: var(--color-heading);">Aset &amp; Persediaan</li>
                </ol>
            </nav>
            <h2 class="display-6 font-heading mb-0" style="color: var(--color-heading);">
                <i class="bi bi-tools me-2" style="color: var(--color-dark);"></i>Manajemen Aset, Persediaan &amp; Depresiasi
            </h2>
            <p class="font-body small mb-0 mt-1" style="color: var(--color-muted);">
                Kelola <strong>Peralatan Tetap</strong> (penyusutan Garis Lurus SAK EMKM) dan <strong>Bahan Habis Pakai</strong> (penyesuaian pemakaian perlengkapan).
            </p>
        </div>
        <div class="no-print d-flex flex-wrap gap-2">
            <button type="button" id="btnTambahAset" class="btn btn-brand-primary btn-sm"
                    data-bs-toggle="modal" data-bs-target="#modalAset">
                <i class="bi bi-plus-circle me-1"></i>Tambah Aset / Persediaan
            </button>
            <button onclick="window.print()" class="btn btn-brand-outline btn-sm">
                <i class="bi bi-printer me-1"></i>Cetak
            </button>
            <a href="<?= BASE_URL ?>/admin/jurnal" class="btn btn-brand-outline btn-sm">
                <i class="bi bi-journal-text me-1"></i>Lihat Jurnal
            </a>
        </div>
    </div>

    <!-- Ringkasan Saldo Kas, Bank & Utang Usaha -->
    <?php
        $saldoKasTunai   = $kasBalances['111']['saldo'] ?? 0;
        $saldoKasBank    = $kasBalances['112']['saldo'] ?? 0;
        $totalSisaUtang  = $utangSummary['total_sisa_utang'] ?? 0;
        $countUtangAktif = $utangSummary['count_aktif'] ?? 0;
        $isUtangTab      = (($activeTab ?? 'aset') === 'utang');
    ?>
    <div class="row g-3 mb-4 no-print">
        <div class="col-md-4">
            <div class="card card-custom p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="font-body d-block" style="color: var(--color-muted);">Saldo Akun 111 &middot; Kas Tunai</small>
                        <h4 class="font-heading fw-bold mb-0" style="color: var(--color-heading);">
                            <?= format_rupiah($saldoKasTunai) ?>
                        </h4>
                    </div>
                    <span class="rounded-circle p-3 d-inline-flex align-items-center justify-content-center"
                          style="background-color: var(--color-cream); color: var(--color-dark); width: 46px; height: 46px;">
                        <i class="bi bi-cash-stack fs-5"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="font-body d-block" style="color: var(--color-muted);">Saldo Akun 112 &middot; Kas Bank</small>
                        <h4 class="font-heading fw-bold mb-0" style="color: var(--color-heading);">
                            <?= format_rupiah($saldoKasBank) ?>
                        </h4>
                    </div>
                    <span class="rounded-circle p-3 d-inline-flex align-items-center justify-content-center"
                          style="background-color: var(--color-cream); color: var(--color-dark); width: 46px; height: 46px;">
                        <i class="bi bi-bank fs-5"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="font-body d-block" style="color: var(--color-muted);">
                            Akun 211 &middot; Sisa Utang Usaha
                            <?php if ($countUtangAktif > 0): ?>
                                <span class="badge bg-danger rounded-pill ms-1"><?= $countUtangAktif ?> aktif</span>
                            <?php endif; ?>
                        </small>
                        <h4 class="font-heading fw-bold mb-0" style="color: <?= $totalSisaUtang > 0 ? '#C62828' : 'var(--color-heading)' ?>;">
                            <?= format_rupiah($totalSisaUtang) ?>
                        </h4>
                    </div>
                    <span class="rounded-circle p-3 d-inline-flex align-items-center justify-content-center"
                          style="background-color: #FEE2E2; color: #C62828; width: 46px; height: 46px;">
                        <i class="bi bi-receipt-cutoff fs-5"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Kotak Rumus & Info Jurnal -->
    <?php if (!empty($unjournaledCount)): ?>
    <div class="alert alert-warning rounded-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 no-print">
        <div>
            <strong class="font-heading"><i class="bi bi-exclamation-triangle-fill me-1"></i>Terdapat <?= (int)$unjournaledCount ?> aset/perlengkapan periode sebelumnya yang belum masuk Jurnal Pembelian.</strong>
            <div class="small font-body">Klik tombol di samping untuk otomatis membukukan pembelian tersebut ke Jurnal Umum &amp; memotong saldo Kas/Bank.</div>
        </div>
        <form action="<?= BASE_URL ?>/admin/asetSinkronPembelian" method="POST" class="flex-shrink-0">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-warning btn-sm fw-bold rounded-pill px-3"
                    onclick="return confirm('Catat seluruh pembelian sebelumnya yang belum terjurnal ke Jurnal Umum & potong saldo Kas/Bank?');">
                <i class="bi bi-arrow-repeat me-1"></i>Sinkronkan ke Jurnal
            </button>
        </form>
    </div>
    <?php endif; ?>

    <div class="alert rounded-4 mb-4" style="background-color: var(--color-cream); border: 1.5px solid var(--color-sand); color: var(--color-heading);">
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-info-circle-fill fs-4 flex-shrink-0" style="color: var(--color-dark);"></i>
            <div>
                <h6 class="fw-bold font-heading mb-1">Aturan Akuntansi Aset &amp; Perlengkapan (SAK EMKM)</h6>
                <p class="font-body small mb-1">
                    <strong>1. Pembelian Tunai / Kredit (<code>211 Utang Usaha</code>):</strong>
                    Peralatan Tetap: <span class="badge" style="background:#1565C0;color:#fff;">Dr. 121 Peralatan</span>
                    / Bahan Habis Pakai: <span class="badge" style="background:#1565C0;color:#fff;">Dr. 114 Perlengkapan</span>
                    &rarr; <span class="badge" style="background:#2E7D32;color:#fff;">Cr. 111/112 Kas (Tunai/DP)</span>
                    + <span class="badge" style="background:#C62828;color:#fff;">Cr. 211 Utang Usaha (jika Kredit)</span>
                </p>
                <p class="font-body small mb-1">
                    <strong>2. Penyusutan Peralatan Tetap (<code>alat_kebersihan</code>):</strong>
                    (Harga Beli &minus; Nilai Sisa) &divide; Umur Ekonomis (Bulan) &nbsp;|&nbsp;
                    <span class="badge" style="background:#1565C0;color:#fff;">Dr. 513 Beban Penyusutan Peralatan</span>
                    &rarr;
                    <span class="badge" style="background:#C62828;color:#fff;">Cr. 122 Akumulasi Penyusutan</span>
                </p>
                <p class="font-body small mb-0">
                    <strong>3. Pemakaian &amp; Pelunasan Utang:</strong>
                    Pemakaian: <span class="badge" style="background:#1565C0;color:#fff;">Dr. 512</span> &rarr; <span class="badge" style="background:#2E7D32;color:#fff;">Cr. 114</span>
                    &nbsp;|&nbsp;
                    Bayar Utang: <span class="badge" style="background:#1565C0;color:#fff;">Dr. 211 Utang Usaha</span> &rarr; <span class="badge" style="background:#2E7D32;color:#fff;">Cr. 111/112 Kas/Bank</span>
                </p>
            </div>
        </div>
    </div>

    <!-- Navigasi Tab: Daftar Aset & Persediaan vs Daftar Utang Usaha -->
    <ul class="nav nav-pills gap-2 mb-4 no-print" id="asetUtangTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= !$isUtangTab ? 'active' : '' ?> rounded-pill fw-bold font-heading px-4"
                    id="pill-aset-tab" data-bs-toggle="pill" data-bs-target="#pane-aset"
                    type="button" role="tab" aria-selected="<?= !$isUtangTab ? 'true' : 'false' ?>">
                <i class="bi bi-boxes me-1"></i>Daftar Aset &amp; Persediaan
                <span class="badge rounded-pill ms-1" style="background: rgba(255,255,255,0.2);"><?= count($asets) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= $isUtangTab ? 'active' : '' ?> rounded-pill fw-bold font-heading px-4"
                    id="pill-utang-tab" data-bs-toggle="pill" data-bs-target="#pane-utang"
                    type="button" role="tab" aria-selected="<?= $isUtangTab ? 'true' : 'false' ?>">
                <i class="bi bi-receipt-cutoff me-1"></i>Daftar Utang Usaha (211)
                <?php if ($countUtangAktif > 0): ?>
                    <span class="badge bg-danger rounded-pill ms-1"><?= $countUtangAktif ?></span>
                <?php endif; ?>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="asetUtangTabContent">
        <div class="tab-pane fade <?= !$isUtangTab ? 'show active' : '' ?>" id="pane-aset" role="tabpanel">

    <!-- Form Hitung Penyusutan -->
    <div class="card card-custom p-4 mb-4 no-print">
        <h5 class="fw-bold font-heading mb-3" style="color: var(--color-heading);">
            <i class="bi bi-calculator-fill me-2" style="color: var(--color-dark);"></i>Hitung &amp; Bukukan Penyusutan Bulanan
        </h5>
        <p class="small font-body mb-3" style="color: var(--color-body-text);">
            Sistem hanya menghitung penyusutan item berkategori <strong>alat_kebersihan</strong> dan mengabaikan <strong>bahan_habis_pakai</strong>.
            Mekanisme <strong>idempotensi</strong> mencegah jurnal ganda pada periode yang sama.
        </p>
        <form action="<?= BASE_URL ?>/admin/asetHitungPenyusutan" method="POST" class="row g-3 align-items-end">
            <?= csrf_field() ?>
            <div class="col-md-4">
                <label class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                    Periode Penyusutan <span class="text-danger">*</span>
                </label>
                <input type="month" name="periode_bulan" class="form-control"
                       value="<?= date('Y-m') ?>" required
                       style="border-color: var(--color-sand);">
                <div class="form-text font-body" style="font-size:0.72rem; color: var(--color-muted);">
                    Pilih bulan yang ingin dihitung penyusutannya.
                </div>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-brand-primary w-100 fw-bold"
                        onclick="return confirm('Hitung &amp; bukukan penyusutan semua peralatan tetap untuk periode ini?\nProses ini tidak dapat dibatalkan.');">
                    <i class="bi bi-lightning-charge-fill me-1"></i>Hitung &amp; Catat ke Jurnal
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Aset & Persediaan -->
    <div class="card card-custom p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold font-heading mb-0" style="color: var(--color-heading);">
                <i class="bi bi-list-ul me-2"></i>Daftar Aset &amp; Persediaan
                <span class="badge rounded-pill ms-2" style="background-color: var(--color-slate-blue); color: #fff; font-size: 0.75rem;">
                    <?= count($asets) ?> item
                </span>
            </h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 font-body small">
                <thead style="background-color: var(--color-cream); color: var(--color-heading);">
                    <tr>
                        <th class="py-3">Nama Barang</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3 text-center">Stok</th>
                        <th class="py-3">Tgl Beli</th>
                        <th class="py-3 text-end">Harga / Nilai</th>
                        <th class="py-3 text-end">Nilai Sisa</th>
                        <th class="py-3 text-center">Umur Ekonomis</th>
                        <th class="py-3 text-end" style="color: #D97706;">Penyusutan/Bulan</th>
                        <th class="py-3 text-center">Kondisi</th>
                        <th class="py-3 text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($asets)): ?>
                        <tr>
                            <td colspan="10" class="text-center py-5" style="color: var(--color-muted);">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada data aset atau persediaan. Klik tombol <strong>"+ Tambah Aset / Persediaan"</strong> di atas.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php
                        $grandTotalDepresiasi = 0;
                        foreach ($asets as $aset):
                            $isAlat       = ($aset['kategori'] === 'alat_kebersihan');
                            $hargaBeli    = (float)($aset['harga_beli'] ?? 0);
                            $nilaiSisa    = (float)($aset['nilai_sisa'] ?? 0);
                            $umurEkonomis = (int)($aset['umur_ekonomis'] ?? 0);
                            $jumlahStok   = (int)($aset['jumlah_stok'] ?? 1);
                            $satuan       = !empty($aset['satuan']) ? $aset['satuan'] : 'Unit';
                            $depresiasi   = ($isAlat && $umurEkonomis > 0 && $hargaBeli > $nilaiSisa)
                                            ? ($hargaBeli - $nilaiSisa) / $umurEkonomis
                                            : 0;
                            if ($isAlat) {
                                $grandTotalDepresiasi += $depresiasi;
                            }
                        ?>
                        <tr>
                            <td>
                                <strong class="font-heading d-block" style="color: var(--color-heading);">
                                    <?= e($aset['nama_barang']) ?>
                                </strong>
                                <small style="color: var(--color-muted);">ID: <?= (int)$aset['id_aset'] ?></small>
                            </td>
                            <td>
                                <?php if ($isAlat): ?>
                                    <span class="badge rounded-pill"
                                          style="background-color: var(--color-cream); color: var(--color-dark); border: 1px solid var(--color-sand); font-size: 0.72rem;">
                                        Peralatan Tetap
                                    </span>
                                <?php else: ?>
                                    <span class="badge rounded-pill"
                                          style="background-color: #E0F2FE; color: #0369A1; border: 1px solid #BAE6FD; font-size: 0.72rem;">
                                        Bahan Habis Pakai
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center fw-bold" style="color: var(--color-heading); white-space: nowrap;">
                                <?= $jumlahStok ?> <span class="fw-normal" style="color: var(--color-muted);"><?= e($satuan) ?></span>
                            </td>
                            <td style="color: var(--color-body-text);">
                                <?= !empty($aset['tanggal_pembelian'])
                                    ? date('d/m/Y', strtotime($aset['tanggal_pembelian']))
                                    : '<span style="color:var(--color-muted)">-</span>' ?>
                            </td>
                            <td class="text-end fw-bold font-heading" style="color: var(--color-heading);">
                                <?= $hargaBeli > 0 ? format_rupiah($hargaBeli) : '<span style="color:var(--color-muted)">Rp 0</span>' ?>
                            </td>
                            <td class="text-end" style="color: var(--color-body-text);">
                                <?= $isAlat ? format_rupiah($nilaiSisa) : '<span style="color:var(--color-muted)">-</span>' ?>
                            </td>
                            <td class="text-center" style="color: var(--color-body-text);">
                                <?= ($isAlat && $umurEkonomis > 0)
                                    ? "<strong>{$umurEkonomis}</strong> bln"
                                    : '<span style="color:var(--color-muted)">-</span>' ?>
                            </td>
                            <td class="text-end fw-bold"
                                style="color: <?= ($depresiasi > 0 && $isAlat) ? '#D97706' : 'var(--color-muted)' ?>;">
                                <?php if ($depresiasi > 0 && $isAlat): ?>
                                    <?= format_rupiah($depresiasi) ?>
                                <?php elseif (!$isAlat): ?>
                                    <span style="color: var(--color-muted); font-size: 0.72rem;">Tidak disusutkan</span>
                                <?php else: ?>
                                    <span style="color: var(--color-muted);">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php
                                    $kondisi = $aset['kondisi'] ?? '';
                                    $kondisiStyle = match($kondisi) {
                                        'baik'          => 'background:#2E7D32;color:#fff',
                                        'rusak'         => 'background:#C62828;color:#fff',
                                        'perlu_service' => 'background:#D97706;color:#fff',
                                        'habis'         => 'background:#64748B;color:#fff',
                                        default         => 'background:var(--color-sand);color:var(--color-dark)'
                                    };
                                ?>
                                <span class="badge rounded-pill" style="<?= $kondisiStyle ?>">
                                    <?= ucfirst(str_replace('_', ' ', e($kondisi))) ?>
                                </span>
                            </td>
                            <td class="text-center no-print">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    <?php if (!$isAlat): ?>
                                    <?php $stokHabis = ($jumlahStok <= 0 && $hargaBeli <= 0); ?>
                                    <button type="button"
                                            class="btn btn-sm <?= $stokHabis ? 'btn-outline-secondary' : 'btn-outline-success' ?> py-1 px-2 rounded-pill btn-catat-pemakaian"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalPemakaian"
                                            data-id="<?= (int)$aset['id_aset'] ?>"
                                            data-nama="<?= e($aset['nama_barang']) ?>"
                                            data-stok="<?= $jumlahStok ?>"
                                            data-satuan="<?= e($satuan) ?>"
                                            data-harga="<?= (int)$hargaBeli ?>"
                                            <?= $stokHabis ? 'disabled title="Stok & nilai persediaan sudah habis (Rp 0). Edit item untuk menambah stok."' : 'title="Catat Pemakaian Bahan Habis Pakai"' ?>>
                                        <i class="bi bi-box-arrow-up-right me-1"></i><?= $stokHabis ? 'Stok Habis' : 'Catat Pemakaian' ?>
                                    </button>
                                    <?php endif; ?>
                                    <button type="button"
                                            class="btn btn-sm btn-brand-outline py-1 px-2 btn-edit-aset"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalAset"
                                            data-id="<?= (int)$aset['id_aset'] ?>"
                                            data-nama="<?= e($aset['nama_barang']) ?>"
                                            data-kategori="<?= e($aset['kategori']) ?>"
                                            data-stok="<?= $jumlahStok ?>"
                                            data-satuan="<?= e($satuan) ?>"
                                            data-tanggal="<?= e($aset['tanggal_pembelian'] ?? '') ?>"
                                            data-harga="<?= (float)$hargaBeli ?>"
                                            data-sumber="<?= e($aset['sumber_dana'] ?? '112') ?>"
                                            data-sisa="<?= (int)$nilaiSisa ?>"
                                            data-umur="<?= $umurEkonomis ?>"
                                            data-kondisi="<?= e($kondisi) ?>"
                                            title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="<?= BASE_URL ?>/admin/deleteAset/<?= (int)$aset['id_aset'] ?>"
                                          method="POST"
                                          onsubmit="return confirm('Hapus item \"<?= e($aset['nama_barang']) ?>\" secara permanen?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2 rounded-pill" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <?php if (!empty($asets)): ?>
                <tfoot>
                    <tr style="background-color: var(--color-cream); border-top: 2px solid var(--color-sand);">
                        <td colspan="7" class="fw-bold font-heading py-3 text-end" style="color: var(--color-heading);">
                            <i class="bi bi-sigma me-1"></i>Total Beban Penyusutan Bulanan (Peralatan Tetap):
                        </td>
                        <td class="fw-bold font-heading text-end py-3" style="color: var(--color-dark); font-size: 1.05rem;">
                            <?= format_rupiah($grandTotalDepresiasi) ?>
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
        </div><!-- /pane-aset -->

        <!-- TAB 2: DAFTAR UTANG USAHA (211) -->
        <div class="tab-pane fade <?= $isUtangTab ? 'show active' : '' ?>" id="pane-utang" role="tabpanel">
            <div class="card card-custom p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                    <h5 class="fw-bold font-heading mb-0" style="color: var(--color-heading);">
                        <i class="bi bi-receipt-cutoff me-2"></i>Daftar Utang Usaha (Akun 211)
                        <span class="badge rounded-pill ms-2" style="background-color: var(--color-slate-blue); color: #fff; font-size: 0.75rem;">
                            <?= count($utangs ?? []) ?> transaksi
                        </span>
                    </h5>
                    <span class="small font-body" style="color: var(--color-muted);">
                        Total Sisa Tagihan Belum Lunas: <strong style="color: #C62828;"><?= format_rupiah($totalSisaUtang) ?></strong>
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 font-body small">
                        <thead style="background-color: var(--color-cream); color: var(--color-heading);">
                            <tr>
                                <th class="py-3">Supplier / Barang</th>
                                <th class="py-3">Tgl Transaksi</th>
                                <th class="py-3">Jatuh Tempo</th>
                                <th class="py-3 text-end">Total Tagihan</th>
                                <th class="py-3 text-end">Sudah Dibayar</th>
                                <th class="py-3 text-end" style="color: #C62828;">Sisa Utang</th>
                                <th class="py-3 text-center">Status</th>
                                <th class="py-3 text-center no-print">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($utangs)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5" style="color: var(--color-muted);">
                                        <i class="bi bi-check2-circle fs-2 d-block mb-2"></i>
                                        Belum ada transaksi pembelian kredit (Utang Usaha 211).
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($utangs as $u):
                                    $statusU = $u['status'] ?? 'belum_lunas';
                                    $statusBadge = match($statusU) {
                                        'lunas'       => ['bg' => '#2E7D32', 'text' => 'Lunas'],
                                        'cicilan'     => ['bg' => '#D97706', 'text' => 'Cicilan'],
                                        default       => ['bg' => '#C62828', 'text' => 'Belum Lunas'],
                                    };
                                    $isOverdue = ($statusU !== 'lunas' && !empty($u['jatuh_tempo']) && $u['jatuh_tempo'] < date('Y-m-d'));
                                ?>
                                <tr>
                                    <td>
                                        <strong class="font-heading d-block" style="color: var(--color-heading);">
                                            <?= e($u['supplier']) ?>
                                        </strong>
                                        <small style="color: var(--color-muted);">
                                            <?= e($u['keterangan_barang']) ?> &middot; ID #<?= (int)$u['id_utang'] ?>
                                        </small>
                                    </td>
                                    <td style="color: var(--color-body-text);">
                                        <?= date('d/m/Y', strtotime($u['tanggal_transaksi'])) ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($u['jatuh_tempo'])): ?>
                                            <span class="<?= $isOverdue ? 'text-danger fw-bold' : '' ?>">
                                                <?= date('d/m/Y', strtotime($u['jatuh_tempo'])) ?>
                                            </span>
                                            <?php if ($isOverdue): ?>
                                                <span class="badge bg-danger ms-1" style="font-size: 0.65rem;">Jatuh Tempo</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span style="color: var(--color-muted);">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-bold font-heading" style="color: var(--color-heading);">
                                        <?= format_rupiah((float)$u['total_tagihan']) ?>
                                    </td>
                                    <td class="text-end" style="color: #2E7D32;">
                                        <?= format_rupiah((float)$u['jumlah_dibayar']) ?>
                                    </td>
                                    <td class="text-end fw-bold font-heading" style="color: <?= (float)$u['sisa_utang'] > 0 ? '#C62828' : '#2E7D32' ?>;">
                                        <?= format_rupiah((float)$u['sisa_utang']) ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill" style="background: <?= $statusBadge['bg'] ?>; color: #fff;">
                                            <?= $statusBadge['text'] ?>
                                        </span>
                                    </td>
                                    <td class="text-center no-print">
                                        <?php if ($statusU !== 'lunas' && (float)$u['sisa_utang'] > 0): ?>
                                            <button type="button"
                                                    class="btn btn-sm btn-brand-primary py-1 px-3 rounded-pill btn-bayar-utang"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalBayarUtang"
                                                    data-id="<?= (int)$u['id_utang'] ?>"
                                                    data-supplier="<?= e($u['supplier']) ?>"
                                                    data-barang="<?= e($u['keterangan_barang']) ?>"
                                                    data-total="<?= (float)$u['total_tagihan'] ?>"
                                                    data-sisa="<?= (float)$u['sisa_utang'] ?>">
                                                <i class="bi bi-wallet2 me-1"></i>Bayar / Lunasi
                                            </button>
                                        <?php else: ?>
                                            <span class="badge rounded-pill bg-light text-success border border-success-subtle px-3 py-1">
                                                <i class="bi bi-check-all me-1"></i>Selesai
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div><!-- /pane-utang -->
    </div><!-- /tab-content -->

</div>

<!-- Modal Tambah / Edit Aset & Persediaan -->
<div class="modal fade" id="modalAset" tabindex="-1" aria-labelledby="modalAsetLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <form id="formAset" action="<?= BASE_URL ?>/admin/storeAset" method="POST" style="display: contents;">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom" style="border-color: var(--color-sand) !important;">
                    <h5 class="modal-title font-heading fw-bold" id="modalAsetLabel" style="color: var(--color-heading);">
                        <i class="bi bi-plus-circle me-2" style="color: var(--color-dark);"></i>Tambah Aset / Persediaan
                    </h5>
                    <button type="button" class="btn-close" id="btnCloseAset" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4 font-body">
                    <div class="mb-3">
                        <label for="asetNama" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                            Nama Barang <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="asetNama" name="nama_barang"
                               placeholder="Contoh: Mesin Vacuum Cleaner / Sabun Lantai 5L" maxlength="100" required
                               style="border-color: var(--color-sand);">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="asetKategori" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="asetKategori" name="kategori" required style="border-color: var(--color-sand);">
                                <option value="alat_kebersihan" selected>Peralatan Tetap (alat_kebersihan)</option>
                                <option value="bahan_habis_pakai">Bahan Habis Pakai (bahan_habis_pakai)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="asetTanggal" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                Tanggal Pembelian <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control" id="asetTanggal" name="tanggal_pembelian"
                                   value="<?= date('Y-m-d') ?>" required style="border-color: var(--color-sand);">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="asetStok" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                Jumlah (Qty) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="asetStok" name="jumlah_stok"
                                   min="1" step="1" value="1" required style="border-color: var(--color-sand);">
                        </div>
                        <div class="col-md-4">
                            <label for="asetSatuan" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                Satuan
                            </label>
                            <input type="text" class="form-control" id="asetSatuan" name="satuan" list="satuanOptions"
                                   placeholder="Unit / Pcs / Jerigen" maxlength="30" style="border-color: var(--color-sand);">
                            <datalist id="satuanOptions">
                                <option value="Unit">
                                <option value="Pcs">
                                <option value="Jerigen">
                                <option value="Botol">
                                <option value="Pack">
                                <option value="Set">
                            </datalist>
                        </div>
                        <div class="col-md-4">
                            <label for="asetHargaBeli" id="labelHargaBeli" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                Harga Satuan (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="asetHargaBeli" name="harga_satuan"
                                   min="1" step="any" placeholder="100000" required style="border-color: var(--color-sand);">
                        </div>
                    </div>

                    <div class="rounded-3 p-3 small mb-3" style="background-color: var(--color-cream); border: 1.5px solid var(--color-sand);">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold" style="color: var(--color-heading);">Total Pembelian (Qty &times; Harga Satuan):</span>
                            <strong id="previewTotalPembelian" class="font-heading fs-6" style="color: var(--color-dark);">Rp 0</strong>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <!-- Nilai Sisa (khusus Peralatan Tetap) -->
                        <div class="col-md-6" id="wrapNilaiSisa">
                            <label for="asetNilaiSisa" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                Nilai Sisa / Unit (Rp)
                            </label>
                            <input type="number" class="form-control" id="asetNilaiSisa" name="nilai_sisa"
                                   min="0" step="1" value="0" style="border-color: var(--color-sand);">
                            <div class="form-text" style="font-size: 0.72rem; color: var(--color-muted);">
                                Default 0 jika tidak ada nilai sisa.
                            </div>
                        </div>

                        <!-- Umur Ekonomis (khusus Peralatan Tetap) -->
                        <div class="col-md-6" id="wrapUmurEkonomis">
                            <label for="asetUmur" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                Umur Ekonomis (Bulan) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="asetUmur" name="umur_ekonomis"
                                   min="1" step="1" placeholder="36" required style="border-color: var(--color-sand);">
                        </div>

                        <div class="col-md-12" id="wrapKondisi">
                            <label for="asetKondisi" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                Kondisi <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="asetKondisi" name="kondisi" required style="border-color: var(--color-sand);">
                                <option value="baik" selected>Baik</option>
                                <option value="perlu_service">Perlu Service</option>
                                <option value="rusak">Rusak</option>
                                <option value="habis">Habis</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="asetSumberDana" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                Sumber Dana Pembayaran <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="asetSumberDana" name="sumber_dana" required style="border-color: var(--color-sand);">
                                <option value="112" selected>112 - Kas Bank (<?= format_rupiah($saldoKasBank) ?>)</option>
                                <option value="111">111 - Kas Tunai / Kas Kecil (<?= format_rupiah($saldoKasTunai) ?>)</option>
                                <option value="211">211 - Utang Usaha (Kredit / Tempo)</option>
                            </select>
                            <div class="form-text" id="helpSumberDana" style="font-size: 0.72rem; color: var(--color-muted);">
                                Saldo kas berkurang jika Tunai/Bank, atau dicatat ke Utang Usaha jika Kredit.
                            </div>
                        </div>
                        <div class="col-md-6" id="wrapReferensi">
                            <label for="asetReferensi" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                No. Referensi / Bukti
                            </label>
                            <input type="text" class="form-control" id="asetReferensi" name="no_referensi"
                                   placeholder="Opsional (otomatis jika kosong)" maxlength="50"
                                   style="border-color: var(--color-sand);">
                        </div>
                    </div>

                    <!-- Field Tambahan Khusus Pembelian Kredit (211 - Utang Usaha) -->
                    <div id="wrapKreditFields" class="rounded-3 p-3 mb-3 d-none" style="background-color: #FFFBEB; border: 1.5px solid #FDE68A;">
                        <h6 class="fw-bold font-heading small mb-2" style="color: #92400E;">
                            <i class="bi bi-receipt me-1"></i>Detail Pembelian Kredit (Utang Usaha 211)
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="asetSupplier" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                    Nama Supplier / Vendor <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="asetSupplier" name="supplier"
                                       placeholder="Contoh: Toko Bersih Jaya / PT Maju" maxlength="150"
                                       style="border-color: var(--color-sand);">
                            </div>
                            <div class="col-md-6">
                                <label for="asetJatuhTempo" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                    Tanggal Jatuh Tempo
                                </label>
                                <input type="date" class="form-control" id="asetJatuhTempo" name="jatuh_tempo"
                                       style="border-color: var(--color-sand);">
                            </div>
                            <div class="col-md-6">
                                <label for="asetUangMuka" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                    Uang Muka / DP (Rp)
                                </label>
                                <input type="number" class="form-control" id="asetUangMuka" name="uang_muka"
                                       min="0" step="1" value="0" style="border-color: var(--color-sand);">
                                <div class="form-text" style="font-size: 0.7rem; color: var(--color-muted);">
                                    Isi 0 jika seluruhnya hutang (tanpa DP).
                                </div>
                            </div>
                            <div class="col-md-6 d-none" id="wrapKasDp">
                                <label for="asetSumberKasDp" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                    Sumber Kas untuk DP <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="asetSumberKasDp" name="sumber_kas_dp" style="border-color: var(--color-sand);">
                                    <option value="112" selected>112 - Kas Bank (<?= format_rupiah($saldoKasBank) ?>)</option>
                                    <option value="111">111 - Kas Tunai / Kas Kecil (<?= format_rupiah($saldoKasTunai) ?>)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="boxPreviewDepresiasi" class="rounded-3 p-3 small mb-2" style="background-color: var(--color-cream); border: 1px solid var(--color-sand);">
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="color: var(--color-muted);">Estimasi Penyusutan / Bulan:</span>
                            <strong id="previewDepresiasi" class="font-heading" style="color: #D97706;">Rp 0</strong>
                        </div>
                    </div>

                    <div id="boxInfoHabisPakai" class="rounded-3 p-3 small mb-2 d-none" style="background-color: #E0F2FE; border: 1px solid #BAE6FD; color: #0369A1;">
                        <i class="bi bi-info-circle me-1"></i>
                        Bahan habis pakai otomatis diset <strong>umur ekonomis = 0</strong> &amp; <strong>nilai sisa = 0</strong> (tidak dihitung depresiasi).
                        Gunakan tombol <strong>Catat Pemakaian</strong> pada tabel saat barang digunakan.
                    </div>

                    <div class="rounded-3 p-2 px-3 small" style="background-color: #F0FDF4; border: 1px solid #BBF7D0; color: #166534;">
                        <i class="bi bi-journal-check me-1"></i>
                        <span id="previewJurnalBeli">Jurnal otomatis: <strong>Dr. 121 Peralatan Kebersihan</strong> &rarr; <strong>Cr. 112 Kas Bank</strong></span>
                    </div>
                </div>

                <div class="modal-footer border-top" style="border-color: var(--color-sand) !important;">
                    <button type="button" class="btn btn-brand-outline btn-sm" id="btnBatalAset" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSubmitAset" class="btn btn-brand-primary btn-sm px-4">
                        <i class="bi bi-check-lg me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Catat Pemakaian Bahan Habis Pakai -->
<div class="modal fade" id="modalPemakaian" tabindex="-1" aria-labelledby="modalPemakaianLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form id="formPemakaian" action="" method="POST" style="display: contents;">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom" style="border-color: var(--color-sand) !important;">
                    <h5 class="modal-title font-heading fw-bold" id="modalPemakaianLabel" style="color: var(--color-heading);">
                        <i class="bi bi-box-arrow-up-right me-2 text-success"></i>Catat Pemakaian Bahan Habis Pakai
                    </h5>
                    <button type="button" class="btn-close" id="btnClosePemakaian" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4 font-body">
                    <div class="rounded-3 p-3 mb-3 small" style="background-color: var(--color-cream); border: 1px solid var(--color-sand);">
                        <div class="fw-bold font-heading mb-1" id="pemakaianNamaBarang" style="color: var(--color-heading);">-</div>
                        <div class="d-flex justify-content-between" style="color: var(--color-muted);">
                            <span>Stok Tersedia: <strong id="pemakaianStokTersedia" style="color: var(--color-heading);">0</strong> <span id="pemakaianSatuan">Unit</span></span>
                            <span>Nilai Tersisa: <strong id="pemakaianNilaiTersisa" style="color: var(--color-heading);">Rp 0</strong></span>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="pemakaianJumlahPakai" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                Jumlah Stok Terpakai
                            </label>
                            <input type="number" class="form-control" id="pemakaianJumlahPakai" name="jumlah_pakai"
                                   min="0" step="1" value="1" style="border-color: var(--color-sand);">
                            <div class="form-text" style="font-size: 0.72rem; color: var(--color-muted);">
                                Isi 0 jika hanya mencatat nominal nilai.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="pemakaianTanggal" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                Tanggal Pemakaian <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control" id="pemakaianTanggal" name="tanggal_pemakaian"
                                   value="<?= date('Y-m-d') ?>" required style="border-color: var(--color-sand);">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="pemakaianNominal" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                            Nominal Nilai Terpakai (Rp) <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control" id="pemakaianNominal" name="nominal_pemakaian"
                               min="1" step="1" placeholder="50000" required style="border-color: var(--color-sand);">
                        <div class="form-text" style="font-size: 0.72rem; color: var(--color-muted);">
                            Otomatis disarankan dari nilai rata-rata per unit, dapat disesuaikan manual.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="pemakaianKeterangan" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                            Keterangan (Opsional)
                        </label>
                        <input type="text" class="form-control" id="pemakaianKeterangan" name="keterangan"
                               placeholder="Contoh: Pemakaian rutin cleaning kos bulan ini" maxlength="150"
                               style="border-color: var(--color-sand);">
                    </div>

                    <div class="rounded-3 p-2 px-3 small" style="background-color: #F0FDF4; border: 1px solid #BBF7D0; color: #166534;">
                        <i class="bi bi-journal-check me-1"></i>
                        Jurnal otomatis: <strong>Dr. 512 Beban Perlengkapan Kebersihan</strong> &rarr; <strong>Cr. 114 Perlengkapan Kebersihan</strong>
                    </div>
                </div>

                <div class="modal-footer border-top" style="border-color: var(--color-sand) !important;">
                    <button type="button" class="btn btn-brand-outline btn-sm" id="btnBatalPemakaian" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm px-4 rounded-pill fw-bold">
                        <i class="bi bi-check-lg me-1"></i>Simpan &amp; Catat Jurnal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Bayar / Lunasi Utang Usaha -->
<div class="modal fade" id="modalBayarUtang" tabindex="-1" aria-labelledby="modalBayarUtangLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form id="formBayarUtang" action="" method="POST" style="display: contents;">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom" style="border-color: var(--color-sand) !important;">
                    <h5 class="modal-title font-heading fw-bold" id="modalBayarUtangLabel" style="color: var(--color-heading);">
                        <i class="bi bi-wallet2 me-2" style="color: var(--color-dark);"></i>Bayar / Lunasi Utang Usaha
                    </h5>
                    <button type="button" class="btn-close" id="btnCloseBayarUtang" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4 font-body">
                    <div class="rounded-3 p-3 mb-3 small" style="background-color: var(--color-cream); border: 1px solid var(--color-sand);">
                        <div class="fw-bold font-heading" id="utangSupplierLabel" style="color: var(--color-heading);">-</div>
                        <div class="mb-2" id="utangBarangLabel" style="color: var(--color-muted);">-</div>
                        <div class="d-flex justify-content-between pt-2 border-top" style="border-color: var(--color-sand) !important;">
                            <span style="color: var(--color-muted);">Total Tagihan: <strong id="utangTotalLabel" style="color: var(--color-heading);">Rp 0</strong></span>
                            <span style="color: #C62828;">Sisa Utang: <strong id="utangSisaLabel">Rp 0</strong></span>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="bayarTanggal" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                Tanggal Bayar <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control" id="bayarTanggal" name="tanggal_bayar"
                                   value="<?= date('Y-m-d') ?>" required style="border-color: var(--color-sand);">
                        </div>
                        <div class="col-md-6">
                            <label for="bayarSumberKas" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                                Sumber Dana Pelunasan <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="bayarSumberKas" name="sumber_kas" required style="border-color: var(--color-sand);">
                                <option value="112" selected>112 - Kas Bank (<?= format_rupiah($saldoKasBank) ?>)</option>
                                <option value="111">111 - Kas Tunai (<?= format_rupiah($saldoKasTunai) ?>)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="bayarNominal" class="form-label fw-bold font-heading small mb-0" style="color: var(--color-heading);">
                                Nominal Pembayaran (Rp) <span class="text-danger">*</span>
                            </label>
                            <button type="button" id="btnLunasiSemua" class="btn btn-sm btn-outline-success rounded-pill py-0 px-2" style="font-size: 0.72rem;">
                                <i class="bi bi-check2-all me-1"></i>Lunasi Semua
                            </button>
                        </div>
                        <input type="number" class="form-control" id="bayarNominal" name="nominal_bayar"
                               min="1" step="any" placeholder="Masukkan nominal pembayaran" required style="border-color: var(--color-sand);">
                        <div class="form-text" style="font-size: 0.72rem; color: var(--color-muted);">
                            Isi sebagian untuk cicilan, atau klik <strong>Lunasi Semua</strong> untuk melunasi seluruh sisa utang.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bayarKeterangan" class="form-label fw-bold font-heading small" style="color: var(--color-heading);">
                            Keterangan / No. Bukti
                        </label>
                        <input type="text" class="form-control" id="bayarKeterangan" name="keterangan"
                               placeholder="Contoh: Transfer Pelunasan Inv #001" maxlength="150"
                               style="border-color: var(--color-sand);">
                    </div>

                    <div class="rounded-3 p-2 px-3 small" style="background-color: #F0FDF4; border: 1px solid #BBF7D0; color: #166534;">
                        <i class="bi bi-journal-check me-1"></i>
                        <span id="previewJurnalBayar">Jurnal otomatis: <strong>Dr. 211 Utang Usaha</strong> &rarr; <strong>Cr. 112 Kas Bank</strong></span>
                    </div>
                </div>

                <div class="modal-footer border-top" style="border-color: var(--color-sand) !important;">
                    <button type="button" class="btn btn-brand-outline btn-sm" id="btnBatalBayarUtang" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brand-primary btn-sm px-4">
                        <i class="bi bi-check-lg me-1"></i>Simpan Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const formAset       = document.getElementById('formAset');
    const modalTitle     = document.getElementById('modalAsetLabel');
    const btnSubmit      = document.getElementById('btnSubmitAset');
    const inputNama      = document.getElementById('asetNama');
    const inputKategori  = document.getElementById('asetKategori');
    const inputTanggal   = document.getElementById('asetTanggal');
    const inputHarga       = document.getElementById('asetHargaBeli');
    const labelHarga       = document.getElementById('labelHargaBeli');
    const inputStok        = document.getElementById('asetStok');
    const inputSatuan      = document.getElementById('asetSatuan');
    const inputSisa        = document.getElementById('asetNilaiSisa');
    const inputUmur        = document.getElementById('asetUmur');
    const inputKondisi     = document.getElementById('asetKondisi');
    const inputSumberDana  = document.getElementById('asetSumberDana');
    const inputReferensi   = document.getElementById('asetReferensi');
    const wrapReferensi    = document.getElementById('wrapReferensi');
    const previewJurnalEl  = document.getElementById('previewJurnalBeli');
    const previewTotalEl   = document.getElementById('previewTotalPembelian');

    const wrapKreditFields = document.getElementById('wrapKreditFields');
    const inputSupplier    = document.getElementById('asetSupplier');
    const inputJatuhTempo  = document.getElementById('asetJatuhTempo');
    const inputUangMuka    = document.getElementById('asetUangMuka');
    const wrapKasDp        = document.getElementById('wrapKasDp');
    const inputSumberKasDp = document.getElementById('asetSumberKasDp');

    const wrapNilaiSisa        = document.getElementById('wrapNilaiSisa');
    const wrapUmurEkonomis     = document.getElementById('wrapUmurEkonomis');
    const boxPreviewDepresiasi = document.getElementById('boxPreviewDepresiasi');
    const boxInfoHabisPakai    = document.getElementById('boxInfoHabisPakai');
    const previewEl            = document.getElementById('previewDepresiasi');

    const storeUrl         = '<?= BASE_URL ?>/admin/storeAset';
    const updateBaseUrl    = '<?= BASE_URL ?>/admin/updateAset/';
    const pakaiBaseUrl     = '<?= BASE_URL ?>/admin/catatPemakaianAset/';
    const bayarUtangBase   = '<?= BASE_URL ?>/admin/bayarUtang/';
    const todayDate        = '<?= date('Y-m-d') ?>';

    function toggleKreditFields() {
        const isEdit    = formAset.action.indexOf(updateBaseUrl) === 0;
        const isKredit  = (inputSumberDana.value === '211');
        const showKredit = isKredit && !isEdit;

        if (showKredit) {
            wrapKreditFields.classList.remove('d-none');
            inputSupplier.disabled   = false;
            inputSupplier.required   = true;
            inputJatuhTempo.disabled = false;
            inputUangMuka.disabled   = false;

            const dpVal = parseFloat(inputUangMuka.value) || 0;
            if (dpVal > 0) {
                wrapKasDp.classList.remove('d-none');
                inputSumberKasDp.disabled = false;
            } else {
                wrapKasDp.classList.add('d-none');
                inputSumberKasDp.disabled = true;
            }
        } else {
            wrapKreditFields.classList.add('d-none');
            wrapKasDp.classList.add('d-none');
            inputSupplier.disabled    = true;
            inputSupplier.required    = false;
            inputJatuhTempo.disabled  = true;
            inputUangMuka.disabled    = true;
            inputSumberKasDp.disabled = true;
        }
        updatePreview();
    }

    function toggleKategoriFields() {
        const isAlat = inputKategori.value === 'alat_kebersihan';
        labelHarga.innerHTML = 'Harga Satuan (Rp) <span class="text-danger">*</span>';
        inputStok.disabled = false;
        inputStok.required = true;
        if (!inputStok.value || parseInt(inputStok.value, 10) < 1) inputStok.value = '1';

        if (isAlat) {
            wrapNilaiSisa.classList.remove('d-none');
            wrapUmurEkonomis.classList.remove('d-none');
            inputSisa.disabled = false;
            inputUmur.disabled = false;
            inputUmur.min = '1';
            inputUmur.required = true;
            if (inputUmur.value === '0') inputUmur.value = '';
            boxPreviewDepresiasi.classList.remove('d-none');
            boxInfoHabisPakai.classList.add('d-none');
        } else {
            wrapNilaiSisa.classList.add('d-none');
            wrapUmurEkonomis.classList.add('d-none');
            inputSisa.disabled = true;
            inputUmur.disabled = true;
            inputUmur.required = false;
            inputUmur.min = '0';
            inputSisa.value = '0';
            inputUmur.value = '0';
            boxPreviewDepresiasi.classList.add('d-none');
            boxInfoHabisPakai.classList.remove('d-none');
        }
        updatePreview();
    }

    function updatePreview() {
        const qty   = Math.max(1, parseInt(inputStok.value, 10) || 1);
        const harga = parseFloat(inputHarga.value) || 0;
        const sisa  = parseFloat(inputSisa.value) || 0;
        const umur  = parseInt(inputUmur.value, 10) || 0;
        const total = Math.round(qty * harga);

        if (previewTotalEl) {
            previewTotalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        if (inputKategori.value === 'alat_kebersihan' && umur >= 1 && harga > sisa) {
            const perBulan = Math.round((harga - sisa) / umur);
            previewEl.textContent = 'Rp ' + perBulan.toLocaleString('id-ID') + (qty > 1 ? ' / unit' : '');
        } else {
            previewEl.textContent = 'Rp 0';
        }

        const akunDebetLabel = inputKategori.value === 'alat_kebersihan'
            ? '121 Peralatan Kebersihan'
            : '114 Perlengkapan Kebersihan';

        if (previewJurnalEl) {
            if (inputSumberDana.value === '211') {
                const dp = Math.max(0, Math.round(parseFloat(inputUangMuka.value) || 0));
                const sisaUtang = Math.max(0, total - dp);
                const kasDpLbl  = inputSumberKasDp.value === '111' ? '111 Kas Tunai' : '112 Kas Bank';
                if (dp > 0) {
                    previewJurnalEl.innerHTML = 'Jurnal Kredit (' + ('Rp ' + total.toLocaleString('id-ID')) + '): <strong>Dr. ' + akunDebetLabel + '</strong> &rarr; <strong>Cr. ' + kasDpLbl + ' (Rp ' + dp.toLocaleString('id-ID') + ')</strong> + <strong>Cr. 211 Utang Usaha (Rp ' + sisaUtang.toLocaleString('id-ID') + ')</strong>';
                } else {
                    previewJurnalEl.innerHTML = 'Jurnal Kredit (' + ('Rp ' + total.toLocaleString('id-ID')) + '): <strong>Dr. ' + akunDebetLabel + '</strong> &rarr; <strong>Cr. 211 Utang Usaha</strong> (Kas tidak berkurang)';
                }
            } else {
                const akunKreditLabel = inputSumberDana.value === '111'
                    ? '111 Kas Tunai / Kas Kecil'
                    : '112 Kas Bank';
                previewJurnalEl.innerHTML = 'Jurnal otomatis (' + ('Rp ' + total.toLocaleString('id-ID')) + '): <strong>Dr. ' + akunDebetLabel + '</strong> &rarr; <strong>Cr. ' + akunKreditLabel + '</strong>';
            }
        }
    }

    inputKategori.addEventListener('change', toggleKategoriFields);
    inputSumberDana.addEventListener('change', toggleKreditFields);
    inputUangMuka.addEventListener('input', toggleKreditFields);
    inputSumberKasDp.addEventListener('change', updatePreview);
    [inputStok, inputHarga, inputSisa, inputUmur].forEach(el => {
        el.addEventListener('input', updatePreview);
        el.addEventListener('change', updatePreview);
    });
    toggleKategoriFields();
    toggleKreditFields();

    // Pastikan tombol Batal & Close selalu menutup modal dengan bersih
    const modalAsetEl = document.getElementById('modalAset');
    ['btnBatalAset', 'btnCloseAset'].forEach(id => {
        const el = document.getElementById(id);
        if (el && modalAsetEl && window.bootstrap) {
            el.addEventListener('click', function () {
                bootstrap.Modal.getOrCreateInstance(modalAsetEl).hide();
            });
        }
    });

    const modalPemakaianEl = document.getElementById('modalPemakaian');
    ['btnBatalPemakaian', 'btnClosePemakaian'].forEach(id => {
        const el = document.getElementById(id);
        if (el && modalPemakaianEl && window.bootstrap) {
            el.addEventListener('click', function () {
                bootstrap.Modal.getOrCreateInstance(modalPemakaianEl).hide();
            });
        }
    });

    const modalBayarUtangEl = document.getElementById('modalBayarUtang');
    ['btnBatalBayarUtang', 'btnCloseBayarUtang'].forEach(id => {
        const el = document.getElementById(id);
        if (el && modalBayarUtangEl && window.bootstrap) {
            el.addEventListener('click', function () {
                bootstrap.Modal.getOrCreateInstance(modalBayarUtangEl).hide();
            });
        }
    });

    // Reset modal ke mode Tambah
    document.getElementById('btnTambahAset').addEventListener('click', function () {
        formAset.action = storeUrl;
        modalTitle.innerHTML = '<i class="bi bi-plus-circle me-2" style="color: var(--color-dark);"></i>Tambah Aset / Persediaan';
        btnSubmit.innerHTML = '<i class="bi bi-check-lg me-1"></i>Simpan';
        inputNama.value = '';
        inputKategori.value = 'alat_kebersihan';
        inputTanggal.value = todayDate;
        inputHarga.value = '';
        inputStok.value = '1';
        inputStok.readOnly = false;
        inputSatuan.value = 'Unit';
        inputSisa.value = '0';
        inputUmur.value = '';
        inputKondisi.value = 'baik';
        inputSumberDana.value = '112';
        inputSumberDana.disabled = false;
        inputSupplier.value = '';
        inputJatuhTempo.value = '';
        inputUangMuka.value = '0';
        inputSumberKasDp.value = '112';
        inputReferensi.value = '';
        wrapReferensi.classList.remove('d-none');
        toggleKategoriFields();
        toggleKreditFields();
    });

    // Isi modal untuk mode Edit
    document.querySelectorAll('.btn-edit-aset').forEach(btn => {
        btn.addEventListener('click', function () {
            const d = this.dataset;
            const qty = Math.max(1, parseInt(d.stok, 10) || 1);
            const totalNilai = parseFloat(d.harga) || 0;
            const hargaSatuan = (d.kategori === 'alat_kebersihan')
                ? totalNilai
                : (qty > 0 ? Math.round((totalNilai / qty) * 100) / 100 : totalNilai);

            formAset.action = updateBaseUrl + d.id;
            modalTitle.innerHTML = '<i class="bi bi-pencil-square me-2" style="color: var(--color-dark);"></i>Edit Data Aset / Persediaan';
            btnSubmit.innerHTML = '<i class="bi bi-check-lg me-1"></i>Perbarui';
            inputNama.value = d.nama || '';
            inputKategori.value = d.kategori || 'alat_kebersihan';
            inputTanggal.value = d.tanggal || todayDate;
            inputStok.value = (d.kategori === 'alat_kebersihan') ? '1' : String(qty);
            inputStok.readOnly = (d.kategori === 'alat_kebersihan');
            inputSatuan.value = d.satuan || 'Unit';
            inputHarga.value = hargaSatuan || '';
            inputSisa.value = d.sisa || '0';
            inputUmur.value = d.umur || '0';
            inputKondisi.value = d.kondisi || 'baik';
            inputSumberDana.value = d.sumber || '112';
            // Jika pembelian awal adalah kredit (211), pertahankan sumber_dana agar jurnal pelunasan tetap utuh
            inputSumberDana.disabled = (d.sumber === '211');
            inputReferensi.value = '';
            wrapReferensi.classList.add('d-none');
            toggleKategoriFields();
            toggleKreditFields();
        });
    });

    // Modal Bayar / Lunasi Utang Usaha
    const formBayarUtang      = document.getElementById('formBayarUtang');
    const utangSupplierEl     = document.getElementById('utangSupplierLabel');
    const utangBarangEl       = document.getElementById('utangBarangLabel');
    const utangTotalEl        = document.getElementById('utangTotalLabel');
    const utangSisaEl         = document.getElementById('utangSisaLabel');
    const bayarTanggalEl      = document.getElementById('bayarTanggal');
    const bayarSumberKasEl    = document.getElementById('bayarSumberKas');
    const bayarNominalEl      = document.getElementById('bayarNominal');
    const bayarKeteranganEl   = document.getElementById('bayarKeterangan');
    const btnLunasiSemua      = document.getElementById('btnLunasiSemua');
    const previewJurnalBayar  = document.getElementById('previewJurnalBayar');

    let activeSisaUtang = 0;

    function updatePreviewBayarUtang() {
        if (!previewJurnalBayar) return;
        const kasLbl = bayarSumberKasEl.value === '111' ? '111 Kas Tunai' : '112 Kas Bank';
        const nom    = Math.round(parseFloat(bayarNominalEl.value) || 0);
        previewJurnalBayar.innerHTML = 'Jurnal otomatis (' + ('Rp ' + nom.toLocaleString('id-ID')) + '): <strong>Dr. 211 Utang Usaha</strong> &rarr; <strong>Cr. ' + kasLbl + '</strong>';
    }

    bayarSumberKasEl.addEventListener('change', updatePreviewBayarUtang);
    bayarNominalEl.addEventListener('input', updatePreviewBayarUtang);

    if (btnLunasiSemua) {
        btnLunasiSemua.addEventListener('click', function () {
            bayarNominalEl.value = activeSisaUtang;
            updatePreviewBayarUtang();
        });
    }

    document.querySelectorAll('.btn-bayar-utang').forEach(btn => {
        btn.addEventListener('click', function () {
            const d = this.dataset;
            const totalTagihan = parseFloat(d.total) || 0;
            activeSisaUtang    = parseFloat(d.sisa) || 0;

            formBayarUtang.action       = bayarUtangBase + d.id;
            utangSupplierEl.textContent = d.supplier || '-';
            utangBarangEl.textContent   = d.barang || '-';
            utangTotalEl.textContent    = 'Rp ' + totalTagihan.toLocaleString('id-ID');
            utangSisaEl.textContent     = 'Rp ' + activeSisaUtang.toLocaleString('id-ID');

            bayarTanggalEl.value    = todayDate;
            bayarSumberKasEl.value  = '112';
            bayarNominalEl.max      = activeSisaUtang;
            bayarNominalEl.value    = activeSisaUtang;
            bayarKeteranganEl.value = '';
            updatePreviewBayarUtang();
        });
    });

    // Modal Catat Pemakaian Bahan Habis Pakai
    const formPemakaian       = document.getElementById('formPemakaian');
    const pemakaianNama       = document.getElementById('pemakaianNamaBarang');
    const pemakaianStokEl     = document.getElementById('pemakaianStokTersedia');
    const pemakaianSatuanEl   = document.getElementById('pemakaianSatuan');
    const pemakaianNilaiEl    = document.getElementById('pemakaianNilaiTersisa');
    const pemakaianJumlahEl   = document.getElementById('pemakaianJumlahPakai');
    const pemakaianNominalEl  = document.getElementById('pemakaianNominal');
    const pemakaianTanggalEl  = document.getElementById('pemakaianTanggal');
    const pemakaianKetEl      = document.getElementById('pemakaianKeterangan');

    let activeStok = 0;
    let activeHarga = 0;

    function suggestNominalPemakaian() {
        const qty = parseInt(pemakaianJumlahEl.value, 10) || 0;
        if (activeStok > 0 && activeHarga > 0 && qty > 0) {
            pemakaianNominalEl.value = Math.round((activeHarga / activeStok) * qty);
        }
    }

    pemakaianJumlahEl.addEventListener('input', suggestNominalPemakaian);

    document.querySelectorAll('.btn-catat-pemakaian').forEach(btn => {
        btn.addEventListener('click', function () {
            const d = this.dataset;
            activeStok  = parseInt(d.stok, 10) || 0;
            activeHarga = parseFloat(d.harga) || 0;

            formPemakaian.action = pakaiBaseUrl + d.id;
            pemakaianNama.textContent = d.nama || '-';
            pemakaianStokEl.textContent = activeStok;
            if (pemakaianSatuanEl) pemakaianSatuanEl.textContent = d.satuan || 'Unit';
            pemakaianNilaiEl.textContent = 'Rp ' + activeHarga.toLocaleString('id-ID');

            pemakaianJumlahEl.max = activeStok;
            pemakaianJumlahEl.value = activeStok > 0 ? 1 : 0;
            pemakaianTanggalEl.value = todayDate;
            pemakaianKetEl.value = '';
            pemakaianNominalEl.value = '';
            suggestNominalPemakaian();
        });
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
