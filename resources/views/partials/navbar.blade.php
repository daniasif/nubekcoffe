<nav>
    <div class="wrap">
        <a href="{{ route('home') }}" aria-label="Nubek"><span class="logo"></span></a>
        <div class="links" id="links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('places') }}" class="{{ request()->routeIs('places') ? 'act' : '' }}">Places</a>
            <a href="{{ route('about') }}">Story</a>
            <a href="{{ route('menu') }}">Menu</a>
            <a href="{{ route('reviews') }}">Reviews</a>
            <a href="{{ route('location') }}">Location</a>
        </div>
        <a class="btn g nv" href="{{ route('places') }}">Book a spot</a>
        <button class="lang" id="themeToggle" type="button" title="Toggle theme" aria-label="Toggle theme">☀</button>
        <button class="lang" id="lang" type="button" title="Language">EN</button>
        <a id="navAcc" class="acc" href="{{ route('login') }}" aria-label="Sign in">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21c1-5 15-5 16 0"/>
            </svg>
            <i id="accI"></i>
        </a>
        <button class="burger" id="burger" aria-label="Open menu" aria-expanded="false">☰</button>
    </div>
</nav>
