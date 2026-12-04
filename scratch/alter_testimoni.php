<?php
/**
 * Alter tabel testimoni: tambah kolom foto_before dan foto_after
 * dan hapus link ulasan dari navbar
 */
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=db_jasabersih;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Cek apakah kolom foto_before sudah ada
    $cols = $pdo->query('DESCRIBE testimoni')->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('foto_before', $cols)) {
        $pdo->exec("ALTER TABLE testimoni ADD COLUMN foto_before VARCHAR(255) DEFAULT NULL AFTER foto_testimoni");
        echo "✅ Kolom foto_before ditambahkan\n";
    } else {
        echo "ℹ️  Kolom foto_before sudah ada\n";
    }
    
    if (!in_array('foto_after', $cols)) {
        $pdo->exec("ALTER TABLE testimoni ADD COLUMN foto_after VARCHAR(255) DEFAULT NULL AFTER foto_before");
        echo "✅ Kolom foto_after ditambahkan\n";
    } else {
        echo "ℹ️  Kolom foto_after sudah ada\n";
    }
    
    // Migrate existing foto_testimoni ke foto_after (jika ada isinya)
    $updated = $pdo->exec("UPDATE testimoni SET foto_after = foto_testimoni WHERE foto_testimoni IS NOT NULL AND foto_after IS NULL");
    echo "✅ Migrasi foto_testimoni -> foto_after: {$updated} baris\n";
    
    echo "\n=== Final struktur ===\n";
    $cols2 = $pdo->query('DESCRIBE testimoni')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols2 as $c) echo "  {$c['Field']} {$c['Type']}\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

