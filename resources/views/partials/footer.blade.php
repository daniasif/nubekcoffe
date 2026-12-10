<footer class="pub-footer">
    <div class="pub-footer-inner">
        <div class="pub-footer-grid">
            <div class="pub-footer-brand">
                <img src="{{ asset('images/nubek-logo.png') }}" alt="Nubek Coffee" class="pub-footer-logo">
                <p class="pub-footer-tagline">your cozy corner in sanur kaja</p>
                <p class="pub-footer-addr">Gg. Sari Bunga No.7, Sanur Kaja, Denpasar Selatan, Kota Denpasar, Bali 80228</p>
            </div>

            <div class="pub-footer-links-col">
                <h3>Jelajahi</h3>
                <nav aria-label="Tautan Footer" class="pub-footer-links">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('about') }}">About</a>
                    <a href="{{ route('menu') }}">Menu</a>
                    <a href="{{ route('gallery') }}">Gallery</a>
                    <a href="{{ route('reviews') }}">Reviews</a>
                    <a href="{{ route('location') }}">Location</a>
                    <a href="{{ route('places') }}">Book a spot</a>
                    <a href="{{ route('admin.dashboard') }}" class="is-admin">Admin Panel</a>
                </nav>
            </div>

            <div class="pub-footer-social-col">
                <h3>Ikuti Kami</h3>
                <div class="pub-footer-socials">
                    <a href="https://instagram.com/nubekcoffee" target="_blank" rel="noopener noreferrer" aria-label="Instagram Nubek Coffee" title="Instagram @nubekcoffee" class="pub-social-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                    <a href="https://facebook.com/nubekcoffee" target="_blank" rel="noopener noreferrer" aria-label="Facebook Nubek Coffee" title="Facebook Nubek Coffee" class="pub-social-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                        </svg>
                    </a>
                    <a href="https://tiktok.com/@nubekcoffee" target="_blank" rel="noopener noreferrer" aria-label="TikTok Nubek Coffee" title="TikTok @nubekcoffee" class="pub-social-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path>
                        </svg>
                    </a>
                </div>
                <p class="pub-footer-handle">@nubekcoffee</p>
            </div>
        </div>

        <div class="pub-footer-bottom">
            <span>© {{ date('Y') }} Nubek Coffee. Tuesday–Sunday · Gg. Sari Bunga No.7, Sanur Kaja.</span>
            <span>Sanur Kaja, Bali</span>
        </div>
    </div>
</footer>
