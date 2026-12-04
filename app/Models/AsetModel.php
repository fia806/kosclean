<?php
require_once __DIR__ . '/AccountingModel.php';
require_once __DIR__ . '/UtangUsahaModel.php';

/**
 * Class AsetModel
 * Model untuk mengelola tabel 'aset_persediaan' & Perhitungan Penyusutan Garis Lurus (Depresiasi SAK)
 */
class AsetModel
{
    private string $table = 'aset_persediaan';
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Mengambil seluruh data aset & persediaan
     */
    public function getAll(): array
    {
        $this->db->query("SELECT * FROM {$this->table} ORDER BY kategori ASC, nama_barang ASC");
        return $this->db->resultSet();
    }

    /**
     * Mengambil satu data aset
     */
    public function getById(int $id_aset)
    {
        $this->db->query("SELECT * FROM {$this->table} WHERE id_aset = :id_aset LIMIT 1");
        $this->db->bind(':id_aset', $id_aset);
        return $this->db->single();
    }

    /**
     * Menentukan akun Debet sesuai kategori pembelian:
     * - alat_kebersihan   => 121 (Peralatan Kebersihan / Aset Tetap)
     * - bahan_habis_pakai => 114 (Perlengkapan Kebersihan)
     */
    private function resolveAkunDebetPembelian(string $kategori): string
    {
        return ($kategori === 'alat_kebersihan') ? '121' : '114';
    }

    /**
     * Membentuk keterangan jurnal pembelian yang seragam dan informatif
     */
    private function buildPembelianDeskripsi(array $data, ?int $overrideQty = null, ?float $overrideHargaSatuan = null): string
    {
        $labelKategori = ($data['kategori'] === 'alat_kebersihan')
            ? 'Pembelian Aset Tetap'
            : 'Pembelian Perlengkapan';
        $qty    = $overrideQty ?? (int)($data['jumlah_stok'] ?? 1);
        $satuan = trim($data['satuan'] ?? '') !== '' ? trim($data['satuan']) : 'Unit';

        if ($qty > 1 || $data['kategori'] === 'bahan_habis_pakai') {
            $detail = " ({$qty} {$satuan}";
            if ($overrideHargaSatuan !== null && $overrideHargaSatuan > 0 && $qty > 1) {
                $detail .= " @ Rp " . number_format($overrideHargaSatuan, 0, ',', '.');
            }
            $detail .= ")";
        } else {
            $detail = "";
        }

        return "{$labelKategori}: {$data['nama_barang']}{$detail}";
    }

