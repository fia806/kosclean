<?php
require_once __DIR__ . '/AccountingModel.php';

/**
 * Class UtangUsahaModel
 * Model untuk mengelola tabel 'utang_usaha' (pembelian kredit & pelunasan akun 211)
 */
class UtangUsahaModel
{
    private string $table = 'utang_usaha';
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Mengambil seluruh daftar utang usaha (prioritas yang belum lunas / cicilan terlebih dahulu)
     */
    public function getAll(): array
    {
        $sql = "SELECT * FROM {$this->table}
                ORDER BY FIELD(status, 'belum_lunas', 'cicilan', 'lunas'),
                         CASE WHEN jatuh_tempo IS NULL THEN 1 ELSE 0 END ASC,
                         jatuh_tempo ASC,
                         id_utang DESC";
        $this->db->query($sql);
        return $this->db->resultSet();
    }

    /**
     * Mengambil satu record utang usaha
     */
    public function getById(int $id_utang)
    {
        $this->db->query("SELECT * FROM {$this->table} WHERE id_utang = :id_utang LIMIT 1");
        $this->db->bind(':id_utang', $id_utang);
        return $this->db->single();
    }

    /**
     * Ringkasan total sisa utang usaha aktif & jumlah tagihan aktif
     */
    public function getSummary(): array
    {
        $sql = "SELECT
                    COUNT(CASE WHEN status != 'lunas' THEN 1 END) AS count_aktif,
                    COALESCE(SUM(CASE WHEN status != 'lunas' THEN sisa_utang ELSE 0 END), 0) AS total_sisa_utang,
                    COALESCE(SUM(total_tagihan), 0) AS total_tagihan,
                    COALESCE(SUM(jumlah_dibayar), 0) AS total_dibayar
                FROM {$this->table}";
        $this->db->query($sql);
        $row = $this->db->single();

        return [
            'count_aktif'      => (int)($row['count_aktif'] ?? 0),
            'total_sisa_utang' => (float)($row['total_sisa_utang'] ?? 0),
            'total_tagihan'    => (float)($row['total_tagihan'] ?? 0),
            'total_dibayar'    => (float)($row['total_dibayar'] ?? 0),
        ];
    }

    /**
     * Mencatat tagihan utang usaha baru dari pembelian kredit aset/perlengkapan
     */
    public function createFromPurchase(array $data): int
    {
        $totalTagihan  = round((float)$data['total_tagihan'], 2);
        $jumlahDibayar = round((float)($data['jumlah_dibayar'] ?? 0), 2);
        $sisaUtang     = max(0, round($totalTagihan - $jumlahDibayar, 2));

        if ($sisaUtang <= 0.01) {
            $sisaUtang = 0.0;
            $status    = 'lunas';
        } elseif ($jumlahDibayar > 0) {
            $status = 'cicilan';
        } else {
            $status = 'belum_lunas';
        }

        $sql = "INSERT INTO {$this->table}
                    (id_aset, id_jurnal_pembelian, supplier, keterangan_barang, tanggal_transaksi, jatuh_tempo, total_tagihan, jumlah_dibayar, sisa_utang, status)
                VALUES
                    (:id_aset, :id_jurnal, :supplier, :keterangan_barang, :tanggal_transaksi, :jatuh_tempo, :total_tagihan, :jumlah_dibayar, :sisa_utang, :status)";

        $this->db->query($sql);
        $this->db->bind(':id_aset', $data['id_aset'] ?? null);
        $this->db->bind(':id_jurnal', $data['id_jurnal_pembelian'] ?? null);
        $this->db->bind(':supplier', $data['supplier']);
        $this->db->bind(':keterangan_barang', $data['keterangan_barang']);
        $this->db->bind(':tanggal_transaksi', $data['tanggal_transaksi']);
        $this->db->bind(':jatuh_tempo', !empty($data['jatuh_tempo']) ? $data['jatuh_tempo'] : null);
        $this->db->bind(':total_tagihan', $totalTagihan);
        $this->db->bind(':jumlah_dibayar', $jumlahDibayar);
        $this->db->bind(':sisa_utang', $sisaUtang);
        $this->db->bind(':status', $status);
        $this->db->execute();

        return (int)$this->db->lastInsertId();
    }

    /**
     * Mencatat pembayaran / pelunasan utang usaha secara atomik (ACID):
     * Jurnal otomatis: Debet 211 Utang Usaha | Kredit 111/112 Kas/Bank
     *
     * @return array|false ['id_jurnal' => int, 'nominal_bayar' => float, 'sisa_utang' => float, 'status' => string]
     */
    public function bayarUtang(
        int $id_utang,
        float $nominalBayar,
        string $sumberKas,
        string $tanggalBayar,
        string $keterangan = '',
        ?int $adminId = null
    ) {
        $utang = $this->getById($id_utang);
        if (!$utang || $utang['status'] === 'lunas' || (float)$utang['sisa_utang'] <= 0) {
            return false;
        }
        if (!in_array($sumberKas, ['111', '112'], true) || $nominalBayar <= 0) {
            return false;
        }

        $sisaSaatIni = round((float)$utang['sisa_utang'], 2);
        $bayar       = min(round($nominalBayar, 2), $sisaSaatIni);
        if ($bayar <= 0) {
            return false;
        }

        $accountingModel = new AccountingModel();
        $deskripsi       = "Pelunasan Utang Usaha: {$utang['supplier']} ({$utang['keterangan_barang']})";
        if ($keterangan !== '') {
            $deskripsi .= " - {$keterangan}";
        }
        $referensi = "BAYAR-UTANG-{$id_utang}-" . date('YmdHis');

        $details = [
            [
                'kode_akun' => '211', // Utang Usaha berkurang di Debet
                'posisi'    => 'Debet',
                'nominal'   => $bayar
            ],
            [
                'kode_akun' => $sumberKas, // Kas Tunai (111) atau Kas Bank (112) berkurang di Kredit
                'posisi'    => 'Kredit',
                'nominal'   => $bayar
            ]
        ];

        $ownsTransaction = !$this->db->inTransaction();

        try {
            if ($ownsTransaction) {
                $this->db->beginTransaction();
            }

            $idJurnal = $accountingModel->createJurnalEntry(
                $tanggalBayar,
                $deskripsi,
                $referensi,
                $adminId,
                $details
            );
            if (!$idJurnal) {
                throw new Exception('Gagal membuat jurnal pelunasan utang usaha.');
            }

            $newDibayar = round((float)$utang['jumlah_dibayar'] + $bayar, 2);
            $newSisa    = max(0.0, round((float)$utang['total_tagihan'] - $newDibayar, 2));
            if ($newSisa <= 0.01) {
                $newSisa   = 0.0;
                $newStatus = 'lunas';
            } else {
                $newStatus = 'cicilan';
            }

            $this->db->query(
                "UPDATE {$this->table}
                 SET jumlah_dibayar = :dibayar, sisa_utang = :sisa, status = :status
                 WHERE id_utang = :id_utang"
            );
            $this->db->bind(':dibayar', $newDibayar);
            $this->db->bind(':sisa', $newSisa);
            $this->db->bind(':status', $newStatus);
            $this->db->bind(':id_utang', $id_utang);
            $this->db->execute();

            if ($ownsTransaction) {
                $this->db->commit();
            }

            return [
                'id_jurnal'     => (int)$idJurnal,
                'nominal_bayar' => $bayar,
                'sisa_utang'    => $newSisa,
                'status'        => $newStatus,
            ];
        } catch (Exception $e) {
            if ($ownsTransaction && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }
}
