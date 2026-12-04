<?php
/**
 * Class TestimoniModel
 * Model untuk mengelola tabel 'testimoni'
 */
class TestimoniModel
{
    private string $table = 'testimoni';
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Mengambil testimoni yang berstatus 'tampilkan' untuk landing page
     */
    public function getPublished(int $limit = 6): array
    {
        $sql = "SELECT t.*, u.nama_lengkap AS nama_pelanggan, l.nama_layanan
                FROM {$this->table} t
                JOIN users u ON t.id_pelanggan = u.id_user
                JOIN pesanan p ON t.id_pesanan = p.id_pesanan
                LEFT JOIN pesanan_detail pd ON p.id_pesanan = pd.id_pesanan
                LEFT JOIN layanan l ON pd.id_layanan = l.id_layanan
                WHERE t.status_publikasi = 'tampilkan'
                ORDER BY t.id_testimoni DESC
                LIMIT :limit";

        $this->db->query($sql);
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    /**
     * Cek apakah pesanan tertentu sudah memiliki testimoni
     */
    public function getByPesananId(string $id_pesanan)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id_pesanan = :id_pesanan LIMIT 1";
        $this->db->query($sql);
        $this->db->bind(':id_pesanan', $id_pesanan);
        return $this->db->single();
    }

    /**
     * Mengambil semua testimoni milik pelanggan tertentu
     */
    public function getByPelangganId(int $id_pelanggan): array
    {
        $sql = "SELECT t.*, p.tanggal_jadwal, l.nama_layanan 
                FROM {$this->table} t
                LEFT JOIN pesanan p ON t.id_pesanan = p.id_pesanan
                LEFT JOIN pesanan_detail pd ON p.id_pesanan = pd.id_pesanan
                LEFT JOIN layanan l ON pd.id_layanan = l.id_layanan
                WHERE t.id_pelanggan = :id_pelanggan 
                ORDER BY t.id_testimoni DESC";
        $this->db->query($sql);
        $this->db->bind(':id_pelanggan', $id_pelanggan);
        return $this->db->resultSet();
    }

    /**
     * Tambah testimoni baru oleh pelanggan (Hanya kolom foto_testimoni sesuai revisi database terbaru)
     */
    public function create(array $data)
    {
        $fotoBefore    = $data['foto_before'] ?? null;
        $fotoAfter     = $data['foto_after'] ?? null;
        $fotoTestimoni = $data['foto_testimoni'] ?? ($fotoAfter ?? $fotoBefore);

        $sql = "INSERT INTO {$this->table}
                    (id_pesanan, id_pelanggan, rating, ulasan, foto_testimoni, foto_before, foto_after, status_publikasi)
                VALUES
                    (:id_pesanan, :id_pelanggan, :rating, :ulasan, :foto_testimoni, :foto_before, :foto_after, :status_publikasi)";

        $this->db->query($sql);
        $this->db->bind(':id_pesanan',      $data['id_pesanan']);
        $this->db->bind(':id_pelanggan',    $data['id_pelanggan']);
        $this->db->bind(':rating',          $data['rating']);
        $this->db->bind(':ulasan',          $data['ulasan']);
        $this->db->bind(':foto_testimoni',  $fotoTestimoni);
        $this->db->bind(':foto_before',     $fotoBefore);
        $this->db->bind(':foto_after',      $fotoAfter);
        $this->db->bind(':status_publikasi', $data['status_publikasi'] ?? 'tampilkan');

        if ($this->db->execute()) {
            return (int) $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Ubah status publikasi oleh Admin
     */
    public function updatePublikasi(int $id_testimoni, string $status): bool
    {
        $sql = "UPDATE {$this->table} SET status_publikasi = :status WHERE id_testimoni = :id_testimoni";
        $this->db->query($sql);
        $this->db->bind(':status', $status);
        $this->db->bind(':id_testimoni', $id_testimoni);
        return $this->db->execute();
    }

    /**
     * Semua testimoni untuk admin — JOIN users & layanan
     */
    public function getAllForAdmin(): array
    {
        $sql = "SELECT t.*,
                       COALESCE(u.nama_lengkap, t.id_pelanggan) AS nama_pelanggan,
                       l.nama_layanan,
                       p.id_pesanan AS pesanan_id
                FROM {$this->table} t
                LEFT JOIN users u ON t.id_pelanggan = u.id_user
                LEFT JOIN pesanan p ON t.id_pesanan = p.id_pesanan
                LEFT JOIN pesanan_detail pd ON p.id_pesanan = pd.id_pesanan
                LEFT JOIN layanan l ON pd.id_layanan = l.id_layanan
                ORDER BY t.id_testimoni DESC";
        $this->db->query($sql);
        return $this->db->resultSet();
    }

    /** Ambil satu testimoni by id */
    public function getByIdTestimoni(int $id)
    {
        $sql = "SELECT t.*,
                       COALESCE(u.nama_lengkap, t.id_pelanggan) AS nama_pelanggan,
                       l.nama_layanan
                FROM {$this->table} t
                LEFT JOIN users u ON t.id_pelanggan = u.id_user
                LEFT JOIN pesanan p ON t.id_pesanan = p.id_pesanan
                LEFT JOIN pesanan_detail pd ON p.id_pesanan = pd.id_pesanan
                LEFT JOIN layanan l ON pd.id_layanan = l.id_layanan
                WHERE t.id_testimoni = :id LIMIT 1";
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /** Update testimoni oleh admin (edit teks, rating, foto, status) */
    public function updateByAdmin(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table}
                SET ulasan           = :ulasan,
                    rating           = :rating,
                    status_publikasi = :status_publikasi";

        if (array_key_exists('foto_before', $data)) {
            $sql .= ', foto_before = :foto_before';
        }
        if (array_key_exists('foto_after', $data)) {
            $sql .= ', foto_after = :foto_after';
        }
        if (array_key_exists('foto_testimoni', $data)) {
            $sql .= ', foto_testimoni = :foto_testimoni';
        }
        $sql .= ' WHERE id_testimoni = :id';

        $this->db->query($sql);
        $this->db->bind(':id',              $id);
        $this->db->bind(':ulasan',          $data['ulasan']);
        $this->db->bind(':rating',          $data['rating'] ?? null);
        $this->db->bind(':status_publikasi', $data['status_publikasi'] ?? 'tampilkan');
        if (array_key_exists('foto_before', $data)) {
            $this->db->bind(':foto_before', $data['foto_before']);
        }
        if (array_key_exists('foto_after', $data)) {
            $this->db->bind(':foto_after',  $data['foto_after']);
        }
        if (array_key_exists('foto_testimoni', $data)) {
            $this->db->bind(':foto_testimoni', $data['foto_testimoni']);
        }
        return $this->db->execute();
    }

    /** Hapus testimoni */
    public function deleteById(int $id): bool
    {
        $this->db->query("DELETE FROM {$this->table} WHERE id_testimoni = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /** Hitung total */
    public function countAll(): int
    {
        $this->db->query("SELECT COUNT(*) AS total FROM {$this->table}");
        $r = $this->db->single();
        return (int)($r['total'] ?? 0);
    }

    /** Rata-rata rating */
    public function avgRatingAll(): float
    {
        $this->db->query("SELECT AVG(rating) AS avg_r FROM {$this->table} WHERE rating IS NOT NULL");
        $r = $this->db->single();
        return round((float)($r['avg_r'] ?? 0), 1);
    }
}
