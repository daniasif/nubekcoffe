<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nubek Coffee — Admin Dashboard</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23285A19'/%3E%3Ctext x='50%25' y='55%25' dominant-baseline='middle' text-anchor='middle' font-family='sans-serif' font-weight='800' font-size='28' fill='%23EEEBDD'%3EN%3C/text%3E%3C/svg%3E">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script src="{{ asset('admin-ui/js/tailwind-config.js') }}"></script>
  <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;500;600;700;800&amp;family=Schoolbell&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('admin-ui/css/nubek.css') }}">
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col lg:flex-row">

    <!-- Persistent Desktop Sidebar / Mobile Drawer -->
    <aside id="admin-sidebar" class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 min-h-screen bg-light-surface-container-low border-r border-light-outline-variant justify-between">
      <div class="p-gutter-lg flex flex-col gap-gutter-xl">
        <div class="flex items-center justify-between gap-gutter-sm">
          <div class="flex items-center gap-gutter-sm">
            <span class="px-2.5 py-1.5 rounded-lg bg-light-primary-container text-light-on-primary font-display font-extrabold tracking-tight text-title-md leading-none shrink-0">
              NUBEK<sup class="text-[9px] ml-0.5">©</sup>
            </span>
            <span class="font-accent text-accent-sm text-light-primary-container">admin</span>
          </div>
          <button id="close-sidebar-btn" type="button" aria-label="Tutup navigasi admin" class="lg:hidden w-8 h-8 rounded-full bg-light-surface-container text-light-on-surface flex items-center justify-center">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
          </button>
        </div>

        <nav aria-label="Navigasi Admin" class="flex flex-col gap-gutter-xs">
          <a href="{{ route('admin.dashboard') }}" aria-current="page" class="w-full flex items-center gap-gutter-sm px-3.5 py-2.5 rounded-lg bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span>
            <span>Dashboard</span>
          </a>
          <a href="{{ route('admin') }}" class="w-full flex items-center gap-gutter-sm px-3.5 py-2.5 rounded-lg text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-on-surface font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">restaurant_menu</span>
            <span>Kelola Menu</span>
          </a>
          <a href="#" class="w-full flex items-center gap-gutter-sm px-3.5 py-2.5 rounded-lg text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-on-surface font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">category</span>
            <span>Kategori Menu</span>
          </a>
          <a href="{{ route('admin') }}" class="w-full flex items-center gap-gutter-sm px-3.5 py-2.5 rounded-lg text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-on-surface font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">event_seat</span>
            <span>Reservasi</span>
          </a>
          <a href="#" class="w-full flex items-center gap-gutter-sm px-3.5 py-2.5 rounded-lg text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-on-surface font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">photo_library</span>
            <span>Kelola Galeri</span>
          </a>
          <a href="#" class="w-full flex items-center gap-gutter-sm px-3.5 py-2.5 rounded-lg text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-on-surface font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">rate_review</span>
            <span>Kelola Ulasan</span>
          </a>
          <a href="#" class="w-full flex items-center gap-gutter-sm px-3.5 py-2.5 rounded-lg text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-on-surface font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span>
            <span>Pengaturan Toko</span>
          </a>
        </nav>
      </div>

      <div class="p-gutter-lg border-t border-light-outline-variant flex flex-col gap-1">
        <a href="{{ route('home') }}" class="w-full flex items-center gap-gutter-sm px-3.5 py-2 rounded-lg text-light-primary hover:bg-light-secondary-container font-label text-label-sm transition-colors">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
          <span>Lihat Beranda Publik</span>
        </a>
        <a id="admin-logout-btn" href="{{ route('login') }}" class="w-full flex items-center gap-gutter-sm px-3.5 py-2.5 rounded-lg text-light-error hover:bg-light-error-container hover:text-light-on-error-container font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
          <span>Logout</span>
        </a>
      </div>
    </aside>

    <!-- Main Content Shell -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant px-gutter-lg h-20 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <button id="open-sidebar-btn" type="button" aria-label="Buka navigasi admin" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container text-light-on-surface">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
          </button>
          <h1 class="font-headline text-headline-md text-light-on-surface">Dashboard</h1>
        </div>

        <div class="flex items-center gap-gutter-sm">
          <label for="quick-wfc-select" class="sr-only">Status Kursi WFC</label>
          <select id="quick-wfc-select" class="hidden sm:block rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-sm px-3.5 py-2 focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            <option value="Lega • Banyak Meja Kosong">WFC: Lega</option>
            <option value="Cukup Ramai • Masih Ada Spot">WFC: Cukup Ramai</option>
            <option value="Penuh • Hubungi WA">WFC: Penuh</option>
          </select>

          <a href="{{ route('admin') }}" class="shrink-0 whitespace-nowrap inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-primary-container">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">event_seat</span>
            <span>Catat Reservasi</span>
          </a>
        </div>
      </header>

      <main class="flex-1 p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-xl max-w-6xl w-full mx-auto">
        <!-- Ringkasan Statistik Live -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-lg items-stretch">
          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-on-surface-variant">Menu Aktif</span>
              <span id="kpi-active-menu" class="font-title text-headline-lg font-extrabold text-light-on-surface tabular-nums">0</span>
              <span class="font-body text-body-sm text-light-on-surface-variant">Tampil tersedia di katalog</span>
            </div>
            <span class="w-11 h-11 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">local_cafe</span>
            </span>
          </article>

          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-on-surface-variant">Best Seller</span>
              <span id="kpi-best-seller" class="font-title text-headline-lg font-extrabold text-light-secondary tabular-nums">0</span>
              <span class="font-body text-body-sm text-light-on-surface-variant">Menu unggulan</span>
            </div>
            <span class="w-11 h-11 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
            </span>
          </article>

          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-on-surface-variant">Sold Out</span>
              <span id="kpi-sold-out" class="font-title text-headline-lg font-extrabold text-light-error tabular-nums">0</span>
              <span class="font-body text-body-sm text-light-on-surface-variant">Stok sedang habis</span>
            </div>
            <span class="w-11 h-11 rounded-full bg-light-error-container text-light-on-error-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">inventory_2</span>
            </span>
          </article>

          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-on-surface-variant">Reservasi Aktif</span>
              <span id="kpi-reservations" class="font-title text-headline-lg font-extrabold text-light-primary tabular-nums">0</span>
              <span id="kpi-reservations-sub" class="font-body text-body-sm text-light-on-surface-variant">Menunggu &amp; dikonfirmasi</span>
            </div>
            <span class="w-11 h-11 rounded-full bg-light-tertiary-container text-light-on-tertiary-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">event_seat</span>
            </span>
          </article>
        </div>

        <!-- Quick Split: Reservasi Mendatang & Status Stok Menu -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
          <section class="lg:col-span-7 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
            <header class="flex items-center justify-between gap-gutter-sm">
              <div>
                <h2 class="font-title text-title-lg text-light-on-surface">Reservasi Terdekat</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Jadwal tamu dari Member, Guest Booking, &amp; input manual WhatsApp.</p>
              </div>
              <a href="{{ route('admin') }}" class="font-label text-label-sm text-light-primary hover:underline shrink-0">Lihat Semua</a>
            </header>
            <div id="dash-reservations-list" class="divide-y divide-light-outline-variant"></div>
          </section>

          <section class="lg:col-span-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
            <header class="flex items-center justify-between gap-gutter-sm">
              <div>
                <h2 class="font-title text-title-lg text-light-on-surface">Pantauan Stok Menu</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Item yang sedang habis &amp; unggulan hari ini.</p>
              </div>
              <a href="{{ route('admin') }}" class="font-label text-label-sm text-light-primary hover:underline shrink-0">Kelola Menu</a>
            </header>
            <div id="dash-stock-list" class="divide-y divide-light-outline-variant"></div>
          </section>
        </div>
      </main>
    </div>
  </div>

  <script src="{{ asset('admin-ui/js/store.js') }}"></script>
  <script>
    (function () {
      const store = window.NubekStore;
      const esc = store.escapeHtml;
      const imageBaseUrl = @json(asset('admin-ui/images'));
      const resolveImage = (src) => {
        if (!src) return '';
        if (src.startsWith('assets/images/')) {
          return imageBaseUrl + '/' + src.slice('assets/images/'.length);
        }
        return src;
      };

      store.initAdminSidebar();

      const logoutBtn = document.getElementById('admin-logout-btn');
      if (logoutBtn) logoutBtn.addEventListener('click', () => store.clearSession());

      const state = store.getState();

      // WFC Quick Selector
      const wfcSelect = document.getElementById('quick-wfc-select');
      if (wfcSelect) {
        wfcSelect.value = state.settings.wfcStatus;
        wfcSelect.addEventListener('change', () => {
          const st = store.getState();
          st.settings.wfcStatus = wfcSelect.value;
          store.saveState(st);
        });
      }

      // KPIs
      const activeMenuCount = state.menu.filter((m) => m.available).length;
      const bestSellerCount = state.menu.filter((m) => m.bestSeller).length;
      const soldOutCount = state.menu.filter((m) => !m.available).length;
      const activeReservations = state.reservations.filter((r) => r.status === 'Dikonfirmasi' || r.status === 'Menunggu');

      document.getElementById('kpi-active-menu').textContent = String(activeMenuCount);
      document.getElementById('kpi-best-seller').textContent = String(bestSellerCount);
      document.getElementById('kpi-sold-out').textContent = String(soldOutCount);
      document.getElementById('kpi-reservations').textContent = String(activeReservations.length);

      // Reservations preview
      const rsvEl = document.getElementById('dash-reservations-list');
      const topRsv = activeReservations.slice(0, 4);
      rsvEl.innerHTML = topRsv.length === 0
        ? `<p class="py-4 font-body text-body-sm text-light-on-surface-variant">Belum ada reservasi aktif.</p>`
        : topRsv.map((r) => {
          const badgeCls = r.status === 'Dikonfirmasi'
            ? 'bg-light-secondary-container text-light-on-secondary-container'
            : 'bg-light-surface-container text-light-on-surface-variant';
          return `
            <div class="py-3 flex items-center justify-between gap-gutter-md">
              <div class="flex flex-col">
                <span class="font-title text-title-md text-light-on-surface">${esc(r.name)} • ${esc(r.guestsLabel)}</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">${esc(r.dateLabel)}, ${esc(r.time)} • ${esc(r.area)}</span>
              </div>
              <span class="px-2.5 py-1 rounded-full ${badgeCls} font-label text-label-sm whitespace-nowrap shrink-0">${esc(r.status)}</span>
            </div>
          `;
        }).join('');

      // Stock Watch (Sold out first, then best sellers)
      const stockEl = document.getElementById('dash-stock-list');
      const watchItems = state.menu.filter((m) => !m.available).concat(state.menu.filter((m) => m.available && m.bestSeller)).slice(0, 4);
      stockEl.innerHTML = watchItems.map((m) => {
        const soldOut = !m.available;
        return `
          <div class="py-3 flex items-center justify-between gap-gutter-md">
            <div class="flex items-center gap-gutter-sm">
              <img src="${esc(resolveImage(m.image))}" alt="${esc(m.name)}" class="w-10 h-10 rounded-md object-cover ${soldOut ? 'grayscale' : ''} border border-light-outline-variant shrink-0">
              <div>
                <p class="font-title text-title-md text-light-on-surface">${esc(m.name)}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant">${esc(m.category)}${m.bestSeller ? ' • Best Seller' : ''}</p>
              </div>
            </div>
            <span class="px-2.5 py-1 rounded-full ${soldOut ? 'bg-light-error-container text-light-on-error-container' : 'bg-light-secondary-container text-light-on-secondary-container'} font-label text-label-sm whitespace-nowrap shrink-0">${soldOut ? 'Sold Out' : 'Tersedia'}</span>
          </div>
        `;
      }).join('');
    })();
  </script>
</body>
</html>
