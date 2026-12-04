<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<!-- ─── Helper: waktu relatif ─────────────────────────────────────────── -->
<?php
function timeAgo(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)        return 'Baru saja';
    if ($diff < 3600)      return floor($diff / 60) . ' menit yang lalu';
    if ($diff < 86400)     return floor($diff / 3600) . ' jam yang lalu';
    if ($diff < 2592000)   return floor($diff / 86400) . ' hari yang lalu';
    if ($diff < 31536000)  return floor($diff / 2592000) . ' bulan yang lalu';
    return floor($diff / 31536000) . ' tahun yang lalu';
}
?>

<!-- ─── HERO SECTION ──────────────────────────────────────────────────── -->
<section class="hero-banner py-5 mb-0" style="border-radius:0 0 36px 36px;">
    <div class="container text-center py-3">
        <span class="badge hero-badge px-3 py-2 mb-3 font-body">
            <i class="bi bi-chat-square-quote-fill me-1"></i> Ulasan Nyata dari Pelanggan Kami
        </span>
        <h1 class="display-5 font-heading fw-bold mb-3">
            Apa Kata Mereka Tentang <span style="color:var(--color-cream);">KosClean?</span>
        </h1>
        <p class="lead mb-4" style="max-width:600px;margin:0 auto;">
            Kepuasan pelanggan adalah prioritas kami. Baca pengalaman nyata dari penghuni kos Semarang yang telah mempercayakan kebersihan kamarnya kepada kami.
        </p>

        <!-- Statistik rating -->
        <?php if ($avgRating > 0 && $total > 0): ?>
        <div class="d-flex justify-content-center align-items-center gap-3 mt-4 flex-wrap">
            <div class="d-flex align-items-center gap-2 px-4 py-2 rounded-pill"
                 style="background:rgba(255,255,255,0.12);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.2);">
                <div class="text-center">
                    <div class="font-heading fw-bold" style="font-size:2rem;color:#FAF1DC;line-height:1;"><?= $avgRating ?></div>
                    <div class="d-flex gap-1 justify-content-center mt-1">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star<?= $i <= round($avgRating) ? '-fill' : ($i - 0.5 <= $avgRating ? '-half' : '') ?>"
                               style="color:#F59E0B;font-size:0.9rem;"></i>
                        <?php endfor; ?>
                    </div>
                    <div class="small mt-1" style="color:rgba(250,241,220,0.75);">dari <?= $total ?> ulasan</div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ─── GRID ULASAN ───────────────────────────────────────────────────── -->
