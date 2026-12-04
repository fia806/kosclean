<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'KosClean - Jasa Bersih Kos Semarang') ?></title>
    
    <!-- Google Fonts: Sora (Logo, H1, Judul Kartu) + Plus Jakarta Sans (Semua Teks Lainnya) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Tema Warna Eksklusif Sesuai Palet Gambar 4 Warna -->
    <style>
        :root {
            /* 4 WARNA UTAMA SESUAI PALET */
            --color-dark: #3B3E52;          /* Navy / Deep Slate */
            --color-slate-blue: #8F99B5;    /* Slate Blue */
            --color-sand: #D8CEBE;          /* Warm Oatmeal Sand */
            --color-cream: #F4ECE1;         /* Warm Vanilla Cream */
            
            /* Warna Pendukung Kontras Tinggi */
            --color-dark-deep: #3B3E52;     /* Selaras Hero & Footer (#3B3E52) */
            --color-heading: #2D3047;       /* Judul Utama */
            --color-body-text: #41455C;     /* Penjelasan / Body */
            --color-muted: #64687F;         /* Teks sekunder */
            --color-card-bg: #FFFFFF;       /* Background kartu putih bersih */
            --color-page-bg: #FAF6ED;       /* Canvas latar belakang: warm cream lembut */
            
            /* Gradasi Harmonis & Modern */
            --gradient-primary: linear-gradient(135deg, #3B3E52 0%, #282A37 60%, #484B6A 100%);
            --gradient-hero: linear-gradient(140deg, #3B3E52 0%, #282A37 60%, #323548 100%);
            --primary-gradient: linear-gradient(135deg, #3B3E52 0%, #282A37 60%, #484B6A 100%);
            --gradient-cream-sand: linear-gradient(135deg, #F4ECE1 0%, #D8CEBE 100%);
            
            /* Alias kompatibilitas tema */
            --color-deep-blue: #484B6A;
            --color-deep-dark: #2F3249;
            --color-marine: #8F99B5;
            --color-mist: #FAF1DC;
            --color-mist-light: #F4EFE6;
            
            /* Shadow Halus, Santai & Modern */
            --shadow-card: 0 10px 30px -8px rgba(72, 75, 106, 0.12);
            --shadow-hover: 0 18px 42px -10px rgba(72, 75, 106, 0.22);
        }

        /* TIPOGRAFI: SORA (LOGO, H1, H2, JUDUL KARTU, FOOTER HEADING) + PLUS JAKARTA SANS (SEMUA TEKS LAINNYA) */
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 0.98rem;
            font-weight: 400;
            line-height: 1.6;
            background-color: var(--color-page-bg);
            color: var(--color-body-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        /* FONT SORA KHUSUS: LOGO 'KosClean', JUDUL (h1, h2, judul kartu, judul kolom footer) */
        h1, h2, .h1, .h2,
        .navbar-brand,
        .navbar-brand-logo,
        .hero-title,
        .hero-service-title,
        .card-title,
        .footer-heading,
        .font-sora {
            font-family: 'Sora', sans-serif !important;
            letter-spacing: -0.02em;
            font-weight: 700;
        }

        /* FONT PLUS JAKARTA SANS UNTUK SELURUH TEKS LAINNYA */
        h3, h4, h5, h6,
        p, .font-body, .text-explanation,
        .nav-link, .btn, .badge,
        .form-control, .form-select, small, span, li, a {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        h3, h4, h5, h6 {
            font-weight: 700;
            color: var(--color-heading);
            letter-spacing: -0.015em;
            line-height: 1.3;
        }

        p, .font-body, .text-explanation {
            color: var(--color-body-text);
            font-size: 0.96rem;
            margin-bottom: 1rem;
        }

        /* TABULAR NUMS & FONT SEMIBOLD AGAR ANGKA SEJAJAR RAPI & MENYATU ALAMI */
        .tabular-nums {
            font-variant-numeric: tabular-nums !important;
        }

        .font-semibold, .fw-semibold {
            font-weight: 600 !important;
        }

        .whitespace-nowrap, .text-nowrap {
            white-space: nowrap !important;
        }

        .lead {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.1rem;
            font-weight: 400;
            line-height: 1.65;
            color: var(--color-body-text);
        }

        .main-content {
            flex: 1 0 auto;
        }

        /* HERO SECTION KHUSUS (PASTI KONTRAS TINGGI, TEKS PUTIH & CREAM NYAMAN) */
        .hero-banner {
            background: var(--gradient-hero) !important;
            color: #FFFFFF !important;
            border-radius: 0 0 44px 44px;
            box-shadow: 0 16px 40px -12px rgba(47, 50, 73, 0.4);
            position: relative;
        }

        .hero-banner h1, .hero-banner h2, .hero-banner h3, .hero-banner .font-heading {
            color: #FFFFFF !important;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }

        .hero-banner p, .hero-banner .lead {
            color: #FAF1DC !important; /* Warm vanilla cream yang sangat kontras dan ramah dibaca di latar gelap */
            font-weight: 400;
        }

        .hero-badge {
            background-color: rgba(244, 236, 225, 0.12);
            border: 1px solid rgba(244, 236, 225, 0.25);
            color: #F4ECE1 !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
        }

        /* NAVBAR SOLID NAVY (#3B3E52) MENYENTUH TOP 0 TANPA CELAH */
        .navbar-custom {
            background-color: #3B3E52 !important;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            box-shadow: 0 4px 20px rgba(24, 26, 36, 0.35);
            border-bottom: 1px solid rgba(244, 236, 225, 0.12);
            top: 0 !important;
            margin: 0 !important;
            width: 100% !important;
            border-radius: 0 !important;
            z-index: 1030;
        }

        .navbar-brand-logo {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 1.45rem;
            letter-spacing: -0.02em;
            color: #FFFFFF !important;
        }

        .nav-link {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 500;
            font-size: 0.94rem;
            line-height: 1.6;
            color: #D1D5DB !important;
            transition: all 0.25s ease;
            padding: 8px 16px !important;
            border-radius: 50px;
        }

        .nav-link:hover, .nav-link.active {
            color: #FFFFFF !important;
            background-color: rgba(244, 236, 225, 0.14);
        }

        /* KARTU LAYANAN GLASSMORPHISM & AMBIENT GLOW (ANTIGRAVITY) */
        .hero-ambient-glow {
            position: absolute;
            inset: -28px;
            background: radial-gradient(circle at 60% 42%, rgba(244, 236, 225, 0.22), rgba(143, 153, 181, 0.14) 48%, transparent 72%);
            filter: blur(38px);
            pointer-events: none;
            z-index: 0;
        }

        .hero-glass-card {
            position: relative;
            z-index: 1;
            background: rgba(40, 42, 55, 0.65);
            border: 1px solid rgba(244, 236, 225, 0.18);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            box-shadow: 0 24px 48px -12px rgba(15, 17, 26, 0.45);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.35s ease;
        }

        .hero-glass-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 32px 64px -12px rgba(15, 17, 26, 0.55), 0 0 30px rgba(244, 236, 225, 0.2);
            border-color: rgba(244, 236, 225, 0.42);
        }

        .hero-service-item {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(244, 236, 225, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease, border-color 0.3s ease;
        }

        .hero-service-item:hover {
            transform: translateY(-2px);
            background: rgba(244, 236, 225, 0.12);
            border-color: rgba(244, 236, 225, 0.25);
            box-shadow: 0 8px 20px -6px rgba(0, 0, 0, 0.25);
        }

        /* TOMBOL (PILL SHAPE, TACTILE, SANTAI & RAMAH PENGGUNA) */
        .btn-brand-primary {
            background: var(--gradient-primary);
            color: #FFFFFF !important;
            border: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            padding: 12px 28px;
            border-radius: 50px;
            transition: transform 0.3s ease, box-shadow 0.3s ease, filter 0.3s ease;
            box-shadow: 0 6px 20px rgba(72, 75, 106, 0.3);
        }

        .btn-brand-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(72, 75, 106, 0.4);
            filter: brightness(1.08);
        }

        /* Tombol CTA Warm Cream (#F4ECE1) */
        .btn-brand-cta {
            background-color: #F4ECE1 !important;
            color: #282A37 !important;
            border: 1.5px solid #F4ECE1 !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            padding: 11px 26px;
            border-radius: 50px;
            transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.16);
        }

        .btn-brand-cta:hover {
            background-color: #FAF1DC !important;
            border-color: #FAF1DC !important;
            color: #282A37 !important;
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(15, 17, 28, 0.28);
        }

        .btn-brand-outline {
            border: 2px solid var(--color-dark);
            color: var(--color-dark) !important;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            padding: 10px 24px;
            border-radius: 50px;
            background: transparent;
            transition: all 0.25s ease;
        }

        .btn-brand-outline:hover {
            background-color: var(--color-dark);
            color: #FFFFFF !important;
            transform: translateY(-2px);
        }

        /* CARD SANTAI & AESTHETIC (LATAR PUTIH BERSIH AGAR TULISAN SUPER JELAS) */
        .card-custom {
            border: 1.5px solid var(--color-sand) !important;
            border-radius: 24px !important;
            background: var(--color-card-bg) !important;
            box-shadow: var(--shadow-card);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .card-custom:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
            border-color: var(--color-slate-blue) !important;
        }

        /* BADGES LEMBUT & KONTRAS */
        .badge-palette-cream, .badge-mist {
            background-color: var(--color-cream) !important;
            color: var(--color-dark) !important;
            border: 1px solid var(--color-sand);
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            padding: 7px 16px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-palette-slate, .badge-marine {
            background-color: var(--color-slate-blue) !important;
            color: #FFFFFF !important;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            padding: 7px 16px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-palette-dark, .badge-dark {
            background-color: var(--color-dark) !important;
            color: #FFFFFF !important;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            padding: 7px 16px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* BOKS PERINGATAN KEAMANAN SANTAI */
        .alert-security-warning {
            background-color: #FFFDF5;
            border: 2px dashed #D8CEBE;
            color: var(--color-heading);
            border-radius: 20px;
            padding: 20px 24px;
        }

        /* FORM INPUT DENGAN SUDUT SANTAI & TEKS TEGAS */
        .form-control, .form-select {
            border-radius: 16px;
            border: 1.5px solid var(--color-sand);
            padding: 12px 18px;
            font-size: 0.95rem;
            color: var(--color-heading);
            transition: all 0.25s ease;
            background-color: #FFFFFF;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--color-dark);
            box-shadow: 0 0 0 4px rgba(72, 75, 106, 0.18);
        }

        /* DETAIL TEKS KONTRAS */
        .text-dark-custom {
            color: var(--color-heading) !important;
        }

        .text-muted-custom {
            color: var(--color-body-text) !important;
        }
    </style>
</head>
<body>

<!-- Navigation Bar (Navy #3B3E52 Menyentuh Top 0) -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top py-2.5 px-3 px-lg-5">
    <div class="container-fluid px-0">
        <a class="navbar-brand navbar-brand-logo d-flex align-items-center gap-2 text-white whitespace-nowrap" href="<?= BASE_URL ?>">
            <span class="p-2 rounded-circle d-inline-flex align-items-center justify-content-center" style="background-color: #F4ECE1; color: #282A37; width: 38px; height: 38px; box-shadow: 0 2px 8px rgba(0,0,0,0.18);">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#282A37" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 4l-7.5 7.5"/>
                    <path d="M9.6 11l3.4 3.4"/>
                    <path d="M10.8 9.8L3.8 14.6l5.6 5.6 4.8-7Z"/>
                    <path d="M5.6 16.4l2-2"/>
                    <path d="M7.6 18.4l2-2"/>
                </svg>
            </span>
            <span>Kos<span style="color: #F4ECE1;">Clean</span></span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-lg-1" id="mainNav">
                <li class="nav-item">
                    <a class="nav-link whitespace-nowrap" href="<?= BASE_URL ?>#beranda">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link whitespace-nowrap" href="<?= BASE_URL ?>#layanan">Katalog Paket</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link whitespace-nowrap" href="<?= BASE_URL ?>#area">Area Semarang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link whitespace-nowrap" href="<?= BASE_URL ?>/home/terms">Syarat &amp; Ketentuan</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <?php if (is_logged_in()): ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle rounded-pill px-3 py-2 d-flex align-items-center gap-2 whitespace-nowrap" type="button" data-bs-toggle="dropdown" style="border-color: rgba(244, 236, 225, 0.35); background: rgba(255, 255, 255, 0.08);">
                            <i class="bi bi-person-circle" style="color: #F3F4F6;"></i>
                            <span class="font-heading" style="color: #F3F4F6 !important; font-weight: 600;"><?= e($_SESSION['nama_lengkap'] ?? 'Akun Saya') ?></span>
                            <span class="badge rounded-pill ms-1" style="background-color: #F4ECE1; color: #282A37; font-weight: 600;">
                                <?= ucfirst(e($_SESSION['role'] ?? '')) ?>
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-2 p-2">
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>/admin"><i class="bi bi-speedometer2 me-2 text-primary"></i>Admin Dashboard</a></li>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>/admin/orders"><i class="bi bi-card-checklist me-2 text-primary"></i>Manajemen Pesanan</a></li>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>/admin/layanan"><i class="bi bi-grid me-2 text-primary"></i>Kelola Layanan</a></li>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>/admin/jurnal"><i class="bi bi-journal-text me-2 text-primary"></i>Jurnal Akuntansi</a></li>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>/admin/bukuBesar"><i class="bi bi-journal-bookmark-fill me-2 text-primary"></i>Buku Besar</a></li>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>/admin/labaRugi"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Laporan Laba/Rugi</a></li>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>/admin/aset"><i class="bi bi-tools me-2 text-primary"></i>Aset &amp; Depresiasi</a></li>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>/admin/ulasan"><i class="bi bi-chat-square-quote-fill me-2 text-primary"></i>Kelola Ulasan</a></li>
                                <li><hr class="dropdown-divider" style="border-color: var(--color-sand);"></li>
                                <li><a class="dropdown-item rounded-3 py-2 fw-bold" href="<?= BASE_URL ?>/laporan" style="color: var(--color-dark);"><i class="bi bi-bar-chart-line-fill me-2"></i>Pusat Laporan SAK</a></li>
                            <?php elseif ($_SESSION['role'] === 'karyawan'): ?>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>/karyawan"><i class="bi bi-person-workspace me-2 text-success"></i>Dashboard Cleaner</a></li>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>/karyawan/riwayatAbsensi"><i class="bi bi-calendar-check me-2 text-success"></i>Riwayat Absensi</a></li>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>/karyawan/riwayatTugas"><i class="bi bi-clipboard2-check me-2 text-success"></i>Riwayat Tugas</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>/pelanggan/dashboard"><i class="bi bi-clock-history me-2 text-primary"></i>Pesanan Saya</a></li>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>/booking"><i class="bi bi-calendar-plus me-2 text-success"></i>Booking Baru</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item rounded-3 py-2 text-danger" href="<?= BASE_URL ?>/auth/logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/auth/login" class="btn btn-outline-light rounded-pill px-4 whitespace-nowrap" style="border-color: rgba(250,241,220,0.5); color: var(--color-cream);">Masuk</a>
                    <a href="<?= BASE_URL ?>/auth/register" class="btn btn-brand-cta whitespace-nowrap">Daftar</a>
                <?php endif; ?>

                <?php if (!is_logged_in() || ($_SESSION['role'] ?? '') !== 'karyawan'): ?>
                <a href="<?= BASE_URL ?>/booking" class="btn btn-brand-cta whitespace-nowrap d-none d-md-inline-flex align-items-center gap-1 shadow-sm">
                    <i class="bi bi-stars"></i> Pesan di Semarang
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="main-content">
    <div class="container">
        <?= display_flash() ?>
    </div>
