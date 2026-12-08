<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin — Kelola Reservasi | Nubek Coffee</title>
  @include('partials.head-assets')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col lg:flex-row">

    @include('partials.admin-sidebar', ['active' => 'reservations'])

    <!-- Main Content Shell -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant px-gutter-lg h-20 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <button id="open-sidebar-btn" type="button" aria-label="Buka navigasi admin" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container text-light-on-surface">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
          </button>
          <h1 class="font-headline text-headline-md text-light-on-surface">Kelola Reservasi</h1>
        </div>

        <button id="open-res-modal-btn" type="button" class="shrink-0 whitespace-nowrap inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-primary-container">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
          <span>Input Reservasi</span>
        </button>
      </header>

      <main class="flex-1 p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-xl max-w-6xl w-full mx-auto">
        <!-- Ringkasan Reservasi -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-lg items-stretch">
          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-on-surface-variant">Dikonfirmasi</span>
              <span id="res-kpi-confirmed" class="font-title text-headline-lg font-extrabold text-light-secondary tabular-nums">0</span>
              <span class="font-body text-body-sm text-light-on-surface-variant">Siap datang</span>
            </div>
            <span class="w-11 h-11 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">check_circle</span>
            </span>
          </article>

          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-on-surface-variant">Total Tamu Aktif</span>
              <span id="res-kpi-guests" class="font-title text-headline-lg font-extrabold text-light-on-surface tabular-nums">0</span>
              <span id="res-kpi-active-sub" class="font-body text-body-sm text-light-on-surface-variant">Dari 0 jadwal aktif</span>
            </div>
            <span class="w-11 h-11 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">groups</span>
            </span>
          </article>

          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-on-surface-variant">Selesai</span>
              <span id="res-kpi-done" class="font-title text-headline-lg font-extrabold text-light-on-surface-variant tabular-nums">0</span>
              <span class="font-body text-body-sm text-light-on-surface-variant">Tamu sudah check-in</span>
            </div>
            <span class="w-11 h-11 rounded-full bg-light-surface-container-high text-light-on-surface-variant flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">done_all</span>
            </span>
          </article>
        </div>

        <!-- Tabel Reservasi -->
        <div class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col">
          <div class="p-gutter-lg border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
            <div>
              <h2 class="font-title text-title-lg text-light-on-surface">Daftar Reservasi Meja</h2>
              <p class="font-body text-body-sm text-light-on-surface-variant">Kelola pengajuan dari Beranda, Member Corner, maupun input manual WhatsApp / walk-in.</p>
            </div>
            <div>
              <label for="filter-res-status" class="sr-only">Filter Status Reservasi</label>
              <select id="filter-res-status" class="rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-sm px-4 py-2 focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <option value="all">Semua Status</option>
                <option value="Dikonfirmasi">Dikonfirmasi</option>
                <option value="Menunggu">Menunggu</option>
                <option value="Selesai">Selesai</option>
                <option value="Dibatalkan">Dibatalkan</option>
              </select>
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                  <th class="py-3.5 px-gutter-lg font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Pemesan</th>
                  <th class="py-3.5 px-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Jadwal</th>
                  <th class="py-3.5 px-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Area &amp; Tamu</th>
                  <th class="py-3.5 px-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Status</th>
                  <th class="py-3.5 px-gutter-lg font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
              </thead>
              <tbody id="res-table-body" class="divide-y divide-light-outline-variant"></tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Modal Input Reservasi Manual -->
  <div id="res-modal" class="hidden fixed inset-0 z-50 bg-light-on-surface/50 flex items-center justify-center p-gutter-md" role="dialog" aria-modal="true" aria-labelledby="res-modal-title">
    <div class="w-full max-w-lg rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-xl flex flex-col gap-gutter-lg max-h-[90vh] overflow-y-auto">
      <header class="flex items-center justify-between gap-gutter-sm">
        <h2 id="res-modal-title" class="font-headline text-headline-md text-light-on-surface">Input Reservasi Manual</h2>
        <button id="close-res-modal-btn" type="button" aria-label="Tutup modal" class="w-9 h-9 rounded-full bg-light-surface-container text-light-on-surface flex items-center justify-center hover:bg-light-surface-container-high">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </header>

      <form id="res-form" class="flex flex-col gap-gutter-md">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <label for="res-name" class="font-label text-label-lg text-light-on-surface">Nama Pemesan</label>
            <input id="res-name" type="text" required placeholder="Contoh: Raka Mahendra" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </div>
          <div class="flex flex-col gap-gutter-xs">
            <label for="res-phone" class="font-label text-label-lg text-light-on-surface">No. WhatsApp</label>
            <input id="res-phone" type="text" required placeholder="0812-xxxx-xxxx" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <label for="res-date" class="font-label text-label-lg text-light-on-surface">Tanggal</label>
            <input id="res-date" type="date" value="2026-11-28" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </div>
          <div class="flex flex-col gap-gutter-xs">
            <label for="res-time" class="font-label text-label-lg text-light-on-surface">Jam Kedatangan</label>
            <input id="res-time" type="time" value="15:00" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <label for="res-guests" class="font-label text-label-lg text-light-on-surface">Jumlah Tamu</label>
            <input id="res-guests" type="number" min="1" value="2" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </div>
          <div class="flex flex-col gap-gutter-xs">
            <label for="res-area" class="font-label text-label-lg text-light-on-surface">Pilihan Area</label>
            <select id="res-area" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              <option value="Indoor (AC / Colokan)">Indoor (AC / Colokan)</option>
              <option value="Courtyard (Taman Teduh)">Courtyard (Taman Teduh)</option>
            </select>
          </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="res-note" class="font-label text-label-lg text-light-on-surface">Catatan Khusus</label>
          <textarea id="res-note" rows="2" placeholder="Contoh: Dekat colokan, atau pre-order croissant..." class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"></textarea>
        </div>

        <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm">
          <button id="cancel-res-modal-btn" type="button" class="px-gutter-lg py-2.5 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-high">Batal</button>
          <button type="submit" class="px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">Simpan Reservasi</button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('assets/js/store.js') }}"></script>
  <script>
    (function () {
      const store = window.NubekStore;
      const esc = store.escapeHtml;
      store.initAdminSidebar();

      const filterSelect = document.getElementById('filter-res-status');
      const tbody = document.getElementById('res-table-body');
      const modal = document.getElementById('res-modal');
      const form = document.getElementById('res-form');

      function statusBadgeClass(status) {
        if (status === 'Dikonfirmasi') return 'bg-light-secondary-container text-light-on-secondary-container';
        if (status === 'Menunggu') return 'bg-light-surface-container text-light-on-surface-variant';
        if (status === 'Dibatalkan') return 'bg-light-error-container text-light-on-error-container';
        return 'bg-light-surface-container-high text-light-on-surface-variant';
      }

      function renderReservations() {
        const st = store.getState();
        const confirmed = st.reservations.filter((r) => r.status === 'Dikonfirmasi');
        const active = st.reservations.filter((r) => r.status === 'Dikonfirmasi' || r.status === 'Menunggu');
        const done = st.reservations.filter((r) => r.status === 'Selesai');
        const totalGuests = active.reduce((sum, r) => sum + (Number(r.guests) || 1), 0);

        document.getElementById('res-kpi-confirmed').textContent = String(confirmed.length);
        document.getElementById('res-kpi-guests').textContent = String(totalGuests);
        document.getElementById('res-kpi-active-sub').textContent = `Dari ${active.length} jadwal aktif`;
        document.getElementById('res-kpi-done').textContent = String(done.length);

        const filter = filterSelect.value || 'all';
        const rows = st.reservations.filter((r) => filter === 'all' || r.status === filter);

        tbody.innerHTML = rows.length === 0
          ? `<tr><td colspan="5" class="py-8 text-center font-body text-body-md text-light-on-surface-variant">Tidak ada reservasi dengan status ini.</td></tr>`
          : rows.map((r) => {
            let actionButtons = '';
            if (r.status === 'Menunggu') {
              actionButtons = `
                <button type="button" data-action="confirm" data-id="${r.id}" class="px-3 py-1.5 rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-sm whitespace-nowrap">Konfirmasi</button>
                <button type="button" data-action="cancel" data-id="${r.id}" class="px-3 py-1.5 rounded-full bg-light-error-container text-light-on-error-container hover:opacity-90 font-label text-label-sm whitespace-nowrap">Batalkan</button>
              `;
            } else if (r.status === 'Dikonfirmasi') {
              actionButtons = `
                <button type="button" data-action="done" data-id="${r.id}" class="px-3 py-1.5 rounded-full bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high font-label text-label-sm whitespace-nowrap">Tandai Selesai</button>
                <button type="button" data-action="cancel" data-id="${r.id}" class="px-3 py-1.5 rounded-full bg-light-error-container text-light-on-error-container hover:opacity-90 font-label text-label-sm whitespace-nowrap">Batalkan</button>
              `;
            } else {
              actionButtons = `<span class="font-body text-body-sm text-light-on-surface-variant">—</span>`;
            }

            return `
              <tr class="hover:bg-light-surface-container-low transition-colors">
                <td class="py-3.5 px-gutter-lg min-w-[220px]">
                  <div class="flex flex-col">
                    <span class="font-title text-title-md text-light-on-surface">${esc(r.name)} <span class="font-mono text-label-sm text-light-on-surface-variant">${esc(r.code)}</span></span>
                    <span class="font-mono text-body-sm text-light-on-surface-variant tabular-nums">${esc(r.phone)}</span>
                  </div>
                </td>
                <td class="py-3.5 px-gutter-md">
                  <div class="flex flex-col">
                    <span class="font-body text-body-sm text-light-on-surface font-bold">${esc(r.dateLabel)}</span>
                    <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">${esc(r.time)}</span>
                  </div>
                </td>
                <td class="py-3.5 px-gutter-md">
                  <div class="flex flex-col">
                    <span class="font-body text-body-sm text-light-on-surface">${esc(r.area)} • ${esc(r.guestsLabel)}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">${esc(r.note || 'Tanpa catatan')}</span>
                  </div>
                </td>
                <td class="py-3.5 px-gutter-md">
                  <span class="inline-flex items-center px-3 py-1 rounded-full ${statusBadgeClass(r.status)} font-label text-label-sm whitespace-nowrap">${esc(r.status)}</span>
                </td>
                <td class="py-3.5 px-gutter-lg text-right">
                  <div class="inline-flex items-center gap-gutter-xs">${actionButtons}</div>
                </td>
              </tr>
            `;
          }).join('');
      }

      tbody.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;
        const id = Number(btn.dataset.id);
        const action = btn.dataset.action;
        const st = store.getState();
        const item = st.reservations.find((r) => r.id === id);
        if (!item) return;

        if (action === 'confirm') item.status = 'Dikonfirmasi';
        else if (action === 'done') item.status = 'Selesai';
        else if (action === 'cancel') item.status = 'Dibatalkan';
        store.saveState(st);
        renderReservations();
      });

      document.getElementById('open-res-modal-btn').addEventListener('click', () => modal.classList.remove('hidden'));
      document.getElementById('close-res-modal-btn').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('cancel-res-modal-btn').addEventListener('click', () => modal.classList.add('hidden'));
      modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.add('hidden'); });

      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('res-name').value.trim();
        const phone = document.getElementById('res-phone').value.trim();
        const dateIso = document.getElementById('res-date').value || '2026-11-28';
        const time = document.getElementById('res-time').value + ' WITA';
        const guests = Number(document.getElementById('res-guests').value) || 2;
        const area = document.getElementById('res-area').value;
        const note = document.getElementById('res-note').value.trim();
        if (!name || !phone) return;

        const st = store.getState();
        const nextId = st.reservations.reduce((m, r) => Math.max(m, r.id), 42) + 1;
        st.reservations.unshift({
          id: nextId,
          code: `#RSV-${String(nextId).padStart(3, '0')}`,
          name: name,
          phone: phone,
          dateLabel: dateIso,
          dateIso: dateIso,
          time: time,
          guests: guests,
          guestsLabel: `${guests} Orang`,
          area: area,
          note: note,
          status: 'Dikonfirmasi',
          source: 'admin'
        });
        store.saveState(st);
        modal.classList.add('hidden');
        form.reset();
        renderReservations();
      });

      filterSelect.addEventListener('change', renderReservations);
      renderReservations();
    })();
  </script>
</body>
</html>