<section class="py-5">
    <div class="container">

        <?php if (empty($ulasanList)): ?>
        <div class="text-center py-5">
            <i class="bi bi-chat-square-text display-3 mb-3" style="color:var(--color-slate-blue);"></i>
            <p class="font-body" style="color:var(--color-muted);">Belum ada ulasan. Jadilah yang pertama!</p>
            <a href="<?= BASE_URL ?>/booking" class="btn btn-brand-primary mt-2">
                <i class="bi bi-stars me-1"></i>Pesan Sekarang
            </a>
        </div>
        <?php else: ?>

        <!-- Masonry-style grid — 3 kolom di desktop, 1 di mobile -->
        <div class="row g-4" id="ulasan-grid">
            <?php foreach ($ulasanList as $u): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card card-custom h-100 p-0 overflow-hidden ulasan-card">

                    <!-- Header Card (mirip Google Maps) -->
                    <div class="p-3 pb-0 d-flex align-items-start gap-3">
                        <!-- Avatar initial -->
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold font-heading flex-shrink-0"
                             style="width:46px;height:46px;background:var(--gradient-primary);color:#fff;font-size:1.1rem;">
                            <?= mb_strtoupper(mb_substr($u['nama_pelanggan'], 0, 1)) ?>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="font-heading fw-bold" style="color:var(--color-heading);font-size:0.95rem;">
                                <?= e($u['nama_pelanggan']) ?>
                            </div>
                            <!-- Rating bintang -->
                            <?php if (!empty($u['rating'])): ?>
                            <div class="d-flex align-items-center gap-1 mt-1">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi bi-star<?= $i <= $u['rating'] ? '-fill' : '' ?>"
                                       style="color:<?= $i <= $u['rating'] ? '#F59E0B' : '#D1D5DB' ?>;font-size:0.78rem;"></i>
                                <?php endfor; ?>
                                <span class="small fw-semibold ms-1" style="color:var(--color-muted);"><?= $u['rating'] ?>/5</span>
                            </div>
                            <?php endif; ?>
                            <!-- Waktu relatif -->
                            <div class="small mt-1" style="color:var(--color-muted);">
                                <i class="bi bi-clock me-1"></i><?= timeAgo($u['created_at']) ?>
                            </div>
                        </div>
                        <!-- Badge Google-Maps-style -->
                        <div class="flex-shrink-0">
                            <span class="badge rounded-pill px-2 py-1" style="background:var(--color-cream);color:var(--color-dark);border:1px solid var(--color-sand);font-size:0.68rem;">
                                <i class="bi bi-patch-check-fill me-1" style="color:var(--color-dark);"></i>Verified
                            </span>
                        </div>
                    </div>

                    <!-- Teks Ulasan -->
                    <div class="px-3 py-2">
                        <p class="font-body mb-0 ulasan-text" style="font-size:0.9rem;color:var(--color-body-text);line-height:1.6;">
                            <?php
                            $teks = $u['teks_ulasan'];
                            $maxLen = 160;
                            if (mb_strlen($teks) > $maxLen):
                            ?>
                                <span class="teks-short"><?= e(mb_substr($teks, 0, $maxLen)) ?>…
                                    <button class="btn btn-link btn-sm p-0 ms-1 toggle-teks"
                                            style="font-size:0.8rem;color:var(--color-dark);text-decoration:underline;vertical-align:baseline;">
                                        Baca selengkapnya
                                    </button>
                                </span>
                                <span class="teks-full" style="display:none;"><?= e($teks) ?>
                                    <button class="btn btn-link btn-sm p-0 ms-1 toggle-teks"
                                            style="font-size:0.8rem;color:var(--color-dark);text-decoration:underline;vertical-align:baseline;">
                                        Sembunyikan
                                    </button>
                                </span>
                            <?php else: ?>
                                <?= e($teks) ?>
                            <?php endif; ?>
                        </p>
                    </div>

                    <!-- Foto Before & After -->
                    <?php if (!empty($u['foto_before']) || !empty($u['foto_after'])): ?>
                    <div class="px-3 pb-3 mt-auto">
                        <div class="row g-2 mt-1">
                            <?php if (!empty($u['foto_before'])): ?>
                            <div class="col-6">
                                <div class="position-relative overflow-hidden rounded-3 foto-thumbnail"
                                     style="aspect-ratio:4/3;cursor:pointer;background:#000;"
                                     data-foto="<?= BASE_URL ?>/uploads/ulasan/<?= e($u['foto_before']) ?>"
                                     data-label="Sebelum Dibersihkan">
                                    <img src="<?= BASE_URL ?>/uploads/ulasan/<?= e($u['foto_before']) ?>"
                                         class="w-100 h-100" style="object-fit:cover;transition:transform 0.3s;"
                                         alt="Before" loading="lazy"
                                         onerror="this.closest('.foto-thumbnail').style.display='none'">
                                    <div class="position-absolute bottom-0 start-0 w-100 px-2 py-1"
                                         style="background:linear-gradient(transparent,rgba(0,0,0,0.6));border-radius:0 0 12px 12px;">
                                        <span class="badge bg-danger" style="font-size:0.65rem;">
                                            <i class="bi bi-camera me-1"></i>Before
                                        </span>
                                    </div>
                                    <div class="position-absolute top-50 start-50 translate-middle"
                                         style="opacity:0;transition:opacity 0.2s;" class="foto-zoom">
                                        <i class="bi bi-zoom-in text-white fs-4"></i>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($u['foto_after'])): ?>
                            <div class="col-6">
                                <div class="position-relative overflow-hidden rounded-3 foto-thumbnail"
                                     style="aspect-ratio:4/3;cursor:pointer;background:#000;"
                                     data-foto="<?= BASE_URL ?>/uploads/ulasan/<?= e($u['foto_after']) ?>"
                                     data-label="Setelah Dibersihkan">
                                    <img src="<?= BASE_URL ?>/uploads/ulasan/<?= e($u['foto_after']) ?>"
                                         class="w-100 h-100" style="object-fit:cover;transition:transform 0.3s;"
                                         alt="After" loading="lazy"
                                         onerror="this.closest('.foto-thumbnail').style.display='none'">
                                    <div class="position-absolute bottom-0 start-0 w-100 px-2 py-1"
                                         style="background:linear-gradient(transparent,rgba(0,0,0,0.6));border-radius:0 0 12px 12px;">
                                        <span class="badge bg-success" style="font-size:0.65rem;">
                                            <i class="bi bi-camera-fill me-1"></i>After
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- CTA Bawah -->
        <div class="text-center mt-5 pt-3">
            <p class="font-body" style="color:var(--color-muted);">Siap merasakan bersihnya kos Anda?</p>
            <a href="<?= BASE_URL ?>/booking" class="btn btn-brand-primary btn-lg px-5 shadow">
                <i class="bi bi-stars me-2"></i>Pesan Jasa Bersih Kos Sekarang
            </a>
        </div>
    </div>
</section>

<!-- ─── LIGHTBOX MODAL ─────────────────────────────────────────────────── -->
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:min(90vw,780px);">
        <div class="modal-content border-0 rounded-4 shadow-lg" style="background:#111;">
            <div class="modal-header border-0 py-2 px-3">
                <span class="text-white small font-heading" id="lightbox-label"></span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-2 pb-3 text-center">
                <img id="lightbox-img" src="" alt="" class="img-fluid rounded-3" style="max-height:80vh;">
            </div>
        </div>
    </div>
</div>

<style>
/* ── Hover efek pada thumbnail foto ── */
.foto-thumbnail:hover img { transform: scale(1.06); }
.foto-thumbnail:hover .foto-zoom { opacity: 1 !important; }

/* ── Card ulasan ── */
.ulasan-card { border-radius: 20px !important; }
.ulasan-card:hover { transform: translateY(-5px) !important; }
</style>

<script>
// ── Toggle "Baca selengkapnya" ──────────────────────────────────────────
document.querySelectorAll('.toggle-teks').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        const p     = this.closest('.ulasan-text');
        const short = p.querySelector('.teks-short');
        const full  = p.querySelector('.teks-full');
        const show  = short.style.display !== 'none';
        short.style.display = show ? 'none' : 'inline';
        full.style.display  = show ? 'inline' : 'none';
    });
});

// ── Lightbox foto ──────────────────────────────────────────────────────
document.querySelectorAll('.foto-thumbnail').forEach(function (el) {
    el.addEventListener('click', function () {
        document.getElementById('lightbox-img').src         = this.dataset.foto;
        document.getElementById('lightbox-label').textContent = this.dataset.label || '';
        new bootstrap.Modal(document.getElementById('lightboxModal')).show();
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

