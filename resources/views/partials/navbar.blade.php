<header class="pub-header">
    <div class="pub-header-inner">
        <a href="{{ route('home') }}" class="pub-brand">
            <img src="{{ asset('images/nubek-logo.png') }}" alt="Nubek Coffee" class="pub-logo">
            <span class="pub-brand-sub">sanur kaja</span>
        </a>

        <nav aria-label="Navigasi Utama" class="pub-nav">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('menu') }}">Menu</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('reviews') }}">Reviews</a>
            <a href="{{ route('location') }}">Location</a>
        </nav>

        <div class="pub-actions">
            <button id="lang" type="button" class="pub-lang-btn" title="Language / Bahasa">EN</button>

            <a href="{{ route('places') }}" class="pub-cta {{ request()->routeIs('places') ? 'is-active' : '' }}">
                <span>Book a spot</span>
            </a>

            <a id="navAcc" class="pub-acc-btn acc" href="{{ route('login') }}" aria-label="Sign in">
                <span class="material-symbols-outlined" aria-hidden="true">person</span>
                <i id="accI"></i>
            </a>

            <button id="pubMobileBtn" type="button" class="pub-burger-btn" aria-label="Open menu" aria-expanded="false" aria-controls="pubMobileDrawer">
                <span class="material-symbols-outlined" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <div id="pubMobileDrawer" class="pub-mobile-drawer" hidden>
        <nav class="pub-mobile-nav" aria-label="Navigasi Mobile">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('menu') }}">Menu</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('reviews') }}">Reviews</a>
            <a href="{{ route('location') }}">Location</a>
            <a href="{{ route('places') }}" class="pub-mobile-cta">Book a spot</a>
            <a id="pubNavAccMob" href="{{ route('login') }}" class="pub-mobile-acc">Login / Akun</a>
        </nav>
    </div>
</header>
