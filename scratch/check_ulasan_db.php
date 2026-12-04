<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=db_jasabersih;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check ulasan columns
    echo "=== ULASAN TABLE ===\n";
    $cols = $pdo->query('DESCRIBE ulasan')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols as $c) echo "  " . $c['Field'] . " " . $c['Type'] . "\n";
    
    // Check pesanan columns
    echo "\n=== PESANAN TABLE (relevant cols) ===\n";
    $cols2 = $pdo->query('DESCRIBE pesanan')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols2 as $c) echo "  " . $c['Field'] . " " . $c['Type'] . "\n";
    
    // Check pesanan_detail
    echo "\n=== PESANAN_DETAIL TABLE ===\n";
    $cols3 = $pdo->query('DESCRIBE pesanan_detail')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols3 as $c) echo "  " . $c['Field'] . " " . $c['Type'] . "\n";
    
    // Sample ulasan data
    echo "\n=== ULASAN DATA (first 3) ===\n";
    $rows = $pdo->query('SELECT * FROM ulasan LIMIT 3')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) echo "  id={$r['id']} nama={$r['nama_pelanggan']} rating={$r['rating']}\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

