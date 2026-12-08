<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin — Pengaturan Toko | Nubek Coffee</title>
  @include('partials.head-assets')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col lg:flex-row">

    @include('partials.admin-sidebar', ['active' => 'settings'])

    <!-- Main Content Shell -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant px-gutter-lg h-20 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <button id="open-sidebar-btn" type="button" aria-label="Buka navigasi admin" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container text-light-on-surface">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
          </button>
          <h1 class="font-headline text-headline-md text-light-on-surface">Pengaturan Toko</h1>
        </div>

        <a href="{{ route('home') }}#location" class="shrink-0 whitespace-nowrap inline-flex items-center justify-center gap-gutter-sm px-gutter-md sm:px-gutter-lg py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-lg transition-colors duration-state-change hover:bg-light-surface-container">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
          <span class="hidden sm:inline">Lihat di Beranda</span>
          <span class="sm:hidden">Beranda</span>
        </a>
      </header>

      <main class="flex-1 p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-xl max-w-3xl w-full mx-auto">
        <div class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
          <div>
            <h2 class="font-title text-title-lg text-light-on-surface">Informasi Kontak, Jam Buka &amp; Status WFC</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">Perbarui nomor WhatsApp tujuan pemesanan, tautan Instagram, jam operasional, serta status ketersediaan kursi WFC di halaman utama.</p>
          </div>

          <form id="settings-form" class="flex flex-col gap-gutter-md">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="wa-number" class="font-label text-label-lg text-light-on-surface">Nomor WhatsApp Pemesanan</label>
                <input id="wa-number" type="tel" required placeholder="081234567890 atau 6281234567890" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <span id="wa-preview" class="font-body text-body-sm text-light-on-surface-variant">Tautan: wa.me/6281234567890</span>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="ig-handle" class="font-label text-label-lg text-light-on-surface">Username / Link Instagram</label>
                <input id="ig-handle" type="text" required placeholder="@nubekcoffee" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <span id="ig-preview" class="font-body text-body-sm text-light-on-surface-variant">Tampil: @nubekcoffee</span>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="weekday-hours" class="font-label text-label-lg text-light-on-surface">Jam Buka Selasa – Jumat</label>
                <input id="weekday-hours" type="text" required placeholder="08:00 – 22:00 WITA" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="weekend-hours" class="font-label text-label-lg text-light-on-surface">Jam Buka Sabtu – Minggu</label>
                <input id="weekend-hours" type="text" required placeholder="08:00 – 23:00 WITA" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              </div>
            </div>

            <div class="flex flex-col gap-gutter-xs">
              <label for="wfc-status" class="font-label text-label-lg text-light-on-surface">Status Ketersediaan Kursi WFC Live</label>
              <select id="wfc-status" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <option value="Lega • Banyak Meja Kosong">Lega • Banyak Meja Kosong</option>
                <option value="Cukup Ramai • Masih Ada Spot">Cukup Ramai • Masih Ada Spot</option>
                <option value="Penuh • Hubungi WA">Penuh • Hubungi WA</option>
              </select>
            </div>

            <div class="flex flex-col gap-gutter-xs">
              <label for="holiday-note" class="font-label text-label-lg text-light-on-surface">Catatan Jam Buka Khusus / Hari Libur</label>
              <textarea id="holiday-note" rows="3" placeholder="Opsional: catatan hari libur nasional atau perubahan jam sementara..." class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"></textarea>
            </div>

            <div id="settings-saved" class="hidden p-3 rounded-md bg-light-secondary-container text-light-on-secondary-container font-body text-body-sm flex items-center gap-gutter-xs" role="status">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
              <span id="settings-saved-text">Pengaturan toko berhasil disimpan dan diperbarui di halaman utama.</span>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-xs border-t border-light-outline-variant">
              <button type="submit" class="px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
                Simpan Pengaturan
              </button>
              <button id="reset-demo-btn" type="button" class="px-gutter-md py-2.5 rounded-full border border-light-outline-variant bg-light-surface-container text-light-on-surface-variant font-label text-label-sm hover:bg-light-error-container hover:text-light-on-error-container transition-colors">
                Reset Data Demo ke Awal
              </button>
            </div>
          </form>
        </div>
      </main>
    </div>
  </div>

  <script src="{{ asset('assets/js/store.js') }}"></script>
  <script>
    (function () {
      const store = window.NubekStore;
      store.initAdminSidebar();

      const formEl = document.getElementById('settings-form');
      const waInput = document.getElementById('wa-number');
      const igInput = document.getElementById('ig-handle');
      const waPreview = document.getElementById('wa-preview');
      const igPreview = document.getElementById('ig-preview');
      const weekdayInput = document.getElementById('weekday-hours');
      const weekendInput = document.getElementById('weekend-hours');
      const wfcInput = document.getElementById('wfc-status');
      const noteInput = document.getElementById('holiday-note');
      const savedBanner = document.getElementById('settings-saved');
      const savedText = document.getElementById('settings-saved-text');
      const resetBtn = document.getElementById('reset-demo-btn');
      let resetConfirmArmed = false;
      let resetArmTimer = null;

      function updateLinkPreviews() {
        const waNorm = store.normalizeWhatsApp(waInput.value);
        const igInfo = store.normalizeInstagram(igInput.value);
        waPreview.textContent = `Tautan otomatis: wa.me/${waNorm}`;
        igPreview.textContent = `Tampil: ${igInfo.handle} (${igInfo.url.replace('https://', '')})`;
      }

      function hideSavedBanner() {
        savedBanner.classList.add('hidden');
      }

      function loadSettings() {
        const s = store.getState().settings;
        waInput.value = s.waNumber;
        igInput.value = s.igHandle;
        weekdayInput.value = s.weekdayHours;
        weekendInput.value = s.weekendHours;
        wfcInput.value = s.wfcStatus;
        noteInput.value = s.holidayNote;
        updateLinkPreviews();
      }

      [waInput, igInput, weekdayInput, weekendInput, wfcInput, noteInput].forEach((el) => {
        el.addEventListener('input', () => {
          hideSavedBanner();
          updateLinkPreviews();
        });
        el.addEventListener('change', () => {
          hideSavedBanner();
          updateLinkPreviews();
        });
      });

      formEl.addEventListener('submit', (e) => {
        e.preventDefault();
        const waNorm = store.normalizeWhatsApp(waInput.value);
        const igInfo = store.normalizeInstagram(igInput.value);
        const st = store.getState();
        st.settings = {
          waNumber: waNorm,
          igHandle: igInfo.handle,
          weekdayHours: weekdayInput.value.trim() || '08:00 – 22:00 WITA',
          weekendHours: weekendInput.value.trim() || '08:00 – 23:00 WITA',
          wfcStatus: wfcInput.value,
          holidayNote: noteInput.value.trim()
        };
        store.saveState(st);
        waInput.value = waNorm;
        igInput.value = igInfo.handle;
        updateLinkPreviews();
        savedText.textContent = 'Pengaturan toko berhasil disimpan dan diperbarui di halaman utama.';
        savedBanner.classList.remove('hidden');
      });

      resetBtn.addEventListener('click', () => {
        if (!resetConfirmArmed) {
          resetConfirmArmed = true;
          resetBtn.textContent = 'Klik sekali lagi untuk konfirmasi reset';
          resetBtn.classList.add('bg-light-error-container', 'text-light-on-error-container', 'border-light-error');
          clearTimeout(resetArmTimer);
          resetArmTimer = setTimeout(() => {
            resetConfirmArmed = false;
            resetBtn.textContent = 'Reset Data Demo ke Awal';
            resetBtn.classList.remove('bg-light-error-container', 'text-light-on-error-container', 'border-light-error');
          }, 4000);
          return;
        }
        clearTimeout(resetArmTimer);
        resetConfirmArmed = false;
        resetBtn.textContent = 'Reset Data Demo ke Awal';
        resetBtn.classList.remove('bg-light-error-container', 'text-light-on-error-container', 'border-light-error');

        store.resetState();
        loadSettings();
        savedText.textContent = 'Semua data demo (menu, reservasi, ulasan, galeri, pengaturan) telah dikembalikan ke awal.';
        savedBanner.classList.remove('hidden');
      });

      loadSettings();
    })();
  </script>
</body>
</html>
