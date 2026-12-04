<?php require_once __DIR__ . '/../layouts/karyawan_header.php'; ?>

<div class="container py-4 my-3">

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge badge-mist mb-1"><i class="bi bi-person-workspace me-1"></i> Cleaner Portal</span>
            <h2 class="display-6 font-heading mb-0" style="color: var(--color-heading);">Riwayat Tugas Saya</h2>
            <p class="font-body small mb-0" style="color: var(--color-body-text);">Semua penugasan pembersihan yang pernah dikerjakan.</p>
        </div>
        <div class="text-md-end">
            <span class="small font-body d-block" style="color: var(--color-muted);"><?= date('l, d F Y') ?></span>
            <strong class="font-heading" style="color: var(--color-dark);">
                <i class="bi bi-person-circle me-1"></i> <?= e($_SESSION['nama_lengkap']) ?>
            </strong>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card card-custom p-3 text-center h-100">
                <div class="fs-2 fw-bold font-heading" style="color: var(--color-slate-blue);"><?= $totalTugas ?></div>
                <div class="small font-body" style="color: var(--color-muted);">Total Tugas</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-custom p-3 text-center h-100">
                <div class="fs-2 fw-bold font-heading" style="color: #2E7D32;"><?= $totalSelesai ?></div>
                <div class="small font-body" style="color: var(--color-muted);">Selesai & Disetujui QC</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-custom p-3 text-center h-100">
                <div class="fs-2 fw-bold font-heading" style="color: #D97706;"><?= $totalMenungguQc ?></div>
                <div class="small font-body" style="color: var(--color-muted);">Menunggu QC</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-custom p-3 text-center h-100">
                <div class="fs-2 fw-bold font-heading" style="color: var(--color-dark);"><?= $totalProses ?></div>
                <div class="small font-body" style="color: var(--color-muted);">Sedang Proses</div>
            </div>
        </div>
    </div>

    <!-- Tombol kembali -->
    <div class="mb-3">
        <a href="<?= BASE_URL ?>/karyawan" class="btn btn-brand-outline btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
        </a>
    </div>

    <!-- Daftar Tugas -->
    <?php if (empty($semuaTugas)): ?>
        <div class="card card-custom p-5 text-center">
            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                 style="background-color: var(--color-cream); color: var(--color-dark); width: 72px; height: 72px; border: 2px solid var(--color-sand);">
                <i class="bi bi-clipboard2-x fs-2"></i>
            </div>
            <h5 class="font-heading" style="color: var(--color-heading);">Belum Ada Riwayat Tugas</h5>
            <p class="font-body small mb-0" style="color: var(--color-body-text);">Belum ada penugasan yang tercatat untuk akun Anda.</p>
        </div>
    <?php else: ?>
        <div class="card card-custom p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 font-body small">
                    <thead style="background-color: var(--color-cream); color: var(--color-heading);">
                        <tr>
                            <th class="py-3 ps-4">#</th>
                            <th class="py-3">Order / Layanan</th>
                            <th class="py-3">Pelanggan</th>
                            <th class="py-3">Jadwal</th>
                            <th class="py-3">Alamat</th>
                            <th class="py-3 text-center">Foto Before</th>
                            <th class="py-3 text-center">Foto After</th>
                            <th class="py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($semuaTugas as $i => $task): ?>
                        <?php
                            $badgeStyle = '';
                            $badgeIcon  = '';
                            switch ($task['status_tugas']) {
                                case 'ditugaskan':
                                    $badgeStyle = 'background:#FEF9C3;color:#854D0E;border:1px solid #FDE68A;';
                                    $badgeIcon  = 'bi-clipboard-check';
                                    break;
                                case 'proses':
                                    $badgeStyle = 'background:#DBEAFE;color:#1E40AF;border:1px solid #BFDBFE;';
                                    $badgeIcon  = 'bi-gear-wide-connected';
                                    break;
                                case 'menunggu_qc':
                                    $badgeStyle = 'background:#FEF3C7;color:#92400E;border:1px solid #FDE68A;';
                                    $badgeIcon  = 'bi-hourglass-split';
                                    break;
                                case 'selesai':
                                    $badgeStyle = 'background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;';
                                    $badgeIcon  = 'bi-check-circle-fill';
                                    break;
                                default:
                                    $badgeStyle = 'background:var(--color-cream);color:var(--color-dark);border:1px solid var(--color-sand);';
                                    $badgeIcon  = 'bi-question-circle';
                            }
                        ?>
                        <tr>
                            <td class="ps-4 fw-bold" style="color: var(--color-muted);"><?= $i + 1 ?></td>

                            <td>
                                <span class="badge badge-palette-cream small mb-1 d-block" style="font-size:0.68rem;">
                                    Order #<?= e($task['id_pesanan']) ?>
                                </span>
                                <strong class="font-heading" style="color: var(--color-heading);">
                                    <?= e($task['nama_layanan'] ?? '—') ?>
                                </strong>
                                <?php if (!empty($task['estimasi_waktu'])): ?>
                                    <small class="d-block" style="color: var(--color-muted);">
                                        <i class="bi bi-clock me-1"></i><?= e($task['estimasi_waktu']) ?>
                                    </small>
                                <?php endif; ?>
                            </td>

                            <td>
                                <strong class="d-block font-heading" style="color: var(--color-heading);">
                                    <?= e($task['nama_pelanggan'] ?? '—') ?>
                                </strong>
                                <?php if (!empty($task['telp_pelanggan'])): ?>
                                    <a href="tel:<?= e($task['telp_pelanggan']) ?>"
                                       class="small" style="color: var(--color-muted); text-decoration:none;">
                                        <i class="bi bi-telephone me-1"></i><?= e($task['telp_pelanggan']) ?>
                                    </a>
                                <?php endif; ?>
                            </td>

                            <td style="white-space: nowrap;">
                                <strong class="d-block font-heading" style="color: var(--color-heading);">
                                    <?= !empty($task['tanggal_jadwal']) ? date('d M Y', strtotime($task['tanggal_jadwal'])) : '—' ?>
                                </strong>
                                <small style="color: var(--color-muted);">
                                    <?= !empty($task['waktu_jadwal']) ? substr($task['waktu_jadwal'], 0, 5) . ' WIB' : '' ?>
                                </small>
                            </td>

                            <td style="max-width: 200px;">
                                <span class="d-inline-block text-truncate" style="max-width: 190px; color: var(--color-body-text);"
                                      title="<?= e($task['alamat_pembersihan'] ?? '') ?>">
                                    <?= e($task['alamat_pembersihan'] ?? '—') ?>
                                </span>
                                <?php if (!empty($task['patokan_lokasi'])): ?>
                                    <small class="d-block" style="color: var(--color-muted);">
                                        <i class="bi bi-signpost me-1"></i><?= e($task['patokan_lokasi']) ?>
                                    </small>
                                <?php endif; ?>
                            </td>

                            <!-- Foto Before -->
                            <td class="text-center">
                                <?php if (!empty($task['foto_sebelum'])): ?>
                                    <a href="<?= BASE_URL ?>/uploads/tasks/<?= e($task['foto_sebelum']) ?>"
                                       target="_blank" title="Foto Sebelum">
                                        <img src="<?= BASE_URL ?>/uploads/tasks/<?= e($task['foto_sebelum']) ?>"
                                             class="rounded-3 border shadow-sm"
                                             style="width:50px;height:50px;object-fit:cover;"
                                             alt="Before"
                                             onerror="this.style.display='none'">
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>

                            <!-- Foto After -->
                            <td class="text-center">
                                <?php if (!empty($task['foto_sesudah'])): ?>
                                    <a href="<?= BASE_URL ?>/uploads/tasks/<?= e($task['foto_sesudah']) ?>"
                                       target="_blank" title="Foto Sesudah">
                                        <img src="<?= BASE_URL ?>/uploads/tasks/<?= e($task['foto_sesudah']) ?>"
                                             class="rounded-3 border shadow-sm"
                                             style="width:50px;height:50px;object-fit:cover;"
                                             alt="After"
                                             onerror="this.style.display='none'">
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>

                            <!-- Status -->
                            <td class="text-center">
                                <span class="badge rounded-pill px-2 py-1" style="<?= $badgeStyle ?>font-size:0.72rem;">
                                    <i class="bi <?= $badgeIcon ?> me-1"></i>
                                    <?= ucfirst(str_replace('_', ' ', e($task['status_tugas']))) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layouts/karyawan_footer.php'; ?>
