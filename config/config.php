<?php
/**
 * Konfigurasi Aplikasi & Database Jasa Bersih Kos
 */

// Deteksi otomatis BASE_URL agar fleksibel di CLI server (php -S) maupun Apache/XAMPP
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';

    if (isset($_SERVER['SERVER_SOFTWARE']) && stripos($_SERVER['SERVER_SOFTWARE'], 'Development Server') !== false) {
        // Jika dijalankan dengan: php -S localhost:8000 router.php
        define('BASE_URL', rtrim($protocol . $host, '/'));
    } else {
        // Jika dijalankan di Apache / XAMPP / Laragon (contoh: http://localhost/kosclean/public)
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $subfolder = ($scriptDir === '/' || $scriptDir === '.') ? '' : $scriptDir;
        define('BASE_URL', rtrim($protocol . $host . $subfolder, '/'));
    }
}

// Konfigurasi Database PDO (Gunakan 127.0.0.1 untuk mencegah isu resolusi IPv6 pada Windows)
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_jasabersih');
define('DB_PORT', '3306');
define('DB_CHARSET', 'utf8mb4');

// Daftar Nomor WhatsApp Admin CS KosClean
define('ADMIN_WHATSAPP_LIST', [
    ['label' => 'Admin 1', 'number' => '62859131033551', 'display' => '+62 859-1310-33551'],
    ['label' => 'Admin 2', 'number' => '62895390472828', 'display' => '+62 895-3904-72828'],
    ['label' => 'Admin 3', 'number' => '6285742640017',  'display' => '+62 857-4264-0017'],
]);
