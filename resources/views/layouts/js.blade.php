<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const navbar = document.querySelector('.navbar');
    const menuToggle = navbar?.querySelector('.navbar-toggle');
    const navigation = navbar?.querySelector('.navbar-menu');

    if (menuToggle && navigation) {
        const setMenuOpen = (open) => {
            navbar.dataset.menuOpen = String(open);
            menuToggle.setAttribute('aria-expanded', String(open));
            menuToggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        };

        menuToggle.addEventListener('click', () => {
            setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
        });

        navigation.addEventListener('click', (event) => {
            if (event.target.closest('a')) {
                setMenuOpen(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
                setMenuOpen(false);
                menuToggle.focus();
            }
        });

        document.addEventListener('click', (event) => {
            if (!navbar.contains(event.target)) {
                setMenuOpen(false);
            }
        });

        window.matchMedia('(max-width: 860px)').addEventListener('change', () => {
            setMenuOpen(false);
        });
    }

    document.querySelectorAll('.faq-item').forEach((item) => {
        item.addEventListener('toggle', () => {
            if (item.open) {
                document.querySelectorAll('.faq-item').forEach((other) => {
                    if (other !== item) {
                        other.removeAttribute('open');
                    }
                });
            }
        });
    });
</script>
