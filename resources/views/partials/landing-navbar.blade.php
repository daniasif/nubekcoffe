<header data-active-section="{{ $activeSection ?? 'home' }}" class="sticky top-0 z-50 bg-light-surface/95 backdrop-blur-sm border-b-2 border-light-on-surface">
    <div class="max-w-6xl mx-auto px-gutter-lg h-16 md:h-20 flex items-center justify-between gap-gutter-md">
        <!-- Brand Mark: Real Nubek Logo -->
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded-md">
            <img src="{{ asset('images/nubek-logo.png') }}" alt="Nubek Coffee" class="h-8 md:h-10 w-auto object-contain transition-transform duration-150 group-hover:-rotate-2">
            <span class="font-accent text-accent-sm text-light-on-surface-variant hidden sm:inline">sanur kaja</span>
        </a>

        <!-- Desktop Navigation -->
        <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-gutter-lg">
            <a data-nav-section="home" href="{{ route('home') }}" class="font-label text-label-lg {{ ($activeSection ?? 'home') === 'home' ? 'text-light-on-surface underline decoration-2 underline-offset-4' : 'text-light-on-surface-variant hover:text-light-on-surface' }} transition-colors duration-150">Home</a>
            <a data-nav-section="about" href="{{ route('about') }}" class="font-label text-label-lg {{ ($activeSection ?? '') === 'about' ? 'text-light-on-surface underline decoration-2 underline-offset-4' : 'text-light-on-surface-variant hover:text-light-on-surface' }} transition-colors duration-150">About</a>
            <a data-nav-section="menu" href="{{ route('menu') }}" class="font-label text-label-lg {{ ($activeSection ?? '') === 'menu' ? 'text-light-on-surface underline decoration-2 underline-offset-4' : 'text-light-on-surface-variant hover:text-light-on-surface' }} transition-colors duration-150">Menu</a>
            <a data-nav-section="gallery" href="{{ route('gallery') }}" class="font-label text-label-lg {{ ($activeSection ?? '') === 'gallery' ? 'text-light-on-surface underline decoration-2 underline-offset-4' : 'text-light-on-surface-variant hover:text-light-on-surface' }} transition-colors duration-150">Gallery</a>
            <a data-nav-section="reviews" href="{{ route('reviews') }}" class="font-label text-label-lg {{ ($activeSection ?? '') === 'reviews' ? 'text-light-on-surface underline decoration-2 underline-offset-4' : 'text-light-on-surface-variant hover:text-light-on-surface' }} transition-colors duration-150">Reviews</a>
            <a data-nav-section="location" href="{{ route('location') }}" class="font-label text-label-lg {{ ($activeSection ?? '') === 'location' ? 'text-light-on-surface underline decoration-2 underline-offset-4' : 'text-light-on-surface-variant hover:text-light-on-surface' }} transition-colors duration-150">Location</a>
        </nav>

        <!-- Actions: Language Toggle + Book a spot + Member Login Icon + Mobile Toggle -->
        <div class="flex items-center gap-gutter-sm">
            <button id="lang" type="button" title="Language / Bahasa" class="inline-flex items-center justify-center h-10 px-3 rounded-full border-2 border-light-on-surface bg-light-surface-container-lowest text-light-on-surface font-label text-label-sm font-bold hover:bg-light-secondary-container transition-colors duration-150">
                ID
            </button>

            <a href="{{ route('places') }}" class="hidden sm:inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg border-2 border-light-on-surface transition-transform duration-150 hover:-translate-y-0.5">
                <span class="text-light-on-primary">Book a spot</span>
            </a>

            <a id="landing-nav-acc" href="{{ route('login') }}" aria-label="Login Member" title="Login Member (Ulasan & Reservasi)" class="inline-flex items-center justify-center w-10 h-10 rounded-full border-2 border-light-on-surface bg-light-surface-container-lowest text-light-on-surface hover:bg-light-secondary-container transition-colors duration-150">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person</span>
            </a>

            <button id="mobile-menu-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu-drawer" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-full border-2 border-light-on-surface bg-light-surface-container-lowest text-light-on-surface">
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <!-- Mobile Dropdown Nav -->
    <div id="mobile-menu-drawer" class="hidden md:hidden border-t-2 border-light-on-surface bg-light-surface-container-low px-gutter-lg py-gutter-md">
        <nav class="flex flex-col gap-gutter-sm" aria-label="Navigasi Mobile">
            <a data-nav-section="home" href="{{ route('home') }}" class="py-1.5 font-label text-label-lg {{ ($activeSection ?? 'home') === 'home' ? 'text-light-on-surface underline decoration-2 underline-offset-4' : 'text-light-on-surface-variant' }}">Home</a>
            <a data-nav-section="about" href="{{ route('about') }}" class="py-1.5 font-label text-label-lg {{ ($activeSection ?? '') === 'about' ? 'text-light-on-surface underline decoration-2 underline-offset-4' : 'text-light-on-surface-variant' }}">About</a>
            <a data-nav-section="menu" href="{{ route('menu') }}" class="py-1.5 font-label text-label-lg {{ ($activeSection ?? '') === 'menu' ? 'text-light-on-surface underline decoration-2 underline-offset-4' : 'text-light-on-surface-variant' }}">Menu</a>
            <a data-nav-section="gallery" href="{{ route('gallery') }}" class="py-1.5 font-label text-label-lg {{ ($activeSection ?? '') === 'gallery' ? 'text-light-on-surface underline decoration-2 underline-offset-4' : 'text-light-on-surface-variant' }}">Gallery</a>
            <a data-nav-section="reviews" href="{{ route('reviews') }}" class="py-1.5 font-label text-label-lg {{ ($activeSection ?? '') === 'reviews' ? 'text-light-on-surface underline decoration-2 underline-offset-4' : 'text-light-on-surface-variant' }}">Reviews</a>
            <a data-nav-section="location" href="{{ route('location') }}" class="py-1.5 font-label text-label-lg {{ ($activeSection ?? '') === 'location' ? 'text-light-on-surface underline decoration-2 underline-offset-4' : 'text-light-on-surface-variant' }}">Location</a>
            <a href="{{ route('places') }}" class="mt-2 inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg border-2 border-light-on-surface">
                <span class="text-light-on-primary">Book a spot</span>
            </a>
            <a id="landing-nav-acc-mob" href="{{ route('login') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2 rounded-full bg-light-surface-container-lowest text-light-on-surface font-label text-label-lg border-2 border-light-on-surface">
                <span>Login / Akun</span>
            </a>
        </nav>
    </div>
</header>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');
        if (mobileMenuBtn && mobileMenuDrawer) {
            mobileMenuBtn.addEventListener('click', () => {
                const isHidden = mobileMenuDrawer.classList.contains('hidden');
                mobileMenuDrawer.classList.toggle('hidden', !isHidden);
                mobileMenuBtn.setAttribute('aria-expanded', String(isHidden));
            });
        }
    });
</script>
@endpush
