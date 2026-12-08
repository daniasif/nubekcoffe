<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin — Kelola Ulasan | Nubek Coffee</title>
  @include('partials.head-assets')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col lg:flex-row">

    @include('partials.admin-sidebar', ['active' => 'reviews'])

    <!-- Main Content Shell -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant px-gutter-lg h-20 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <button id="open-sidebar-btn" type="button" aria-label="Buka navigasi admin" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container text-light-on-surface">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
          </button>
          <h1 class="font-headline text-headline-md text-light-on-surface">Kelola Ulasan</h1>
        </div>

        <a href="{{ route('home') }}#reviews" class="shrink-0 whitespace-nowrap inline-flex items-center justify-center gap-gutter-sm px-gutter-md sm:px-gutter-lg py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-lg transition-colors duration-state-change hover:bg-light-surface-container">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
          <span class="hidden sm:inline">Lihat di Beranda</span>
          <span class="sm:hidden">Beranda</span>
        </a>
      </header>

      <main class="flex-1 p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-xl max-w-6xl w-full mx-auto">
        <!-- Ringkasan Ulasan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-lg items-stretch">
          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-on-surface-variant">Tampil di Beranda</span>
              <span id="stat-published" class="font-title text-headline-lg font-extrabold text-light-primary tabular-nums">0</span>
              <span class="font-body text-body-sm text-light-on-surface-variant">Aktif di bagian Reviews</span>
            </div>
            <span class="w-11 h-11 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">public</span>
            </span>
          </article>

          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-on-surface-variant">Menunggu Moderasi</span>
              <span id="stat-pending" class="font-title text-headline-lg font-extrabold text-light-on-surface tabular-nums">0</span>
              <span class="font-body text-body-sm text-light-on-surface-variant">Kiriman member baru</span>
            </div>
            <span class="w-11 h-11 rounded-full bg-light-tertiary-container text-light-on-tertiary-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">pending_actions</span>
            </span>
          </article>

          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-on-surface-variant">Rata-Rata Rating Tampil</span>
              <span id="stat-avg-rating" class="font-title text-headline-lg font-extrabold text-light-on-surface tabular-nums">5.0</span>
              <span id="stat-avg-sub" class="font-body text-body-sm text-light-on-surface-variant">Dari ulasan yang tampil</span>
            </div>
            <span class="w-11 h-11 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
            </span>
          </article>
        </div>

        <!-- Daftar Moderasi Ulasan -->
        <div class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col">
          <div class="p-gutter-lg border-b border-light-outline-variant flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
            <div>
              <h2 class="font-title text-title-lg text-light-on-surface">Moderasi Ulasan Member</h2>
              <p class="font-body text-body-sm text-light-on-surface-variant">Pilih ulasan terbaik dari pengunjung untuk ditampilkan pada bagian Reviews di Landing Page.</p>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <label for="search-reviews" class="sr-only">Cari ulasan</label>
              <input id="search-reviews" type="search" placeholder="Cari nama, menu, atau isi..." class="rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm px-4 py-2 w-full sm:w-56 focus:border-light-primary focus:ring-1 focus:ring-light-primary">

              <label for="filter-review-status" class="sr-only">Filter Status Ulasan</label>
              <select id="filter-review-status" class="rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-sm px-4 py-2 focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <option value="all">Semua Ulasan</option>
                <option value="Tampil">Tampil di Beranda</option>
                <option value="Menunggu">Menunggu Moderasi</option>
                <option value="Disembunyikan">Disembunyikan</option>
              </select>
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                  <th class="py-3.5 px-gutter-lg font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider whitespace-nowrap">Pengunjung</th>
                  <th class="py-3.5 px-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider whitespace-nowrap">Rating</th>
                  <th class="py-3.5 px-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider min-w-[240px]">Isi Ulasan</th>
                  <th class="py-3.5 px-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider whitespace-nowrap">Status</th>
                  <th class="py-3.5 px-gutter-lg font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider text-right whitespace-nowrap">Aksi</th>
                </tr>
              </thead>
              <tbody id="reviews-table-body" class="divide-y divide-light-outline-variant"></tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script src="{{ asset('assets/js/store.js') }}"></script>
  <script>
    (function () {
      const store = window.NubekStore;
      const esc = store.escapeHtml;
      store.initAdminSidebar();

      const tbody = document.getElementById('reviews-table-body');
      const filterSelect = document.getElementById('filter-review-status');
      const searchInput = document.getElementById('search-reviews');
      const statPublished = document.getElementById('stat-published');
      const statPending = document.getElementById('stat-pending');
      const statAvg = document.getElementById('stat-avg-rating');
      const statAvgSub = document.getElementById('stat-avg-sub');

      function statusBadge(status) {
        if (status === 'Tampil') {
          return `<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm" role="status"><span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span><span>Tampil di Beranda</span></span>`;
        }
        if (status === 'Menunggu') {
          return `<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-light-tertiary-container text-light-on-surface font-label text-label-sm border border-light-outline-variant" role="status"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">schedule</span><span>Menunggu</span></span>`;
        }
        return `<span class="inline-flex items-center px-3 py-1 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-sm" role="status"><span>Disembunyikan</span></span>`;
      }

      function renderActionButtons(item) {
        if (item.status === 'Menunggu') {
          return `
            <button type="button" data-action="publish" data-id="${item.id}" class="px-3.5 py-1.5 rounded-full font-label text-label-sm bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors">Tampilkan</button>
            <button type="button" data-action="hide" data-id="${item.id}" class="px-3.5 py-1.5 rounded-full font-label text-label-sm bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high transition-colors">Sembunyikan</button>
          `;
        }
        if (item.status === 'Tampil') {
          return `<button type="button" data-action="hide" data-id="${item.id}" class="px-3.5 py-1.5 rounded-full font-label text-label-sm bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high transition-colors">Sembunyikan</button>`;
        }
        return `<button type="button" data-action="publish" data-id="${item.id}" class="px-3.5 py-1.5 rounded-full font-label text-label-sm bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors">Tampilkan</button>`;
      }

      function renderReviews() {
        const st = store.getState();
        const reviews = st.reviews;
        const published = reviews.filter((r) => r.status === 'Tampil');
        const pending = reviews.filter((r) => r.status === 'Menunggu');

        statPublished.textContent = String(published.length);
        statPending.textContent = String(pending.length);
        const avg = published.length
          ? (published.reduce((sum, r) => sum + (Number(r.rating) || 5), 0) / published.length).toFixed(1)
          : '0.0';
        statAvg.textContent = avg;
        statAvgSub.textContent = `Dari ${published.length} ulasan tampil (${reviews.length} total)`;

        const filter = filterSelect.value || 'all';
        const query = (searchInput.value || '').trim().toLowerCase();
        const filtered = reviews.filter((r) => {
          const matchStatus = filter === 'all' || r.status === filter;
          const matchQuery = !query || [r.name, r.menu, r.quote, r.vibe].some((v) => String(v || '').toLowerCase().includes(query));
          return matchStatus && matchQuery;
        });

        tbody.innerHTML = filtered.length === 0
          ? `<tr><td colspan="5" class="py-8 text-center font-body text-body-md text-light-on-surface-variant">Tidak ada ulasan yang cocok dengan filter atau pencarian.</td></tr>`
          : filtered.map((item) => `
              <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                <td class="py-4 px-gutter-lg align-top whitespace-nowrap">
                  <div class="flex flex-col">
                    <span class="font-title text-title-md text-light-on-surface whitespace-nowrap">${esc(item.name)}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant whitespace-nowrap">${esc(item.date)}</span>
                  </div>
                </td>
                <td class="py-4 px-gutter-md align-top whitespace-nowrap">
                  <div class="flex flex-col gap-1">
                    <span class="inline-flex items-center gap-1 font-mono text-mono-md text-light-primary tabular-nums">
                      <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
                      ${esc(item.rating)}
                    </span>
                    <span class="font-body text-body-sm text-light-on-surface-variant whitespace-nowrap">${esc(item.menu)}</span>
                  </div>
                </td>
                <td class="py-4 px-gutter-md align-top max-w-md">
                  <p class="font-body text-body-sm text-light-on-surface text-pretty">"${esc(item.quote)}"</p>
                  ${item.vibe ? `<span class="mt-1 inline-block font-accent text-accent-sm text-light-primary">${esc(item.vibe)}</span>` : ''}
                </td>
                <td class="py-4 px-gutter-md align-top whitespace-nowrap">${statusBadge(item.status)}</td>
                <td class="py-4 px-gutter-lg align-top text-right whitespace-nowrap">
                  <div class="inline-flex items-center gap-gutter-xs">
                    ${renderActionButtons(item)}
                    <button type="button" data-action="delete" data-id="${item.id}" aria-label="Hapus ulasan" class="w-8 h-8 rounded-full text-light-error hover:bg-light-error-container hover:text-light-on-error-container inline-flex items-center justify-center transition-colors">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                    </button>
                  </div>
                </td>
              </tr>
            `).join('');
      }

      tbody.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;
        const id = Number(btn.dataset.id);
        const action = btn.dataset.action;
        const st = store.getState();
        const idx = st.reviews.findIndex((r) => r.id === id);
        if (idx === -1) return;

        if (action === 'publish') {
          st.reviews[idx].status = 'Tampil';
        } else if (action === 'hide') {
          st.reviews[idx].status = 'Disembunyikan';
        } else if (action === 'delete') {
          const targetName = st.reviews[idx].name;
          if (!window.confirm(`Hapus ulasan dari ${targetName} secara permanen?`)) {
            return;
          }
          st.reviews.splice(idx, 1);
        }
        store.saveState(st);
        renderReviews();
      });

      filterSelect.addEventListener('change', renderReviews);
      searchInput.addEventListener('input', renderReviews);
      renderReviews();
    })();
  </script>
</body>
</html>