    /**
     * Membuat entri jurnal pembelian dan menautkan id_jurnal_pembelian pada 1 atau lebih baris aset
     *
     * @throws Exception Jika pembuatan jurnal gagal
     */
    private function createPurchaseJournalForAset(
        int $idAset,
        array $data,
        string $sumberDana,
        ?int $adminId = null,
        ?float $overrideNominal = null,
        ?int $overrideQty = null,
        ?float $overrideHargaSatuan = null,
        bool $forceNewJournal = false,
        array $linkAssetIds = []
    ): int {
        $nominal = round($overrideNominal ?? (float)$data['harga_beli'], 2);
        if ($nominal <= 0) {
            return 0;
        }

        if (!$forceNewJournal) {
            // Cek idempotensi: jika referensi BELI-ASET-{id} sudah ada, cukup tautkan ID-nya
            $this->db->query("SELECT id_jurnal FROM jurnal_umum WHERE referensi = :ref LIMIT 1");
            $this->db->bind(':ref', "BELI-ASET-{$idAset}");
            $existingJurnal = $this->db->single();
            if ($existingJurnal) {
                $idJurnal = (int)$existingJurnal['id_jurnal'];
                $this->db->query("UPDATE {$this->table} SET id_jurnal_pembelian = :id_jurnal WHERE id_aset = :id_aset");
                $this->db->bind(':id_jurnal', $idJurnal);
                $this->db->bind(':id_aset', $idAset);
                $this->db->execute();
                return $idJurnal;
            }
        }

        $referensi = !empty($data['no_referensi'])
            ? trim($data['no_referensi'])
            : ($forceNewJournal ? "BELI-ASET-{$idAset}-" . date('YmdHis') : "BELI-ASET-{$idAset}");

        $accountingModel = new AccountingModel();
        $akunDebet       = $this->resolveAkunDebetPembelian($data['kategori']);
        $deskripsi       = $this->buildPembelianDeskripsi($data, $overrideQty, $overrideHargaSatuan);
        $tanggal         = !empty($data['tanggal_pembelian']) ? $data['tanggal_pembelian'] : date('Y-m-d');

        if ($sumberDana === '211') {
            $dp        = round((float)($data['uang_muka'] ?? 0), 2);
            $sisaUtang = round($nominal - $dp, 2);
            $kasDp     = in_array($data['sumber_kas_dp'] ?? '112', ['111', '112'], true)
                ? $data['sumber_kas_dp']
                : '112';

            if (!empty($data['supplier'])) {
                $deskripsi .= " [Kredit: {$data['supplier']}]";
            }

            $details = [
                [
                    'kode_akun' => $akunDebet,
                    'posisi'    => 'Debet',
                    'nominal'   => $nominal
                ]
            ];
            if ($dp > 0) {
                $details[] = [
                    'kode_akun' => $kasDp,
                    'posisi'    => 'Kredit',
                    'nominal'   => $dp
                ];
            }
            if ($sisaUtang > 0) {
                $details[] = [
                    'kode_akun' => '211',
                    'posisi'    => 'Kredit',
                    'nominal'   => $sisaUtang
                ];
            }
        } else {
            $details = [
                [
                    'kode_akun' => $akunDebet,
                    'posisi'    => 'Debet',
                    'nominal'   => $nominal
                ],
                [
                    'kode_akun' => $sumberDana,
                    'posisi'    => 'Kredit',
                    'nominal'   => $nominal
                ]
            ];
        }

        $idJurnal = $accountingModel->createJurnalEntry(
            $tanggal,
            $deskripsi,
            $referensi,
            $adminId,
            $details
        );

        if (!$idJurnal) {
            throw new Exception('Gagal membuat entri jurnal pembelian.');
        }

        $idsToLink = !empty($linkAssetIds) ? $linkAssetIds : [$idAset];
        foreach ($idsToLink as $targetId) {
            $this->db->query(
                "UPDATE {$this->table}
                 SET id_jurnal_pembelian = COALESCE(id_jurnal_pembelian, :id_jurnal)
                 WHERE id_aset = :id_aset"
            );
            $this->db->bind(':id_jurnal', $idJurnal);
            $this->db->bind(':id_aset', (int)$targetId);
            $this->db->execute();
        }

        return (int)$idJurnal;
    }

    /**
     * Menghitung jumlah item aset/perlengkapan yang memiliki harga_beli > 0 tetapi belum memiliki jurnal pembelian
     */
    public function countUnjournaledPurchases(): int
    {
        $this->db->query("SELECT COUNT(*) AS cnt FROM {$this->table} WHERE harga_beli > 0 AND id_jurnal_pembelian IS NULL");
        $row = $this->db->single();
        return (int)($row['cnt'] ?? 0);
    }

    /**
     * Mensinkronkan (backfill) item aset/perlengkapan lama yang belum tercatat di Jurnal Umum
     * agar seluruh pembelian periode sebelumnya masuk ke Jurnal Umum dan mengurangi saldo Kas/Bank.
     */
    public function syncUnjournaledPurchases(?int $adminId = null): array
    {
        $this->db->query(
            "SELECT * FROM {$this->table}
             WHERE harga_beli > 0 AND id_jurnal_pembelian IS NULL
             ORDER BY tanggal_pembelian ASC, id_aset ASC"
        );
        $rows = $this->db->resultSet();

        $syncedCount  = 0;
        $totalNominal = 0.0;
        $jurnalIds    = [];

        foreach ($rows as $row) {
            $idAset     = (int)$row['id_aset'];
            $sumberDana = in_array($row['sumber_dana'] ?? '112', ['111', '112'], true)
                ? $row['sumber_dana']
                : '112';

            try {
                $this->db->beginTransaction();
                $idJurnal = $this->createPurchaseJournalForAset($idAset, $row, $sumberDana, $adminId);
                $this->db->commit();

                if ($idJurnal > 0) {
                    $syncedCount++;
                    $totalNominal += (float)$row['harga_beli'];
                    $jurnalIds[] = $idJurnal;
                }
            } catch (Exception $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
            }
        }

        return [
            'synced_count'  => $syncedCount,
            'total_nominal' => $totalNominal,
            'jurnal_ids'    => $jurnalIds,
        ];
    }

