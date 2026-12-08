<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nubek Coffee — Ulasan &amp; Reservasi Member</title>
  @include('partials.head-assets')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-light-secondary-container selection:text-light-on-secondary-container">
  <div class="min-h-screen flex flex-col">

    <!-- Sticky Member Header -->
    <header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant">
      <div class="max-w-6xl mx-auto px-gutter-lg h-20 flex items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded-md">
          <span class="px-3 py-1.5 rounded-lg bg-light-primary-container text-light-on-primary font-display font-extrabold tracking-tight text-title-lg leading-none transition-transform duration-state-change group-hover:-rotate-2" data-design-text-token="title-lg">
            NUBEK<sup class="text-label-sm ml-0.5">©</sup>
          </span>
          <span class="font-accent text-accent-sm text-light-on-surface-variant hidden sm:inline" data-design-text-token="accent-sm">member corner</span>
        </a>

        <div class="flex items-center gap-gutter-sm">
          <div class="hidden sm:flex items-center gap-gutter-xs px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant">
            <span id="member-initials" class="w-6 h-6 rounded-full bg-light-primary-container text-light-on-primary font-label text-label-sm inline-flex items-center justify-center">NP</span>
            <span id="member-header-name" class="font-label text-label-lg text-light-on-surface">Nadya Pratiwi</span>
          </div>

          <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-gutter-md py-2 rounded-full bg-light-surface-container-lowest border border-light-outline-variant font-label text-label-lg text-light-on-surface hover:bg-light-surface-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">home</span>
            <span class="hidden sm:inline" data-design-text-token="label-lg">Beranda</span>
          </a>

          <a id="member-logout-btn" href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-gutter-md py-2 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-lg hover:bg-light-error-container hover:text-light-on-error-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
            <span data-design-text-token="label-lg">Keluar</span>
          </a>
        </div>
      </div>
    </header>

    <main class="flex-1">
      <!-- Member Welcome Banner -->
      <section class="bg-light-primary-container text-light-on-primary py-gutter-xl border-b border-light-on-surface">
        <div class="max-w-6xl mx-auto px-gutter-lg flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg">
          <div class="flex flex-col items-start gap-gutter-sm">
            <span class="inline-flex items-center gap-gutter-xs px-3 py-1 rounded-full bg-light-on-primary-container text-light-primary font-accent text-accent-sm">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified_user</span>
              <span id="member-banner-badge">login aktif • Nadya Pratiwi</span>
            </span>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-primary text-balance" data-design-text-token="headline-lg">
              Mau booking meja atau bagi ulasan kopi?
            </h1>
            <p class="font-body text-body-md text-light-on-primary-container max-w-2xl text-pretty" data-design-text-token="body-md">
              Ajukan reservasi meja untuk WFC maupun nongkrong bareng teman, atau tulis ulasan pengalamanmu di Nubek Coffee Sanur Kaja.
            </p>
          </div>

          <div class="flex items-center gap-gutter-md shrink-0">
            <div class="px-gutter-md py-3 rounded-lg bg-light-surface-container-lowest text-light-on-surface border border-light-on-surface flex flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant">Reservasi Aktif</span>
              <span id="stat-reservasi-count" class="font-mono text-title-lg text-light-primary tabular-nums">0</span>
            </div>
            <div class="px-gutter-md py-3 rounded-lg bg-light-surface-container-lowest text-light-on-surface border border-light-on-surface flex flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant">Ulasan Saya</span>
              <span id="stat-ulasan-count" class="font-mono text-title-lg text-light-primary tabular-nums">0</span>
            </div>
          </div>
        </div>
      </section>

      <!-- Interactive Workspace -->
      <section class="max-w-6xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg">
        <div data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal" class="flex flex-wrap items-center justify-between gap-gutter-md">
          <div role="tablist" aria-label="Fitur Member Nubek" class="flex flex-wrap items-center gap-gutter-sm">
            <button role="tab" id="tab-reservasi" aria-selected="true" aria-controls="panel-reservasi" tabindex="0" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">event_seat</span>
              <span>Ajukan Reservasi</span>
            </button>
            <button role="tab" id="tab-ulasan" aria-selected="false" aria-controls="panel-ulasan" tabindex="-1" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-high hover:text-light-on-surface">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">rate_review</span>
              <span>Beri Ulasan</span>
            </button>
          </div>

          <span class="font-accent text-accent-sm text-light-on-surface-variant">
            terhubung langsung ke tim barista &amp; admin
          </span>
        </div>

        <!-- PANEL 1: Ajukan Reservasi -->
        <div id="panel-reservasi" role="tabpanel" aria-labelledby="tab-reservasi" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <div class="lg:col-span-7 rounded-xl bg-light-surface-container-lowest border border-light-on-surface p-gutter-xl flex flex-col gap-gutter-lg">
            <header class="flex flex-col gap-1">
              <h2 class="font-headline text-headline-md text-light-on-surface">Form Pengajuan Reservasi</h2>
              <p class="font-body text-body-sm text-light-on-surface-variant">Buka Selasa–Minggu (08:00–22:00 WITA). Pengajuan langsung masuk ke daftar Admin Nubek.</p>
            </header>

            <form id="reservation-form" class="flex flex-col gap-gutter-md">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                  <label for="rsv-date" class="font-label text-label-lg text-light-on-surface">Tanggal Kunjungan</label>
                  <input id="rsv-date" type="date" value="2026-11-28" required class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                </div>

                <div class="flex flex-col gap-gutter-xs">
                  <label for="rsv-time" class="font-label text-label-lg text-light-on-surface">Jam Kedatangan</label>
                  <select id="rsv-time" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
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
                  <label for="rsv-guests" class="font-label text-label-lg text-light-on-surface">Jumlah Orang</label>
                  <select id="rsv-guests" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                    <option value="1">1 Orang (Solo WFC)</option>
                    <option value="2" selected>2 Orang</option>
                    <option value="4">3–4 Orang</option>
                    <option value="6">5–6 Orang (Grup)</option>
                  </select>
                </div>

                <div class="flex flex-col gap-gutter-xs">
                  <label for="rsv-area" class="font-label text-label-lg text-light-on-surface">Pilihan Area Duduk</label>
                  <select id="rsv-area" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                    <option value="Indoor AC • WFC Ready" selected>Indoor AC • WFC Ready</option>
                    <option value="Semi-Outdoor Courtyard">Semi-Outdoor Courtyard</option>
                    <option value="Pojok Tenang (Dekat Bar)">Pojok Tenang (Dekat Bar)</option>
                  </select>
                </div>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="rsv-notes" class="font-label text-label-lg text-light-on-surface">Catatan Khusus (Opsional)</label>
                <textarea id="rsv-notes" rows="3" placeholder="Misal: butuh meja dekat colokan listrik untuk laptop, atau bawa motor." class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary"></textarea>
              </div>

              <div class="flex flex-wrap items-center justify-between gap-gutter-md pt-gutter-xs">
                <span class="font-body text-body-sm text-light-on-surface-variant inline-flex items-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">electric_bolt</span>
                  Wi-Fi kencang &amp; colokan tersedia di semua area
                </span>
                <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary active:scale-[0.98]">
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
                  <span>Kirim Pengajuan Reservasi</span>
                </button>
              </div>
            </form>

            <div id="rsv-toast" class="hidden rounded-lg bg-light-secondary-container text-light-on-secondary-container px-gutter-md py-3 font-label text-label-lg flex items-center gap-gutter-sm" role="status">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
              <span>Pengajuan reservasi terkirim! Admin akan segera mengonfirmasi mejamu.</span>
            </div>
          </div>

          <!-- My Reservations List -->
          <aside class="lg:col-span-5 flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm">
              <h2 class="font-headline text-headline-md text-light-on-surface">Reservasi Saya</h2>
              <span class="font-accent text-accent-sm text-light-primary">status terbaru</span>
            </div>
            <div id="my-reservations-list" class="flex flex-col gap-gutter-md"></div>
          </aside>
        </div>

        <!-- PANEL 2: Beri Ulasan -->
        <div id="panel-ulasan" role="tabpanel" aria-labelledby="tab-ulasan" class="hidden grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <div class="lg:col-span-7 rounded-xl bg-light-surface-container-lowest border border-light-on-surface p-gutter-xl flex flex-col gap-gutter-lg">
            <header class="flex flex-col gap-1">
              <h2 class="font-headline text-headline-md text-light-on-surface">Bagikan Pengalaman Ngopimu</h2>
              <p class="font-body text-body-sm text-light-on-surface-variant">Ulasan akan masuk ke antrean moderasi Admin sebelum tampil di halaman utama.</p>
            </header>

            <form id="review-form" class="flex flex-col gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Penilaian Bintang</span>
                <div class="flex items-center gap-1">
                  <button type="button" data-rating="1" aria-label="1 Bintang" class="star-btn p-1 text-light-primary">
                    <span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
                  </button>
                  <button type="button" data-rating="2" aria-label="2 Bintang" class="star-btn p-1 text-light-primary">
                    <span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
                  </button>
                  <button type="button" data-rating="3" aria-label="3 Bintang" class="star-btn p-1 text-light-primary">
                    <span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
                  </button>
                  <button type="button" data-rating="4" aria-label="4 Bintang" class="star-btn p-1 text-light-primary">
                    <span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
                  </button>
                  <button type="button" data-rating="5" aria-label="5 Bintang" class="star-btn p-1 text-light-primary">
                    <span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
                  </button>
                  <span id="rating-text" class="ml-2 font-mono text-mono-md text-light-primary tabular-nums">5.0 / 5</span>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                  <label for="rev-menu" class="font-label text-label-lg text-light-on-surface">Menu Favorit yang Dipesan</label>
                  <select id="rev-menu" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary"></select>
                </div>

                <div class="flex flex-col gap-gutter-xs">
                  <label for="rev-vibe" class="font-label text-label-lg text-light-on-surface">Tag Suasana</label>
                  <select id="rev-vibe" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                    <option value="wfc friendly" selected>WFC Friendly</option>
                    <option value="tenang & cozy">Tenang &amp; Cozy</option>
                    <option value="kopi & matcha juara">Kopi &amp; Matcha Juara</option>
                    <option value="harga ramah">Harga Ramah</option>
                  </select>
                </div>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="rev-comment" class="font-label text-label-lg text-light-on-surface">Cerita &amp; Ulasan Kamu</label>
                <textarea id="rev-comment" rows="4" required placeholder="Ceritakan rasa kopi, kenyamanan tempat duduk, atau suasana WFC di Nubek Coffee..." class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary"></textarea>
              </div>

              <div class="flex items-center justify-end pt-gutter-xs">
                <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary active:scale-[0.98]">
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">publish</span>
                  <span>Kirim Ulasan</span>
                </button>
              </div>
            </form>

            <div id="rev-toast" class="hidden rounded-lg bg-light-secondary-container text-light-on-secondary-container px-gutter-md py-3 font-label text-label-lg flex items-center gap-gutter-sm" role="status">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
              <span>Terima kasih! Ulasanmu tersimpan dan menunggu persetujuan Admin.</span>
            </div>
          </div>

          <aside class="lg:col-span-5 flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm">
              <h2 class="font-headline text-headline-md text-light-on-surface">Ulasan Saya</h2>
              <span class="font-accent text-accent-sm text-light-primary">terima kasih sudah mampir!</span>
            </div>
            <div id="my-reviews-list" class="flex flex-col gap-gutter-md"></div>
          </aside>
        </div>
      </section>
    </main>
  </div>

  <script src="{{ asset('assets/js/store.js') }}"></script>
  <script>
    (function () {
      const store = window.NubekStore;
      const esc = store.escapeHtml;
      const session = store.getSession();
      const memberName = (session && session.name) ? session.name : 'Nadya Pratiwi';

      document.getElementById('member-header-name').textContent = memberName;
      document.getElementById('member-initials').textContent = store.getInitials(memberName);
      document.getElementById('member-banner-badge').textContent = `login aktif • ${memberName}`;

      const logoutBtn = document.getElementById('member-logout-btn');
      if (logoutBtn) {
        logoutBtn.addEventListener('click', () => store.clearSession());
      }

      // Tabs
      const tabReservasi = document.getElementById('tab-reservasi');
      const tabUlasan = document.getElementById('tab-ulasan');
      const panelReservasi = document.getElementById('panel-reservasi');
      const panelUlasan = document.getElementById('panel-ulasan');

      function switchTab(target) {
        const isRsv = target === 'reservasi';
        tabReservasi.setAttribute('aria-selected', String(isRsv));
        tabUlasan.setAttribute('aria-selected', String(!isRsv));
        tabReservasi.classList.toggle('bg-light-primary', isRsv);
        tabReservasi.classList.toggle('text-light-on-primary', isRsv);
        tabReservasi.classList.toggle('bg-light-surface-container', !isRsv);
        tabReservasi.classList.toggle('text-light-on-surface-variant', !isRsv);

        tabUlasan.classList.toggle('bg-light-primary', !isRsv);
        tabUlasan.classList.toggle('text-light-on-primary', !isRsv);
        tabUlasan.classList.toggle('bg-light-surface-container', isRsv);
        tabUlasan.classList.toggle('text-light-on-surface-variant', isRsv);

        panelReservasi.classList.toggle('hidden', !isRsv);
        panelUlasan.classList.toggle('hidden', isRsv);
      }

      tabReservasi.addEventListener('click', () => switchTab('reservasi'));
      tabUlasan.addEventListener('click', () => switchTab('ulasan'));

      // Populate Menu Dropdown from Store
      const revMenuSelect = document.getElementById('rev-menu');
      const stateInit = store.getState();
      if (revMenuSelect) {
        revMenuSelect.innerHTML = stateInit.menu.map((m) => `<option value="${esc(m.name)}">${esc(m.name)}</option>`).join('');
      }

      // Star Rating
      let currentRating = 5;
      const starButtons = document.querySelectorAll('.star-btn');
      const ratingText = document.getElementById('rating-text');
      starButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
          currentRating = Number(btn.dataset.rating);
          ratingText.textContent = `${currentRating}.0 / 5`;
          starButtons.forEach((s) => {
            const val = Number(s.dataset.rating);
            const icon = s.querySelector('.material-symbols-outlined');
            s.classList.toggle('text-light-primary', val <= currentRating);
            s.classList.toggle('text-light-outline-variant', val > currentRating);
            if (icon) icon.style.fontVariationSettings = val <= currentRating ? "'FILL' 1" : "'FILL' 0";
          });
        });
      });

      // Render Reservations & Reviews for current member
      const rsvList = document.getElementById('my-reservations-list');
      const revList = document.getElementById('my-reviews-list');
      const statRsv = document.getElementById('stat-reservasi-count');
      const statRev = document.getElementById('stat-ulasan-count');

      function rsvStatusBadge(status) {
        if (status === 'Dikonfirmasi') {
          return `<span class="inline-flex items-center gap-gutter-xs px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span><span>Dikonfirmasi</span></span>`;
        }
        if (status === 'Menunggu') {
          return `<span class="inline-flex items-center gap-gutter-xs px-3 py-1 rounded-full bg-light-tertiary-container text-light-on-tertiary-container font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">schedule</span><span>Menunggu Konfirmasi</span></span>`;
        }
        if (status === 'Dibatalkan') {
          return `<span class="inline-flex items-center px-3 py-1 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-sm">Dibatalkan</span>`;
        }
        return `<span class="inline-flex items-center px-3 py-1 rounded-full bg-light-surface-container-high text-light-on-surface-variant font-label text-label-sm">Selesai</span>`;
      }

      function renderMemberData() {
        const st = store.getState();
        const myReservations = st.reservations.filter((r) => r.name.toLowerCase() === memberName.toLowerCase() || r.source === 'member');
        const activeCount = myReservations.filter((r) => r.status === 'Dikonfirmasi' || r.status === 'Menunggu').length;
        statRsv.textContent = String(activeCount);

        rsvList.innerHTML = myReservations.length === 0
          ? `<p class="font-body text-body-sm text-light-on-surface-variant">Belum ada pengajuan reservasi.</p>`
          : myReservations.map((r) => `
            <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">${esc(r.code)}</span>
                ${rsvStatusBadge(r.status)}
              </div>
              <h3 class="font-title text-title-md text-light-on-surface">${esc(r.dateLabel)} • ${esc(r.time)}</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant">${esc(r.guestsLabel)} • ${esc(r.area)}</p>
              ${r.note ? `<p class="font-body text-body-sm text-light-on-surface bg-light-surface-container-lowest px-3 py-2 rounded-lg border border-light-outline-variant">Catatan: ${esc(r.note)}</p>` : ''}
            </article>
          `).join('');

        const myReviews = st.reviews.filter((rv) => rv.name.toLowerCase() === memberName.toLowerCase());
        statRev.textContent = String(myReviews.length);

        revList.innerHTML = myReviews.length === 0
          ? `<p class="font-body text-body-sm text-light-on-surface-variant">Kamu belum mengirim ulasan.</p>`
          : myReviews.map((rv) => `
            <article class="p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span class="inline-flex items-center gap-1 font-mono text-mono-md text-light-primary tabular-nums">
                  <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
                  ${esc(rv.rating)}
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full ${rv.status === 'Tampil' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-tertiary-container text-light-on-tertiary-container'} font-label text-label-sm">
                  ${rv.status === 'Tampil' ? 'Tampil di Beranda' : (rv.status === 'Menunggu' ? 'Menunggu Moderasi' : 'Disembunyikan')}
                </span>
              </div>
              <p class="font-body text-body-md text-light-on-surface text-pretty">"${esc(rv.quote)}"</p>
              <footer class="flex items-center justify-between gap-gutter-sm pt-1 border-t border-light-outline-variant">
                <span class="font-label text-label-sm text-light-on-surface-variant">${esc(rv.menu)} • ${esc(rv.vibe)}</span>
                <span class="font-body text-body-sm text-light-outline">${esc(rv.date)}</span>
              </footer>
            </article>
          `).join('');
      }

      renderMemberData();

      // Submit Reservation
      const rsvForm = document.getElementById('reservation-form');
      const rsvToast = document.getElementById('rsv-toast');
      rsvForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const dateVal = document.getElementById('rsv-date').value || '2026-11-28';
        const timeVal = document.getElementById('rsv-time').value;
        const guestsNum = Number(document.getElementById('rsv-guests').value) || 2;
        const areaVal = document.getElementById('rsv-area').value;
        const notesVal = document.getElementById('rsv-notes').value.trim();

        const st = store.getState();
        const nextId = st.reservations.reduce((m, r) => Math.max(m, r.id), 42) + 1;
        st.reservations.unshift({
          id: nextId,
          code: `#RSV-${String(nextId).padStart(3, '0')}`,
          name: memberName,
          phone: 'Member Terdaftar',
          dateLabel: dateVal,
          dateIso: dateVal,
          time: timeVal,
          guests: guestsNum,
          guestsLabel: `${guestsNum} Orang`,
          area: areaVal,
          note: notesVal,
          status: 'Menunggu',
          source: 'member'
        });
        store.saveState(st);
        rsvToast.classList.remove('hidden');
        document.getElementById('rsv-notes').value = '';
        renderMemberData();
      });

      // Submit Review
      const revForm = document.getElementById('review-form');
      const revToast = document.getElementById('rev-toast');
      revForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const menuVal = document.getElementById('rev-menu').value;
        const vibeVal = document.getElementById('rev-vibe').value;
        const commentVal = document.getElementById('rev-comment').value.trim();
        if (!commentVal) return;

        const st = store.getState();
        const nextId = st.reviews.reduce((m, r) => Math.max(m, r.id), 0) + 1;
        st.reviews.unshift({
          id: nextId,
          name: memberName,
          date: 'Hari ini',
          rating: `${currentRating}.0`,
          menu: menuVal,
          vibe: vibeVal,
          quote: commentVal,
          status: 'Menunggu'
        });
        store.saveState(st);
        revToast.classList.remove('hidden');
        document.getElementById('rev-comment').value = '';
        renderMemberData();
      });
    })();
  </script>
</body>
</html>
