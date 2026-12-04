<?php
/**
 * Class Admin
 * Controller Back-Office untuk Administrator & Akuntansi (Order QC, Layanan CRUD, Jurnal Umum, Laba/Rugi)
 */
class Admin extends Controller
{
    private PesananModel $pesananModel;
    private LayananModel $layananModel;
    private TugasKaryawanModel $tugasModel;
    private AccountingModel $accountingModel;
    private UserModel $userModel;
    private AbsensiModel $absensiModel;

    public function __construct()
    {
        require_role(['admin'], 'auth/login');
        $this->pesananModel    = $this->model('PesananModel');
        $this->layananModel    = $this->model('LayananModel');
        $this->tugasModel      = $this->model('TugasKaryawanModel');
        $this->accountingModel = $this->model('AccountingModel');
        $this->userModel       = $this->model('UserModel');
        $this->absensiModel    = $this->model('AbsensiModel');
    }

    /**
     * Dashboard Utama Admin
     */
    public function index()
    {
        // 1. Data Ringkasan Metrik
        $allOrders = $this->pesananModel->getAllWithDetails();
        $totalOrders = count($allOrders);
        $pendingOrders = count(array_filter($allOrders, fn($o) => in_array($o['status_pesanan'], ['menunggu_konfirmasi', 'menunggu_jadwal'])));
        $inProgressOrders = count(array_filter($allOrders, fn($o) => $o['status_pesanan'] === 'sedang_dikerjakan'));
        $completedOrders = count(array_filter($allOrders, fn($o) => $o['status_pesanan'] === 'selesai'));

        // 2. Data Grafik Omzet Bulanan dari Jurnal Detail (Akun Pendapatan)
        $chartData = $this->accountingModel->getMonthlyRevenueChartData();

        // 3. Pesanan Terbaru
        $recentOrders = array_slice($allOrders, 0, 5);

        $data = [
            'title'            => 'Admin Dashboard - KosClean',
            'totalOrders'      => $totalOrders,
            'pendingOrders'    => $pendingOrders,
            'inProgressOrders' => $inProgressOrders,
            'completedOrders'  => $completedOrders,
            'chartData'        => $chartData,
            'recentOrders'     => $recentOrders
        ];

        $this->view('admin/index', $data);
    }

    /**
     * Manajemen Pesanan (Order Management)
     */
    public function orders()
    {
        $statusFilter = $_GET['status'] ?? '';
        if (!empty($statusFilter)) {
            $orders = $this->pesananModel->getByStatusPesanan($statusFilter);
        } else {
            $orders = $this->pesananModel->getAllWithDetails();
        }

        // Ambil daftar cleaner untuk modal penugasan
        $cleaners = $this->userModel->getByRole('karyawan');

        $data = [
            'title'        => 'Manajemen Pesanan - KosClean',
            'orders'       => $orders,
            'cleaners'     => $cleaners,
            'statusFilter' => $statusFilter
        ];

        $this->view('admin/orders', $data);
    }

    /**
     * Detail Pesanan & Peninjauan Foto QC (Sebelum / Sesudah)
     */
    public function orderDetail($id_pesanan = null)
    {
        if (empty($id_pesanan)) {
            $this->redirect('admin/orders');
        }

        $pesanan = $this->pesananModel->getByIdWithDetails($id_pesanan);
        if (!$pesanan) {
            set_flash('danger', 'Pesanan tidak ditemukan.');
            $this->redirect('admin/orders');
        }

        // Ambil tugas cleaner dan foto QC
        $tugas = $this->tugasModel->getByPesananId($id_pesanan);
        $cleaners = $this->userModel->getByRole('karyawan');

        $data = [
            'title'    => 'Detail Pesanan #' . $id_pesanan,
            'pesanan'  => $pesanan,
            'tugas'    => $tugas,
            'cleaners' => $cleaners
        ];

        $this->view('admin/order_detail', $data);
    }

