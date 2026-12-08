<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nubek Coffee — Your Cozy Corner in Sanur Kaja</title>
  <meta name="description" content="Kedai kopi rumahan di Gg. Sari Bunga No.7, Sanur Kaja, Denpasar Selatan. Tempat tenang untuk WFC, nugas santai, Espresso Based, Non Coffee, dan Signature mulai Rp 15.000.">
  <meta property="og:title" content="Nubek Coffee — Your Cozy Corner in Sanur Kaja">
  <meta property="og:description" content="Kedai kopi rumahan di dalam gang tenang Denpasar Selatan. WFC-ready, Wi-Fi stabil, colokan di tiap meja, mulai 15K aja.">
  <meta property="og:type" content="website">
  <meta property="og:image" content="{{ asset('assets/images/hero_cozy_cafe.jpg') }}">
  @include('partials.head-assets')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-light-secondary-container selection:text-light-on-secondary-container">
  <div class="min-h-screen flex flex-col">

    <!-- Sticky Editorial Navbar -->
    <header class="sticky top-0 z-40 bg-light-surface border-b-2 border-light-on-surface">
      <div class="max-w-6xl mx-auto px-gutter-lg h-16 md:h-20 flex items-center justify-between gap-gutter-md">
        <!-- Brand Mark: NUBEK© -->
        <a href="#home" class="flex items-center gap-gutter-sm group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded-md">
          <span class="px-3 py-1.5 rounded-lg bg-light-primary text-light-on-primary font-title font-extrabold tracking-tight text-title-lg leading-none transition-transform duration-state-change group-hover:-rotate-2" data-design-text-token="title-lg">
            NUBEK<sup class="text-label-sm ml-0.5">©</sup>
          </span>
          <span class="font-accent text-accent-sm text-light-on-surface-variant hidden sm:inline" data-design-text-token="accent-sm">sanur kaja</span>
        </a>

        <!-- Desktop Navigation -->
        <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-gutter-lg">
          <a href="#home" class="font-label text-label-lg text-light-on-surface underline decoration-2 underline-offset-4" data-design-text-token="label-lg">Home</a>
          <a href="#about" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change" data-design-text-token="label-lg">About</a>
          <a href="#menu" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change" data-design-text-token="label-lg">Menu</a>
          <a href="#gallery" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change" data-design-text-token="label-lg">Gallery</a>
          <a href="#reviews" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change" data-design-text-token="label-lg">Reviews</a>
          <a href="#location" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change" data-design-text-token="label-lg">Location</a>
        </nav>

        <!-- Actions: Book a spot + Member Login Icon + Mobile Toggle -->
        <div class="flex items-center gap-gutter-sm">
          <button type="button" data-open-booking="true" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="hidden sm:inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg border-2 border-light-on-surface transition-transform duration-state-change hover:-translate-y-0.5">
            <span data-design-text-token="label-lg">Book a spot</span>
          </button>

          <a id="nav-account-link" href="{{ route('login') }}" aria-label="Login Member" title="Login Member (Ulasan &amp; Reservasi)" class="inline-flex items-center justify-center w-10 h-10 rounded-full border-2 border-light-on-surface bg-light-surface-container-lowest text-light-on-surface hover:bg-light-secondary-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person</span>
          </a>

          <button id="mobile-menu-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu-drawer" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-full border-2 border-light-on-surface bg-light-surface-container-lowest text-light-on-surface">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
          </button>
        </div>
      </div>

      <!-- Mobile Dropdown Nav -->
      <div id="mobile-menu-drawer" class="hidden md:hidden border-t-2 border-light-on-surface bg-light-surface-container-low px-gutter-lg py-gutter-md">
        <nav class="flex flex-col gap-gutter-sm" aria-label="Navigasi Mobile">
          <a href="#home" class="py-1.5 font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">Home</a>
          <a href="#about" class="py-1.5 font-label text-label-lg text-light-on-surface-variant" data-design-text-token="label-lg">About</a>
          <a href="#menu" class="py-1.5 font-label text-label-lg text-light-on-surface-variant" data-design-text-token="label-lg">Menu</a>
          <a href="#gallery" class="py-1.5 font-label text-label-lg text-light-on-surface-variant" data-design-text-token="label-lg">Gallery</a>
          <a href="#reviews" class="py-1.5 font-label text-label-lg text-light-on-surface-variant" data-design-text-token="label-lg">Reviews</a>
          <a href="#location" class="py-1.5 font-label text-label-lg text-light-on-surface-variant" data-design-text-token="label-lg">Location</a>
          <div class="mt-2 grid grid-cols-2 gap-gutter-sm">
            <button type="button" data-open-booking="true" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg border-2 border-light-on-surface">
              <span>Book a spot</span>
            </button>
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-full bg-light-surface-container-lowest text-light-on-surface font-label text-label-lg border-2 border-light-on-surface">
              <span>Masuk Member</span>
            </a>
          </div>
        </nav>
      </div>
    </header>

    <main class="flex-1">
      <!-- Section 1: Hero Banner (#home) -->
      <section id="home" class="bg-light-primary text-light-on-primary py-12 md:py-20 border-b-2 border-light-on-surface">
        <div class="max-w-6xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
          <!-- Hero Copy -->
          <div class="lg:col-span-7 flex flex-col items-start gap-gutter-lg">
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <span id="hero-hours-badge" class="inline-flex items-center gap-gutter-xs px-3.5 py-1.5 rounded-full border-2 border-light-on-primary font-label text-label-sm" role="status" data-design-text-token="label-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-light-secondary-container inline-block" aria-hidden="true"></span>
                <span id="hero-hours-text">Buka Hari Ini • 08:00–22:00 WITA</span>
              </span>
              <span class="inline-flex items-center gap-gutter-xs px-3.5 py-1.5 rounded-full bg-light-surface text-light-on-surface border-2 border-light-on-surface font-label text-label-sm" title="Status ketersediaan kursi WFC saat ini">
                <span class="material-symbols-outlined text-[15px] text-light-primary" aria-hidden="true">laptop_mac</span>
                <span id="hero-wfc-status">Kursi WFC: Lega</span>
              </span>
            </div>

            <div class="flex flex-col gap-gutter-sm">
              <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance" data-design-text-token="display-lg">
                Your Cozy Corner in Sanur Kaja
              </h1>
              <p class="font-body text-body-lg text-light-on-primary-container max-w-xl text-pretty" data-design-text-token="body-lg">
                Kedai kopi rumahan di dalam gang tenang Denpasar Selatan. Tempat pas buat WFC, nugas santai, atau ngopi sore tanpa bising jalan raya.
              </p>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-md">
              <a href="#menu" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-surface text-light-on-surface font-label text-label-lg border-2 border-light-on-surface shadow-[4px_4px_0_#1A1A16] transition-transform duration-state-change hover:-translate-y-0.5">
                <span data-design-text-token="label-lg">Lihat Menu</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_downward</span>
              </a>
              <a id="hero-wa-link" href="https://wa.me/6281234567890?text=Halo%20Nubek%20Coffee%2C%20saya%20ingin%20tanya%20menu%20atau%20meja." target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-transparent text-light-on-primary font-label text-label-lg border-2 border-light-on-primary transition-colors duration-state-change hover:bg-light-surface hover:text-light-on-surface">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
                <span data-design-text-token="label-lg">Hubungi Kami</span>
              </a>
            </div>
          </div>

          <!-- Hero Photo + Editorial Zine Stickers -->
          <div class="lg:col-span-5 relative flex flex-col gap-gutter-md">
            <div class="rounded-xl overflow-hidden border-2 border-light-on-surface shadow-[6px_6px_0_#1A1A16] bg-light-surface-container-lowest">
              <img src="/assets/images/hero_cozy_cafe.jpg" alt="Suasana cozy di dalam Nubek Coffee Sanur Kaja dengan pencahayaan hangat dan meja kayu untuk WFC" class="w-full h-72 md:h-80 object-cover">
            </div>
            <div class="grid grid-cols-2 gap-gutter-md">
              <div class="p-gutter-md rounded-lg bg-light-surface text-light-on-surface border-2 border-light-on-surface shadow-[4px_4px_0_#1A1A16] -rotate-1">
                <p class="font-accent text-accent-md text-light-on-surface leading-tight" data-design-text-token="accent-md">wfc-ready!</p>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-1" data-design-text-token="body-sm">Wi-Fi stabil &amp; colokan di tiap meja</p>
              </div>
              <div class="p-gutter-md rounded-lg bg-light-surface text-light-on-surface border-2 border-light-on-surface shadow-[4px_4px_0_#1A1A16] rotate-1">
                <p class="font-accent text-accent-md text-light-on-surface leading-tight" data-design-text-token="accent-md">mulai 15K aja</p>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-1" data-design-text-token="body-sm">tea, espresso &amp; signature fresh</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Running Marquee Ticker -->
      <div class="bg-light-secondary text-light-on-secondary py-2.5 overflow-hidden border-b-2 border-light-on-surface">
        <div class="nubek-marquee-track font-accent text-accent-md">
          <span class="px-6" data-design-text-token="accent-md">wfc-friendly • Gg. Sari Bunga No.7, Sanur Kaja • buka selasa–minggu (08:00–22:00) • kopi &amp; matcha fresh • harga ramah di kantong •</span>
          <span class="px-6" aria-hidden="true" data-design-text-token="accent-md">wfc-friendly • Gg. Sari Bunga No.7, Sanur Kaja • buka selasa–minggu (08:00–22:00) • kopi &amp; matcha fresh • harga ramah di kantong •</span>
        </div>
      </div>

      <!-- Section 2: Tentang Kami (#about) -->
      <section id="about" class="py-16 md:py-20 border-b border-light-outline-variant">
        <div class="max-w-6xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <div class="lg:col-span-5 flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">
              Story
            </h2>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty" data-design-text-token="body-lg">
              Berawal dari rumah keluarga di sudut Gg. Sari Bunga No.7, Nubek Coffee hadir sebagai ruang singgah yang adem dan nggak bikin kantong jebol. Cocok buat kamu yang butuh fokus kerja remote atau sekadar rehat sore.
            </p>
            <div class="rounded-xl overflow-hidden border-2 border-light-on-surface shadow-[5px_5px_0_#1A1A16] mt-2 bg-light-surface-container-lowest">
              <img src="/assets/images/about_pour_over.jpg" alt="Penyajian kopi manual brew segar di Nubek Coffee" class="w-full h-56 object-cover">
            </div>
          </div>

          <!-- 3 Dashed Editorial Note Cards -->
          <div class="lg:col-span-7 grid grid-cols-1 gap-gutter-md">
            <article class="p-gutter-lg rounded-lg bg-light-surface-container-lowest border-2 border-dashed border-light-on-surface flex items-start gap-gutter-md">
              <span class="w-11 h-11 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">savings</span>
              </span>
              <div class="flex flex-col gap-1">
                <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">Harga Ramah di Kantong</h3>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                  Racikan espresso based, non coffee seperti matcha &amp; chocolate, hingga menu signature mulai Rp 15.000 tanpa biaya tambahan tersembunyi.
                </p>
              </div>
            </article>

            <article class="p-gutter-lg rounded-lg bg-light-surface-container-lowest border-2 border-dashed border-light-on-surface flex items-start gap-gutter-md">
              <span class="w-11 h-11 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">laptop_mac</span>
              </span>
              <div class="flex flex-col gap-1">
                <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">Suasana Tenang untuk WFC</h3>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                  Masuk gang membuat suara lalu lintas hilang. Tersedia ruang indoor ber-AC, meja kayu luas, dan courtyard rindang.
                </p>
              </div>
            </article>

            <article class="p-gutter-lg rounded-lg bg-light-surface-container-lowest border-2 border-dashed border-light-on-surface flex items-start gap-gutter-md">
              <span class="w-11 h-11 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">bakery_dining</span>
              </span>
              <div class="flex flex-col gap-1">
                <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">Racikan Kopi &amp; Signature Fresh</h3>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                  Biji kopi house-blend diseduh segar per pesanan, mulai dari Americano &amp; Piccolo klasik sampai signature Black Magic Woman dan Es Kopi Susu.
                </p>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- Section 3: Katalog Menu (#menu) -->
      <section id="menu" class="py-16 md:py-20 border-b border-light-outline-variant">
        <div class="max-w-6xl mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">
              Menu
            </h2>
            <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
              Harga dalam ribuan Rupiah • Status stok &amp; Best Seller diperbarui langsung dari Admin.
            </p>
          </div>

          <!-- Category Filter Pills (Populated dynamically by store.js) -->
          <div id="menu-filter-tabs" data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal" role="tablist" aria-label="Kategori Menu" class="flex flex-wrap items-center gap-gutter-sm"></div>

          <!-- Dotted-Leader Two-Column Menu List (Populated dynamically by store.js) -->
          <ul id="menu-ledger-list" class="grid grid-cols-1 md:grid-cols-2 gap-x-12"></ul>
        </div>
      </section>

      <!-- Section 4: Galeri (#gallery) — Auto-Sliding 3s Carousel -->
      <section id="gallery" class="py-16 md:py-20 border-b border-light-outline-variant">
        <div class="max-w-6xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
            <div>
              <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">
                Gallery
              </h2>
              <p class="font-body text-body-md text-light-on-surface-variant mt-1" data-design-text-token="body-md">
                Sudut-sudut cozy untuk WFC dan racikan harian di Nubek Coffee.
              </p>
            </div>
            <div class="flex items-center gap-gutter-sm">
              <button id="carousel-prev" type="button" aria-label="Foto sebelumnya" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" class="w-10 h-10 rounded-full border-2 border-light-on-surface bg-light-surface-container-lowest text-light-on-surface inline-flex items-center justify-center hover:bg-light-secondary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
              </button>
              <button id="carousel-next" type="button" aria-label="Foto berikutnya" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" class="w-10 h-10 rounded-full border-2 border-light-on-surface bg-light-surface-container-lowest text-light-on-surface inline-flex items-center justify-center hover:bg-light-secondary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
              </button>
            </div>
          </div>

          <!-- Carousel Viewport -->
          <div id="gallery-carousel" class="overflow-hidden py-3 -mx-2 md:-mx-3">
            <div id="carousel-track" class="flex items-center transition-transform duration-500 ease-out" style="transform: translateX(0%);"></div>
          </div>

          <!-- Carousel Dots -->
          <div id="carousel-dots" class="flex items-center justify-center gap-gutter-sm" role="tablist" aria-label="Pilih foto galeri"></div>
        </div>
      </section>

      <!-- Section 5: Ulasan Pengunjung (#reviews) -->
      <section id="reviews" class="py-16 md:py-20 bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-6xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
            <div>
              <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">
                Reviews
              </h2>
              <p class="font-body text-body-md text-light-on-surface-variant mt-1" data-design-text-token="body-md">
                Cerita jujur dari teman-teman yang sudah mampir ngopi &amp; WFC di Sanur Kaja.
              </p>
            </div>
            <a href="{{ route('login') }}" class="shrink-0 inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full border-2 border-light-on-surface bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">rate_review</span>
              <span data-design-text-token="label-lg">Tulis Ulasan</span>
            </a>
          </div>

          <!-- Published Visitor Reviews (Synced from NubekStore) -->
          <div id="reviews-grid" class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch"></div>
        </div>
      </section>

      <!-- Section 6: Lokasi & Jam Operasional (#location) -->
      <section id="location" class="py-16 md:py-20 bg-light-surface-container-low">
        <div class="max-w-6xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
            <div>
              <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">
                Location
              </h2>
              <p class="font-title text-title-lg text-light-on-surface mt-2" data-design-text-token="title-lg">
                Gg. Sari Bunga No.7, Sanur Kaja, Denpasar Selatan
              </p>
            </div>

            <!-- Info Akses Gang -->
            <div class="p-gutter-lg rounded-xl bg-light-surface-container-lowest border-2 border-dashed border-light-on-surface flex items-start gap-gutter-md">
              <span class="material-symbols-outlined text-light-primary text-[24px] shrink-0" aria-hidden="true">two_wheeler</span>
              <div class="flex flex-col gap-1">
                <h3 class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Catatan Akses Gang</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant text-pretty" data-design-text-token="body-sm">
                  Lokasi berada di dalam gang yang tenang. Disarankan menggunakan sepeda motor untuk parkir langsung di halaman kedai, atau parkir mobil di area depan gang lalu jalan kaki 1 menit.
                </p>
              </div>
            </div>

            <!-- Jam Operasional -->
            <div class="p-gutter-lg rounded-xl bg-light-surface-container-lowest border-2 border-light-on-surface flex flex-col gap-gutter-sm">
              <h3 class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Jam Operasional</h3>
              <dl class="divide-y divide-light-outline-variant">
                <div class="py-2 flex items-center justify-between">
                  <dt class="font-body text-body-md text-light-on-surface" data-design-text-token="body-md">Selasa – Jumat</dt>
                  <dd id="loc-weekday-hours" class="font-mono text-mono-md text-light-primary tabular-nums" data-design-text-token="mono-md">08:00 – 22:00 WITA</dd>
                </div>
                <div class="py-2 flex items-center justify-between">
                  <dt class="font-body text-body-md text-light-on-surface" data-design-text-token="body-md">Sabtu – Minggu</dt>
                  <dd id="loc-weekend-hours" class="font-mono text-mono-md text-light-primary tabular-nums" data-design-text-token="mono-md">08:00 – 23:00 WITA</dd>
                </div>
                <div class="py-2 flex items-center justify-between">
                  <dt class="font-body text-body-md text-light-error" data-design-text-token="body-md">Senin</dt>
                  <dd class="font-label text-label-lg text-light-error" data-design-text-token="label-lg">Tutup (Istirahat)</dd>
                </div>
              </dl>
              <p id="loc-holiday-note" class="font-body text-body-sm text-light-on-surface-variant pt-1 border-t border-light-outline-variant"></p>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-md">
              <a href="https://maps.google.com/?q=Gg.+Sari+Bunga+No.7,+Sanur+Kaja,+Denpasar+Selatan" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg border-2 border-light-on-surface shadow-[4px_4px_0_#1A1A16] transition-transform duration-state-change hover:-translate-y-0.5">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">map</span>
                <span data-design-text-token="label-lg">Buka di Google Maps</span>
              </a>
              <button type="button" data-open-booking="true" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-surface-container-lowest text-light-on-surface font-label text-label-lg border-2 border-light-on-surface hover:bg-light-secondary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">event_seat</span>
                <span data-design-text-token="label-lg">Ajukan Reservasi</span>
              </button>
            </div>
          </div>

          <!-- Embedded Map Card -->
          <div class="lg:col-span-6 rounded-xl overflow-hidden border-2 border-light-on-surface shadow-[6px_6px_0_#1A1A16] bg-light-surface-container-lowest flex flex-col">
            <div class="p-gutter-md bg-light-primary text-light-on-primary flex items-center justify-between border-b-2 border-light-on-surface">
              <span class="font-accent text-accent-md" data-design-text-token="accent-md">peta menuju nubek coffee</span>
              <span class="font-mono text-mono-md" data-design-text-token="mono-md">Sanur Kaja</span>
            </div>
            <div class="aspect-[4/3] w-full bg-light-surface-container-low relative overflow-hidden">
              <iframe
                title="Peta lokasi Nubek Coffee di Gg. Sari Bunga No.7, Sanur Kaja"
                src="https://maps.google.com/maps?q=Sanur%20Kaja%2C%20Denpasar%20Selatan%2C%20Bali&amp;t=&amp;z=15&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                class="w-full h-full border-0">
              </iframe>
            </div>
            <div class="p-gutter-md bg-light-surface-container-lowest border-t-2 border-light-on-surface flex flex-wrap items-center justify-between gap-gutter-sm">
              <div>
                <p class="font-title text-title-md text-light-on-surface">Gg. Sari Bunga No.7, Sanur Kaja</p>
                <p class="font-body text-body-sm text-light-on-surface-variant">Denpasar Selatan, Kota Denpasar, Bali 80228</p>
              </div>
              <a href="https://maps.google.com/?q=Gg.+Sari+Bunga+No.7,+Sanur+Kaja,+Denpasar+Selatan" target="_blank" rel="noopener noreferrer" class="px-gutter-lg py-2 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-sm hover:opacity-90 transition-opacity">
                Lihat Rute Google Maps
              </a>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- Footer -->
    <footer class="bg-light-surface border-t-2 border-light-on-surface py-gutter-xl">
      <div class="max-w-6xl mx-auto px-gutter-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg">
        <div class="flex items-center gap-gutter-sm">
          <span class="px-3 py-1.5 rounded-lg bg-light-primary text-light-on-primary font-title font-extrabold text-title-md leading-none" data-design-text-token="title-md">
            NUBEK<sup class="text-label-sm ml-0.5">©</sup>
          </span>
          <span class="font-accent text-accent-sm text-light-on-surface-variant" data-design-text-token="accent-sm">your cozy corner in sanur kaja</span>
        </div>

        <nav aria-label="Tautan Footer" class="flex flex-wrap items-center gap-gutter-lg">
          <a href="#home" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface" data-design-text-token="label-lg">Home</a>
          <a href="#about" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface" data-design-text-token="label-lg">About</a>
          <a href="#menu" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface" data-design-text-token="label-lg">Menu</a>
          <a href="#gallery" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface" data-design-text-token="label-lg">Gallery</a>
          <a href="#reviews" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface" data-design-text-token="label-lg">Reviews</a>
          <a href="#location" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface" data-design-text-token="label-lg">Location</a>
        </nav>

        <div class="flex items-center gap-gutter-md">
          <a id="footer-ig-link" href="https://instagram.com/nubekcoffee" target="_blank" rel="noopener noreferrer" class="font-label text-label-lg text-light-primary hover:underline" data-design-text-token="label-lg">@nubekcoffee</a>
          <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">© 2026 Nubek Coffee</span>
        </div>
      </div>
    </footer>
  </div>

  <!-- Quick Guest Booking Modal (No Mandatory Login Friction) -->
  <div id="guest-booking-modal" class="hidden fixed inset-0 z-50 bg-light-on-surface/55 flex items-center justify-center p-gutter-md" role="dialog" aria-modal="true" aria-labelledby="guest-booking-title">
    <div class="w-full max-w-lg rounded-xl bg-light-surface-container-lowest border-2 border-light-on-surface shadow-[6px_6px_0_#1A1A16] p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-md max-h-[90vh] overflow-y-auto">
      <header class="flex items-start justify-between gap-gutter-sm">
        <div>
          <span class="font-accent text-accent-sm text-light-primary">reservasi cepat tanpa login</span>
          <h2 id="guest-booking-title" class="font-headline text-headline-md text-light-on-surface">Book a Spot di Nubek</h2>
          <p class="font-body text-body-sm text-light-on-surface-variant">Pesan meja WFC atau courtyard dalam 10 detik, atau masuk sebagai member untuk melihat riwayat reservasi &amp; tulis ulasan.</p>
        </div>
        <button id="close-booking-modal" type="button" aria-label="Tutup modal reservasi" class="w-9 h-9 rounded-full border border-light-outline-variant bg-light-surface-container text-light-on-surface flex items-center justify-center hover:bg-light-surface-container-high shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </header>

      <form id="guest-booking-form" class="flex flex-col gap-gutter-md">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <label for="gb-name" class="font-label text-label-sm text-light-on-surface">Nama Kamu</label>
            <input id="gb-name" type="text" required placeholder="Misal: Raka Mahendra" class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
          </div>
          <div class="flex flex-col gap-gutter-xs">
            <label for="gb-phone" class="font-label text-label-sm text-light-on-surface">No. WhatsApp</label>
            <input id="gb-phone" type="tel" required placeholder="0812-xxxx-xxxx" class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <label for="gb-date" class="font-label text-label-sm text-light-on-surface">Tanggal</label>
            <input id="gb-date" type="date" value="2026-11-28" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
          </div>
          <div class="flex flex-col gap-gutter-xs">
            <label for="gb-time" class="font-label text-label-sm text-light-on-surface">Jam Kedatangan</label>
            <select id="gb-time" class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
              <option value="09:00 WITA">09:00 WITA (Pagi Tenang)</option>
              <option value="11:00 WITA" selected>11:00 WITA (WFC Siang)</option>
              <option value="14:30 WITA">14:30 WITA (Sore Santai)</option>
              <option value="17:00 WITA">17:00 WITA (Golden Hour)</option>
              <option value="19:30 WITA">19:30 WITA (Malam)</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <label for="gb-guests" class="font-label text-label-sm text-light-on-surface">Jumlah Orang</label>
            <select id="gb-guests" class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
              <option value="1">1 Orang (Solo WFC)</option>
              <option value="2" selected>2 Orang</option>
              <option value="4">3–4 Orang</option>
              <option value="6">5–6 Orang (Grup)</option>
            </select>
          </div>
          <div class="flex flex-col gap-gutter-xs">
            <label for="gb-area" class="font-label text-label-sm text-light-on-surface">Pilihan Area</label>
            <select id="gb-area" class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
              <option value="Indoor AC • WFC Ready" selected>Indoor AC • WFC Ready</option>
              <option value="Semi-Outdoor Courtyard">Semi-Outdoor Courtyard</option>
              <option value="Pojok Tenang (Dekat Bar)">Pojok Tenang (Dekat Bar)</option>
            </select>
          </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="gb-notes" class="font-label text-label-sm text-light-on-surface">Catatan (Opsional)</label>
          <input id="gb-notes" type="text" placeholder="Misal: meja dekat colokan listrik, bawa motor" class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
        </div>

        <div id="gb-success" class="hidden rounded-lg bg-light-secondary-container text-light-on-secondary-container p-gutter-md flex flex-col gap-gutter-sm" role="status">
          <div class="flex items-center gap-gutter-xs font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
            <span id="gb-success-text">Reservasi tercatat!</span>
          </div>
          <a id="gb-wa-confirm" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm w-fit">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
            <span>Kirim Konfirmasi ke WhatsApp Barista</span>
          </a>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-xs border-t border-light-outline-variant">
          <a href="{{ route('login') }}" class="font-label text-label-sm text-light-primary hover:underline">
            Sudah punya akun? Masuk Member →
          </a>
          <button type="submit" class="px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg border-2 border-light-on-surface hover:bg-light-primary-container transition-colors">
            Kirim Reservasi
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('assets/js/store.js') }}"></script>
  <script>
    (function () {
      const store = window.NubekStore;
      const state = store.getState();
      const esc = store.escapeHtml;

      // Mobile drawer
      const mobileMenuBtn = document.getElementById('mobile-menu-btn');
      const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');
      if (mobileMenuBtn && mobileMenuDrawer) {
        mobileMenuBtn.addEventListener('click', () => {
          const isHidden = mobileMenuDrawer.classList.contains('hidden');
          mobileMenuDrawer.classList.toggle('hidden', !isHidden);
          mobileMenuBtn.setAttribute('aria-expanded', String(isHidden));
        });
        mobileMenuDrawer.querySelectorAll('a, button').forEach((el) => {
          el.addEventListener('click', () => {
            mobileMenuDrawer.classList.add('hidden');
            mobileMenuBtn.setAttribute('aria-expanded', 'false');
          });
        });
      }

      // Sync account button label if logged in
      const session = store.getSession();
      const navAcc = document.getElementById('nav-account-link');
      if (session && navAcc) {
        navAcc.href = session.role === 'admin' ? "{{ route('admin.dashboard') }}" : "{{ route('member') }}";
        navAcc.title = session.role === 'admin' ? 'Dashboard Admin' : `Portal Member (${session.name})`;
      }

      // Sync Settings (Hours, WA, IG, WFC Status)
      const s = state.settings;
      const heroHoursText = document.getElementById('hero-hours-text');
      const heroWfcStatus = document.getElementById('hero-wfc-status');
      const heroWaLink = document.getElementById('hero-wa-link');
      const locWeekday = document.getElementById('loc-weekday-hours');
      const locWeekend = document.getElementById('loc-weekend-hours');
      const locNote = document.getElementById('loc-holiday-note');
      const footerIg = document.getElementById('footer-ig-link');

      const waNormalized = store.normalizeWhatsApp(s.waNumber);
      const igInfo = store.normalizeInstagram(s.igHandle);
      if (heroHoursText) heroHoursText.textContent = `Buka Hari Ini • ${s.weekdayHours}`;
      if (heroWfcStatus) heroWfcStatus.textContent = `WFC: ${s.wfcStatus}`;
      if (heroWaLink) heroWaLink.href = `https://wa.me/${encodeURIComponent(waNormalized)}?text=${encodeURIComponent('Halo Nubek Coffee, saya ingin tanya menu atau meja.')}`;
      if (locWeekday) locWeekday.textContent = s.weekdayHours;
      if (locWeekend) locWeekend.textContent = s.weekendHours;
      if (locNote) locNote.textContent = s.holidayNote;
      if (footerIg) {
        footerIg.textContent = igInfo.handle;
        footerIg.href = igInfo.url;
      }

      // Dynamic Menu Filter Tabs & Ledger List
      const tabsContainer = document.getElementById('menu-filter-tabs');
      const menuListEl = document.getElementById('menu-ledger-list');
      let activeCategory = 'all';

      function renderMenuTabs() {
        const cats = [{ id: 'all', name: 'Semua' }].concat(state.categories);
        tabsContainer.innerHTML = cats.map((cat) => {
          const isAll = cat.id === 'all';
          const value = isAll ? 'all' : cat.name;
          const isActive = activeCategory === value;
          const cls = isActive
            ? 'menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface bg-light-secondary text-light-on-secondary font-label text-label-lg transition-colors duration-state-change'
            : 'menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface bg-transparent text-light-on-surface font-label text-label-lg transition-colors duration-state-change hover:bg-light-surface-container';
          return `<button type="button" role="tab" aria-selected="${isActive}" data-cat="${esc(value)}" class="${cls}"><span>${esc(cat.name)}</span></button>`;
        }).join('');

        tabsContainer.querySelectorAll('.menu-tab').forEach((btn) => {
          btn.addEventListener('click', () => {
            activeCategory = btn.dataset.cat;
            renderMenuTabs();
            renderMenuItems();
          });
        });
      }

      function renderMenuItems() {
        const items = state.menu.filter((item) => activeCategory === 'all' || item.category === activeCategory);
        if (items.length === 0) {
          menuListEl.innerHTML = `<li class="md:col-span-2 py-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada menu di kategori ini.</li>`;
          return;
        }
        menuListEl.innerHTML = items.map((item) => {
          const soldOut = !item.available;
          const titleCls = soldOut
            ? 'font-title text-title-md text-light-on-surface-variant uppercase tracking-wide line-through'
            : 'font-title text-title-md text-light-on-surface uppercase tracking-wide';
          const priceCls = soldOut
            ? 'font-mono text-mono-md text-light-on-surface-variant tabular-nums line-through shrink-0'
            : 'font-mono text-mono-md text-light-on-surface tabular-nums shrink-0';
          const imgCls = soldOut
            ? 'w-11 h-11 rounded-full object-cover border-2 border-light-outline-variant shrink-0 grayscale opacity-75'
            : 'w-11 h-11 rounded-full object-cover border-2 border-light-on-surface shrink-0';
          const badgeHtml = soldOut
            ? '<span class="px-2 py-0.5 rounded-sm bg-light-error text-light-on-error font-label text-label-sm shrink-0">Sold out</span>'
            : (item.bestSeller ? '<span class="px-2 py-0.5 rounded-sm bg-light-primary text-light-on-primary font-label text-label-sm shrink-0">Best seller</span>' : '');

          return `
            <li class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
              <img src="${esc(item.image || '/assets/images/menu_kopi_susu.jpg')}" alt="${esc(item.name)}" class="${imgCls}" loading="lazy">
              <div class="flex-1 min-w-0 flex flex-col gap-0.5">
                <div class="flex items-center gap-2 min-w-0">
                  <span class="${titleCls} truncate">${esc(item.name)}</span>
                  ${badgeHtml}
                  <span class="flex-1 border-b-2 border-dotted border-light-outline-variant min-w-[16px]"></span>
                  <span class="${priceCls}">${esc(store.formatShortK(item.price))}</span>
                </div>
                ${item.description ? `<p class="font-body text-body-sm text-light-on-surface-variant truncate">${esc(item.description)}</p>` : ''}
              </div>
            </li>
          `;
        }).join('');
      }

      renderMenuTabs();
      renderMenuItems();

      // Dynamic Gallery Carousel (Active Slides from NubekStore)
      const activeSlides = state.gallery.filter((g) => g.status === 'Aktif');
      const carouselTrack = document.getElementById('carousel-track');
      const carouselEl = document.getElementById('gallery-carousel');
      const dotsContainer = document.getElementById('carousel-dots');
      const prevBtn = document.getElementById('carousel-prev');
      const nextBtn = document.getElementById('carousel-next');

      if (carouselTrack && dotsContainer && activeSlides.length > 0) {
        carouselTrack.innerHTML = activeSlides.map((slide, idx) => `
          <figure data-slide-index="${idx}" class="gallery-slide w-full md:w-1/3 shrink-0 px-2 md:px-3 transition-transform duration-500 ease-out">
            <div class="gallery-card rounded-xl overflow-hidden border-2 border-light-on-surface bg-light-surface-container-lowest flex flex-col transition-all duration-500">
              <img src="${esc(slide.image)}" alt="${esc(slide.alt)}" class="w-full h-64 md:h-72 object-cover" loading="lazy">
              <figcaption class="gallery-caption px-gutter-md py-gutter-sm bg-light-surface-container-lowest border-t-2 border-light-on-surface flex items-center justify-between gap-gutter-sm">
                <span class="font-title text-title-md text-light-on-surface">${esc(slide.title)}</span>
                <span class="font-mono text-mono-md text-light-primary tabular-nums shrink-0">${String(idx + 1).padStart(2, '0')} / ${String(activeSlides.length).padStart(2, '0')}</span>
              </figcaption>
            </div>
          </figure>
        `).join('');

        dotsContainer.innerHTML = activeSlides.map((_, idx) => `
          <button type="button" data-slide="${idx}" aria-label="Slide ${idx + 1}" aria-selected="${idx === 0}" class="carousel-dot ${idx === 0 ? 'w-8 bg-light-primary' : 'w-2.5 bg-light-surface-container-highest'} h-2.5 rounded-full border border-light-on-surface transition-colors duration-state-change"></button>
        `).join('');

        const carouselDots = dotsContainer.querySelectorAll('.carousel-dot');
        const totalSlides = activeSlides.length;
        let currentSlide = 0;
        let activeTrackIndex = totalSlides >= 3 ? 2 : 0;
        let autoSlideTimer = null;
        let isTransitioning = false;

        if (totalSlides >= 3) {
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
          const allSlides = Array.from(carouselTrack.children);
          allSlides.forEach((slide, idx) => {
            const isCenter = idx === activeTrackIndex;
            const card = slide.querySelector('.gallery-card');
            const caption = slide.querySelector('.gallery-caption');

            slide.classList.toggle('md:scale-100', isCenter);
            slide.classList.toggle('md:scale-90', !isCenter);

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
          const isDesktop = window.innerWidth >= 768;
          const offsetPercent = isDesktop && totalSlides >= 3
            ? (activeTrackIndex - 1) * (100 / 3)
            : activeTrackIndex * 100;

          if (!animate) {
            carouselTrack.classList.remove('transition-transform', 'duration-500', 'ease-out');
            carouselTrack.style.transform = `translateX(-${offsetPercent}%)`;
            void carouselTrack.offsetWidth;
            carouselTrack.classList.add('transition-transform', 'duration-500', 'ease-out');
          } else {
            carouselTrack.style.transform = `translateX(-${offsetPercent}%)`;
          }
          updateSlideStates();
        }

        function stepSlide(delta) {
          if (isTransitioning || totalSlides < 2) return;
          if (totalSlides < 3) {
            currentSlide = (currentSlide + delta + totalSlides) % totalSlides;
            activeTrackIndex = currentSlide;
            applyTrackPosition(true);
            return;
          }
          isTransitioning = true;
          activeTrackIndex += delta;
          currentSlide = (currentSlide + delta + totalSlides) % totalSlides;
          applyTrackPosition(true);
        }

        function goToSlide(index) {
          if (isTransitioning) return;
          const target = (index + totalSlides) % totalSlides;
          if (target === currentSlide) return;
          isTransitioning = totalSlides >= 3;
          currentSlide = target;
          activeTrackIndex = totalSlides >= 3 ? currentSlide + 2 : currentSlide;
          applyTrackPosition(true);
        }

        carouselTrack.addEventListener('transitionend', (e) => {
          if (e.target !== carouselTrack) return;
          isTransitioning = false;
          if (totalSlides >= 3) {
            if (activeTrackIndex >= totalSlides + 2) {
              activeTrackIndex -= totalSlides;
              applyTrackPosition(false);
            } else if (activeTrackIndex < 2) {
              activeTrackIndex += totalSlides;
              applyTrackPosition(false);
            }
          }
        });

        function stopAutoSlide() {
          if (autoSlideTimer) {
            clearInterval(autoSlideTimer);
            autoSlideTimer = null;
          }
        }

        function startAutoSlide() {
          stopAutoSlide();
          if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
          autoSlideTimer = setInterval(() => stepSlide(1), 3000);
        }

        if (prevBtn) prevBtn.addEventListener('click', () => { stepSlide(-1); startAutoSlide(); });
        if (nextBtn) nextBtn.addEventListener('click', () => { stepSlide(1); startAutoSlide(); });
        carouselDots.forEach((dot) => {
          dot.addEventListener('click', () => { goToSlide(Number(dot.dataset.slide)); startAutoSlide(); });
        });
        if (carouselEl) {
          carouselEl.addEventListener('mouseenter', stopAutoSlide);
          carouselEl.addEventListener('mouseleave', startAutoSlide);
        }
        window.addEventListener('resize', () => applyTrackPosition(false));
        applyTrackPosition(false);
        startAutoSlide();
      }

      // Dynamic Published Reviews
      const reviewsGrid = document.getElementById('reviews-grid');
      const publishedReviews = state.reviews.filter((r) => r.status === 'Tampil');
      if (reviewsGrid) {
        reviewsGrid.innerHTML = publishedReviews.map((rev) => `
          <article data-component-id="card-filled" data-component-type="card" data-component-variant="filled" class="p-gutter-lg rounded-xl bg-light-surface-container-lowest border-2 border-light-on-surface shadow-[4px_4px_0_#1A1A16] flex flex-col justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <span class="inline-flex items-center gap-1 font-mono text-mono-md text-light-primary">
                  <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>${esc(rev.rating)}
                </span>
                <span class="font-accent text-accent-sm text-light-primary">${esc(rev.vibe)}</span>
              </div>
              <p class="font-body text-body-md text-light-on-surface text-pretty">
                "${esc(rev.quote)}"
              </p>
            </div>
            <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-2">
              <span class="font-title text-title-md text-light-on-surface">${esc(rev.name)}</span>
              <span class="font-body text-body-sm text-light-on-surface-variant">${esc(rev.menu)}</span>
            </footer>
          </article>
        `).join('');
      }

      // Quick Guest Booking Modal
      const bookingModal = document.getElementById('guest-booking-modal');
      const closeBookingBtn = document.getElementById('close-booking-modal');
      const bookingForm = document.getElementById('guest-booking-form');
      const bookingSuccess = document.getElementById('gb-success');
      const bookingSuccessText = document.getElementById('gb-success-text');
      const bookingWaBtn = document.getElementById('gb-wa-confirm');

      function openBookingModal() {
        bookingModal.classList.remove('hidden');
        bookingSuccess.classList.add('hidden');
        document.getElementById('gb-name').focus();
      }
      function closeBookingModal() {
        bookingModal.classList.add('hidden');
      }

      document.querySelectorAll('[data-open-booking="true"]').forEach((btn) => {
        btn.addEventListener('click', openBookingModal);
      });
      if (closeBookingBtn) closeBookingBtn.addEventListener('click', closeBookingModal);
      if (bookingModal) {
        bookingModal.addEventListener('click', (e) => {
          if (e.target === bookingModal) closeBookingModal();
        });
      }

      if (bookingForm) {
        bookingForm.addEventListener('submit', (e) => {
          e.preventDefault();
          const name = document.getElementById('gb-name').value.trim();
          const phone = document.getElementById('gb-phone').value.trim();
          const dateIso = document.getElementById('gb-date').value || '2026-11-28';
          const time = document.getElementById('gb-time').value;
          const guests = Number(document.getElementById('gb-guests').value) || 2;
          const area = document.getElementById('gb-area').value;
          const note = document.getElementById('gb-notes').value.trim();
          if (!name || !phone) return;

          const latest = store.getState();
          const nextId = latest.reservations.reduce((m, r) => Math.max(m, r.id), 42) + 1;
          const code = `#RSV-${String(nextId).padStart(3, '0')}`;
          latest.reservations.unshift({
            id: nextId,
            code: code,
            name: name,
            phone: phone,
            dateLabel: dateIso,
            dateIso: dateIso,
            time: time,
            guests: guests,
            guestsLabel: `${guests} Orang`,
            area: area,
            note: note,
            status: 'Menunggu',
            source: 'guest'
          });
          store.saveState(latest);

          bookingSuccessText.textContent = `Reservasi ${code} atas nama ${name} berhasil dikirim!`;
          const waMsg = `Halo Nubek Coffee! Saya ${name} ingin konfirmasi reservasi ${code} pada ${dateIso} pukul ${time} (${guests} orang, ${area})${note ? '. Catatan: ' + note : ''}.`;
          bookingWaBtn.href = `https://wa.me/${encodeURIComponent(store.normalizeWhatsApp(latest.settings.waNumber))}?text=${encodeURIComponent(waMsg)}`;
          bookingSuccess.classList.remove('hidden');
          bookingForm.reset();
        });
      }
    })();
  </script>
</body>
</html>
