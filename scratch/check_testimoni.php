<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=db_jasabersih;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== TESTIMONI TABLE ===\n";
    $cols = $pdo->query('DESCRIBE testimoni')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols as $c) echo "  " . $c['Field'] . " " . $c['Type'] . " " . ($c['Null'] === 'YES' ? 'NULL' : 'NOT NULL') . "\n";
    
    echo "\n=== TESTIMONI DATA ===\n";
    $rows = $pdo->query('SELECT * FROM testimoni LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        echo "  id={$r['id_testimoni']} pesanan={$r['id_pesanan']} pelanggan={$r['id_pelanggan']} rating={$r['rating']} status={$r['status_publikasi']}\n";
        echo "    foto_testimoni=" . ($r['foto_testimoni'] ?? 'NULL') . "\n";
    }
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

