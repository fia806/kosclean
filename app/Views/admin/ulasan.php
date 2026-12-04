<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="container py-4 my-3">

    <!-- Header Halaman -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="display-6 font-heading mb-0" style="color:var(--color-heading);">
                <i class="bi bi-chat-square-quote-fill me-2" style="color:var(--color-slate-blue);"></i>Kelola Ulasan Pelanggan
            </h2>
            <p class="font-body small mb-0" style="color:var(--color-body-text);">
                Monitor, edit, dan kelola ulasan dari pelanggan yang telah menyelesaikan transaksi.
                Total: <strong><?= $total ?></strong> ulasan
                <?php if ($avgRating > 0): ?>
                | Rata-rata: <strong class="text-warning"><?= $avgRating ?> ⭐</strong>
                <?php endif; ?>
            </p>
        </div>
    </div>

    <!-- Notifikasi AJAX -->
    <div id="notif-ulasan" class="d-none mb-3"></div>

    <!-- Tabel Ulasan -->
    <div class="card card-custom p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 font-body" id="tabel-ulasan">
                <thead class="small" style="background-color:var(--color-cream);color:var(--color-heading);">
                    <tr>
                        <th class="py-3 ps-4" style="width:40px;">#</th>
                        <th class="py-3">Pelanggan</th>
                        <th class="py-3">Layanan</th>
                        <th class="py-3">Rating</th>
                        <th class="py-3">Ulasan</th>
                        <th class="py-3 text-center">Foto Before</th>
                        <th class="py-3 text-center">Foto After</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Tanggal</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    <?php foreach ($ulasanList as $u): ?>
                    <?php
                        $uid       = $u['id_testimoni'];
                        $namaP     = $u['nama_pelanggan'] ?? '—';
                        $teksU     = $u['ulasan'] ?? '';
                        $ratingU   = (int)($u['rating'] ?? 0);
                        $fBefore   = $u['foto_before'] ?? '';
                        $fAfter    = $u['foto_after'] ?? ($u['foto_testimoni'] ?? '');
                        $namaL     = $u['nama_layanan'] ?? '—';
                        $statusP   = $u['status_publikasi'] ?? 'tampilkan';
                    ?>
                    <tr id="row-ulasan-<?= $uid ?>">
                        <td class="ps-4 fw-bold" style="color:var(--color-muted);"><?= $uid ?></td>

                        <!-- Nama -->
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold font-heading"
                                     style="width:36px;height:36px;background:var(--gradient-primary);color:#fff;font-size:0.85rem;flex-shrink:0;">
                                    <?= mb_strtoupper(mb_substr($namaP, 0, 1)) ?>
                                </div>
                                <div>
                                    <span class="td-nama fw-semibold font-heading d-block" style="color:var(--color-heading);">
                                        <?= e($namaP) ?>
                                    </span>
                                    <?php if (!empty($u['pesanan_id'])): ?>
                                    <small class="text-muted"><?= e($u['pesanan_id']) ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>

                        <!-- Layanan -->
                        <td class="small" style="color:var(--color-body-text);max-width:120px;">
                            <span class="d-inline-block text-truncate" style="max-width:110px;" title="<?= e($namaL) ?>">
                                <?= e($namaL) ?>
                            </span>
                        </td>

                        <!-- Rating -->
                        <td class="td-rating">
                            <?php if ($ratingU > 0): ?>
                                <div class="d-flex gap-1">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?= $i <= $ratingU ? '-fill' : '' ?>"
                                           style="color:<?= $i <= $ratingU ? '#F59E0B' : '#D1D5DB' ?>;font-size:0.8rem;"></i>
                                    <?php endfor; ?>
                                </div>
                                <small class="text-muted">(<?= $ratingU ?>/5)</small>
                            <?php else: ?>
                                <span class="text-muted small">—</span>
                            <?php endif; ?>
                        </td>

                        <!-- Teks Ulasan -->
                        <td style="max-width:240px;">
                            <span class="td-teks d-inline-block text-truncate" style="max-width:230px;color:var(--color-body-text);"
                                  title="<?= e($teksU) ?>">
                                <?= e($teksU) ?>
                            </span>
                        </td>

                        <!-- Foto Before -->
                        <td class="text-center td-foto-before">
                            <?php if (!empty($fBefore)): ?>
                                <a href="<?= BASE_URL ?>/uploads/testimoni/<?= e($fBefore) ?>"
                                   data-bs-toggle="modal" data-bs-target="#modalFotoPreview"
                                   data-foto="<?= BASE_URL ?>/uploads/testimoni/<?= e($fBefore) ?>"
                                   data-label="Before — <?= e($namaP) ?>">
                                    <img src="<?= BASE_URL ?>/uploads/testimoni/<?= e($fBefore) ?>"
                                         class="rounded-3 border" style="width:50px;height:50px;object-fit:cover;"
                                         alt="Before" onerror="this.parentElement.innerHTML='<span class=\'text-muted small\'>—</span>'">
                                </a>
                            <?php else: ?>
                                <span class="text-muted small">—</span>
                            <?php endif; ?>
                        </td>

                        <!-- Foto After -->
                        <td class="text-center td-foto-after">
                            <?php if (!empty($fAfter)): ?>
                                <a href="<?= BASE_URL ?>/uploads/testimoni/<?= e($fAfter) ?>"
                                   data-bs-toggle="modal" data-bs-target="#modalFotoPreview"
                                   data-foto="<?= BASE_URL ?>/uploads/testimoni/<?= e($fAfter) ?>"
                                   data-label="After — <?= e($namaP) ?>">
                                    <img src="<?= BASE_URL ?>/uploads/testimoni/<?= e($fAfter) ?>"
                                         class="rounded-3 border" style="width:50px;height:50px;object-fit:cover;"
                                         alt="After" onerror="this.parentElement.innerHTML='<span class=\'text-muted small\'>—</span>'">
                                </a>
                            <?php else: ?>
                                <span class="text-muted small">—</span>
                            <?php endif; ?>
                        </td>

                        <!-- Status Publikasi -->
                        <td>
                            <?php if ($statusP === 'tampilkan'): ?>
                                <span class="badge rounded-pill" style="background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;font-size:0.72rem;">
                                    <i class="bi bi-eye me-1"></i>Tampil
                                </span>
                            <?php else: ?>
                                <span class="badge rounded-pill" style="background:#FEE2E2;color:#991B1B;border:1px solid #FECACA;font-size:0.72rem;">
                                    <i class="bi bi-eye-slash me-1"></i>Disembunyikan
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- Tanggal -->
                        <td style="color:var(--color-muted);white-space:nowrap;">
                            <i class="bi bi-clock me-1"></i><?= date('d M Y', strtotime($u['created_at'])) ?>
                        </td>

                        <!-- Aksi -->
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <button type="button"
                                        class="btn btn-sm btn-brand-outline py-1 px-2 btn-edit-ulasan"
                                        data-id="<?= $uid ?>"
                                        data-teks="<?= e($teksU) ?>"
                                        data-rating="<?= $ratingU ?>"
                                        data-status="<?= e($statusP) ?>"
                                        data-foto-before="<?= e($fBefore) ?>"
                                        data-foto-after="<?= e($fAfter) ?>">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                                <form action="<?= BASE_URL ?>/admin/ulasanDelete/<?= $uid ?>" method="POST"
                                      onsubmit="return confirm('Hapus ulasan dari <?= e($namaP) ?>? Tindakan tidak dapat dibatalkan.');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2 rounded-pill">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($ulasanList)): ?>
                    <tr>
                        <td colspan="10" class="text-center py-5" style="color:var(--color-muted);">
                            <i class="bi bi-chat-square-text fs-2 d-block mb-2"></i>
                            Belum ada ulasan dari pelanggan. Ulasan akan muncul di sini setelah pelanggan menyelesaikan transaksi dan mengisi form ulasan.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ============================================================
     MODAL EDIT ULASAN — AJAX
     ============================================================ -->
