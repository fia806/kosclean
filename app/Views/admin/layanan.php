<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="container py-4 my-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="display-6 font-heading mb-0" style="color: var(--color-heading);">Manajemen Paket Layanan</h2>
            <p class="font-body small mb-0" style="color: var(--color-body-text);">Kelola katalog layanan, tarif dasar, estimasi waktu pengerjaan, dan ikon gambar.</p>
        </div>
        <div>
            <button type="button" class="btn btn-brand-primary" data-bs-toggle="modal" data-bs-target="#modalTambahLayanan">
                <i class="bi bi-plus-circle me-1"></i>Tambah Layanan Baru
            </button>
        </div>
    </div>

    <!-- Notifikasi AJAX inline (muncul di atas tabel) -->
    <div id="notif-layanan" class="d-none mb-3"></div>

    <!-- Tabel Layanan -->
    <div class="card card-custom p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 font-body" id="tabel-layanan">
                <thead class="small" style="background-color: var(--color-cream); color: var(--color-heading);">
                    <tr>
                        <th class="py-3">ID</th>
                        <th class="py-3">Ikon</th>
                        <th class="py-3">Nama Layanan</th>
                        <th class="py-3">Deskripsi</th>
                        <th class="py-3">Harga Dasar</th>
                        <th class="py-3">Estimasi Waktu</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    <?php foreach ($layananList as $item): ?>
                        <tr id="row-layanan-<?= $item['id_layanan'] ?>">
                            <td><strong class="font-heading" style="color: var(--color-heading);"><?= $item['id_layanan'] ?></strong></td>
                            <td class="td-ikon">
                                <?php if (!empty($item['gambar_ikon'])): ?>
                                    <img src="<?= BASE_URL ?>/uploads/layanan/<?= e($item['gambar_ikon']) ?>"
                                         class="rounded-3 border layanan-ikon-img"
                                         style="width:44px;height:44px;object-fit:cover;"
                                         alt="Ikon <?= e($item['nama_layanan']) ?>"
                                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                    <div class="rounded-3 border layanan-ikon-placeholder"
                                         style="display:none;width:44px;height:44px;background-color:var(--color-cream);color:var(--color-dark);border-color:var(--color-sand)!important;align-items:center;justify-content:center;">
                                        <i class="bi bi-stars"></i>
                                    </div>
                                <?php else: ?>
                                    <div class="rounded-3 border layanan-ikon-placeholder"
                                         style="display:flex;width:44px;height:44px;background-color:var(--color-cream);color:var(--color-dark);border-color:var(--color-sand)!important;align-items:center;justify-content:center;">
                                        <i class="bi bi-stars"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="td-nama"><strong class="font-heading" style="color: var(--color-heading);"><?= e($item['nama_layanan']) ?></strong></td>
                            <td style="max-width:250px;">
                                <span class="td-deskripsi d-inline-block text-truncate" style="max-width:240px;color:var(--color-body-text);" title="<?= e($item['deskripsi']) ?>">
                                    <?= e($item['deskripsi']) ?>
                                </span>
                            </td>
                            <td class="td-harga fw-bold font-heading" style="color:var(--color-dark);"><?= format_rupiah($item['harga_dasar']) ?></td>
                            <td class="td-estimasi" style="color:var(--color-body-text);"><?= e($item['estimasi_waktu']) ?></td>
                            <td class="td-status">
                                <span class="badge px-3 py-1 rounded-pill font-heading"
                                      style="<?= $item['status_layanan'] === 'aktif' ? 'background-color:#2E7D32;color:#fff;' : 'background-color:var(--color-sand);color:var(--color-dark);' ?>">
                                    <?= ucfirst(e($item['status_layanan'])) ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button"
                                            class="btn btn-sm btn-brand-outline py-1 px-2 btn-edit-layanan"
                                            data-id="<?= $item['id_layanan'] ?>"
                                            data-nama="<?= e($item['nama_layanan']) ?>"
                                            data-deskripsi="<?= e($item['deskripsi']) ?>"
                                            data-harga="<?= (int)$item['harga_dasar'] ?>"
                                            data-estimasi="<?= e($item['estimasi_waktu']) ?>"
                                            data-status="<?= e($item['status_layanan']) ?>"
                                            data-gambar="<?= e($item['gambar_ikon'] ?? '') ?>">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <form action="<?= BASE_URL ?>/admin/layananDelete/<?= $item['id_layanan'] ?>" method="POST"
                                          onsubmit="return confirm('Hapus layanan ini secara permanen?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2 rounded-pill">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($layananList)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color:var(--color-muted);">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>Belum ada layanan. Tambah layanan baru.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ============================================================
     MODAL EDIT LAYANAN — AJAX Submit (tidak reload halaman)
     ============================================================ -->
