<section id="reviews" class="reviews-section">
    <div class="container">
        <div class="reviews-header">
            <div>
                <h2 class="section-heading">Reviews</h2>
                <p class="section-subtitle">
                    Cerita jujur dari teman-teman yang sudah mampir ngopi &amp; WFC di Sanur Kaja.
                    Ulasan website dipilih oleh admin, atau cek ulasan langsung di Google Maps.
                </p>
            </div>

            <div class="reviews-actions">
                <a href="{{ route('login') }}" class="btn btn-primary">
                    <span class="material-symbols-outlined" aria-hidden="true">rate_review</span>
                    <span>Tulis Ulasan</span>
                </a>
            </div>
        </div>

        <div id="reviews-grid" class="reviews-grid">
            @foreach ($reviews as $review)
                <article class="review-card">
                    <div class="review-card__top">
                        <div class="review-card__meta">
                            <span class="review-rating">
                                <span class="material-symbols-outlined material-symbols-filled" aria-hidden="true">star</span>
                                <span>{{ $review['rating'] }}</span>
                            </span>
                            <span class="review-tag">{{ $review['tag'] }}</span>
                        </div>

                        <span class="review-source-badge">{{ $review['source'] }}</span>

                        <p class="review-quote">“{{ $review['comment'] }}”</p>
                    </div>

                    <footer class="review-card__footer">
                        <span class="review-author">{{ $review['author'] }}</span>
                        <span class="review-menu">{{ $review['menu'] }}</span>
                    </footer>
                </article>
            @endforeach
        </div>

        <div class="google-review-banner">
            <div class="google-review-banner__info">
                <span class="google-badge-icon" aria-hidden="true">
                    <span class="material-symbols-outlined material-symbols-filled">reviews</span>
                </span>
                <div>
                    <h3 class="google-review-banner__title">Mau lihat lebih banyak ulasan di Google?</h3>
                    <p class="google-review-banner__desc">
                        Lihat rating dan pengalaman pengunjung Nubek Coffee langsung di halaman Google Maps kami.
                    </p>
                </div>
            </div>

            <a
                href="{{ $location['share_url'] }}"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-dark"
            >
                <span>See Google Reviews</span>
                <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
            </a>
        </div>
    </div>
</section>
