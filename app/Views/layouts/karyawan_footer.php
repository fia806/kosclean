        </main>
    </div>
</div>

<!-- Bootstrap 5.3.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var toggleBtn = document.getElementById('sidebarToggleBtn');
    var backdrop = document.getElementById('karyawanSidebarBackdrop');
    var storageKey = 'kosclean_karyawan_sidebar_collapsed';

    function isMobile() {
        return window.innerWidth < 992;
    }

    if (!isMobile() && localStorage.getItem(storageKey) === '1') {
        document.body.classList.add('sidebar-collapsed');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            if (isMobile()) {
                document.body.classList.toggle('sidebar-mobile-open');
            } else {
                var collapsed = document.body.classList.toggle('sidebar-collapsed');
                localStorage.setItem(storageKey, collapsed ? '1' : '0');
            }
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            document.body.classList.remove('sidebar-mobile-open');
        });
    }

    window.addEventListener('resize', function () {
        if (!isMobile()) {
            document.body.classList.remove('sidebar-mobile-open');
        }
    });
});
</script>
</body>
</html>
