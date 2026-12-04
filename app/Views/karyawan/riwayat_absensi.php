<?php require_once __DIR__ . '/../layouts/karyawan_header.php'; ?>

<div class="container py-4 my-3">

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge badge-mist mb-1"><i class="bi bi-person-workspace me-1"></i> Cleaner Portal</span>
            <h2 class="display-6 font-heading mb-0" style="color: var(--color-heading);">Riwayat Absensi Saya</h2>
            <p class="font-body small mb-0" style="color: var(--color-body-text);">
                Rekap kehadiran 30 hari terakhir — hanya tercatat saat Anda melakukan Clock-In.
            </p>
        </div>
        <div class="text-md-end">
            <span class="small font-body d-block" style="color: var(--color-muted);"><?= date('l, d F Y') ?></span>
            <strong class="font-heading" style="color: var(--color-dark);">
                <i class="bi bi-person-circle me-1"></i> <?= e($_SESSION['nama_lengkap']) ?>
            </strong>
        </div>
    </div>

    <!-- Stat Cards — hanya dihitung dari record DB yang nyata -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="card card-custom p-3 text-center h-100">
                <div class="fs-2 fw-bold font-heading" style="color: var(--color-slate-blue);"><?= $totalHadir ?></div>
                <div class="small font-body" style="color: var(--color-muted);">Hari Hadir (30 Hari)</div>
                <div class="mt-1" style="font-size: 0.7rem; color: var(--color-muted);">Clock-In tercatat</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card card-custom p-3 text-center h-100">
                <div class="fs-2 fw-bold font-heading" style="color: #2E7D32;"><?= $totalSelesai ?></div>
                <div class="small font-body" style="color: var(--color-muted);">Shift Selesai</div>
                <div class="mt-1" style="font-size: 0.7rem; color: var(--color-muted);">Clock-In + Clock-Out</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card card-custom p-3 text-center h-100">
                <div class="fs-2 fw-bold font-heading" style="color: #D97706;"><?= $totalAktif ?></div>
                <div class="small font-body" style="color: var(--color-muted);">Belum Clock-Out</div>
                <div class="mt-1" style="font-size: 0.7rem; color: var(--color-muted);">Masih aktif tercatat</div>
            </div>
        </div>
    </div>

    <!-- Tombol kembali -->
    <div class="mb-3">
        <a href="<?= BASE_URL ?>/karyawan" class="btn btn-brand-outline btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
        </a>
    </div>

    <!-- Tabel Riwayat Absensi -->
    <div class="card card-custom p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 font-body small">
                <thead style="background-color: var(--color-cream); color: var(--color-heading);">
                    <tr>
                        <th class="py-3 ps-4" style="width:40px;">#</th>
                        <th class="py-3">Tanggal</th>
                        <th class="py-3">Jam Masuk</th>
                        <th class="py-3">Jam Keluar</th>
                        <th class="py-3">Durasi Kerja</th>
                        <th class="py-3 text-center">Foto Masuk</th>
                        <th class="py-3 text-center">Foto Keluar</th>
                        <th class="py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($riwayatAbsensi)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color: var(--color-muted);">
                            <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                            <strong class="font-heading d-block mb-1" style="color: var(--color-heading);">Belum ada riwayat absensi</strong>
                            <span class="font-body small">Data absensi hanya tercatat saat Anda melakukan Clock-In dari Dashboard Cleaner.</span>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($riwayatAbsensi as $i => $absen): ?>
                    <?php
                        // Hitung durasi kerja
                        $durasi = '—';
                        if (!empty($absen['jam_masuk']) && !empty($absen['jam_keluar'])) {
                            $masuk  = strtotime($absen['tanggal'] . ' ' . $absen['jam_masuk']);
                            $keluar = strtotime($absen['tanggal'] . ' ' . $absen['jam_keluar']);
                            $selisihMenit = max(0, intdiv($keluar - $masuk, 60));
                            $jam   = intdiv($selisihMenit, 60);
                            $menit = $selisihMenit % 60;
                            $durasi = ($jam > 0 ? $jam . ' jam ' : '') . $menit . ' mnt';
                        }
                        $isToday = ($absen['tanggal'] === date('Y-m-d'));
                        $isOpen  = !empty($absen['jam_masuk']) && empty($absen['jam_keluar']);
                    ?>
                    <tr class="<?= $isToday ? 'table-warning' : '' ?>">
                        <td class="ps-4 fw-bold" style="color: var(--color-muted);"><?= $i + 1 ?></td>

                        <!-- Tanggal -->
                        <td>
                            <strong class="font-heading d-block" style="color: var(--color-heading);">
                                <?= date('d M Y', strtotime($absen['tanggal'])) ?>
                            </strong>
                            <span class="small" style="color: var(--color-muted);">
                                <?= date('l', strtotime($absen['tanggal'])) ?>
                            </span>
                            <?php if ($isToday): ?>
                                <span class="badge badge-mist ms-1" style="font-size: 0.65rem;">Hari Ini</span>
                            <?php endif; ?>
                        </td>

                        <!-- Jam Masuk -->
                        <td>
                            <span class="fw-semibold" style="color: #2E7D32;">
                                <i class="bi bi-box-arrow-in-right me-1"></i>
                                <?= !empty($absen['jam_masuk']) ? substr($absen['jam_masuk'], 0, 5) . ' WIB' : '—' ?>
                            </span>
                        </td>

                        <!-- Jam Keluar -->
                        <td>
                            <?php if (!empty($absen['jam_keluar'])): ?>
                                <span class="fw-semibold" style="color: #991B1B;">
                                    <i class="bi bi-box-arrow-right me-1"></i>
                                    <?= substr($absen['jam_keluar'], 0, 5) ?> WIB
                                </span>
                            <?php elseif ($isOpen && $isToday): ?>
                                <span class="badge rounded-pill" style="background:#DBEAFE;color:#1E40AF;border:1px solid #BFDBFE;font-size:0.72rem;">
                                    <i class="bi bi-activity me-1"></i>Sedang Bertugas
                                </span>
                            <?php else: ?>
                                <span class="text-muted small">
                                    <i class="bi bi-dash me-1"></i>Tidak tercatat
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- Durasi -->
                        <td><span class="font-body" style="color: var(--color-body-text);"><?= $durasi ?></span></td>

                        <!-- Foto Masuk -->
                        <td class="text-center">
                            <?php if (!empty($absen['foto_masuk'])): ?>
                                <a href="<?= BASE_URL ?>/uploads/absensi/<?= e($absen['foto_masuk']) ?>"
                                   target="_blank" title="Lihat foto masuk">
                                    <img src="<?= BASE_URL ?>/uploads/absensi/<?= e($absen['foto_masuk']) ?>"
                                         class="rounded-circle border shadow-sm"
                                         style="width:40px;height:40px;object-fit:cover;"
                                         alt="Foto Masuk"
                                         onerror="this.style.display='none'">
                                </a>
                            <?php else: ?>
                                <span class="text-muted small">—</span>
                            <?php endif; ?>
                        </td>

                        <!-- Foto Keluar -->
                        <td class="text-center">
                            <?php if (!empty($absen['foto_keluar'])): ?>
                                <a href="<?= BASE_URL ?>/uploads/absensi/<?= e($absen['foto_keluar']) ?>"
                                   target="_blank" title="Lihat foto keluar">
                                    <img src="<?= BASE_URL ?>/uploads/absensi/<?= e($absen['foto_keluar']) ?>"
                                         class="rounded-circle border shadow-sm"
                                         style="width:40px;height:40px;object-fit:cover;"
                                         alt="Foto Keluar"
                                         onerror="this.style.display='none'">
                                </a>
                            <?php else: ?>
                                <span class="text-muted small">—</span>
                            <?php endif; ?>
                        </td>

                        <!-- Status -->
                        <td class="text-center">
                            <?php if (($absen['status_presensi'] ?? '') === 'selesai_shift'): ?>
                                <span class="badge rounded-pill" style="background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;font-size:0.72rem;">
                                    <i class="bi bi-check-circle-fill me-1"></i>Selesai Shift
                                </span>
                            <?php elseif (($absen['status_presensi'] ?? '') === 'aktif_bekerja'): ?>
                                <span class="badge rounded-pill" style="background:#FEF3C7;color:#92400E;border:1px solid #FDE68A;font-size:0.72rem;">
                                    <i class="bi bi-clock me-1"></i>Belum Clock-Out
                                </span>
                            <?php else: ?>
                                <span class="badge rounded-pill" style="background:var(--color-cream);color:var(--color-dark);border:1px solid var(--color-sand);font-size:0.72rem;">
                                    <?= e($absen['status_presensi'] ?? 'Hadir') ?>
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

    <!-- Catatan sistem -->
    <div class="mt-3 p-3 rounded-3 small font-body" style="background:var(--color-cream);border:1.5px solid var(--color-sand);color:var(--color-muted);">
        <i class="bi bi-info-circle me-1"></i>
        Riwayat ini hanya menampilkan hari-hari saat Anda benar-benar melakukan <strong>Clock-In</strong>.
        Hari tanpa Clock-In tidak dicatat dan tidak mempengaruhi statistik.
    </div>

</div>

<?php require_once __DIR__ . '/../layouts/karyawan_footer.php'; ?>