<div class="modal fade" id="modalEditLayanan" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">

            <!-- Header -->
            <div class="modal-header border-bottom" style="border-color:var(--color-sand)!important;">
                <h5 class="modal-title font-heading fw-bold" id="modalEditLabel" style="color:var(--color-heading);">
                    Edit Layanan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <!-- Body -->
            <div class="modal-body small font-body">

                <!-- Alert inline di dalam modal -->
                <div id="edit-modal-alert" class="d-none mb-3 rounded-3 p-3 small"></div>

                <!-- Preview Ikon Saat Ini -->
                <div class="mb-3 text-center" id="previewIkonWrapper" style="display:none;">
                    <p class="fw-bold font-heading small mb-1" style="color:var(--color-heading);">Ikon Saat Ini:</p>
                    <img id="previewIkon" src="" alt="Ikon Layanan"
                         class="rounded-3 border shadow-sm"
                         style="width:80px;height:80px;object-fit:cover;border-color:var(--color-sand)!important;"
                         onerror="document.getElementById('previewIkonWrapper').style.display='none';">
                </div>

                <!-- Field Nama -->
                <div class="mb-3">
                    <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Nama Layanan *</label>
                    <input type="text" id="edit_nama_layanan" class="form-control" required placeholder="Nama layanan...">
                </div>

                <!-- Field Deskripsi -->
                <div class="mb-3">
                    <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Deskripsi *</label>
                    <textarea id="edit_deskripsi" class="form-control" rows="3" required placeholder="Deskripsi rinci layanan..."></textarea>
                </div>

                <!-- Harga & Estimasi -->
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Harga Dasar (Rp) *</label>
                        <input type="number" id="edit_harga_dasar" class="form-control" required min="0" placeholder="50000">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Estimasi Waktu *</label>
                        <input type="text" id="edit_estimasi_waktu" class="form-control" placeholder="Misal: 1 - 1.5 Jam" required>
                    </div>
                </div>

                <!-- Upload Ikon -->
                <div class="mb-3">
                    <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Ganti Ikon Gambar (Opsional)</label>
                    <input type="file" id="edit_gambar_ikon" class="form-control" accept=".jpg,.jpeg,.png">
                    <div class="form-text" style="font-size:0.72rem;color:var(--color-muted);">Maks 2MB, format JPG/PNG. Kosongkan jika tidak ingin mengganti.</div>
                </div>

                <!-- Status -->
                <div class="mb-3">
                    <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Status Layanan *</label>
                    <select id="edit_status_layanan" class="form-select">
                        <option value="aktif">Aktif (Tampil di Katalog)</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <!-- Footer — Tombol SIMPAN PERUBAHAN -->
            <div class="modal-footer border-top" style="border-color:var(--color-sand)!important;">
                <button type="button" class="btn btn-brand-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btn-simpan-perubahan" class="btn btn-brand-primary btn-sm fw-bold">
                    <i class="bi bi-check2 me-1"></i>Simpan Perubahan
                </button>
            </div>

        </div>
    </div>
</div>

<!-- ============================================================
     MODAL TAMBAH LAYANAN BARU
     ============================================================ -->