<div class="modal fade" id="modalEditUlasan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom" style="border-color:var(--color-sand)!important;">
                <h5 class="modal-title font-heading fw-bold" id="editUlasanLabel" style="color:var(--color-heading);">
                    <i class="bi bi-pencil-square me-1"></i>Edit Ulasan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small font-body">
                <!-- Alert inline -->
                <div id="edit-ulasan-alert" class="d-none mb-3 rounded-3 p-3 small"></div>

                <!-- Rating bintang interaktif -->
                <div class="mb-3">
                    <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Rating</label>
                    <div class="d-flex gap-2 align-items-center star-rating-group" id="eu_star_group">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="bi bi-star fs-4 star-btn" data-val="<?= $i ?>"
                           style="cursor:pointer;color:#D1D5DB;transition:color 0.15s;" title="<?= $i ?> bintang"></i>
                        <?php endfor; ?>
                        <input type="hidden" id="eu_rating" value="">
                        <button type="button" class="btn btn-sm btn-outline-secondary ms-2 py-0 px-2"
                                onclick="clearRating()" title="Hapus rating">
                            <i class="bi bi-x-circle"></i> Reset
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Teks Ulasan *</label>
                    <textarea id="eu_teks" class="form-control" rows="4" required></textarea>
                </div>

                <!-- Status Publikasi -->
                <div class="mb-3">
                    <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Status Tampilan</label>
                    <select id="eu_status" class="form-select">
                        <option value="tampilkan">✅ Tampilkan di Beranda</option>
                        <option value="sembunyikan">🚫 Sembunyikan</option>
                    </select>
                </div>

                <!-- Foto Before -->
                <div class="mb-3 p-3 rounded-3" style="background:var(--color-cream);border:1.5px solid var(--color-sand);">
                    <label class="form-label fw-bold font-heading mb-2" style="color:var(--color-heading);">
                        <i class="bi bi-image me-1"></i>Foto Before
                    </label>
                    <div id="preview_before_wrapper" class="mb-2">
                        <img id="preview_before" src="" alt="Before"
                             class="rounded-3 border" style="max-width:120px;max-height:90px;object-fit:cover;display:none;">
                        <span id="no_before" class="text-muted small">Belum ada foto</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <input type="file" id="eu_foto_before" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp" style="max-width:220px;">
                        <div class="form-check align-self-center">
                            <input class="form-check-input" type="checkbox" id="eu_hapus_before">
                            <label class="form-check-label text-danger small" for="eu_hapus_before">Hapus foto ini</label>
                        </div>
                    </div>
                </div>

                <!-- Foto After -->
                <div class="p-3 rounded-3" style="background:var(--color-cream);border:1.5px solid var(--color-sand);">
                    <label class="form-label fw-bold font-heading mb-2" style="color:var(--color-heading);">
                        <i class="bi bi-image-fill me-1"></i>Foto After
                    </label>
                    <div id="preview_after_wrapper" class="mb-2">
                        <img id="preview_after" src="" alt="After"
                             class="rounded-3 border" style="max-width:120px;max-height:90px;object-fit:cover;display:none;">
                        <span id="no_after" class="text-muted small">Belum ada foto</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <input type="file" id="eu_foto_after" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp" style="max-width:220px;">
                        <div class="form-check align-self-center">
                            <input class="form-check-input" type="checkbox" id="eu_hapus_after">
                            <label class="form-check-label text-danger small" for="eu_hapus_after">Hapus foto ini</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top" style="border-color:var(--color-sand)!important;">
                <button type="button" class="btn btn-brand-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btn-simpan-ulasan" class="btn btn-brand-primary btn-sm fw-bold">
                    <i class="bi bi-check2 me-1"></i>Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Preview Foto (Lightbox) -->
