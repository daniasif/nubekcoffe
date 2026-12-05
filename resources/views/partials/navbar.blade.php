<header class="site-header">
    <div class="container header-inner">
        <a href="#home" class="brand-link" aria-label="Beranda Nubek Coffee">
            <img src="{{ asset('images/nubek-logo.png') }}" alt="Logo Nubek Coffee" class="brand-logo">
            <span class="brand-sub">sanur kaja</span>
        </a>

        <nav class="header-nav" aria-label="Navigasi Utama">
            <a href="#home" class="nav-link is-active">Home</a>
            <a href="#about" class="nav-link">About</a>
            <a href="#menu" class="nav-link">Menu</a>
            <a href="#gallery" class="nav-link">Gallery</a>
            <a href="#reviews" class="nav-link">Reviews</a>
            <a href="#location" class="nav-link">Location</a>
        </nav>

        <div class="header-actions">
            <a href="{{ route('login') }}" class="btn btn-primary header-cta">
                <span>Book a spot</span>
            </a>

            <a
                href="{{ route('login') }}"
                class="btn-icon"
                aria-label="Login Member"
                title="Login Member (Ulasan &amp; Reservasi)"
            >
                <span class="material-symbols-outlined" aria-hidden="true">person</span>
            </a>

            <button
                type="button"
                id="mobile-menu-btn"
                class="btn-icon mobile-menu-toggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mobile-menu-drawer"
            >
                <span class="material-symbols-outlined" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <div id="mobile-menu-drawer" class="mobile-drawer">
        <nav class="mobile-nav" aria-label="Navigasi Mobile">
            <a href="#home" class="nav-link is-active">Home</a>
            <a href="#about" class="nav-link">About</a>
            <a href="#menu" class="nav-link">Menu</a>
            <a href="#gallery" class="nav-link">Gallery</a>
            <a href="#reviews" class="nav-link">Reviews</a>
            <a href="#location" class="nav-link">Location</a>
            <a href="{{ route('login') }}" class="btn btn-primary mobile-nav-cta">
                <span>Book a spot / Login</span>
            </a>
        </nav>
    </div>
</header>

@pushOnce('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const menuBtn = document.getElementById('mobile-menu-btn');
        const menuDrawer = document.getElementById('mobile-menu-drawer');

        if (menuBtn && menuDrawer) {
            menuBtn.addEventListener('click', () => {
                const isOpen = menuDrawer.classList.toggle('is-open');
                menuBtn.setAttribute('aria-expanded', String(isOpen));
            });

            menuDrawer.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    menuDrawer.classList.remove('is-open');
                    menuBtn.setAttribute('aria-expanded', 'false');
                });
            });
        }
    });
</script>
@endPushOnce