<div class="modal fade" id="modalTambahLayanan" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="<?= BASE_URL ?>/admin/layananStore" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom" style="border-color:var(--color-sand)!important;">
                    <h5 class="modal-title font-heading fw-bold" id="modalTambahLabel" style="color:var(--color-heading);">Tambah Layanan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small font-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Nama Layanan *</label>
                        <input type="text" name="nama_layanan" class="form-control" placeholder="Contoh: Pembersihan Kasur Tungau" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Deskripsi Rinci *</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Rincian bagian yang dibersihkan..." required></textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Harga Dasar (Rp) *</label>
                            <input type="number" name="harga_dasar" class="form-control" placeholder="50000" required min="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Estimasi Waktu *</label>
                            <input type="text" name="estimasi_waktu" class="form-control" placeholder="Contoh: 1.5 Jam" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Ikon Gambar (Opsional)</label>
                        <input type="file" name="gambar_ikon" class="form-control" accept=".jpg,.jpeg,.png">
                        <div class="form-text" style="font-size:0.72rem;color:var(--color-muted);">Maks 2MB, format JPG, PNG.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold font-heading" style="color:var(--color-heading);">Status Layanan *</label>
                        <select name="status_layanan" class="form-select">
                            <option value="aktif" selected>Aktif (Tampil di Katalog)</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top" style="border-color:var(--color-sand)!important;">
                    <button type="button" class="btn btn-brand-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brand-primary btn-sm fw-bold">
                        <i class="bi bi-plus-circle me-1"></i>Simpan Layanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    // ─── State: ID layanan yang sedang di-edit ───────────────────────────────
    let currentEditId = null;
    const BASE_URL    = '<?= BASE_URL ?>';
    const CSRF_TOKEN  = '<?= csrf_token() ?>';

    // ─── Helper: tampilkan alert di dalam modal ──────────────────────────────
    function showModalAlert(type, msg) {
        const el = document.getElementById('edit-modal-alert');
        const colors = {
            success : { bg: '#E8F5E9', border: '#A5D6A7', text: '#1B5E20' },
            danger  : { bg: '#FFEBEE', border: '#EF9A9A', text: '#B71C1C' },
            warning : { bg: '#FFF8E1', border: '#FFD54F', text: '#E65100' },
            info    : { bg: '#E3F2FD', border: '#90CAF9', text: '#0D47A1' },
        };
        const c = colors[type] || colors.info;
        el.className = 'mb-3 rounded-3 p-3 small';
        el.style.cssText = `background:${c.bg};border:1.5px solid ${c.border};color:${c.text};`;
        el.innerHTML = msg;
        el.style.display = 'block';
    }

    function hideModalAlert() {
        const el = document.getElementById('edit-modal-alert');
        el.className = 'd-none mb-3';
        el.innerHTML = '';
        el.style = '';
    }

    // ─── Helper: tampilkan notifikasi di atas tabel ──────────────────────────
    function showNotif(type, msg) {
        const el = document.getElementById('notif-layanan');
        el.className = 'mb-3 rounded-3 p-3 small d-flex align-items-center gap-2';
        const colors = {
            success: { bg: '#E8F5E9', border: '#A5D6A7', text: '#1B5E20', icon: 'bi-check-circle-fill' },
            danger : { bg: '#FFEBEE', border: '#EF9A9A', text: '#B71C1C', icon: 'bi-x-circle-fill' },
        };
        const c = colors[type] || colors.success;
        el.style.cssText = `background:${c.bg};border:1.5px solid ${c.border};color:${c.text};`;
        el.innerHTML = `<i class="bi ${c.icon}"></i><span>${msg}</span>`;
        el.style.display = 'flex';
        setTimeout(() => { el.className = 'd-none mb-3'; el.innerHTML = ''; el.style = ''; }, 4000);
    }

    // ─── Helper: update baris tabel setelah save sukses ─────────────────────
    function updateTableRow(d) {
        const row = document.getElementById('row-layanan-' + d.id_layanan);
        if (!row) { location.reload(); return; }

        // Nama
        const tdNama = row.querySelector('.td-nama strong');
        if (tdNama) tdNama.textContent = d.nama_layanan;

        // Deskripsi
        const tdDesk = row.querySelector('.td-deskripsi');
        if (tdDesk) { tdDesk.textContent = d.deskripsi; tdDesk.setAttribute('title', d.deskripsi); }

        // Harga
        const tdHarga = row.querySelector('.td-harga');
        if (tdHarga) {
            const h = parseFloat(d.harga_dasar);
            tdHarga.textContent = 'Rp ' + h.toLocaleString('id-ID');
        }

        // Estimasi
        const tdEst = row.querySelector('.td-estimasi');
        if (tdEst) tdEst.textContent = d.estimasi_waktu;

        // Status badge
        const tdStat = row.querySelector('.td-status .badge');
        if (tdStat) {
            tdStat.textContent = d.status_layanan.charAt(0).toUpperCase() + d.status_layanan.slice(1);
            tdStat.style.cssText = d.status_layanan === 'aktif'
                ? 'background-color:#2E7D32;color:#fff;'
                : 'background-color:var(--color-sand);color:var(--color-dark);';
        }

        // Ikon gambar
        const tdIkon = row.querySelector('.td-ikon');
        if (tdIkon) {
            if (d.gambar_url) {
                tdIkon.innerHTML = `
                    <img src="${d.gambar_url}" class="rounded-3 border layanan-ikon-img"
                         style="width:44px;height:44px;object-fit:cover;" alt="Ikon"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="rounded-3 border layanan-ikon-placeholder"
                         style="display:none;width:44px;height:44px;background-color:var(--color-cream);color:var(--color-dark);border-color:var(--color-sand)!important;align-items:center;justify-content:center;">
                        <i class="bi bi-stars"></i>
                    </div>`;
            } else {
                tdIkon.innerHTML = `
                    <div class="rounded-3 border layanan-ikon-placeholder"
                         style="display:flex;width:44px;height:44px;background-color:var(--color-cream);color:var(--color-dark);border-color:var(--color-sand)!important;align-items:center;justify-content:center;">
                        <i class="bi bi-stars"></i>
                    </div>`;
            }
        }

        // Update data-* pada tombol Edit agar klik berikutnya sudah ada data terbaru
        const btnEdit = row.querySelector('.btn-edit-layanan');
        if (btnEdit) {
            btnEdit.dataset.nama     = d.nama_layanan;
            btnEdit.dataset.deskripsi = d.deskripsi;
            btnEdit.dataset.harga    = d.harga_dasar;
            btnEdit.dataset.estimasi = d.estimasi_waktu;
            btnEdit.dataset.status   = d.status_layanan;
            btnEdit.dataset.gambar   = d.gambar_ikon || '';
        }

        // Animasi highlight singkat pada baris
        row.style.transition = 'background-color 0.4s';
        row.style.backgroundColor = '#E8F5E9';
        setTimeout(() => { row.style.backgroundColor = ''; }, 1800);
    }

    // ─── Buka modal Edit & isi form dari data-* ──────────────────────────────
    document.querySelectorAll('.btn-edit-layanan').forEach(function (btn) {
        btn.addEventListener('click', function () {
            currentEditId = this.dataset.id;

            document.getElementById('modalEditLabel').textContent  = 'Edit Layanan #' + currentEditId;
            document.getElementById('edit_nama_layanan').value     = this.dataset.nama;
            document.getElementById('edit_deskripsi').value        = this.dataset.deskripsi;
            document.getElementById('edit_harga_dasar').value      = this.dataset.harga;
            document.getElementById('edit_estimasi_waktu').value   = this.dataset.estimasi;
            document.getElementById('edit_status_layanan').value   = this.dataset.status;
            document.getElementById('edit_gambar_ikon').value      = '';

            // Reset alert
            hideModalAlert();

            // Reset tombol Simpan
            const btnSimpan = document.getElementById('btn-simpan-perubahan');
            btnSimpan.disabled = false;
            btnSimpan.innerHTML = '<i class="bi bi-check2 me-1"></i>Simpan Perubahan';

            // Preview ikon jika ada
            const gambar  = this.dataset.gambar;
            const wrapper = document.getElementById('previewIkonWrapper');
            const preview = document.getElementById('previewIkon');
            if (gambar) {
                preview.src = BASE_URL + '/uploads/layanan/' + gambar;
                wrapper.style.display = 'block';
            } else {
                wrapper.style.display = 'none';
                preview.src = '';
            }

            // Preview gambar baru saat dipilih
            document.getElementById('edit_gambar_ikon').onchange = function () {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        preview.src = e.target.result;
                        wrapper.style.display = 'block';
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            };

            new bootstrap.Modal(document.getElementById('modalEditLayanan')).show();
        });
    });

    // ─── Klik SIMPAN PERUBAHAN — AJAX submit via FormData ───────────────────
    document.getElementById('btn-simpan-perubahan').addEventListener('click', function () {
        if (!currentEditId) return;

        const nama     = document.getElementById('edit_nama_layanan').value.trim();
        const deskripsi = document.getElementById('edit_deskripsi').value.trim();
        const harga    = document.getElementById('edit_harga_dasar').value.trim();
        const estimasi = document.getElementById('edit_estimasi_waktu').value.trim();
        const status   = document.getElementById('edit_status_layanan').value;
        const fileInput = document.getElementById('edit_gambar_ikon');

        // Validasi frontend
        if (!nama || !deskripsi || !harga || !estimasi) {
            showModalAlert('danger', '<i class="bi bi-exclamation-triangle-fill me-1"></i>Semua field bertanda <strong>*</strong> wajib diisi.');
            return;
        }
        if (parseFloat(harga) <= 0) {
            showModalAlert('danger', '<i class="bi bi-exclamation-triangle-fill me-1"></i>Harga dasar harus lebih dari 0.');
            return;
        }

        // Loading state
        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';
        hideModalAlert();

        // Siapkan FormData (mendukung file upload)
        const formData = new FormData();
        formData.append('csrf_token',    CSRF_TOKEN);
        formData.append('nama_layanan',  nama);
        formData.append('deskripsi',     deskripsi);
        formData.append('harga_dasar',   harga);
        formData.append('estimasi_waktu', estimasi);
        formData.append('status_layanan', status);
        if (fileInput.files && fileInput.files[0]) {
            formData.append('gambar_ikon', fileInput.files[0]);
        }

        fetch(BASE_URL + '/admin/layananUpdate/' + currentEditId, {
            method  : 'POST',
            headers : { 'X-Requested-With': 'XMLHttpRequest' },
            body    : formData
        })
        .then(function (res) {
            return res.json().then(function (data) {
                return { status: res.status, data: data };
            });
        })
        .then(function ({ status, data }) {
            if (data.success) {
                // Tutup modal
                const modalEl = document.getElementById('modalEditLayanan');
                const modalInst = bootstrap.Modal.getInstance(modalEl);
                if (modalInst) modalInst.hide();

                // Update baris tabel tanpa reload
                updateTableRow(data);

                // Notifikasi sukses di atas tabel
                showNotif('success', '<strong>Berhasil!</strong> Data layanan <em>' + data.nama_layanan + '</em> telah diperbarui.');
            } else {
                showModalAlert('danger', '<i class="bi bi-x-circle-fill me-1"></i>' + (data.message || 'Gagal menyimpan perubahan.'));
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Simpan Perubahan';
            }
        })
        .catch(function (err) {
            showModalAlert('danger', '<i class="bi bi-x-circle-fill me-1"></i>Koneksi gagal: ' + err.message + '. Coba lagi.');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Simpan Perubahan';
        });
    });

})();
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
