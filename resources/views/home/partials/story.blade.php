<!-- Section 2: Tentang Kami (#about) -->
<section id="about" class="scroll-mt-24 py-16 md:py-20 border-b border-light-outline-variant">
    <div class="max-w-6xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <div class="lg:col-span-5 flex flex-col gap-gutter-md nubek-reveal">
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">
                Story
            </h2>
            <div class="flex flex-col items-start gap-gutter-xs">
                <p id="story-copy" class="font-body text-body-lg text-light-on-surface-variant text-pretty line-clamp-3">
                    Didirikan pada 21 Desember 2019 di Jalan Hang Tuah No.63, nama "Nubek" diambil dari kata "kebun" yang dibalik—mengusung konsep kedai kopi bernuansa kebun di tengah kota dengan rumah sederhana yang sejuk dan segar. Dipilih di tengah meningkatnya permintaan kopi, Nubek Coffee hadir membawa karakter unik di Denpasar.
                </p>
                <button id="story-toggle" type="button" aria-expanded="false" aria-controls="story-copy" class="hidden inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline focus:outline-none">
                    <span data-story-more>Baca selengkapnya</span>
                    <span data-story-less class="hidden">Tampilkan lebih sedikit</span>
                    <span class="material-symbols-outlined text-[18px] transition-transform duration-150" data-story-icon aria-hidden="true">expand_more</span>
                </button>
            </div>
            <div class="rounded-xl overflow-hidden border-2 border-light-on-surface shadow-[5px_5px_0_#1A1A16] mt-2">
                <img src="{{ asset('img/storymenu.jpg') }}" alt="Penyajian kopi manual brew segar di Nubek Coffee" loading="lazy" decoding="async" class="w-full h-56 object-cover transition-transform duration-500 hover:scale-[1.03]">
            </div>
        </div>

        <!-- 3 Dashed Editorial Note Cards -->
        <div class="lg:col-span-7 grid grid-cols-1 gap-gutter-md nubek-reveal">
            <article class="p-gutter-lg rounded-lg bg-light-surface-container-lowest border-2 border-dashed border-light-on-surface flex items-start gap-gutter-md transition-transform duration-150 hover:-translate-y-0.5">
                <span class="w-11 h-11 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">savings</span>
                </span>
                <div class="flex flex-col gap-1">
                    <h3 class="font-title text-title-lg text-light-on-surface">Harga Ramah di Kantong</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        Racikan kopi susu aren, matcha premium, dan rice bowl harian mulai Rp 20.000 tanpa biaya tambahan tersembunyi.
                    </p>
                </div>
            </article>

            <article class="p-gutter-lg rounded-lg bg-light-surface-container-lowest border-2 border-dashed border-light-on-surface flex items-start gap-gutter-md transition-transform duration-150 hover:-translate-y-0.5">
                <span class="w-11 h-11 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">laptop_mac</span>
                </span>
                <div class="flex flex-col gap-1">
                    <h3 class="font-title text-title-lg text-light-on-surface">Suasana Tenang untuk WFC</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        Masuk gang membuat suara lalu lintas hilang. Tersedia ruang indoor ber-AC, meja kayu luas, dan courtyard rindang.
                    </p>
                </div>
            </article>

            <article class="p-gutter-lg rounded-lg bg-light-surface-container-lowest border-2 border-dashed border-light-on-surface flex items-start gap-gutter-md transition-transform duration-150 hover:-translate-y-0.5">
                <span class="w-11 h-11 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">bakery_dining</span>
                </span>
                <div class="flex flex-col gap-1">
                    <h3 class="font-title text-title-lg text-light-on-surface">Kopi &amp; Makanan Fresh</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        Biji kopi house-blend diseduh segar per pesanan, ditemani croissant hangat dan rice bowl rumahan yang dimasak saat dipesan.
                    </p>
                </div>
            </article>
        </div>
    </div>
</section>
