<?php
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath    = parse_url(BASE_URL, PHP_URL_PATH) ?: '';
if ($basePath !== '' && strpos($requestPath, $basePath) === 0) {
    $requestPath = substr($requestPath, strlen($basePath));
}
$currentRoute = '/' . trim($requestPath, '/');

$pageTitleFull = $title ?? 'Dashboard Cleaner - KosClean';
$pageHeading   = preg_replace('/\s*-\s*KosClean$/i', '', $pageTitleFull);

$karyawanName     = $_SESSION['nama_lengkap'] ?? 'Cleaner KosClean';
$karyawanInitials = strtoupper(substr(trim($karyawanName), 0, 2));
$karyawanRoleLabel = (($_SESSION['role'] ?? 'karyawan') === 'admin') ? 'Admin' : 'Karyawan';

$isActive = function (string $key) use ($currentRoute): bool {
    switch ($key) {
        case 'dashboard':
            return in_array($currentRoute, ['/karyawan', '/karyawan/index'], true);
        case 'absensi':
            return strpos($currentRoute, '/karyawan/riwayatAbsensi') === 0
                || strpos($currentRoute, '/karyawan/riwayat-absensi') === 0;
        case 'tugas':
            return strpos($currentRoute, '/karyawan/riwayatTugas') === 0
                || strpos($currentRoute, '/karyawan/riwayat-tugas') === 0;
        default:
            return false;
    }
};