    /**
     * Mencatat tagihan utang usaha jika metode pembayaran kredit (211)
     */
    private function recordUtangIfCredit(
        int $idAset,
        ?int $idJurnal,
        array $data,
        float $totalPembelian,
        int $qty,
        string $satuan
    ): ?int {
        if (($data['sumber_dana'] ?? '') !== '211' || $totalPembelian <= 0) {
            return null;
        }

        $utangModel = new UtangUsahaModel();
        $dp         = round((float)($data['uang_muka'] ?? 0), 2);
        $ketBarang  = $data['nama_barang'] . ($qty > 1 || $data['kategori'] === 'bahan_habis_pakai' ? " ({$qty} {$satuan})" : '');

        return $utangModel->createFromPurchase([
            'id_aset'             => $idAset,
            'id_jurnal_pembelian' => $idJurnal,
            'supplier'            => $data['supplier'] ?? 'Supplier',
            'keterangan_barang'   => $ketBarang,
            'tanggal_transaksi'   => $data['tanggal_pembelian'],
            'jatuh_tempo'         => $data['jatuh_tempo'] ?? null,
            'total_tagihan'       => $totalPembelian,
            'jumlah_dibayar'      => $dp,
        ]);
    }

    /**
     * Menambahkan data aset/perlengkapan baru beserta Jurnal Pembelian otomatis (ACID):
     * - Bahan Habis Pakai:
     *   Jika nama barang sudah ada, tambahkan stok (Qty) & nilai persediaannya; jika belum, buat baris baru.
     *   Buat 1 jurnal pembelian sebesar Total Pembelian (Qty x Harga Satuan): Dr. 114 | Cr. 111/112 atau 211 (+ DP).
     * - Peralatan Tetap (alat_kebersihan):
     *   Jika Qty > 1, buat record aset individual sebanyak Qty (Nama #1, Nama #2, ...) dengan stok = 1 per unit.
     *   Buat 1 jurnal pembelian sebesar Total Pembelian (Qty x Harga Satuan): Dr. 121 | Cr. 111/112 atau 211 (+ DP).
     *
     * @return array|false
     */
    public function create(array $data, ?int $adminId = null)
    {
        $sumberDana = in_array($data['sumber_dana'] ?? '112', ['111', '112', '211'], true)
            ? $data['sumber_dana']
            : '112';
        $qty            = max(1, (int)($data['jumlah_stok'] ?? 1));
        $satuan         = trim($data['satuan'] ?? '') !== '' ? trim($data['satuan']) : 'Unit';
        $hargaSatuan    = round((float)($data['harga_satuan'] ?? $data['harga_beli'] ?? 0), 2);
        $totalPembelian = round($qty * $hargaSatuan, 2);
        $data['satuan'] = $satuan;
        $data['sumber_dana'] = $sumberDana;

        try {
            $this->db->beginTransaction();

            if ($data['kategori'] === 'bahan_habis_pakai') {
                // Cek apakah barang habis pakai dengan nama yang sama sudah ada
                $this->db->query(
                    "SELECT * FROM {$this->table}
                     WHERE kategori = 'bahan_habis_pakai'
                       AND LOWER(TRIM(nama_barang)) = LOWER(TRIM(:nama_barang))
                     LIMIT 1"
                );
                $this->db->bind(':nama_barang', $data['nama_barang']);
                $existingBhp = $this->db->single();

                if ($existingBhp) {
                    $idAset   = (int)$existingBhp['id_aset'];
                    $newStok  = (int)$existingBhp['jumlah_stok'] + $qty;
                    $newNilai = round((float)$existingBhp['harga_beli'] + $totalPembelian, 2);
                    $kondisi  = ($data['kondisi'] === 'habis') ? 'baik' : $data['kondisi'];

                    $this->db->query(
                        "UPDATE {$this->table} SET
                            jumlah_stok       = :stok,
                            satuan            = :satuan,
                            kondisi           = :kondisi,
                            tanggal_pembelian = :tanggal,
                            harga_beli        = :nilai,
                            sumber_dana       = :sumber_dana
                         WHERE id_aset = :id_aset"
                    );
                    $this->db->bind(':stok', $newStok);
                    $this->db->bind(':satuan', $satuan);
                    $this->db->bind(':kondisi', $kondisi);
                    $this->db->bind(':tanggal', $data['tanggal_pembelian']);
                    $this->db->bind(':nilai', $newNilai);
                    $this->db->bind(':sumber_dana', $sumberDana);
                    $this->db->bind(':id_aset', $idAset);
                    $this->db->execute();

                    $forceNew = !empty($existingBhp['id_jurnal_pembelian']);
                    $idJurnal = $totalPembelian > 0
                        ? $this->createPurchaseJournalForAset(
                            $idAset,
                            $data,
                            $sumberDana,
                            $adminId,
                            $totalPembelian,
                            $qty,
                            $hargaSatuan,
                            $forceNew
                        )
                        : null;
                    $idUtang = $this->recordUtangIfCredit($idAset, $idJurnal, $data, $totalPembelian, $qty, $satuan);

                    $this->db->commit();
                    return [
                        'id_aset'         => $idAset,
                        'id_jurnal'       => $idJurnal,
                        'id_utang'        => $idUtang,
                        'qty'             => $qty,
                        'satuan'          => $satuan,
                        'total_pembelian' => $totalPembelian,
                        'restocked'       => true,
                        'created_ids'     => [$idAset],
                    ];
                }

                // Belum ada -> insert baris baru untuk bahan habis pakai
                $sql = "INSERT INTO {$this->table}
                        (nama_barang, kategori, jumlah_stok, satuan, kondisi, tanggal_pembelian, harga_beli, sumber_dana, umur_ekonomis, nilai_sisa)
                        VALUES
                        (:nama_barang, :kategori, :jumlah_stok, :satuan, :kondisi, :tanggal_pembelian, :harga_beli, :sumber_dana, 0, 0)";
                $this->db->query($sql);
                $this->db->bind(':nama_barang', $data['nama_barang']);
                $this->db->bind(':kategori', 'bahan_habis_pakai');
                $this->db->bind(':jumlah_stok', $qty);
                $this->db->bind(':satuan', $satuan);
                $this->db->bind(':kondisi', $data['kondisi']);
                $this->db->bind(':tanggal_pembelian', $data['tanggal_pembelian']);
                $this->db->bind(':harga_beli', $totalPembelian);
                $this->db->bind(':sumber_dana', $sumberDana);
                $this->db->execute();

                $idAset   = (int)$this->db->lastInsertId();
                $idJurnal = $totalPembelian > 0
                    ? $this->createPurchaseJournalForAset(
                        $idAset,
                        $data,
                        $sumberDana,
                        $adminId,
                        $totalPembelian,
                        $qty,
                        $hargaSatuan
                    )
                    : null;
                $idUtang = $this->recordUtangIfCredit($idAset, $idJurnal, $data, $totalPembelian, $qty, $satuan);

                $this->db->commit();
                return [
                    'id_aset'         => $idAset,
                    'id_jurnal'       => $idJurnal,
                    'id_utang'        => $idUtang,
                    'qty'             => $qty,
                    'satuan'          => $satuan,
                    'total_pembelian' => $totalPembelian,
                    'restocked'       => false,
                    'created_ids'     => [$idAset],
                ];
            }

            // Kategori: alat_kebersihan (Peralatan Tetap) -> buat record individual sebanyak Qty
            $createdIds = [];
            $sqlAlat = "INSERT INTO {$this->table}
                        (nama_barang, kategori, jumlah_stok, satuan, kondisi, tanggal_pembelian, harga_beli, sumber_dana, umur_ekonomis, nilai_sisa)
                        VALUES
                        (:nama_barang, :kategori, 1, :satuan, :kondisi, :tanggal_pembelian, :harga_beli, :sumber_dana, :umur_ekonomis, :nilai_sisa)";

            for ($i = 1; $i <= $qty; $i++) {
                $namaUnit = ($qty > 1) ? "{$data['nama_barang']} #{$i}" : $data['nama_barang'];
                $this->db->query($sqlAlat);
                $this->db->bind(':nama_barang', $namaUnit);
                $this->db->bind(':kategori', 'alat_kebersihan');
                $this->db->bind(':satuan', $satuan);
                $this->db->bind(':kondisi', $data['kondisi']);
                $this->db->bind(':tanggal_pembelian', $data['tanggal_pembelian']);
                $this->db->bind(':harga_beli', $hargaSatuan);
                $this->db->bind(':sumber_dana', $sumberDana);
                $this->db->bind(':umur_ekonomis', (int)$data['umur_ekonomis']);
                $this->db->bind(':nilai_sisa', (float)($data['nilai_sisa'] ?? 0));
                $this->db->execute();
                $createdIds[] = (int)$this->db->lastInsertId();
            }

            $firstId  = $createdIds[0];
            $idJurnal = $totalPembelian > 0
                ? $this->createPurchaseJournalForAset(
                    $firstId,
                    $data,
                    $sumberDana,
                    $adminId,
                    $totalPembelian,
                    $qty,
                    $hargaSatuan,
                    false,
                    $createdIds
                )
                : null;
            $idUtang = $this->recordUtangIfCredit($firstId, $idJurnal, $data, $totalPembelian, $qty, $satuan);

            $this->db->commit();
            return [
                'id_aset'         => $firstId,
                'id_jurnal'       => $idJurnal,
                'id_utang'        => $idUtang,
                'qty'             => $qty,
                'satuan'          => $satuan,
                'total_pembelian' => $totalPembelian,
                'restocked'       => false,
                'created_ids'     => $createdIds,
            ];
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    /**
     * Memperbarui data aset & menyinkronkan jurnal pembelian terkait (ACID)
     */
    public function update(int $id_aset, array $data, ?int $adminId = null): bool
    {
        $existing = $this->getById($id_aset);
        if (!$existing) {
            return false;
        }

        // Jika pembelian awal adalah kredit (211), pertahankan sumber_dana = 211 agar jurnal split DP/Utang & pelunasan tetap utuh
        $wasCredit  = ($existing['sumber_dana'] ?? '') === '211';
        $sumberDana = $wasCredit
            ? '211'
            : (in_array($data['sumber_dana'] ?? ($existing['sumber_dana'] ?? '112'), ['111', '112'], true)
                ? ($data['sumber_dana'] ?? $existing['sumber_dana'])
                : '112');
        $qty         = max(1, (int)($data['jumlah_stok'] ?? 1));
        $satuan      = trim($data['satuan'] ?? '') !== '' ? trim($data['satuan']) : ($existing['satuan'] ?? 'Unit');
        $hargaSatuan = round((float)($data['harga_satuan'] ?? $data['harga_beli'] ?? 0), 2);
        $hargaBeli   = ($data['kategori'] === 'alat_kebersihan')
            ? $hargaSatuan
            : round($qty * $hargaSatuan, 2);
        $data['satuan']     = $satuan;
        $data['harga_beli'] = $hargaBeli;

        try {
            $this->db->beginTransaction();

            $sql = "UPDATE {$this->table} SET
                        nama_barang       = :nama_barang,
                        kategori          = :kategori,
                        jumlah_stok       = :jumlah_stok,
                        satuan            = :satuan,
                        kondisi           = :kondisi,
                        tanggal_pembelian = :tanggal_pembelian,
                        harga_beli        = :harga_beli,
                        sumber_dana       = :sumber_dana,
                        umur_ekonomis     = :umur_ekonomis,
                        nilai_sisa        = :nilai_sisa
                    WHERE id_aset = :id_aset";

            $this->db->query($sql);
            $this->db->bind(':nama_barang', $data['nama_barang']);
            $this->db->bind(':kategori', $data['kategori']);
            $this->db->bind(':jumlah_stok', $data['kategori'] === 'alat_kebersihan' ? 1 : $qty);
            $this->db->bind(':satuan', $satuan);
            $this->db->bind(':kondisi', $data['kondisi']);
            $this->db->bind(':tanggal_pembelian', $data['tanggal_pembelian']);
            $this->db->bind(':harga_beli', $hargaBeli);
            $this->db->bind(':sumber_dana', $sumberDana);
            $this->db->bind(':umur_ekonomis', (int)$data['umur_ekonomis']);
            $this->db->bind(':nilai_sisa', (float)($data['nilai_sisa'] ?? 0));
            $this->db->bind(':id_aset', $id_aset);
            $this->db->execute();

            // Sinkronisasi jurnal pembelian jika sudah tercatat, atau buat otomatis jika sebelumnya belum ada
            $idJurnal = (int)($existing['id_jurnal_pembelian'] ?? 0);
            if ($idJurnal <= 0) {
                $this->db->query("SELECT id_jurnal FROM jurnal_umum WHERE referensi = :ref LIMIT 1");
                $this->db->bind(':ref', "BELI-ASET-{$id_aset}");
                $jRow = $this->db->single();
                $idJurnal = $jRow ? (int)$jRow['id_jurnal'] : 0;
            }

            if ($idJurnal <= 0 && $hargaBeli > 0) {
                $this->createPurchaseJournalForAset($id_aset, $data, $sumberDana, $adminId);
            } elseif ($idJurnal > 0) {
                $this->db->query("SELECT COUNT(*) AS cnt, COALESCE(SUM(harga_beli), 0) AS total_grup FROM {$this->table} WHERE id_jurnal_pembelian = :jid");
                $this->db->bind(':jid', $idJurnal);
                $grupInfo    = $this->db->single();
                $sharedCount = (int)($grupInfo['cnt'] ?? 1);
                $totalGrup   = round((float)($grupInfo['total_grup'] ?? $hargaBeli), 2);

                $akunDebet = $this->resolveAkunDebetPembelian($data['kategori']);

                if ($sharedCount <= 1) {
                    $deskripsi = $this->buildPembelianDeskripsi($data);
                    $this->db->query(
                        "UPDATE jurnal_umum
                         SET tanggal_transaksi = :tanggal, deskripsi = :deskripsi
                         WHERE id_jurnal = :id_jurnal"
                    );
                    $this->db->bind(':tanggal', $data['tanggal_pembelian']);
                    $this->db->bind(':deskripsi', $deskripsi);
                    $this->db->bind(':id_jurnal', $idJurnal);
                    $this->db->execute();
                }

                // Cek apakah nominal perlu diperbarui (hindari menimpa nilai beli awal jika hanya ubah kondisi setelah pemakaian)
                $this->db->query("SELECT COUNT(*) AS cnt FROM jurnal_umum WHERE referensi LIKE :pakai_ref");
                $this->db->bind(':pakai_ref', "PAKAI-ASET-{$id_aset}-%");
                $hasPemakaian = ((int)($this->db->single()['cnt'] ?? 0)) > 0;
                $hargaChanged = abs((float)$existing['harga_beli'] - $hargaBeli) > 0.01;

                // Update kode akun Debet (121/114), serta Kredit & nominal hanya untuk pembelian non-kredit
                $this->db->query(
                    "UPDATE jurnal_detail SET kode_akun = :akun
                     WHERE id_jurnal = :id_jurnal AND posisi = 'Debet'"
                );
                $this->db->bind(':akun', $akunDebet);
                $this->db->bind(':id_jurnal', $idJurnal);
                $this->db->execute();

                if (!$wasCredit) {
                    $this->db->query(
                        "UPDATE jurnal_detail SET kode_akun = :akun
                         WHERE id_jurnal = :id_jurnal AND posisi = 'Kredit'"
                    );
                    $this->db->bind(':akun', $sumberDana);
                    $this->db->bind(':id_jurnal', $idJurnal);
                    $this->db->execute();

                    if ($sharedCount > 1) {
                        $this->db->query("UPDATE jurnal_detail SET nominal = :nominal WHERE id_jurnal = :id_jurnal");
                        $this->db->bind(':nominal', $totalGrup);
                        $this->db->bind(':id_jurnal', $idJurnal);
                        $this->db->execute();
                    } elseif (!$hasPemakaian || $hargaChanged) {
                        $this->db->query(
                            "UPDATE jurnal_detail SET nominal = :nominal WHERE id_jurnal = :id_jurnal"
                        );
                        $this->db->bind(':nominal', $hargaBeli);
                        $this->db->bind(':id_jurnal', $idJurnal);
                        $this->db->execute();
                    }
                }
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    /**
     * Mencatat pemakaian Bahan Habis Pakai & membuat Jurnal Penyesuaian Perlengkapan:
     * Debet: 512 (Beban Perlengkapan Kebersihan) | Kredit: 114 (Perlengkapan Kebersihan)
     *
     * @return int|false ID Jurnal baru jika berhasil, false jika gagal
     */
    public function recordPemakaian(
        int $id_aset,
        float $nominalPemakaian,
        int $jumlahPakai,
        string $tanggal,
        string $keterangan = '',
        ?int $adminId = null
    ) {
        $aset = $this->getById($id_aset);
        if (!$aset || $aset['kategori'] !== 'bahan_habis_pakai' || $nominalPemakaian <= 0) {
            return false;
        }

        $accountingModel = new AccountingModel();
        $satuan = trim($aset['satuan'] ?? '') !== '' ? trim($aset['satuan']) : 'unit';
        $deskripsi = "Pemakaian Perlengkapan: " . $aset['nama_barang'];
        if ($jumlahPakai > 0) {
            $deskripsi .= " ({$jumlahPakai} {$satuan})";
        }
        if ($keterangan !== '') {
            $deskripsi .= " - " . $keterangan;
        }

        $referensi = "PAKAI-ASET-{$id_aset}-" . date('YmdHis');
        $details = [
            [
                'kode_akun' => '512', // Beban Perlengkapan Kebersihan
                'posisi'    => 'Debet',
                'nominal'   => round($nominalPemakaian, 2)
            ],
            [
                'kode_akun' => '114', // Perlengkapan Kebersihan
                'posisi'    => 'Kredit',
                'nominal'   => round($nominalPemakaian, 2)
            ]
        ];

        try {
            $this->db->beginTransaction();

            $idJurnal = $accountingModel->createJurnalEntry($tanggal, $deskripsi, $referensi, $adminId, $details);
            if (!$idJurnal) {
                throw new Exception('Gagal mencatat jurnal pemakaian.');
            }

            $stokBaru  = max(0, (int)$aset['jumlah_stok'] - max(0, $jumlahPakai));
            $nilaiBaru = max(0, (float)$aset['harga_beli'] - $nominalPemakaian);
            $kondisiBaru = ($stokBaru === 0 && $jumlahPakai > 0) ? 'habis' : $aset['kondisi'];

            $this->db->query(
                "UPDATE {$this->table}
                 SET jumlah_stok = :stok, harga_beli = :nilai, kondisi = :kondisi
                 WHERE id_aset = :id_aset"
            );
            $this->db->bind(':stok', $stokBaru);
            $this->db->bind(':nilai', round($nilaiBaru, 2));
            $this->db->bind(':kondisi', $kondisiBaru);
            $this->db->bind(':id_aset', $id_aset);
            $this->db->execute();

            $this->db->commit();
            return $idJurnal;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    /**
     * Menghapus data aset beserta seluruh entri jurnal terkait (pembelian, penyusutan, pemakaian) secara atomik
     */
    public function delete(int $id_aset): bool
    {
        $existing = $this->getById($id_aset);
        if (!$existing) {
            return false;
        }

        try {
            $this->db->beginTransaction();

            $idJurnalPembelian = (int)($existing['id_jurnal_pembelian'] ?? 0);
            $sharedCount       = 0;
            if ($idJurnalPembelian > 0) {
                $this->db->query("SELECT COUNT(*) AS cnt FROM {$this->table} WHERE id_jurnal_pembelian = :jid");
                $this->db->bind(':jid', $idJurnalPembelian);
                $sharedCount = (int)($this->db->single()['cnt'] ?? 0);
            }

            $skipSharedBeliJournal = ($sharedCount > 1);

            $this->db->query(
                "SELECT id_jurnal FROM jurnal_umum
                 WHERE (id_jurnal = :id_jurnal_beli AND :skip_shared = 0)
                    OR (referensi = :beli_ref AND :skip_shared2 = 0)
                    OR referensi LIKE :beli_restock_ref
                    OR referensi LIKE :dep_ref
                    OR referensi LIKE :pakai_ref"
            );
            $this->db->bind(':id_jurnal_beli', $idJurnalPembelian);
            $this->db->bind(':skip_shared', $skipSharedBeliJournal ? 1 : 0);
            $this->db->bind(':beli_ref', "BELI-ASET-{$id_aset}");
            $this->db->bind(':skip_shared2', $skipSharedBeliJournal ? 1 : 0);
            $this->db->bind(':beli_restock_ref', "BELI-ASET-{$id_aset}-%");
            $this->db->bind(':dep_ref', "DEP-%-ASET-{$id_aset}");
            $this->db->bind(':pakai_ref', "PAKAI-ASET-{$id_aset}-%");
            $jurnalRows = $this->db->resultSet();

            foreach ($jurnalRows as $jr) {
                $jid = (int)$jr['id_jurnal'];
                $this->db->query("DELETE FROM jurnal_detail WHERE id_jurnal = :id_jurnal");
                $this->db->bind(':id_jurnal', $jid);
                $this->db->execute();

                $this->db->query("DELETE FROM jurnal_umum WHERE id_jurnal = :id_jurnal");
                $this->db->bind(':id_jurnal', $jid);
                $this->db->execute();
            }

            // Hapus record utang_usaha & jurnal pelunasannya jika jurnal pembelian tidak lagi dipakai unit lain
            if (!$skipSharedBeliJournal) {
                $this->db->query(
                    "SELECT id_utang FROM utang_usaha
                     WHERE id_aset = :id_aset OR (:jid > 0 AND id_jurnal_pembelian = :jid2)"
                );
                $this->db->bind(':id_aset', $id_aset);
                $this->db->bind(':jid', $idJurnalPembelian);
                $this->db->bind(':jid2', $idJurnalPembelian);
                $utangRows = $this->db->resultSet();

                foreach ($utangRows as $ur) {
                    $idUtang = (int)$ur['id_utang'];
                    $this->db->query("SELECT id_jurnal FROM jurnal_umum WHERE referensi LIKE :bayar_ref");
                    $this->db->bind(':bayar_ref', "BAYAR-UTANG-{$idUtang}-%");
                    foreach ($this->db->resultSet() as $bj) {
                        $bjid = (int)$bj['id_jurnal'];
                        $this->db->query("DELETE FROM jurnal_detail WHERE id_jurnal = :id_jurnal");
                        $this->db->bind(':id_jurnal', $bjid);
                        $this->db->execute();
                        $this->db->query("DELETE FROM jurnal_umum WHERE id_jurnal = :id_jurnal");
                        $this->db->bind(':id_jurnal', $bjid);
                        $this->db->execute();
                    }
                    $this->db->query("DELETE FROM utang_usaha WHERE id_utang = :id_utang");
                    $this->db->bind(':id_utang', $idUtang);
                    $this->db->execute();
                }
            }

            $this->db->query("DELETE FROM {$this->table} WHERE id_aset = :id_aset");
            $this->db->bind(':id_aset', $id_aset);
            $this->db->execute();

            // Jika jurnal pembelian dibagi bersama saudara unit lain (pembelian bulk alat_kebersihan), kurangi nominalnya
            if ($skipSharedBeliJournal && $idJurnalPembelian > 0) {
                $this->db->query("SELECT COALESCE(SUM(harga_beli), 0) AS sisa_total FROM {$this->table} WHERE id_jurnal_pembelian = :jid");
                $this->db->bind(':jid', $idJurnalPembelian);
                $sisaTotal = round((float)($this->db->single()['sisa_total'] ?? 0), 2);

                if (($existing['sumber_dana'] ?? '') !== '211') {
                    $this->db->query("UPDATE jurnal_detail SET nominal = :nominal WHERE id_jurnal = :jid");
                    $this->db->bind(':nominal', $sisaTotal);
                    $this->db->bind(':jid', $idJurnalPembelian);
                    $this->db->execute();
                }
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    /**
     * Menghitung dan Membukukan Penyusutan Garis Lurus Bulanan Seluruh Aset Peralatan (TRIGGER AKUNTANSI 4)
     * Rumus: Penyusutan Bulanan = (Harga Beli - Nilai Sisa) / Umur Ekonomis (Bulan)
     * Jurnal: Debet: Beban Penyusutan Peralatan (513) | Kredit: Akumulasi Penyusutan (122)
     *
     * @param string $periodeBulan Format 'YYYY-MM'
     * @param int|null $adminId
     * @return array Ringkasan pemrosesan ['total_aset' => int, 'total_nominal' => float, 'jurnal_ids' => array]
     */
    public function processMonthlyDepreciation(string $periodeBulan, ?int $adminId = null): array
    {
        // Ambil hanya aset yang memiliki harga beli dan umur ekonomis (kategori alat_kebersihan)
        $sql = "SELECT * FROM {$this->table} 
                WHERE harga_beli > 0 AND umur_ekonomis > 0 AND kategori = 'alat_kebersihan'";
        $this->db->query($sql);
        $asets = $this->db->resultSet();

        $accountingModel = new AccountingModel();
        $processedCount = 0;
        $totalNominal = 0;
        $jurnalIds = [];

        foreach ($asets as $aset) {
            $hargaBeli     = (float)$aset['harga_beli'];
            $nilaiSisa     = (float)($aset['nilai_sisa'] ?? 0);
            $umurEkonomis  = (int)$aset['umur_ekonomis']; // dalam bulan

            if ($umurEkonomis <= 0 || $hargaBeli <= $nilaiSisa) {
                continue;
            }

            // Rumus Garis Lurus Bulanan
            $depresiasiBulanan = round(($hargaBeli - $nilaiSisa) / $umurEkonomis, 2);

            $referensi = "DEP-{$periodeBulan}-ASET-{$aset['id_aset']}";

            // Cek idempotensi: Jangan jurnal dua kali untuk aset yang sama di bulan yang sama
            $this->db->query("SELECT id_jurnal FROM jurnal_umum WHERE referensi = :ref LIMIT 1");
            $this->db->bind(':ref', $referensi);
            if ($this->db->single()) {
                continue; // Sudah pernah disusutkan untuk bulan ini
            }

            $details = [
                [
                    'kode_akun' => '513', // Beban Penyusutan Peralatan
                    'posisi'    => 'Debet',
                    'nominal'   => $depresiasiBulanan
                ],
                [
                    'kode_akun' => '122', // Akumulasi Penyusutan Peralatan
                    'posisi'    => 'Kredit',
                    'nominal'   => $depresiasiBulanan
                ]
            ];

            $deskripsi = "Penyusutan Bulanan " . $aset['nama_barang'] . " (" . $aset['kondisi'] . ") Periode " . $periodeBulan;

            $id_jurnal = $accountingModel->createJurnalEntry(date('Y-m-d'), $deskripsi, $referensi, $adminId, $details);

            if ($id_jurnal) {
                $processedCount++;
                $totalNominal += $depresiasiBulanan;
                $jurnalIds[] = $id_jurnal;
            }
        }

        return [
            'total_aset'    => $processedCount,
            'total_nominal' => $totalNominal,
            'jurnal_ids'    => $jurnalIds
        ];
    }
}

