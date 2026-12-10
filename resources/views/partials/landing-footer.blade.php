<footer class="bg-light-surface-container-high border-t-2 border-light-on-surface">
    <div class="max-w-6xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-start">
            <!-- Brand & Tagline -->
            <div class="md:col-span-5 flex flex-col gap-gutter-sm">
                <img src="{{ asset('images/nubek-logo.png') }}" alt="Nubek Coffee" class="h-9 w-auto object-contain self-start">
                <p class="font-accent text-accent-md text-light-primary">your cozy corner in sanur kaja</p>
                <p class="font-body text-body-sm text-light-on-surface-variant max-w-xs">
                    Gg. Sari Bunga No.7, Sanur Kaja, Denpasar Selatan, Kota Denpasar, Bali 80228
                </p>
            </div>

            <!-- Navigation Links -->
            <div class="md:col-span-4 flex flex-col gap-gutter-sm">
                <h3 class="font-title text-title-md text-light-on-surface">Jelajahi</h3>
                <nav aria-label="Tautan Footer" class="grid grid-cols-2 gap-x-gutter-lg gap-y-2">
                    <a href="{{ route('home') }}" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors">Home</a>
                    <a href="{{ route('about') }}" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors">About</a>
                    <a href="{{ route('menu') }}" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors">Menu</a>
                    <a href="{{ route('gallery') }}" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors">Gallery</a>
                    <a href="{{ route('reviews') }}" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors">Reviews</a>
                    <a href="{{ route('location') }}" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors">Location</a>
                    <a href="{{ route('places') }}" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors">Book a spot</a>
                    <a href="{{ route('admin.dashboard') }}" class="font-label text-label-lg text-light-primary hover:underline transition-colors">Admin Panel</a>
                </nav>
            </div>

            <!-- Social Media -->
            <div class="md:col-span-3 flex flex-col gap-gutter-sm">
                <h3 class="font-title text-title-md text-light-on-surface">Ikuti Kami</h3>
                <div class="flex items-center gap-2.5">
                    <a id="footer-ig-link" href="https://instagram.com/nubekcoffee" target="_blank" rel="noopener noreferrer" aria-label="Instagram Nubek Coffee" title="Instagram @nubekcoffee" class="w-10 h-10 rounded-full border-2 border-light-on-surface bg-light-surface-container-lowest text-light-on-surface inline-flex items-center justify-center hover:bg-light-primary hover:text-light-on-primary transition-colors duration-150">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                    <a href="https://facebook.com/nubekcoffee" target="_blank" rel="noopener noreferrer" aria-label="Facebook Nubek Coffee" title="Facebook Nubek Coffee" class="w-10 h-10 rounded-full border-2 border-light-on-surface bg-light-surface-container-lowest text-light-on-surface inline-flex items-center justify-center hover:bg-light-primary hover:text-light-on-primary transition-colors duration-150">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                        </svg>
                    </a>
                    <a href="https://tiktok.com/@nubekcoffee" target="_blank" rel="noopener noreferrer" aria-label="TikTok Nubek Coffee" title="TikTok @nubekcoffee" class="w-10 h-10 rounded-full border-2 border-light-on-surface bg-light-surface-container-lowest text-light-on-surface inline-flex items-center justify-center hover:bg-light-primary hover:text-light-on-primary transition-colors duration-150">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path>
                        </svg>
                    </a>
                </div>
                <p id="footer-ig-text" class="font-body text-body-sm text-light-on-surface-variant">@nubekcoffee</p>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="pt-gutter-md border-t border-light-outline-variant flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 md:pr-44">
            <span class="font-body text-body-sm text-light-on-surface-variant">© {{ date('Y') }} Nubek Coffee. Tuesday–Sunday · Gg. Sari Bunga No.7, Sanur Kaja.</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">Sanur Kaja, Bali</span>
        </div>
    </div>
</footer>
