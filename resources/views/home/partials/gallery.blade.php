<!-- Section 4: Galeri (#gallery) — Smooth Auto-Sliding 3.5s Carousel -->
<section id="gallery" class="scroll-mt-24 py-16 md:py-20 border-b border-light-outline-variant">
    <div class="max-w-6xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md nubek-reveal">
            <div>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">
                    Gallery
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant mt-1">
                    Sudut-sudut cozy untuk WFC dan racikan harian di Nubek Coffee.
                </p>
            </div>
            <div class="flex items-center gap-gutter-sm">
                <button id="carousel-prev" type="button" aria-label="Foto sebelumnya" class="w-10 h-10 rounded-full border-2 border-light-on-surface bg-light-surface-container-lowest text-light-on-surface inline-flex items-center justify-center hover:bg-light-secondary-container transition-colors duration-150">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                </button>
                <button id="carousel-next" type="button" aria-label="Foto berikutnya" class="w-10 h-10 rounded-full border-2 border-light-on-surface bg-light-surface-container-lowest text-light-on-surface inline-flex items-center justify-center hover:bg-light-secondary-container transition-colors duration-150">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                </button>
            </div>
        </div>

        <!-- Carousel Viewport -->
        <div id="gallery-carousel" class="overflow-hidden py-4 -mx-2 md:-mx-3 nubek-reveal">
            <div id="carousel-track" class="nubek-carousel-track flex items-center" style="transform: translateX(0%);">
                <figure data-slide-index="0" class="gallery-slide nubek-carousel-slide w-full md:w-1/3 shrink-0 px-2 md:px-3">
                    <div class="gallery-card rounded-xl overflow-hidden border-2 border-light-on-surface bg-light-surface-container-lowest flex flex-col transition-all duration-500">
                        <img src="{{ asset('admin-ui/images/gallery_courtyard_seating.jpg') }}" alt="Area duduk courtyard semi-outdoor di Nubek Coffee" class="w-full h-64 md:h-72 object-cover">
                        <figcaption class="gallery-caption px-gutter-md py-gutter-sm bg-light-surface-container-lowest border-t-2 border-light-on-surface flex items-center justify-between gap-gutter-sm">
                            <span class="font-title text-title-md text-light-on-surface">Courtyard Semi-Outdoor</span>
                            <span class="font-mono text-mono-md text-light-primary tabular-nums shrink-0">01 / 05</span>
                        </figcaption>
                    </div>
                </figure>

                <figure data-slide-index="1" class="gallery-slide nubek-carousel-slide w-full md:w-1/3 shrink-0 px-2 md:px-3">
                    <div class="gallery-card rounded-xl overflow-hidden border-2 border-light-on-surface bg-light-surface-container-lowest flex flex-col transition-all duration-500">
                        <img src="{{ asset('admin-ui/images/hero_cozy_cafe.jpg') }}" alt="Suasana indoor WFC-friendly di Nubek Coffee" class="w-full h-64 md:h-72 object-cover">
                        <figcaption class="gallery-caption px-gutter-md py-gutter-sm bg-light-surface-container-lowest border-t-2 border-light-on-surface flex items-center justify-between gap-gutter-sm">
                            <span class="font-title text-title-md text-light-on-surface">Indoor WFC Corner</span>
                            <span class="font-mono text-mono-md text-light-primary tabular-nums shrink-0">02 / 05</span>
                        </figcaption>
                    </div>
                </figure>

                <figure data-slide-index="2" class="gallery-slide nubek-carousel-slide w-full md:w-1/3 shrink-0 px-2 md:px-3">
                    <div class="gallery-card rounded-xl overflow-hidden border-2 border-light-on-surface bg-light-surface-container-lowest flex flex-col transition-all duration-500">
                        <img src="{{ asset('admin-ui/images/about_pour_over.jpg') }}" alt="Proses seduh manual pour-over di bar Nubek Coffee" class="w-full h-64 md:h-72 object-cover">
                        <figcaption class="gallery-caption px-gutter-md py-gutter-sm bg-light-surface-container-lowest border-t-2 border-light-on-surface flex items-center justify-between gap-gutter-sm">
                            <span class="font-title text-title-md text-light-on-surface">Manual Brew Bar</span>
                            <span class="font-mono text-mono-md text-light-primary tabular-nums shrink-0">03 / 05</span>
                        </figcaption>
                    </div>
                </figure>

                <figure data-slide-index="3" class="gallery-slide nubek-carousel-slide w-full md:w-1/3 shrink-0 px-2 md:px-3">
                    <div class="gallery-card rounded-xl overflow-hidden border-2 border-light-on-surface bg-light-surface-container-lowest flex flex-col transition-all duration-500">
                        <img src="{{ asset('admin-ui/images/menu_kopi_susu.jpg') }}" alt="Es Kopi Susu Nubek dengan gula aren Bali" class="w-full h-64 md:h-72 object-cover">
                        <figcaption class="gallery-caption px-gutter-md py-gutter-sm bg-light-surface-container-lowest border-t-2 border-light-on-surface flex items-center justify-between gap-gutter-sm">
                            <span class="font-title text-title-md text-light-on-surface">Es Kopi Susu Nubek</span>
                            <span class="font-mono text-mono-md text-light-primary tabular-nums shrink-0">04 / 05</span>
                        </figcaption>
                    </div>
                </figure>

                <figure data-slide-index="4" class="gallery-slide nubek-carousel-slide w-full md:w-1/3 shrink-0 px-2 md:px-3">
                    <div class="gallery-card rounded-xl overflow-hidden border-2 border-light-on-surface bg-light-surface-container-lowest flex flex-col transition-all duration-500">
                        <img src="{{ asset('admin-ui/images/menu_matcha_latte.jpg') }}" alt="Uji Matcha Latte dingin di atas tatakan kayu" class="w-full h-64 md:h-72 object-cover">
                        <figcaption class="gallery-caption px-gutter-md py-gutter-sm bg-light-surface-container-lowest border-t-2 border-light-on-surface flex items-center justify-between gap-gutter-sm">
                            <span class="font-title text-title-md text-light-on-surface">Uji Matcha Latte</span>
                            <span class="font-mono text-mono-md text-light-primary tabular-nums shrink-0">05 / 05</span>
                        </figcaption>
                    </div>
                </figure>
            </div>
        </div>

        <!-- Carousel Dots -->
        <div id="gallery-dots" class="flex items-center justify-center gap-gutter-sm" role="tablist" aria-label="Pilih foto galeri">
            <button type="button" data-slide="0" aria-label="Slide 1" aria-selected="true" class="carousel-dot w-8 h-2.5 rounded-full bg-light-primary border border-light-on-surface transition-all duration-300"></button>
            <button type="button" data-slide="1" aria-label="Slide 2" aria-selected="false" class="carousel-dot w-2.5 h-2.5 rounded-full bg-light-surface-container-highest border border-light-on-surface transition-all duration-300"></button>
            <button type="button" data-slide="2" aria-label="Slide 3" aria-selected="false" class="carousel-dot w-2.5 h-2.5 rounded-full bg-light-surface-container-highest border border-light-on-surface transition-all duration-300"></button>
            <button type="button" data-slide="3" aria-label="Slide 4" aria-selected="false" class="carousel-dot w-2.5 h-2.5 rounded-full bg-light-surface-container-highest border border-light-on-surface transition-all duration-300"></button>
            <button type="button" data-slide="4" aria-label="Slide 5" aria-selected="false" class="carousel-dot w-2.5 h-2.5 rounded-full bg-light-surface-container-highest border border-light-on-surface transition-all duration-300"></button>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const carouselTrack = document.getElementById('carousel-track');
        const carouselEl = document.getElementById('gallery-carousel');
        const dotsContainer = document.getElementById('gallery-dots');
        const prevBtn = document.getElementById('carousel-prev');
        const nextBtn = document.getElementById('carousel-next');
        const store = window.NubekStore;

        if (store && carouselTrack && dotsContainer) {
            const st = store.getState();
            const esc = store.escapeHtml;
            const activeSlides = (st.gallery || []).filter((g) => g.status === 'Aktif');
            if (activeSlides.length > 0) {
                const countStr = String(activeSlides.length).padStart(2, '0');
                carouselTrack.innerHTML = activeSlides.map((g, i) => `
                    <figure data-slide-index="${i}" class="gallery-slide nubek-carousel-slide w-full md:w-1/3 shrink-0 px-2 md:px-3">
                        <div class="gallery-card rounded-xl overflow-hidden border-2 border-light-on-surface bg-light-surface-container-lowest flex flex-col transition-all duration-500">
                            <img src="${esc(g.image)}" alt="${esc(g.alt || g.title)}" class="w-full h-64 md:h-72 object-cover">
                            <figcaption class="gallery-caption px-gutter-md py-gutter-sm bg-light-surface-container-lowest border-t-2 border-light-on-surface flex items-center justify-between gap-gutter-sm">
                                <span class="font-title text-title-md text-light-on-surface">${esc(g.title)}</span>
                                <span class="font-mono text-mono-md text-light-primary tabular-nums shrink-0">${String(i + 1).padStart(2, '0')} / ${countStr}</span>
                            </figcaption>
                        </div>
                    </figure>
                `).join('');
                dotsContainer.innerHTML = activeSlides.map((_, i) => `
                    <button type="button" data-slide="${i}" aria-label="Slide ${i + 1}" aria-selected="${i === 0 ? 'true' : 'false'}" class="carousel-dot ${i === 0 ? 'w-8 bg-light-primary' : 'w-2.5 bg-light-surface-container-highest'} h-2.5 rounded-full border border-light-on-surface transition-all duration-300"></button>
                `).join('');
            }
        }

        const carouselDots = document.querySelectorAll('.carousel-dot');
        const totalSlides = carouselDots.length;
        let currentSlide = 0;
        let activeTrackIndex = totalSlides >= 3 ? 2 : 0;
        let autoSlideTimer = null;
        let isTransitioning = false;
        let touchStartX = 0;
        let touchEndX = 0;

        if (carouselTrack && totalSlides >= 3) {
            const originalSlides = Array.from(carouselTrack.children);
            const clonePre1 = originalSlides[totalSlides - 2].cloneNode(true);
            const clonePre2 = originalSlides[totalSlides - 1].cloneNode(true);
            const clonePost1 = originalSlides[0].cloneNode(true);
            const clonePost2 = originalSlides[1].cloneNode(true);
            [clonePre1, clonePre2, clonePost1, clonePost2].forEach((cl) => cl.setAttribute('data-clone', 'true'));
            carouselTrack.prepend(clonePre1, clonePre2);
            carouselTrack.append(clonePost1, clonePost2);
        }

        function updateSlideStates() {
            if (!carouselTrack) return;
            const allSlides = Array.from(carouselTrack.children);
            allSlides.forEach((slide, idx) => {
                const isCenter = idx === activeTrackIndex;
                const card = slide.querySelector('.gallery-card');
                const caption = slide.querySelector('.gallery-caption');

                slide.classList.toggle('md:scale-100', isCenter);
                slide.classList.toggle('md:scale-90', !isCenter);
                slide.classList.toggle('md:opacity-100', isCenter);
                slide.classList.toggle('md:opacity-75', !isCenter);

                if (card) {
                    card.classList.toggle('shadow-[6px_6px_0_#1A1A16]', isCenter);
                    card.classList.toggle('border-light-on-surface', isCenter);
                    card.classList.toggle('border-light-outline-variant', !isCenter);
                }
                if (caption) {
                    caption.classList.toggle('hidden', !isCenter);
                    caption.setAttribute('aria-hidden', String(!isCenter));
                }
            });

            carouselDots.forEach((dot, idx) => {
                const isActive = idx === currentSlide;
                dot.setAttribute('aria-selected', String(isActive));
                dot.classList.toggle('w-8', isActive);
                dot.classList.toggle('bg-light-primary', isActive);
                dot.classList.toggle('w-2.5', !isActive);
                dot.classList.toggle('bg-light-surface-container-highest', !isActive);
            });
        }

        function applyTrackPosition(animate = true) {
            if (!carouselTrack) return;
            const isDesktop = window.innerWidth >= 768;
            const offsetPercent = isDesktop
                ? (activeTrackIndex - 1) * (100 / 3)
                : activeTrackIndex * 100;

            if (!animate) {
                carouselTrack.classList.remove('nubek-carousel-track');
                carouselTrack.style.transform = `translateX(-${offsetPercent}%)`;
                void carouselTrack.offsetWidth;
                carouselTrack.classList.add('nubek-carousel-track');
            } else {
                carouselTrack.style.transform = `translateX(-${offsetPercent}%)`;
            }
            updateSlideStates();
        }

        function stepSlide(delta) {
            if (isTransitioning) return;
            isTransitioning = true;
            activeTrackIndex += delta;
            currentSlide = (currentSlide + delta + totalSlides) % totalSlides;
            applyTrackPosition(true);
        }

        function goToSlide(index) {
            if (isTransitioning) return;
            const target = (index + totalSlides) % totalSlides;
            if (target === currentSlide) return;
            isTransitioning = true;
            currentSlide = target;
            activeTrackIndex = currentSlide + 2;
            applyTrackPosition(true);
        }

        if (carouselTrack) {
            carouselTrack.addEventListener('transitionend', (e) => {
                if (e.target !== carouselTrack) return;
                isTransitioning = false;
                if (activeTrackIndex >= totalSlides + 2) {
                    activeTrackIndex -= totalSlides;
                    applyTrackPosition(false);
                } else if (activeTrackIndex < 2) {
                    activeTrackIndex += totalSlides;
                    applyTrackPosition(false);
                }
            });
        }

        function startAutoSlide() {
            stopAutoSlide();
            autoSlideTimer = setInterval(() => {
                stepSlide(1);
            }, 3500);
        }

        function stopAutoSlide() {
            if (autoSlideTimer) {
                clearInterval(autoSlideTimer);
                autoSlideTimer = null;
            }
        }

        prevBtn?.addEventListener('click', () => {
            stepSlide(-1);
            startAutoSlide();
        });
        nextBtn?.addEventListener('click', () => {
            stepSlide(1);
            startAutoSlide();
        });
        carouselDots.forEach((dot) => {
            dot.addEventListener('click', () => {
                goToSlide(Number(dot.dataset.slide));
                startAutoSlide();
            });
        });

        if (carouselEl) {
            carouselEl.addEventListener('mouseenter', stopAutoSlide);
            carouselEl.addEventListener('mouseleave', startAutoSlide);
            carouselEl.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
                stopAutoSlide();
            }, { passive: true });
            carouselEl.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                if (touchStartX - touchEndX > 45) stepSlide(1);
                if (touchEndX - touchStartX > 45) stepSlide(-1);
                startAutoSlide();
            }, { passive: true });
        }

        window.addEventListener('resize', () => applyTrackPosition(false));

        applyTrackPosition(false);
        startAutoSlide();
    });
</script>
@endpush
