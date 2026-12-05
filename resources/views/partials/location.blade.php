<section id="location" class="location-section">
    <div class="container location-grid">
        <div class="location-details">
            <div>
                <h2 class="section-heading">Location</h2>
                <p class="location-address">{{ $location['address'] }}</p>
                <p class="location-city">{{ $location['city'] }}</p>
            </div>

            <div class="info-card info-card--dashed">
                <span class="material-symbols-outlined info-card__icon" aria-hidden="true">two_wheeler</span>
                <div>
                    <h3 class="info-card__title">Catatan Akses Gang</h3>
                    <p class="info-card__text">{{ $location['access_note'] }}</p>
                </div>
            </div>

            <div class="info-card">
                <h3 class="info-card__title">Jam Operasional</h3>
                <dl class="hours-list">
                    @foreach ($location['hours'] as $item)
                        <div class="hours-row {{ $item['closed'] ? 'hours-row--closed' : '' }}">
                            <dt class="hours-day">{{ $item['days'] }}</dt>
                            <dd class="hours-time">{{ $item['time'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="location-actions">
                <a
                    href="{{ $location['share_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-primary"
                >
                    <span class="material-symbols-outlined" aria-hidden="true">map</span>
                    <span>Buka di Google Maps</span>
                </a>

                <a
                    href="{{ $location['directions_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-secondary"
                >
                    <span class="material-symbols-outlined" aria-hidden="true">directions</span>
                    <span>Petunjuk Arah</span>
                </a>
            </div>
        </div>

        <div class="map-card">
            <div class="map-card__header">
                <span class="map-card__label">peta menuju nubek coffee</span>
                <span class="map-card__area">Sanur Kaja</span>
            </div>

            <div class="map-card__frame">
                <iframe
                    class="map-card__iframe"
                    src="{{ $location['embed_url'] }}"
                    title="Peta Google Maps Nubek Coffee Sanur Kaja"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </div>

            <div class="map-card__footer">
                <span class="map-card__address-mini">
                    <span class="material-symbols-outlined" aria-hidden="true">location_on</span>
                    <span>{{ $location['address'] }}</span>
                </span>

                <a
                    href="{{ $location['share_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="map-card__direct-link"
                >
                    <span>Lihat Rute Google Maps</span>
                    <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
                </a>
            </div>
        </div>
    </div>
</section>
