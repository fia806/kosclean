</div><!-- /main-content -->

<!-- Footer Selaras Warna Hero & CTA (#3B3E52 & #282A37) -->
<footer class="text-white py-5 mt-0 border-top" style="background: linear-gradient(180deg, #3B3E52 0%, #282A37 100%) !important; border-color: rgba(244, 236, 225, 0.12) !important;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="p-2 rounded-circle d-inline-flex align-items-center justify-content-center" style="background-color: #F4ECE1; color: #282A37; width: 40px; height: 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.18);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#282A37" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 4l-7.5 7.5"/>
                            <path d="M9.6 11l3.4 3.4"/>
                            <path d="M10.8 9.8L3.8 14.6l5.6 5.6 4.8-7Z"/>
                            <path d="M5.6 16.4l2-2"/>
                            <path d="M7.6 18.4l2-2"/>
                        </svg>
                    </span>
                    <span class="h4 mb-0 fw-bold text-white font-sora">Kos<span style="color: #F4ECE1;">Clean</span></span>
                </div>
                <p class="small pe-lg-4" style="color: rgba(244, 236, 225, 0.82); line-height: 1.75;">
                    Layanan pembersihan kos modern, ramah, dan santai untuk mahasiswa serta pekerja di Kota Semarang. Kamar bersih rapi, waktu istirahat kamu makin berkualitas!
                </p>
                <div class="d-flex gap-3">
                    <a href="#" class="rounded-circle p-2 d-inline-flex align-items-center justify-content-center" style="background-color: rgba(255,255,255,0.1); color: #F4ECE1; width: 38px; height: 38px;"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="rounded-circle p-2 d-inline-flex align-items-center justify-content-center" style="background-color: rgba(255,255,255,0.1); color: #F4ECE1; width: 38px; height: 38px;"><i class="bi bi-tiktok"></i></a>
                    <div class="dropdown">
                        <a href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"
                           class="rounded-circle p-2 d-inline-flex align-items-center justify-content-center text-decoration-none"
                           style="background-color: rgba(255,255,255,0.1); color: #F4ECE1; width: 38px; height: 38px;"
                           title="WhatsApp Admin KosClean">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark rounded-3 shadow border-0 p-2 small">
                            <?php foreach (ADMIN_WHATSAPP_LIST as $adm): ?>
                            <li>
                                <a class="dropdown-item rounded-2 py-1 d-flex align-items-center gap-2"
                                   href="https://wa.me/<?= e($adm['number']) ?>?text=<?= rawurlencode('Halo ' . $adm['label'] . ' KosClean, saya ingin tanya layanan bersih kos') ?>"
                                   target="_blank">
                                    <i class="bi bi-whatsapp text-success"></i>
                                    <span><?= e($adm['label']) ?> <small class="opacity-75">(<?= e($adm['display']) ?>)</small></span>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="fw-bold mb-3 font-sora footer-heading" style="color: #F4ECE1;">Menu Cepat</h6>
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2" style="color: rgba(244, 236, 225, 0.8);">
                    <li><a href="<?= BASE_URL ?>" class="text-decoration-none" style="color: rgba(244, 236, 225, 0.8);">Beranda</a></li>
                    <li><a href="<?= BASE_URL ?>#layanan" class="text-decoration-none" style="color: rgba(244, 236, 225, 0.8);">Pilihan Layanan</a></li>
                    <li><a href="<?= BASE_URL ?>#area" class="text-decoration-none" style="color: rgba(244, 236, 225, 0.8);">Cakupan Area</a></li>
                    <li><a href="<?= BASE_URL ?>/home/terms" class="text-decoration-none" style="color: rgba(244, 236, 225, 0.8);">Syarat &amp; Ketentuan</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <h6 class="fw-bold mb-3 font-sora footer-heading" style="color: #F4ECE1;">Area Semarang</h6>
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2" style="color: rgba(244, 236, 225, 0.8);">
                    <li><i class="bi bi-geo-alt-fill me-1" style="color: var(--color-slate-blue);"></i> Tembalang &amp; Banyumanik</li>
                    <li><i class="bi bi-geo-alt-fill me-1" style="color: var(--color-slate-blue);"></i> Pedurungan (USM &amp; Tlogosari)</li>
                    <li><i class="bi bi-geo-alt-fill me-1" style="color: var(--color-slate-blue);"></i> Ngaliyan (UIN Walisongo)</li>
                    <li><i class="bi bi-geo-alt-fill me-1" style="color: var(--color-slate-blue);"></i> Gunungpati &amp; Semarang Kota</li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold mb-3 font-sora footer-heading" style="color: #F4ECE1;">Butuh Bantuan?</h6>
                <p class="small mb-3" style="color: rgba(244, 236, 225, 0.8);">Mau konsultasi jadwal pembersihan kos atau tanya seputar paket?</p>
                <div class="dropdown">
                    <button class="btn btn-sm btn-brand-cta dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-whatsapp"></i> Chat Admin CS Semarang
                    </button>
                    <ul class="dropdown-menu rounded-3 shadow border-0 p-2 small">
                        <?php foreach (ADMIN_WHATSAPP_LIST as $adm): ?>
                        <li>
                            <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2"
                               href="https://wa.me/<?= e($adm['number']) ?>?text=<?= rawurlencode('Halo ' . $adm['label'] . ' KosClean, saya ingin tanya layanan bersih kos') ?>"
                               target="_blank">
                                <i class="bi bi-whatsapp text-success"></i>
                                <span><strong><?= e($adm['label']) ?></strong> &middot; <?= e($adm['display']) ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

        <hr style="border-color: rgba(244, 236, 225, 0.15); margin: 2.5rem 0 1.5rem;">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small" style="color: rgba(244, 236, 225, 0.75);">
            <span>&copy; <?= date('Y') ?> KosClean Semarang &bull; Bersih Rapi, Santai &amp; Terpercaya.</span>
            <span class="mt-2 mt-md-0 d-flex align-items-center gap-1">
                <i class="bi bi-shield-check" style="color: #F4ECE1;"></i> Garansi Kebersihan 1x24 Jam
            </span>
        </div>
    </div>
</footer>

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script Navigasi Dinamis & ScrollSpy (Smooth Scroll & Auto Active Pill) -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const navLinks = document.querySelectorAll('#mainNav .nav-link');
    if (!navLinks.length) return;

    const navbarEl = document.querySelector('.navbar-custom');
    const isTermsPage = window.location.pathname.includes('/terms');

    function getNavHeight() {
        return (navbarEl ? navbarEl.offsetHeight : 64);
    }

    function setActiveMenu(targetId) {
        navLinks.forEach(link => {
            const href = link.getAttribute('href') || '';
            let isMatch = false;

            if (targetId === 'terms') {
                isMatch = href.includes('/terms');
            } else if (targetId === 'beranda') {
                isMatch = href.endsWith('#beranda') || href.endsWith('/#beranda') || href === '<?= BASE_URL ?>' || href === '<?= BASE_URL ?>/';
            } else if (targetId) {
                isMatch = href.endsWith('#' + targetId) || href.endsWith('/#' + targetId);
            }

            if (isMatch) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }

    // Jika di halaman Syarat & Ketentuan
    if (isTermsPage) {
        setActiveMenu('terms');
        return;
    }

    const sections = [
        { id: 'beranda', el: document.getElementById('beranda') },
        { id: 'layanan', el: document.getElementById('layanan') },
        { id: 'area', el: document.getElementById('area') }
    ].filter(s => s.el !== null);

    // Click handler untuk navigasi anchor dengan smooth scroll & offset navbar
    navLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            const href = this.getAttribute('href') || '';
            const hashIndex = href.indexOf('#');

            if (hashIndex !== -1) {
                const targetId = href.substring(hashIndex + 1);
                const targetEl = document.getElementById(targetId);

                if (targetEl) {
                    e.preventDefault();
                    setActiveMenu(targetId);

                    const navH = getNavHeight();
                    const targetTop = targetEl.getBoundingClientRect().top + window.pageYOffset - (navH + 12);

                    window.scrollTo({
                        top: Math.max(0, targetTop),
                        behavior: 'smooth'
                    });

                    if (window.history && window.history.pushState) {
                        window.history.pushState(null, '', '#' + targetId);
                    }

                    // Tutup collapse navbar jika dibuka pada mobile
                    const navbarCollapse = document.getElementById('navbarMain');
                    if (navbarCollapse && navbarCollapse.classList.contains('show') && window.bootstrap) {
                        const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                        if (bsCollapse) bsCollapse.hide();
                    }
                }
            }
        });
    });

    // ScrollSpy: Deteksi posisi scroll untuk update active menu secara otomatis
    function onScrollSpy() {
        const scrollY = window.pageYOffset || document.documentElement.scrollTop;
        const navH = getNavHeight();

        // Posisi paling atas / dekat hero
        if (scrollY < 140) {
            setActiveMenu('beranda');
            return;
        }

        // Cek posisi setiap section dari paling bawah ke atas
        let currentSection = 'beranda';
        for (let i = sections.length - 1; i >= 0; i--) {
            const sec = sections[i];
            const rect = sec.el.getBoundingClientRect();
            // Jika bagian atas section sudah mencapai batas scroll di bawah navbar
            if (rect.top <= navH + 100) {
                currentSection = sec.id;
                break;
            }
        }
        setActiveMenu(currentSection);
    }

    // Inisialisasi posisi awal saat reload / load dengan hash
    if (window.location.hash) {
        const hashId = window.location.hash.replace('#', '');
        const targetEl = document.getElementById(hashId);
        if (targetEl) {
            setTimeout(function () {
                setActiveMenu(hashId);
                const navH = getNavHeight();
                const targetTop = targetEl.getBoundingClientRect().top + window.pageYOffset - (navH + 12);
                window.scrollTo({ top: Math.max(0, targetTop), behavior: 'smooth' });
            }, 120);
        } else {
            onScrollSpy();
        }
    } else {
        onScrollSpy();
    }

    // Listener scroll menggunakan requestAnimationFrame agar performa ringan & 60fps
    let isTicking = false;
    window.addEventListener('scroll', function () {
        if (!isTicking) {
            window.requestAnimationFrame(function () {
                onScrollSpy();
                isTicking = false;
            });
            isTicking = true;
        }
    }, { passive: true });
});
</script>

</body>
</html>