    /**
     * Tugaskan Cleaner ke Pesanan
     */
    public function assignCleaner()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
            $this->redirect('admin/orders');
        }

        $id_pesanan = trim($_POST['id_pesanan'] ?? '');
        $id_karyawan = (int)($_POST['id_karyawan'] ?? 0);

        if (!empty($id_pesanan) && !empty($id_karyawan)) {
            $this->tugasModel->assign($id_pesanan, $id_karyawan);
            // Ubah status pesanan ke 'menunggu_jadwal' jika sebelumnya masih 'menunggu_konfirmasi'
            $pesanan = $this->pesananModel->getByIdWithDetails($id_pesanan);
            if ($pesanan && $pesanan['status_pesanan'] === 'menunggu_konfirmasi') {
                $this->pesananModel->updateStatusPesanan($id_pesanan, 'menunggu_jadwal');
            }
            set_flash('success', 'Cleaner berhasil ditugaskan untuk pesanan #' . $id_pesanan);
        } else {
            set_flash('danger', 'Pilih cleaner yang valid.');
        }

        $this->redirect('admin/orderDetail/' . $id_pesanan);
    }

    /**
     * ACTION: "Selesaikan Pesanan"
     * 1. Ubah status pesanan -> 'selesai', status pembayaran -> 'lunas'
     * 2. Trigger insert otomatis ke tabel jurnal_umum dan jurnal_detail (Debet: Kas, Kredit: Pendapatan)
     */
    public function completeOrder($id_pesanan = null)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf() || empty($id_pesanan)) {
            $this->redirect('admin/orders');
        }

        $pesanan = $this->pesananModel->getByIdWithDetails($id_pesanan);
        if (!$pesanan) {
            set_flash('danger', 'Pesanan tidak ditemukan.');
            $this->redirect('admin/orders');
        }

        if ($pesanan['status_pesanan'] === 'selesai') {
            set_flash('info', 'Pesanan ini sudah berstatus selesai sebelumnya.');
            $this->redirect('admin/orderDetail/' . $id_pesanan);
        }

        // 1. Update status pesanan & pembayaran
        $this->pesananModel->updateStatusPesanan($id_pesanan, 'selesai');
        $this->tugasModel->completeTaskByPesananId($id_pesanan);

        // Jika pesanan belum lunas (misal metode tunai di lokasi), catat penerimaan kas terlebih dahulu
        if ($pesanan['status_pembayaran'] !== 'lunas') {
            $this->pesananModel->updateStatusPembayaran($id_pesanan, 'lunas');
            $this->accountingModel->recordUnearnedRevenue(
                $id_pesanan,
                (float)$pesanan['total_harga'],
                $pesanan['metode_pembayaran'],
                $_SESSION['user_id']
            );
        }

        // 2. TRIGGER AKUNTANSI 2: Pengakuan Pendapatan Jasa
        // Debet: Pendapatan Diterima di Muka (212) | Kredit: Pendapatan Jasa Kebersihan (411)
        $this->accountingModel->recordEarnedRevenue(
            $id_pesanan,
            (float)$pesanan['total_harga'],
            $_SESSION['user_id']
        );

        set_flash('success', "Pesanan #{$id_pesanan} berhasil diselesaikan! Pendapatan telah diakui dan dibukukan ke akun Pendapatan Jasa Kebersihan.");
        $this->redirect('admin/orderDetail/' . $id_pesanan);
    }

    /**
     * CRUD Layanan: Daftar Layanan
     */
    public function layanan()
    {
        $layananList = $this->layananModel->getAll();
        $data = [
            'title'       => 'Manajemen Layanan - KosClean',
            'layananList' => $layananList
        ];
        $this->view('admin/layanan', $data);
    }

    /**
     * Simpan / Tambah Layanan Baru
     */
    public function layananStore()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
            $this->redirect('admin/layanan');
        }

        $nama_layanan  = trim($_POST['nama_layanan'] ?? '');
        $deskripsi     = trim($_POST['deskripsi'] ?? '');
        $harga_dasar   = (float)($_POST['harga_dasar'] ?? 0);
        $estimasi_waktu= trim($_POST['estimasi_waktu'] ?? '');
        $status_layanan= trim($_POST['status_layanan'] ?? 'aktif');

        $gambar_ikon = null;
        if (!empty($_FILES['gambar_ikon']['name'])) {
            $upload = upload_file($_FILES['gambar_ikon'], __DIR__ . '/../../public/uploads/layanan', ['jpg', 'jpeg', 'png'], 2097152);
            if ($upload['success']) {
                $gambar_ikon = $upload['fileName'];
            }
        }

        $this->layananModel->create([
            'nama_layanan'  => $nama_layanan,
            'deskripsi'     => $deskripsi,
            'harga_dasar'   => $harga_dasar,
            'estimasi_waktu'=> $estimasi_waktu,
            'gambar_ikon'   => $gambar_ikon,
            'status_layanan'=> $status_layanan
        ]);

        set_flash('success', 'Layanan baru berhasil ditambahkan.');
        $this->redirect('admin/layanan');
    }

    /**
     * Update Layanan — mendukung form biasa (redirect) dan AJAX (JSON response)
     */
    public function layananUpdate($id_layanan = null)
    {
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
                  strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf() || empty($id_layanan)) {
            if ($isAjax) {
                $this->json(['success' => false, 'message' => 'Permintaan tidak valid atau token CSRF kadaluarsa.'], 403);
            }
            $this->redirect('admin/layanan');
        }

        $id_layanan    = (int)$id_layanan;
        $nama_layanan  = trim($_POST['nama_layanan'] ?? '');
        $deskripsi     = trim($_POST['deskripsi'] ?? '');
        $harga_dasar   = (float)($_POST['harga_dasar'] ?? 0);
        $estimasi_waktu = trim($_POST['estimasi_waktu'] ?? '');
        $status_layanan = trim($_POST['status_layanan'] ?? 'aktif');

        if (empty($nama_layanan) || empty($deskripsi) || $harga_dasar <= 0 || empty($estimasi_waktu)) {
            if ($isAjax) {
                $this->json(['success' => false, 'message' => 'Semua field wajib diisi dengan benar.'], 422);
            }
            set_flash('danger', 'Semua field wajib diisi.');
            $this->redirect('admin/layanan');
        }

        $updateData = [
            'nama_layanan'   => $nama_layanan,
            'deskripsi'      => $deskripsi,
            'harga_dasar'    => $harga_dasar,
            'estimasi_waktu' => $estimasi_waktu,
            'status_layanan' => $status_layanan,
        ];

        $newGambar = null;
        if (!empty($_FILES['gambar_ikon']['name']) && $_FILES['gambar_ikon']['error'] === UPLOAD_ERR_OK) {
            $upload = upload_file(
                $_FILES['gambar_ikon'],
                __DIR__ . '/../../public/uploads/layanan',
                ['jpg', 'jpeg', 'png'],
                2097152
            );
            if ($upload['success']) {
                $updateData['gambar_ikon'] = $upload['fileName'];
                $newGambar = $upload['fileName'];
            } elseif ($isAjax) {
                $this->json(['success' => false, 'message' => 'Upload gambar gagal: ' . ($upload['error'] ?? 'unknown')], 422);
            }
        }

        $ok = $this->layananModel->update($id_layanan, $updateData);

        if ($isAjax) {
            if ($ok) {
                // Ambil data terbaru dari DB untuk kembalikan ke view
                $updated = $this->layananModel->getById($id_layanan);
                $this->json([
                    'success'        => true,
                    'message'        => 'Data layanan berhasil diperbarui.',
                    'id_layanan'     => $id_layanan,
                    'nama_layanan'   => $updated['nama_layanan'],
                    'deskripsi'      => $updated['deskripsi'],
                    'harga_dasar'    => $updated['harga_dasar'],
                    'estimasi_waktu' => $updated['estimasi_waktu'],
                    'status_layanan' => $updated['status_layanan'],
                    'gambar_ikon'    => $updated['gambar_ikon'] ?? null,
                    'gambar_url'     => !empty($updated['gambar_ikon'])
                                        ? rtrim((defined('BASE_URL') ? BASE_URL : ''), '/') . '/uploads/layanan/' . $updated['gambar_ikon']
                                        : null,
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'Gagal menyimpan ke database. Coba lagi.'], 500);
            }
        }

        set_flash($ok ? 'success' : 'danger', $ok ? 'Data layanan berhasil diperbarui.' : 'Gagal menyimpan perubahan.');
        $this->redirect('admin/layanan');
    }

    /**
     * Hapus Layanan
     */
    public function layananDelete($id_layanan = null)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf() || empty($id_layanan)) {
            $this->redirect('admin/layanan');
        }

        $this->layananModel->delete((int)$id_layanan);
        set_flash('success', 'Layanan berhasil dihapus.');
        $this->redirect('admin/layanan');
    }

    /**
     * Accounting: Halaman Jurnal Umum & Form Input Pengeluaran
     */
    public function jurnal()
    {
        $startDate = $_GET['start'] ?? date('Y-m-01');
        $endDate   = $_GET['end'] ?? date('Y-m-d');

        $jurnals   = $this->accountingModel->getJurnalUmumWithDetails($startDate, $endDate);
        $bebanCoa  = $this->accountingModel->getCoaByKategori('Beban');
        $kasCoa    = $this->accountingModel->getCoaByKategori('Harta');

        $data = [
            'title'     => 'Jurnal Umum (Double-Entry) - KosClean',
            'jurnals'   => $jurnals,
            'bebanCoa'  => $bebanCoa,
            'kasCoa'    => $kasCoa,
            'startDate' => $startDate,
            'endDate'   => $endDate
        ];

        $this->view('admin/jurnal', $data);
    }

    /**
     * Accounting: Buku Besar (General Ledger) per Akun & Running Balance (/admin/bukuBesar)
     */
    public function bukuBesar()
    {
        $kodeAkun  = trim($_GET['akun'] ?? '111');
        $startDate = trim($_GET['start'] ?? date('Y-m-01'));
        $endDate   = trim($_GET['end'] ?? date('Y-m-d'));

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
            $startDate = date('Y-m-01');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            $endDate = date('Y-m-d');
        }

        $report = $this->accountingModel->getBukuBesar($kodeAkun, $startDate, $endDate);

        $data = [
            'title'      => 'Buku Besar (General Ledger) - KosClean',
            'report'     => $report,
            'formAction' => BASE_URL . '/admin/bukuBesar',
            'backUrl'    => BASE_URL . '/admin/jurnal',
            'backLabel'  => 'Kembali ke Jurnal Umum',
        ];

        $this->view('laporan/buku_besar', $data);
    }

    /**
     * Accounting: Simpan Transaksi Pengeluaran Manual (Gaji / Beban Operasional)
     * Controller insert ke jurnal_umum, lalu 2 baris ke jurnal_detail (Debet: Beban, Kredit: Kas)
     */
    public function jurnalStore()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
            $this->redirect('admin/jurnal');
        }

        $tanggal    = trim($_POST['tanggal_transaksi'] ?? date('Y-m-d'));
        $deskripsi  = trim($_POST['deskripsi'] ?? '');
        $referensi  = trim($_POST['referensi'] ?? 'MANUAL');
        $kodeBeban  = trim($_POST['kode_beban'] ?? '');
        $kodeKas    = trim($_POST['kode_kas'] ?? '111');
        $nominal    = (float)($_POST['nominal'] ?? 0);

        if (empty($deskripsi) || empty($kodeBeban) || empty($kodeKas) || $nominal <= 0) {
            set_flash('danger', 'Harap lengkapi semua field transaksi pengeluaran dengan benar.');
            $this->redirect('admin/jurnal');
        }

        $details = [
            [
                'kode_akun' => $kodeBeban,
                'posisi'    => 'Debet',
                'nominal'   => $nominal
            ],
            [
                'kode_akun' => $kodeKas,
                'posisi'    => 'Kredit',
                'nominal'   => $nominal
            ]
        ];

        $res = $this->accountingModel->createJurnalEntry(
            $tanggal,
            $deskripsi,
            $referensi,
            $_SESSION['user_id'],
            $details
        );

        if ($res) {
            set_flash('success', 'Transaksi pengeluaran berhasil dibukukan secara seimbang ke Jurnal Umum.');
        } else {
            set_flash('danger', 'Gagal membukukan transaksi ke Jurnal Umum.');
        }

        $this->redirect('admin/jurnal');
    }

    /**
     * Accounting: Laporan Laba / Rugi
     */
    public function labaRugi()
    {
        $startDate = $_GET['start'] ?? date('Y-m-01');
        $endDate   = $_GET['end'] ?? date('Y-m-t');

        $report = $this->accountingModel->getLabaRugiReport($startDate, $endDate);

        $data = [
            'title'  => 'Laporan Laba / Rugi - KosClean',
            'report' => $report
        ];

        $this->view('admin/laba_rugi', $data);
    }

    /**
     * Rekapitulasi Presensi Cleaner Harian (Jam Masuk, Jam Pulang, Foto Selfie Kantor)
     */
    public function absensi()
    {
        $selectedDate = $_GET['tanggal'] ?? date('Y-m-d');
        $attendanceList = $this->absensiModel->getAllWithKaryawan($selectedDate);
        $summary = $this->absensiModel->getDailySummary($selectedDate);

        $data = [
            'title'          => 'Rekapitulasi Presensi Cleaner - KosClean',
            'selectedDate'   => $selectedDate,
            'attendanceList' => $attendanceList,
            'summary'        => $summary
        ];

        $this->view('admin/absensi', $data);
    }

    // ================================================================
    // MODUL ULASAN PELANGGAN — CRUD Admin (data dari tabel testimoni)
    // ================================================================

    /** Daftar semua ulasan dari pelanggan */
    public function ulasan()
    {
        $model = $this->model('TestimoniModel');
        $data = [
            'title'      => 'Kelola Ulasan Pelanggan - KosClean',
            'ulasanList' => $model->getAllForAdmin(),
            'avgRating'  => $model->avgRatingAll(),
            'total'      => $model->countAll(),
        ];
        $this->view('admin/ulasan', $data);
    }

    /** Simpan ulasan baru oleh admin */
    public function ulasanStore()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
            $this->redirect('admin/ulasan');
        }
        $model  = $this->model('TestimoniModel');
        $teks   = trim($_POST['teks_ulasan'] ?? '');
        $rating = !empty($_POST['rating']) ? (int)$_POST['rating'] : null;
        $uploadDir = __DIR__ . '/../../public/uploads/testimoni';

        if (empty($teks)) {
            set_flash('danger', 'Teks ulasan wajib diisi.');
            $this->redirect('admin/ulasan');
        }

        // Admin tidak wajib punya id_pesanan — simpan sebagai ulasan manual
        // Gunakan id_pelanggan = 0 (penanda ulasan manual oleh admin)
        $fotoBefore = null;
        $fotoAfter  = null;
        if (!empty($_FILES['foto_before']['name']) && $_FILES['foto_before']['error'] === UPLOAD_ERR_OK) {
            $up = upload_file($_FILES['foto_before'], $uploadDir, ['jpg','jpeg','png','webp'], 3145728);
            if ($up['success']) $fotoBefore = $up['fileName'];
        }
        if (!empty($_FILES['foto_after']['name']) && $_FILES['foto_after']['error'] === UPLOAD_ERR_OK) {
            $up = upload_file($_FILES['foto_after'], $uploadDir, ['jpg','jpeg','png','webp'], 3145728);
            if ($up['success']) $fotoAfter = $up['fileName'];
        }

        // Simpan sebagai testimoni manual (id_pesanan dari input admin, id_pelanggan 0)
        $namaPelanggan = trim($_POST['nama_pelanggan'] ?? 'Pelanggan');
        $id_pesanan    = trim($_POST['id_pesanan'] ?? 'MANUAL-' . date('YmdHis'));

        // Insert langsung via raw query karena create() butuh id_pesanan valid
        $db = Database::getInstance();
        $db->query("INSERT INTO testimoni
                        (id_pesanan, id_pelanggan, rating, ulasan, foto_testimoni, foto_before, foto_after, status_publikasi)
                    VALUES
                        (:id_pesanan, :id_pelanggan, :rating, :ulasan, :foto_testimoni, :foto_before, :foto_after, 'tampilkan')");
        $db->bind(':id_pesanan',     $id_pesanan);
        $db->bind(':id_pelanggan',   0);
        $db->bind(':rating',         $rating);
        $db->bind(':ulasan',         $teks);
        $db->bind(':foto_testimoni', $fotoAfter ?? $fotoBefore);
        $db->bind(':foto_before',    $fotoBefore);
        $db->bind(':foto_after',     $fotoAfter);
        $db->execute();

        set_flash('success', 'Ulasan baru berhasil ditambahkan.');
        $this->redirect('admin/ulasan');
    }

    /** Update ulasan — AJAX + fallback form biasa */
    public function ulasanUpdate($id = null)
    {
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
                  strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf() || empty($id)) {
            if ($isAjax) $this->json(['success' => false, 'message' => 'Request tidak valid.'], 403);
            $this->redirect('admin/ulasan');
        }

        $id    = (int)$id;
        $model = $this->model('TestimoniModel');
        $existing = $model->getByIdTestimoni($id);

        if (!$existing) {
            if ($isAjax) $this->json(['success' => false, 'message' => 'Ulasan tidak ditemukan.'], 404);
            $this->redirect('admin/ulasan');
        }

        $teks   = trim($_POST['teks_ulasan'] ?? '');
        $rating = !empty($_POST['rating']) ? (int)$_POST['rating'] : null;
        $status = in_array($_POST['status_publikasi'] ?? '', ['tampilkan','sembunyikan'])
                  ? $_POST['status_publikasi'] : ($existing['status_publikasi'] ?? 'tampilkan');

        if (empty($teks)) {
            if ($isAjax) $this->json(['success' => false, 'message' => 'Teks ulasan wajib diisi.'], 422);
            set_flash('danger', 'Teks ulasan wajib diisi.');
            $this->redirect('admin/ulasan');
        }

        $uploadDir  = __DIR__ . '/../../public/uploads/testimoni';
        $updateData = ['ulasan' => $teks, 'rating' => $rating, 'status_publikasi' => $status];

        if (!empty($_POST['hapus_foto_before'])) {
            if (!empty($existing['foto_before'])) @unlink($uploadDir . '/' . $existing['foto_before']);
            $updateData['foto_before'] = null;
        }
        if (!empty($_POST['hapus_foto_after'])) {
            if (!empty($existing['foto_after'])) @unlink($uploadDir . '/' . $existing['foto_after']);
            $updateData['foto_after']     = null;
            $updateData['foto_testimoni'] = null;
        }

        if (!empty($_FILES['foto_before']['name']) && $_FILES['foto_before']['error'] === UPLOAD_ERR_OK) {
            $up = upload_file($_FILES['foto_before'], $uploadDir, ['jpg','jpeg','png','webp'], 3145728);
            if ($up['success']) {
                if (!empty($existing['foto_before'])) @unlink($uploadDir . '/' . $existing['foto_before']);
                $updateData['foto_before'] = $up['fileName'];
            }
        }
        if (!empty($_FILES['foto_after']['name']) && $_FILES['foto_after']['error'] === UPLOAD_ERR_OK) {
            $up = upload_file($_FILES['foto_after'], $uploadDir, ['jpg','jpeg','png','webp'], 3145728);
            if ($up['success']) {
                if (!empty($existing['foto_after'])) @unlink($uploadDir . '/' . $existing['foto_after']);
                $updateData['foto_after']     = $up['fileName'];
                $updateData['foto_testimoni'] = $up['fileName']; // sync kolom lama
            }
        }

        $ok      = $model->updateByAdmin($id, $updateData);
        $updated = $model->getByIdTestimoni($id);
        $baseUrl = defined('BASE_URL') ? BASE_URL : '';

        if ($isAjax) {
            $this->json($ok ? [
                'success'         => true,
                'message'         => 'Ulasan berhasil diperbarui.',
                'id'              => $id,
                'nama_pelanggan'  => $updated['nama_pelanggan'],
                'teks_ulasan'     => $updated['ulasan'],
                'rating'          => $updated['rating'],
                'foto_before'     => $updated['foto_before'],
                'foto_after'      => $updated['foto_after'],
                'foto_before_url' => $updated['foto_before'] ? $baseUrl.'/uploads/testimoni/'.$updated['foto_before'] : null,
                'foto_after_url'  => $updated['foto_after']  ? $baseUrl.'/uploads/testimoni/'.$updated['foto_after']  : null,
            ] : ['success' => false, 'message' => 'Gagal menyimpan ke database.'], $ok ? 200 : 500);
        }

        set_flash($ok ? 'success' : 'danger', $ok ? 'Ulasan berhasil diperbarui.' : 'Gagal memperbarui ulasan.');
        $this->redirect('admin/ulasan');
    }

    /** Hapus ulasan + file foto */
    public function ulasanDelete($id = null)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf() || empty($id)) {
            $this->redirect('admin/ulasan');
        }
        $id    = (int)$id;
        $model = $this->model('TestimoniModel');
        $existing = $model->getByIdTestimoni($id);
        if ($existing) {
            $dir = __DIR__ . '/../../public/uploads/testimoni/';
            if (!empty($existing['foto_before']))     @unlink($dir . $existing['foto_before']);
            if (!empty($existing['foto_after']))      @unlink($dir . $existing['foto_after']);
            if (!empty($existing['foto_testimoni']))  @unlink($dir . $existing['foto_testimoni']);
            $model->deleteById($id);
            set_flash('success', 'Ulasan berhasil dihapus.');
        } else {
            set_flash('danger', 'Ulasan tidak ditemukan.');
        }
        $this->redirect('admin/ulasan');
    }


    /**
     * Modul Manajemen Aset & Peralatan (Depresiasi)
     * Menampilkan tabel semua aset beserta kalkulasi penyusutan bulanan
     */
    public function dashboard()
    {
        $this->index();
    }

    public function pesanan()
    {
        $this->orders();
    }

    public function utang()
    {
        $_GET['tab'] = 'utang';
        $this->aset();
    }

    public function laporanSak()
    {
        $this->redirect('laporan');
    }

    public function aset()
    {
        $asetModel        = $this->model('AsetModel');
        $utangModel       = $this->model('UtangUsahaModel');
        $asets            = $asetModel->getAll();
        $kasBalances      = $this->accountingModel->getKasBankBalances();
        $unjournaledCount = $asetModel->countUnjournaledPurchases();
        $utangs           = $utangModel->getAll();
        $utangSummary     = $utangModel->getSummary();
        $activeTab        = (($_GET['tab'] ?? 'aset') === 'utang') ? 'utang' : 'aset';

        $data = [
            'title'            => 'Manajemen Aset, Persediaan & Utang Usaha - KosClean',
            'asets'            => $asets,
            'kasBalances'      => $kasBalances,
            'unjournaledCount' => $unjournaledCount,
            'utangs'           => $utangs,
            'utangSummary'     => $utangSummary,
            'activeTab'        => $activeTab,
        ];

        $this->view('admin/aset', $data);
    }

    /**
     * Sinkronisasi Pembelian Aset/Perlengkapan Periode Sebelumnya ke Jurnal Umum (POST /admin/asetSinkronPembelian)
     */
    public function asetSinkronPembelian()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
            $this->redirect('admin/aset');
        }

        $asetModel = $this->model('AsetModel');
        $adminId   = (int)($_SESSION['user_id'] ?? 0) ?: null;
        $res       = $asetModel->syncUnjournaledPurchases($adminId);

        if ($res['synced_count'] > 0) {
            set_flash(
                'success',
                $res['synced_count'] . ' pembelian aset/perlengkapan sebelumnya senilai ' .
                format_rupiah($res['total_nominal']) . ' berhasil dibukukan ke Jurnal Umum & mengurangi saldo Kas/Bank.'
            );
        } else {
            set_flash('info', 'Semua aset dan bahan habis pakai sudah tercatat di Jurnal Umum.');
        }

        $this->redirect('admin/aset');
    }

    /**
     * Proses Hitung Penyusutan Bulanan (POST)
     * TRIGGER AKUNTANSI 4: Dr. Beban Penyusutan (513) | Cr. Akumulasi Penyusutan (122)
     */
    public function asetHitungPenyusutan()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
            $this->redirect('admin/aset');
        }

        $periodeBulan = trim($_POST['periode_bulan'] ?? date('Y-m'));

        // Validasi format YYYY-MM
        if (!preg_match('/^\d{4}-\d{2}$/', $periodeBulan)) {
            set_flash('danger', 'Format periode tidak valid. Gunakan format YYYY-MM.');
            $this->redirect('admin/aset');
        }

        $asetModel = $this->model('AsetModel');
        $result    = $asetModel->processMonthlyDepreciation($periodeBulan, (int)$_SESSION['user_id']);

        if ($result['total_aset'] > 0) {
            set_flash('success',
                "Penyusutan bulan {$periodeBulan} berhasil dibukukan! " .
                "{$result['total_aset']} aset diproses. Total beban penyusutan: " .
                format_rupiah($result['total_nominal']) . ". " .
                count($result['jurnal_ids']) . " entri jurnal telah dibuat."
            );
        } else {
            set_flash('info',
                "Tidak ada aset baru yang diproses untuk periode {$periodeBulan}. " .
                "Kemungkinan sudah pernah dihitung bulan ini, atau belum ada aset " .
                "berkategori 'alat_kebersihan' dengan harga beli & umur ekonomis."
            );
        }

        $this->redirect('admin/aset');
    }

    /**
     * Validasi dan sanitasi input form Tambah/Edit Aset & Persediaan
     * Mengembalikan ['errors' => string[], 'data' => array]
     */
    private function validateAsetInput(): array
    {
        $namaBarang       = trim($_POST['nama_barang'] ?? '');
        $kategori         = trim($_POST['kategori'] ?? 'alat_kebersihan');
        $tanggalPembelian = trim($_POST['tanggal_pembelian'] ?? '');
        $hargaSatuan      = (float)($_POST['harga_satuan'] ?? $_POST['harga_beli'] ?? 0);
        $sumberDana       = trim($_POST['sumber_dana'] ?? '112');
        $noReferensi      = trim($_POST['no_referensi'] ?? '');
        $nilaiSisa        = (float)($_POST['nilai_sisa'] ?? 0);
        $umurEkonomis     = (int)($_POST['umur_ekonomis'] ?? 0);
        $jumlahStok       = (int)($_POST['jumlah_stok'] ?? 1);
        $satuan           = trim($_POST['satuan'] ?? '');
        $kondisi          = trim($_POST['kondisi'] ?? 'baik');

        // Field khusus Kredit / Utang Usaha (211)
        $supplier         = trim($_POST['supplier'] ?? '');
        $jatuhTempo       = trim($_POST['jatuh_tempo'] ?? '');
        $uangMuka         = (float)($_POST['uang_muka'] ?? 0);
        $sumberKasDp      = trim($_POST['sumber_kas_dp'] ?? '112');

        if ($satuan === '') {
            $satuan = 'Unit';
        }

        $errors = [];
        if ($namaBarang === '') {
            $errors[] = 'Nama barang wajib diisi.';
        }
        if (!in_array($kategori, ['alat_kebersihan', 'bahan_habis_pakai'], true)) {
            $errors[] = 'Kategori aset tidak valid.';
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalPembelian)) {
            $errors[] = 'Tanggal pembelian wajib diisi dengan format yang valid.';
        }
        if ($jumlahStok < 1) {
            $errors[] = 'Jumlah (Qty) minimal 1.';
        }
        if ($hargaSatuan <= 0) {
            $errors[] = 'Harga satuan harus lebih dari 0.';
        }
        if (!in_array($sumberDana, ['111', '112', '211'], true)) {
            $errors[] = 'Sumber dana pembayaran tidak valid (pilih Kas Tunai 111, Kas Bank 112, atau Utang Usaha 211).';
        }

        $totalPembelian = round($hargaSatuan * max(1, $jumlahStok), 2);
        if ($sumberDana === '211') {
            if ($supplier === '') {
                $errors[] = 'Nama supplier / vendor wajib diisi untuk pembelian kredit.';
            }
            if ($jatuhTempo !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $jatuhTempo)) {
                $errors[] = 'Format tanggal jatuh tempo tidak valid.';
            }
            if ($uangMuka < 0) {
                $errors[] = 'Nominal Uang Muka / DP tidak boleh negatif.';
            }
            if ($totalPembelian > 0 && $uangMuka >= $totalPembelian) {
                $errors[] = 'Nominal DP harus lebih kecil dari Total Pembelian. Untuk pembayaran lunas langsung, pilih Kas Tunai (111) atau Kas Bank (112).';
            }
            if ($uangMuka > 0 && !in_array($sumberKasDp, ['111', '112'], true)) {
                $errors[] = 'Pilih sumber akun kas untuk DP (111 Kas Tunai atau 112 Kas Bank).';
            }
        } else {
            $uangMuka   = 0;
            $supplier   = '';
            $jatuhTempo = '';
        }

        if ($kategori === 'alat_kebersihan') {
            if ($nilaiSisa < 0) {
                $errors[] = 'Nilai sisa tidak boleh negatif.';
            }
            if ($hargaSatuan > 0 && $nilaiSisa >= $hargaSatuan) {
                $errors[] = 'Nilai sisa per unit harus lebih kecil dari harga satuan.';
            }
            if ($umurEkonomis < 1) {
                $errors[] = 'Umur ekonomis minimal 1 bulan untuk peralatan tetap.';
            }
        } else {
            // Bahan habis pakai tidak disusutkan
            $umurEkonomis = 0;
            $nilaiSisa    = 0;
        }

        if (!in_array($kondisi, ['baik', 'perlu_service', 'rusak', 'habis'], true)) {
            $errors[] = 'Kondisi aset tidak valid.';
        }

        return [
            'errors' => $errors,
            'data'   => [
                'nama_barang'       => $namaBarang,
                'kategori'          => $kategori,
                'tanggal_pembelian' => $tanggalPembelian,
                'harga_satuan'      => $hargaSatuan,
                'harga_beli'        => $totalPembelian,
                'sumber_dana'       => $sumberDana,
                'supplier'          => $supplier,
                'jatuh_tempo'       => $jatuhTempo !== '' ? $jatuhTempo : null,
                'uang_muka'         => $uangMuka,
                'sumber_kas_dp'     => $sumberKasDp,
                'no_referensi'      => $noReferensi,
                'nilai_sisa'        => $nilaiSisa,
                'umur_ekonomis'     => $umurEkonomis,
                'kondisi'           => $kondisi,
                'jumlah_stok'       => $jumlahStok,
                'satuan'            => $satuan,
            ]
        ];
    }

    /**
     * Simpan Aset / Persediaan Baru & Catat Jurnal Pembelian (POST /admin/storeAset)
     * - Tunai/Transfer: Dr. 121/114 | Cr. 111/112
     * - Kredit (211):   Dr. 121/114 | Cr. 111/112 (DP jika > 0) + Cr. 211 Utang Usaha (Sisa)
     */
    public function storeAset()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
            $this->redirect('admin/aset');
        }

        $validation = $this->validateAsetInput();
        if (!empty($validation['errors'])) {
            set_flash('danger', implode(' ', $validation['errors']));
            $this->redirect('admin/aset');
        }

        $asetModel = $this->model('AsetModel');
        $adminId   = (int)($_SESSION['user_id'] ?? 0) ?: null;
        $result    = $asetModel->create($validation['data'], $adminId);

        if ($result) {
            $akunDebet   = ($validation['data']['kategori'] === 'alat_kebersihan') ? '121 Peralatan Kebersihan' : '114 Perlengkapan Kebersihan';
            $qty         = (int)$result['qty'];
            $satuan      = e($result['satuan']);
            $infoUnit    = !empty($result['restocked'])
                ? "Stok ditambahkan +{$qty} {$satuan}"
                : (($validation['data']['kategori'] === 'alat_kebersihan' && $qty > 1)
                    ? "{$qty} unit aset individual dibuat"
                    : "{$qty} {$satuan}");

            if ($validation['data']['sumber_dana'] === '211') {
                $dp        = (float)$validation['data']['uang_muka'];
                $sisaUtang = $result['total_pembelian'] - $dp;
                $dpNote    = $dp > 0
                    ? 'DP ' . format_rupiah($dp) . ' via ' . ($validation['data']['sumber_kas_dp'] === '111' ? '111 Kas Tunai' : '112 Kas Bank') . ', '
                    : '';
                set_flash(
                    'success',
                    'Pembelian kredit "' . e($validation['data']['nama_barang']) . '" (' . $infoUnit . ') dari ' .
                    e($validation['data']['supplier']) . ' total ' . format_rupiah($result['total_pembelian']) .
                    ' berhasil dicatat ke Jurnal #' . $result['id_jurnal'] . ' (' . $dpNote .
                    'Utang Usaha 211: ' . format_rupiah($sisaUtang) . ').'
                );
            } else {
                $labelSumber = ($validation['data']['sumber_dana'] === '111') ? '111 Kas Tunai / Kas Kecil' : '112 Kas Bank';
                set_flash(
                    'success',
                    'Pembelian "' . e($validation['data']['nama_barang']) . '" (' . $infoUnit . ') total ' .
                    format_rupiah($result['total_pembelian']) .
                    ' berhasil disimpan & dicatat ke Jurnal #' . $result['id_jurnal'] .
                    ' (Dr. ' . $akunDebet . ' / Cr. ' . $labelSumber . ').'
                );
            }
        } else {
            set_flash('danger', 'Gagal menyimpan data pembelian & jurnal akuntansi ke database.');
        }

        $this->redirect('admin/aset');
    }

    /**
     * Perbarui Data Aset & Sinkronkan Jurnal Pembelian (POST /admin/updateAset/{id})
     */
    public function updateAset($id = 0)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
            $this->redirect('admin/aset');
        }

        $idAset    = (int)$id;
        $asetModel = $this->model('AsetModel');

        if ($idAset <= 0 || !$asetModel->getById($idAset)) {
            set_flash('danger', 'Data aset tidak ditemukan.');
            $this->redirect('admin/aset');
        }

        $validation = $this->validateAsetInput();
        if (!empty($validation['errors'])) {
            set_flash('danger', implode(' ', $validation['errors']));
            $this->redirect('admin/aset');
        }

        $adminId = (int)($_SESSION['user_id'] ?? 0) ?: null;
        if ($asetModel->update($idAset, $validation['data'], $adminId)) {
            set_flash('success', 'Data "' . e($validation['data']['nama_barang']) . '" & jurnal pembelian terkait berhasil diperbarui.');
        } else {
            set_flash('danger', 'Gagal memperbarui data aset dan jurnal.');
        }

        $this->redirect('admin/aset');
    }

    /**
     * Hapus Data Aset & Jurnal Terkait (POST /admin/deleteAset/{id})
     */
    public function deleteAset($id = 0)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
            $this->redirect('admin/aset');
        }

        $idAset    = (int)$id;
        $asetModel = $this->model('AsetModel');
        $aset      = $idAset > 0 ? $asetModel->getById($idAset) : null;

        if (!$aset) {
            set_flash('danger', 'Data aset tidak ditemukan.');
            $this->redirect('admin/aset');
        }

        if ($asetModel->delete($idAset)) {
            set_flash('success', 'Data "' . e($aset['nama_barang']) . '" dan jurnal akuntansi terkait berhasil dihapus; saldo Kas/Bank telah diperbarui.');
        } else {
            set_flash('danger', 'Gagal menghapus data aset dan jurnal.');
        }

        $this->redirect('admin/aset');
    }

    /**
     * Catat Pemakaian Bahan Habis Pakai & Buat Jurnal Penyesuaian (POST /admin/catatPemakaianAset/{id})
     * Dr. 512 Beban Perlengkapan Kebersihan | Cr. 114 Perlengkapan Kebersihan
     */
    public function catatPemakaianAset($id = 0)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
            $this->redirect('admin/aset');
        }

        $idAset    = (int)$id;
        $asetModel = $this->model('AsetModel');
        $aset      = $idAset > 0 ? $asetModel->getById($idAset) : null;

        if (!$aset || $aset['kategori'] !== 'bahan_habis_pakai') {
            set_flash('danger', 'Item bahan habis pakai tidak ditemukan.');
            $this->redirect('admin/aset');
        }

        $nominalPemakaian = (float)($_POST['nominal_pemakaian'] ?? 0);
        $jumlahPakai      = (int)($_POST['jumlah_pakai'] ?? 0);
        $tanggalPemakaian = trim($_POST['tanggal_pemakaian'] ?? date('Y-m-d'));
        $keterangan       = trim($_POST['keterangan'] ?? '');

        $errors = [];
        if ($nominalPemakaian <= 0) {
            $errors[] = 'Nominal nilai pemakaian harus lebih dari 0.';
        }
        if ($jumlahPakai < 0) {
            $errors[] = 'Jumlah stok terpakai tidak boleh negatif.';
        }
        if ($jumlahPakai > (int)$aset['jumlah_stok']) {
            $errors[] = 'Jumlah stok terpakai melebihi stok tersedia (' . (int)$aset['jumlah_stok'] . ').';
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalPemakaian)) {
            $errors[] = 'Format tanggal pemakaian tidak valid.';
        }

        if (!empty($errors)) {
            set_flash('danger', implode(' ', $errors));
            $this->redirect('admin/aset');
        }

        $idJurnal = $asetModel->recordPemakaian(
            $idAset,
            $nominalPemakaian,
            $jumlahPakai,
            $tanggalPemakaian,
            $keterangan,
            (int)($_SESSION['user_id'] ?? 0) ?: null
        );

        if ($idJurnal) {
            set_flash(
                'success',
                'Pemakaian "' . e($aset['nama_barang']) . '" sebesar ' . format_rupiah($nominalPemakaian) .
                ' berhasil dicatat ke Jurnal #' . $idJurnal . ' (Dr. 512 Beban Perlengkapan Kebersihan / Cr. 114 Perlengkapan Kebersihan).'
            );
        } else {
            set_flash('danger', 'Gagal mencatat pemakaian ke jurnal akuntansi.');
        }

        $this->redirect('admin/aset');
    }

    /**
     * Pembayaran / Pelunasan Utang Usaha (POST /admin/bayarUtang/{id})
     * Dr. 211 Utang Usaha | Cr. 111/112 Kas/Bank
     */
    public function bayarUtang($id = 0)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
            $this->redirect('admin/aset?tab=utang');
        }

        $idUtang    = (int)$id;
        $utangModel = $this->model('UtangUsahaModel');
        $utang      = $idUtang > 0 ? $utangModel->getById($idUtang) : null;

        if (!$utang) {
            set_flash('danger', 'Data utang usaha tidak ditemukan.');
            $this->redirect('admin/aset?tab=utang');
        }
        if ($utang['status'] === 'lunas' || (float)$utang['sisa_utang'] <= 0) {
            set_flash('info', 'Utang usaha kepada ' . e($utang['supplier']) . ' sudah lunas.');
            $this->redirect('admin/aset?tab=utang');
        }

        $tanggalBayar = trim($_POST['tanggal_bayar'] ?? date('Y-m-d'));
        $nominalBayar = (float)($_POST['nominal_bayar'] ?? 0);
        $sumberKas    = trim($_POST['sumber_kas'] ?? '112');
        $keterangan   = trim($_POST['keterangan'] ?? '');

        $errors = [];
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalBayar)) {
            $errors[] = 'Format tanggal pembayaran tidak valid.';
        }
        if ($nominalBayar <= 0) {
            $errors[] = 'Nominal pembayaran harus lebih dari 0.';
        }
        if ($nominalBayar > (float)$utang['sisa_utang'] + 0.01) {
            $errors[] = 'Nominal pembayaran melebihi sisa utang (' . format_rupiah((float)$utang['sisa_utang']) . ').';
        }
        if (!in_array($sumberKas, ['111', '112'], true)) {
            $errors[] = 'Sumber kas pelunasan tidak valid (pilih 111 Kas Tunai atau 112 Kas Bank).';
        }

        if (!empty($errors)) {
            set_flash('danger', implode(' ', $errors));
            $this->redirect('admin/aset?tab=utang');
        }

        $adminId = (int)($_SESSION['user_id'] ?? 0) ?: null;
        $result  = $utangModel->bayarUtang($idUtang, $nominalBayar, $sumberKas, $tanggalBayar, $keterangan, $adminId);

        if ($result) {
            $labelKas  = ($sumberKas === '111') ? '111 Kas Tunai' : '112 Kas Bank';
            $statusMsg = ($result['status'] === 'lunas')
                ? 'Status: LUNAS.'
                : 'Sisa utang: ' . format_rupiah($result['sisa_utang']) . '.';
            set_flash(
                'success',
                'Pembayaran utang ke "' . e($utang['supplier']) . '" sebesar ' . format_rupiah($result['nominal_bayar']) .
                ' berhasil dicatat ke Jurnal #' . $result['id_jurnal'] .
                ' (Dr. 211 Utang Usaha / Cr. ' . $labelKas . '). ' . $statusMsg
            );
        } else {
            set_flash('danger', 'Gagal memproses pembayaran utang usaha.');
        }

        $this->redirect('admin/aset?tab=utang');
    }
}