$sidebarItems = [
    ['key' => 'dashboard', 'label' => 'Dashboard Cleaner', 'icon' => 'bi-person-workspace', 'url' => BASE_URL . '/karyawan'],
    ['key' => 'absensi', 'label' => 'Riwayat Absensi', 'icon' => 'bi-calendar-check', 'url' => BASE_URL . '/karyawan/riwayatAbsensi'],
    ['key' => 'tugas', 'label' => 'Riwayat Tugas', 'icon' => 'bi-clipboard2-check', 'url' => BASE_URL . '/karyawan/riwayatTugas'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitleFull) ?></title>

    <!-- Google Fonts: Sora (Judul/Logo) & Plus Jakarta Sans (Body/Menu/Tabel) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --color-dark: #282A37;
            --color-dark-deep: #282A37;
            --color-slate-blue: #8F99B5;
            --color-sand: #D8CEBE;
            --color-cream: #F4ECE1;
            --color-heading: #282A37;
            --color-body-text: #41455C;
            --color-muted: #64687F;
            --color-card-bg: #FFFFFF;
            --color-page-bg: #F6F4EF;
            --sidebar-width: 260px;
            --topbar-height: 64px;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--color-page-bg);
            color: var(--color-body-text);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, .font-sora {
            font-family: 'Sora', sans-serif;
            color: var(--color-heading);
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Layout Wrapper */
        .karyawan-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Sidebar */
        .karyawan-sidebar {
            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            background: var(--color-dark);
            color: rgba(244, 236, 225, 0.85);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1045;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease, width 0.25s ease;
            box-shadow: 4px 0 24px rgba(40, 42, 55, 0.14);
        }

        .karyawan-sidebar-brand {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.25rem;
            border-bottom: 1px solid rgba(244, 236, 225, 0.1);
            text-decoration: none;
        }

        .karyawan-brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--color-cream);
            color: var(--color-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .karyawan-brand-title {
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 1.18rem;
            letter-spacing: -0.02em;
            color: #FFFFFF;
            line-height: 1.1;
        }

        .karyawan-brand-sub {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--color-sand);
        }

        .karyawan-profile-card {
            margin: 1rem 1rem 0.5rem;
            padding: 0.8rem 0.9rem;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(244, 236, 225, 0.1);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .karyawan-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--color-cream);
            color: var(--color-dark);
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
        }

        .karyawan-avatar-status {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #22C55E;
            border: 2px solid var(--color-dark);
        }

        .karyawan-role-badge {
            display: inline-block;
            font-size: 0.66rem;
            font-weight: 700;
            padding: 0.12rem 0.5rem;
            border-radius: 999px;
            background: rgba(244, 236, 225, 0.16);
            color: var(--color-cream);
            letter-spacing: 0.03em;
        }

        .karyawan-sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 0.5rem 0.85rem 1.25rem;
        }

        .karyawan-nav-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: rgba(216, 206, 190, 0.62);
            padding: 0.85rem 0.75rem 0.4rem;
        }

        .karyawan-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.85rem;
            margin-bottom: 0.25rem;
            border-radius: 11px;
            color: rgba(244, 236, 225, 0.82);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.18s ease;
        }

        .karyawan-nav-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
            color: rgba(216, 206, 190, 0.8);
            transition: color 0.18s ease;
        }

        .karyawan-nav-link:hover {
            background: rgba(244, 236, 225, 0.1);
            color: #FFFFFF;
        }

        .karyawan-nav-link:hover i {
            color: var(--color-cream);
        }

        .karyawan-nav-link.active {
            background: var(--color-cream);
            color: var(--color-dark);
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
        }

        .karyawan-nav-link.active i {
            color: var(--color-dark);
        }

        /* Main Area */
        .karyawan-main {
            flex: 1;
            min-width: 0;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: margin-left 0.25s ease;
        }

        /* Desktop collapsed state */
        body.sidebar-collapsed .karyawan-sidebar {
            transform: translateX(-100%);
        }

        body.sidebar-collapsed .karyawan-main {
            margin-left: 0;
        }

        /* Topbar */
        .karyawan-topbar {
            height: var(--topbar-height);
            background: #FFFFFF;
            border-bottom: 1px solid #EAE5DA;
            position: sticky;
            top: 0;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            gap: 1rem;
        }

        .karyawan-toggle-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid #E5DFD3;
            background: #FAF8F4;
            color: var(--color-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.18s ease;
            flex-shrink: 0;
        }

        .karyawan-toggle-btn:hover {
            background: var(--color-cream);
        }

        .karyawan-page-title {
            font-family: 'Sora', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: var(--color-heading);
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .karyawan-content {
            flex: 1;
            padding-bottom: 2.5rem;
        }

        .karyawan-content > .container,
        .karyawan-content .container {
            max-width: 1380px;
        }

        /* Backdrop for mobile off-canvas */
        .karyawan-sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(24, 26, 36, 0.45);
            z-index: 1040;
        }

        @media (max-width: 991.98px) {
            .karyawan-sidebar {
                transform: translateX(-100%);
            }

            .karyawan-main {
                margin-left: 0;
            }

            body.sidebar-mobile-open .karyawan-sidebar {
                transform: translateX(0);
            }

            body.sidebar-mobile-open .karyawan-sidebar-backdrop {
                display: block;
            }

            .karyawan-topbar {
                padding: 0 1rem;
            }
        }

        /* Shared KosClean Utility Styles */
        .card-custom {
            background-color: var(--color-card-bg);
            border: 1px solid #ECE7DC;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(40, 42, 55, 0.04);
        }

        .btn-brand-primary {
            background-color: var(--color-dark);
            color: #FFFFFF;
            border: 1px solid var(--color-dark);
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        .btn-brand-primary:hover,
        .btn-brand-primary:focus {
            background-color: #1F212C;
            border-color: #1F212C;
            color: #FFFFFF;
        }

        .btn-brand-outline {
            background-color: transparent;
            color: var(--color-dark);
            border: 1.5px solid var(--color-sand);
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        .btn-brand-outline:hover,
        .btn-brand-outline:focus {
            background-color: var(--color-cream);
            border-color: var(--color-dark);
            color: var(--color-dark);
        }

        .badge-palette-cream {
            background-color: var(--color-cream);
            color: var(--color-dark);
            border: 1px solid var(--color-sand);
            font-weight: 600;
        }

        .badge-palette-slate {
            background-color: rgba(143, 153, 181, 0.16);
            color: var(--color-dark);
            border: 1px solid rgba(143, 153, 181, 0.35);
            font-weight: 600;
        }

        .form-control, .form-select {
            border-color: #DFD8CA;
            border-radius: 10px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--color-dark);
            box-shadow: 0 0 0 0.2rem rgba(40, 42, 55, 0.12);
        }
    </style>
</head>
<body>
<div class="karyawan-sidebar-backdrop" id="karyawanSidebarBackdrop"></div>

<div class="karyawan-wrapper">
    <!-- Left Sidebar -->
    <aside class="karyawan-sidebar" id="karyawanSidebar" aria-label="Navigasi Cleaner">
        <a href="<?= BASE_URL ?>/karyawan" class="karyawan-sidebar-brand">
            <div class="d-flex align-items-center gap-2">
                <span class="karyawan-brand-mark">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#282A37" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 4l-7.5 7.5"/>
                        <path d="M9.6 11l3.4 3.4"/>
                        <path d="M10.8 9.8L3.8 14.6l5.6 5.6 4.8-7Z"/>
                        <path d="M5.6 16.4l2-2"/>
                        <path d="M7.6 18.4l2-2"/>
                    </svg>
                </span>
                <div>
                    <div class="karyawan-brand-title">KosClean</div>
                    <div class="karyawan-brand-sub">Portal Cleaner</div>
                </div>
            </div>
        </a>

        <div class="karyawan-profile-card">
            <div class="karyawan-avatar">
                <?= e($karyawanInitials) ?>
                <span class="karyawan-avatar-status" title="Aktif Bertugas"></span>
            </div>
            <div class="overflow-hidden">
                <div class="text-white fw-semibold text-truncate mb-1" style="font-size: 0.85rem;">
                    <?= e($karyawanName) ?>
                </div>
                <span class="karyawan-role-badge"><?= e($karyawanRoleLabel) ?></span>
            </div>
        </div>

        <nav class="karyawan-sidebar-nav">
            <div class="karyawan-nav-label">Menu Lapangan</div>
            <?php foreach ($sidebarItems as $item): ?>
                <?php $active = $isActive($item['key']); ?>
                <a href="<?= $item['url'] ?>" class="karyawan-nav-link <?= $active ? 'active' : '' ?>">
                    <i class="bi <?= $item['icon'] ?>"></i>
                    <span class="text-truncate"><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="p-3 border-top" style="border-color: rgba(244, 236, 225, 0.1) !important;">
            <a href="<?= BASE_URL ?>/auth/logout" class="karyawan-nav-link mb-0" style="color: #FCA5A5;">
                <i class="bi bi-box-arrow-right" style="color: #FCA5A5;"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Right Wrapper -->
    <div class="karyawan-main">
        <!-- Topbar -->
        <header class="karyawan-topbar">
            <div class="d-flex align-items-center gap-3 min-width-0">
                <button type="button" class="karyawan-toggle-btn" id="sidebarToggleBtn" aria-label="Toggle Menu Sidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="karyawan-page-title"><?= e($pageHeading) ?></h1>
            </div>

            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <div class="dropdown">
                    <button class="btn btn-sm dropdown-toggle d-flex align-items-center gap-2 rounded-pill px-3 py-1"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false"
                            style="background-color: var(--color-cream); color: var(--color-dark); border: 1px solid var(--color-sand); font-weight: 600; font-size: 0.82rem;">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                              style="width: 24px; height: 24px; background: var(--color-dark); color: #fff; font-size: 0.7rem;">
                            <?= e($karyawanInitials) ?>
                        </span>
                        <span class="d-none d-sm-inline"><?= e($karyawanName) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2 mt-2" style="min-width: 210px;">
                        <li class="px-3 py-2 border-bottom mb-1" style="border-color: #EFECE6 !important;">
                            <div class="fw-bold small" style="color: var(--color-heading);"><?= e($karyawanName) ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;"><?= e($karyawanRoleLabel) ?> KosClean</div>
                        </li>
                        <li>
                            <a class="dropdown-item rounded-3 py-2 small text-danger fw-semibold" href="<?= BASE_URL ?>/auth/logout">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="karyawan-content">
            <div class="container pt-3 pb-0">
                <?= display_flash() ?>
            </div>
