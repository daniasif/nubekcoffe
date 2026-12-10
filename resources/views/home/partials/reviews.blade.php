<!-- Section 5: Ulasan Pengunjung (#reviews) -->
<section id="reviews" class="scroll-mt-24 py-16 md:py-20 bg-light-surface-container-low border-b border-light-outline-variant">
    <div class="max-w-6xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md nubek-reveal">
            <div>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">
                    Reviews
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant mt-1">
                    Cerita jujur dari teman-teman yang sudah mampir ngopi &amp; WFC di Sanur Kaja.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm shrink-0">
                <a href="https://www.google.com/maps/search/?api=1&query=Nubek+Coffee+Sanur+Kaja" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full border-2 border-light-on-surface bg-light-surface-container-lowest text-light-on-surface font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-150">
                    <span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">star_rate</span>
                    <span>Lihat Google Reviews</span>
                </a>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full border-2 border-light-on-surface bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150">
                    <span class="material-symbols-outlined text-[18px] text-light-on-primary" aria-hidden="true">rate_review</span>
                    <span class="text-light-on-primary">Tulis Ulasan</span>
                </a>
            </div>
        </div>

        <!-- Published Visitor Reviews -->
        <div id="reviews-grid" class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch nubek-reveal">
            <article class="p-gutter-lg rounded-xl bg-light-surface-container-lowest border-2 border-light-on-surface shadow-[4px_4px_0_#1A1A16] flex flex-col justify-between gap-gutter-md h-full transition-transform duration-150 hover:-translate-y-0.5">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1 font-mono text-mono-md text-light-primary">
                            <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>5.0
                        </span>
                        <span class="font-accent text-accent-sm text-light-primary">wfc friendly</span>
                    </div>
                    <p class="font-body text-body-md text-light-on-surface text-pretty">
                        "Tempatnya tenang banget di dalam gang, cocok buat WFC pagi-pagi sambil minum Americano dan ngemil Tempe Mendoan hangat."
                    </p>
                </div>
                <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
                    <span class="font-title text-title-md text-light-on-surface">Nadya Pratiwi</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Americano</span>
                </footer>
            </article>

            <article class="p-gutter-lg rounded-xl bg-light-surface-container-lowest border-2 border-light-on-surface shadow-[4px_4px_0_#1A1A16] flex flex-col justify-between gap-gutter-md h-full transition-transform duration-150 hover:-translate-y-0.5">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1 font-mono text-mono-md text-light-primary">
                            <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>5.0
                        </span>
                        <span class="font-accent text-accent-sm text-light-primary">harga ramah</span>
                    </div>
                    <p class="font-body text-body-md text-light-on-surface text-pretty">
                        "Kopi susu aren-nya balance, nggak kemanisan. Area courtyard sore hari adem banget buat ngobrol santai."
                    </p>
                </div>
                <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
                    <span class="font-title text-title-md text-light-on-surface">Raka Mahendra</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Es Kopi Susu</span>
                </footer>
            </article>

            <article class="p-gutter-lg rounded-xl bg-light-surface-container-lowest border-2 border-light-on-surface shadow-[4px_4px_0_#1A1A16] flex flex-col justify-between gap-gutter-md h-full transition-transform duration-150 hover:-translate-y-0.5">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1 font-mono text-mono-md text-light-primary">
                            <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>5.0
                        </span>
                        <span class="font-accent text-accent-sm text-light-primary">tenang &amp; cozy</span>
                    </div>
                    <p class="font-body text-body-md text-light-on-surface text-pretty">
                        "Hidden gem Sanur Kaja! Harga mahasiswa tapi rasanya niat banget. Colokan banyak dan Wi-Fi stabil buat meeting."
                    </p>
                </div>
                <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
                    <span class="font-title text-title-md text-light-on-surface">Sinta Dewi</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Beef Nubek Sauce</span>
                </footer>
            </article>
        </div>
    </div>
</section>
