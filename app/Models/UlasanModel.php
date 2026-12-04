<?php
/**
 * Class UlasanModel
 * Model untuk mengelola tabel 'ulasan' — Customer Reviews
 *
 * Skema SQL (jalankan di phpMyAdmin):
 * CREATE TABLE ulasan (
 *   id          INT AUTO_INCREMENT PRIMARY KEY,
 *   nama_pelanggan VARCHAR(120) NOT NULL,
 *   teks_ulasan TEXT NOT NULL,
 *   rating      TINYINT(1) DEFAULT NULL COMMENT '1-5, NULL jika tidak diisi',
 *   foto_before VARCHAR(255) DEFAULT NULL,
 *   foto_after  VARCHAR(255) DEFAULT NULL,
 *   created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
 * ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 */
class UlasanModel
{
    private string $table = 'ulasan';
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /** Semua ulasan, terbaru dulu */
    public function getAll(): array
    {
        $this->db->query("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        return $this->db->resultSet();
    }

    /** Ulasan publik terbaru (limit N) */
    public function getPublic(int $limit = 20): array
    {
        $this->db->query(
            "SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT :limit"
        );
        $this->db->bind(':limit', $limit, \PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    /** Ambil satu ulasan */
    public function getById(int $id)
    {
        $this->db->query("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /** Tambah ulasan baru (Admin) */
    public function create(array $data): int|false
    {
        $sql = "INSERT INTO {$this->table}
                    (nama_pelanggan, teks_ulasan, rating, foto_before, foto_after)
                VALUES
                    (:nama_pelanggan, :teks_ulasan, :rating, :foto_before, :foto_after)";
        $this->db->query($sql);
        $this->db->bind(':nama_pelanggan', $data['nama_pelanggan']);
        $this->db->bind(':teks_ulasan',    $data['teks_ulasan']);
        $this->db->bind(':rating',         $data['rating'] ?? null);
        $this->db->bind(':foto_before',    $data['foto_before'] ?? null);
        $this->db->bind(':foto_after',     $data['foto_after'] ?? null);
        return $this->db->execute() ? (int)$this->db->lastInsertId() : false;
    }

    /** Update ulasan */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table}
                SET nama_pelanggan = :nama_pelanggan,
                    teks_ulasan    = :teks_ulasan,
                    rating         = :rating";

        if (array_key_exists('foto_before', $data)) {
            $sql .= ', foto_before = :foto_before';
        }
        if (array_key_exists('foto_after', $data)) {
            $sql .= ', foto_after = :foto_after';
        }
        $sql .= ' WHERE id = :id';

        $this->db->query($sql);
        $this->db->bind(':id',             $id);
        $this->db->bind(':nama_pelanggan', $data['nama_pelanggan']);
        $this->db->bind(':teks_ulasan',    $data['teks_ulasan']);
        $this->db->bind(':rating',         $data['rating'] ?? null);
        if (array_key_exists('foto_before', $data)) {
            $this->db->bind(':foto_before', $data['foto_before']);
        }
        if (array_key_exists('foto_after', $data)) {
            $this->db->bind(':foto_after', $data['foto_after']);
        }
        return $this->db->execute();
    }

    /** Hapus ulasan */
    public function delete(int $id): bool
    {
        $this->db->query("DELETE FROM {$this->table} WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /** Total jumlah ulasan */
    public function count(): int
    {
        $this->db->query("SELECT COUNT(*) AS total FROM {$this->table}");
        $r = $this->db->single();
        return (int)($r['total'] ?? 0);
    }

    /** Rata-rata rating */
    public function avgRating(): float
    {
        $this->db->query("SELECT AVG(rating) AS avg_r FROM {$this->table} WHERE rating IS NOT NULL");
        $r = $this->db->single();
        return round((float)($r['avg_r'] ?? 0), 1);
    }
}