<div class="modal fade" id="modalFotoPreview" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow bg-dark">
            <div class="modal-header border-0 pb-0">
                <span class="text-white small font-heading" id="foto-preview-label"></span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-2 pb-4">
                <img id="foto-preview-img" src="" alt="" class="img-fluid rounded-3" style="max-height:80vh;">
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';
    const BASE_URL   = '<?= BASE_URL ?>';
    const CSRF_TOKEN = '<?= csrf_token() ?>';
    let currentEditId = null;

    // ── Lightbox foto ──────────────────────────────────────────────
    document.addEventListener('click', function (e) {
        const a = e.target.closest('[data-bs-target="#modalFotoPreview"]');
        if (a) {
            e.preventDefault();
            document.getElementById('foto-preview-img').src    = a.dataset.foto;
            document.getElementById('foto-preview-label').textContent = a.dataset.label || '';
        }
    });

    // ── Buka Modal Edit ────────────────────────────────────────────
    document.querySelectorAll('.btn-edit-ulasan').forEach(function (btn) {
        btn.addEventListener('click', function () {
            currentEditId = this.dataset.id;
            document.getElementById('editUlasanLabel').textContent = 'Edit Ulasan #' + currentEditId;
            document.getElementById('eu_teks').value  = this.dataset.teks;
            document.getElementById('eu_foto_before').value = '';
            document.getElementById('eu_foto_after').value  = '';
            document.getElementById('eu_hapus_before').checked = false;
            document.getElementById('eu_hapus_after').checked  = false;

            // Status
            const statusSel = document.getElementById('eu_status');
            statusSel.value = this.dataset.status || 'tampilkan';

            // Set rating
            const rating = parseInt(this.dataset.rating) || 0;
            document.getElementById('eu_rating').value = rating || '';
            renderStars(rating);

            const fotoBefore = this.dataset.fotoBefore;
            const fotoAfter  = this.dataset.fotoAfter;

            setPreview('before', fotoBefore ? BASE_URL + '/uploads/testimoni/' + fotoBefore : null);
            setPreview('after',  fotoAfter  ? BASE_URL + '/uploads/testimoni/' + fotoAfter  : null);

            hideAlert();
            const btn2 = document.getElementById('btn-simpan-ulasan');
            btn2.disabled = false;
            btn2.innerHTML = '<i class="bi bi-check2 me-1"></i>Simpan Perubahan';

            new bootstrap.Modal(document.getElementById('modalEditUlasan')).show();
        });
    });

    function setPreview(type, url) {
        const img  = document.getElementById('preview_' + type);
        const none = document.getElementById('no_' + type);
        if (url) {
            img.src = url;
            img.style.display = 'block';
            none.style.display = 'none';
        } else {
            img.src = '';
            img.style.display = 'none';
            none.style.display = 'inline';
        }
    }

    // Preview file yang dipilih
    document.getElementById('eu_foto_before').addEventListener('change', function () {
        if (this.files[0]) {
            const r = new FileReader();
            r.onload = e => setPreview('before', e.target.result);
            r.readAsDataURL(this.files[0]);
        }
    });
    document.getElementById('eu_foto_after').addEventListener('change', function () {
        if (this.files[0]) {
            const r = new FileReader();
            r.onload = e => setPreview('after', e.target.result);
            r.readAsDataURL(this.files[0]);
        }
    });

    // ── Rating Bintang Interaktif ──────────────────────────────────
    function renderStars(val) {
        document.querySelectorAll('#eu_star_group .star-btn').forEach(function (s) {
            const sv = parseInt(s.dataset.val);
            s.className = 'bi ' + (sv <= val ? 'bi-star-fill' : 'bi-star') + ' fs-4 star-btn';
            s.style.color = sv <= val ? '#F59E0B' : '#D1D5DB';
        });
    }
    document.querySelectorAll('#eu_star_group .star-btn').forEach(function (s) {
        s.addEventListener('click', function () {
            const v = parseInt(this.dataset.val);
            document.getElementById('eu_rating').value = v;
            renderStars(v);
        });
        s.addEventListener('mouseenter', function () { renderStars(parseInt(this.dataset.val)); });
        s.addEventListener('mouseleave', function () { renderStars(parseInt(document.getElementById('eu_rating').value) || 0); });
    });
    window.clearRating = function () {
        document.getElementById('eu_rating').value = '';
        renderStars(0);
    };

    // ── AJAX Simpan Edit ───────────────────────────────────────────
    document.getElementById('btn-simpan-ulasan').addEventListener('click', function () {
        if (!currentEditId) return;
        const teks   = document.getElementById('eu_teks').value.trim();
        const rating = document.getElementById('eu_rating').value;
        const status = document.getElementById('eu_status').value;

        if (!teks) {
            showAlert('danger', '<i class="bi bi-exclamation-triangle-fill me-1"></i>Teks ulasan wajib diisi.');
            return;
        }

        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';
        hideAlert();

        const fd = new FormData();
        fd.append('csrf_token',      CSRF_TOKEN);
        fd.append('teks_ulasan',     teks);
        fd.append('rating',          rating);
        fd.append('status_publikasi', status);
        if (document.getElementById('eu_hapus_before').checked) fd.append('hapus_foto_before', '1');
        if (document.getElementById('eu_hapus_after').checked)  fd.append('hapus_foto_after',  '1');
        const fb = document.getElementById('eu_foto_before');
        const fa = document.getElementById('eu_foto_after');
        if (fb.files[0]) fd.append('foto_before', fb.files[0]);
        if (fa.files[0]) fd.append('foto_after',  fa.files[0]);

        fetch(BASE_URL + '/admin/ulasanUpdate/' + currentEditId, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        })
        .then(r => r.json())
        .then(function (data) {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('modalEditUlasan')).hide();
                updateTableRow(data);
                showNotif('success', '<strong>Berhasil!</strong> Ulasan telah diperbarui.');
            } else {
                showAlert('danger', '<i class="bi bi-x-circle-fill me-1"></i>' + (data.message || 'Gagal menyimpan.'));
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Simpan Perubahan';
            }
        })
        .catch(function (err) {
            showAlert('danger', '<i class="bi bi-x-circle-fill me-1"></i>Koneksi gagal: ' + err.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Simpan Perubahan';
        });
    });

    // ── Update baris tabel ─────────────────────────────────────────
    function updateTableRow(d) {
        const row = document.getElementById('row-ulasan-' + d.id);
        if (!row) { location.reload(); return; }

        const tdTeks = row.querySelector('.td-teks');
        if (tdTeks) { tdTeks.textContent = d.teks_ulasan; tdTeks.setAttribute('title', d.teks_ulasan); }

        // Rating
        const tdRating = row.querySelector('.td-rating');
        if (tdRating) {
            if (d.rating) {
                let stars = '<div class="d-flex gap-1">';
                for (let i = 1; i <= 5; i++) {
                    stars += `<i class="bi bi-star${i <= d.rating ? '-fill' : ''}" style="color:${i <= d.rating ? '#F59E0B' : '#D1D5DB'};font-size:0.8rem;"></i>`;
                }
                stars += `</div><small class="text-muted">(${d.rating}/5)</small>`;
                tdRating.innerHTML = stars;
            } else {
                tdRating.innerHTML = '<span class="text-muted small">—</span>';
            }
        }

        // Foto Before
        const tdBefore = row.querySelector('.td-foto-before');
        if (tdBefore) {
            tdBefore.innerHTML = d.foto_before_url
                ? `<a href="${d.foto_before_url}" data-bs-toggle="modal" data-bs-target="#modalFotoPreview"
                      data-foto="${d.foto_before_url}" data-label="Before — ${d.nama_pelanggan}">
                      <img src="${d.foto_before_url}" class="rounded-3 border"
                           style="width:50px;height:50px;object-fit:cover;" alt="Before"></a>`
                : '<span class="text-muted small">—</span>';
        }

        // Foto After
        const tdAfter = row.querySelector('.td-foto-after');
        if (tdAfter) {
            tdAfter.innerHTML = d.foto_after_url
                ? `<a href="${d.foto_after_url}" data-bs-toggle="modal" data-bs-target="#modalFotoPreview"
                      data-foto="${d.foto_after_url}" data-label="After — ${d.nama_pelanggan}">
                      <img src="${d.foto_after_url}" class="rounded-3 border"
                           style="width:50px;height:50px;object-fit:cover;" alt="After"></a>`
                : '<span class="text-muted small">—</span>';
        }

        // Update data-* pada tombol edit
        const btnEdit = row.querySelector('.btn-edit-ulasan');
        if (btnEdit) {
            btnEdit.dataset.teks       = d.teks_ulasan;
            btnEdit.dataset.rating     = d.rating || 0;
            btnEdit.dataset.fotoBefore = d.foto_before || '';
            btnEdit.dataset.fotoAfter  = d.foto_after  || '';
        }

        row.style.transition = 'background-color 0.4s';
        row.style.backgroundColor = '#E8F5E9';
        setTimeout(() => { row.style.backgroundColor = ''; }, 1800);
    }

    function showAlert(type, msg) {
        const el = document.getElementById('edit-ulasan-alert');
        const c  = type === 'danger' ? { bg:'#FFEBEE', bd:'#EF9A9A', tx:'#B71C1C' } : { bg:'#E8F5E9', bd:'#A5D6A7', tx:'#1B5E20' };
        el.className = 'mb-3 rounded-3 p-3 small';
        el.style.cssText = `background:${c.bg};border:1.5px solid ${c.bd};color:${c.tx};display:block;`;
        el.innerHTML = msg;
    }
    function hideAlert() {
        const el = document.getElementById('edit-ulasan-alert');
        el.className = 'd-none mb-3'; el.innerHTML = ''; el.style = '';
    }
    function showNotif(type, msg) {
        const el = document.getElementById('notif-ulasan');
        const c  = { bg:'#E8F5E9', bd:'#A5D6A7', tx:'#1B5E20' };
        el.className = 'mb-3 rounded-3 p-3 small d-flex align-items-center gap-2';
        el.style.cssText = `background:${c.bg};border:1.5px solid ${c.bd};color:${c.tx};`;
        el.innerHTML = `<i class="bi bi-check-circle-fill"></i><span>${msg}</span>`;
        el.style.display = 'flex';
        setTimeout(() => { el.className = 'd-none mb-3'; el.innerHTML = ''; el.style = ''; }, 4500);
    }
})();
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
