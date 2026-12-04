<?php
/**
 * Router untuk PHP Built-in Web Server
 * Memungkinkan URL rewriting berjalan mulus tanpa Apache .htaccess.
 *
 * Cara menjalankan:
 * php -S localhost:8000 router.php
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$publicDir = __DIR__ . '/public';
$filePath = $publicDir . $uri;

// 1. Jika mengakses file fisik yang ada di public/ (css, js, gambar, dsb.)
if ($uri !== '/' && file_exists($filePath) && !is_dir($filePath)) {
    // Tangani MIME type secara eksplisit agar file dengan nama multi-dot (misal img_xxx.yyy.jpeg)
    // tetap diakui dengan benar oleh PHP built-in server
    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    $mimeMap = [
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'png'   => 'image/png',
        'gif'   => 'image/gif',
        'webp'  => 'image/webp',
        'svg'   => 'image/svg+xml',
        'css'   => 'text/css',
        'js'    => 'application/javascript',
        'json'  => 'application/json',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
        'ico'   => 'image/x-icon',
        'pdf'   => 'application/pdf',
    ];

    if (isset($mimeMap[$ext])) {
        // Set MIME type secara eksplisit dan kirim file langsung
        header('Content-Type: ' . $mimeMap[$ext]);
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: public, max-age=86400');
        readfile($filePath);
        exit;
    }

    return false; // Biarkan server bawaan PHP tangani ekstensi lain
}

// 2. Arahkan seluruh rute URL lainnya ke Front Controller
$_GET['url'] = ltrim($uri, '/');
require_once $publicDir . '/index.php';
