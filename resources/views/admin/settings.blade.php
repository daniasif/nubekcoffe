@extends('layouts.admin')

@section('title', 'Admin — Pengaturan Toko | Nubek Coffee')
@section('heading', 'Pengaturan Toko')

@section('header-actions')
  <a href="{{ route('location') }}" class="shrink-0 whitespace-nowrap inline-flex items-center justify-center gap-gutter-sm px-gutter-md sm:px-gutter-lg py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-lg transition-colors duration-state-change hover:bg-light-surface-container">
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
    <span>Preview Lokasi</span>
  </a>
@endsection

@section('content')
  <!-- KPI Ringkas -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-lg" id="setStats"></div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
    <!-- Form Pengaturan Utama -->
    <form id="setForm" novalidate class="lg:col-span-7 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-md">
      <div>
        <h2 class="font-title text-title-lg text-light-on-surface">Informasi Kontak, Jam Buka, Cerita &amp; Status WFC</h2>
        <p class="font-body text-body-sm text-light-on-surface-variant">Perubahan langsung tersinkron ke landing page, halaman booking (/places), dan dashboard.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <label for="setWa" class="font-label text-label-lg text-light-on-surface">Nomor WhatsApp Pemesanan</label>
          <input id="setWa" type="tel" required placeholder="081234567890 atau 6281234567890" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          <span id="setWaPreview" class="font-body text-body-sm text-light-on-surface-variant">wa.me/6281234567890</span>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="setIg" class="font-label text-label-lg text-light-on-surface">Username Instagram</label>
          <input id="setIg" type="text" required placeholder="@nubekcoffee" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          <span id="setIgPreview" class="font-body text-body-sm text-light-on-surface-variant">@nubekcoffee</span>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <label for="setWeekdayHours" class="font-label text-label-lg text-light-on-surface">Teks Jam Buka Selasa – Jumat</label>
          <input id="setWeekdayHours" type="text" required placeholder="08:00 – 22:00 WITA" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="setWeekendHours" class="font-label text-label-lg text-light-on-surface">Teks Jam Buka Sabtu – Minggu</label>
          <input id="setWeekendHours" type="text" required placeholder="08:00 – 23:00 WITA" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <label for="setOpenHour" class="font-label text-label-lg text-light-on-surface">Jam Buka Slot Reservasi</label>
          <select id="setOpenHour" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            <option value="7">07:00 WITA</option>
            <option value="8">08:00 WITA</option>
            <option value="9">09:00 WITA</option>
            <option value="10">10:00 WITA</option>
            <option value="11">11:00 WITA</option>
            <option value="12">12:00 WITA</option>
          </select>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="setCloseHour" class="font-label text-label-lg text-light-on-surface">Jam Tutup Slot Reservasi</label>
          <select id="setCloseHour" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            <option value="19">19:00 WITA</option>
            <option value="20">20:00 WITA</option>
            <option value="21">21:00 WITA</option>
            <option value="22">22:00 WITA</option>
            <option value="23">23:00 WITA</option>
            <option value="24">24:00 WITA</option>
          </select>
        </div>
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="setWfc" class="font-label text-label-lg text-light-on-surface">Status Ketersediaan Kursi WFC Live</label>
        <select id="setWfc" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          <option value="Lega • Banyak Meja Kosong">Lega • Banyak Meja Kosong</option>
          <option value="Cukup Ramai • Masih Ada Spot">Cukup Ramai • Masih Ada Spot</option>
          <option value="Penuh • Hubungi WA">Penuh • Hubungi WA</option>
        </select>
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="setStory" class="font-label text-label-lg text-light-on-surface">Cerita Tentang Nubek (Section Story)</label>
        <textarea id="setStory" rows="3" placeholder="Tulis cerita singkat tentang asal-usul Nubek Coffee..." class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"></textarea>
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="setHolidayNote" class="font-label text-label-lg text-light-on-surface">Catatan Jam Operasional &amp; Libur</label>
        <textarea id="setHolidayNote" rows="2" placeholder="Contoh: Tutup setiap hari Senin." class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"></textarea>
      </div>

      <div class="flex flex-wrap items-center gap-gutter-md pt-2">
        <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
          <span>Simpan Pengaturan</span>
        </button>
        <span id="setMsg" role="status" class="font-body text-body-sm"></span>
      </div>
    </form>

    <!-- Kolom Kanan: Preview Live + Libur Khusus + Reset -->
    <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
      <div class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
        <h3 class="font-title text-title-lg text-light-on-surface">Pratinjau Info Kedai</h3>
        <div id="setLivePreview" class="flex flex-col divide-y divide-light-outline-variant font-body text-body-sm"></div>
      </div>

      <div class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
        <div>
          <h3 class="font-title text-title-lg text-light-on-surface">Tanggal Libur Khusus</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Tanggal yang diblokir tidak dapat dipilih di kalender reservasi.</p>
        </div>
        <div class="flex flex-wrap items-center gap-gutter-sm">
          <input id="setCloseDate" type="date" aria-label="Tanggal libur khusus" class="flex-1 min-w-[160px] rounded-md border border-light-outline-variant bg-light-surface px-3 py-2 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          <button id="setCloseAdd" type="button" class="px-gutter-md py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm hover:bg-light-primary-container transition-colors">Tambah</button>
        </div>
        <div id="setClosedList" class="flex flex-wrap gap-2"></div>
      </div>

      <div class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
        <h3 class="font-title text-title-lg text-light-on-surface">Reset Data Demo</h3>
        <p class="font-body text-body-sm text-light-on-surface-variant">Kembalikan menu, kategori, reservasi, galeri, ulasan, dan pengaturan toko ke data awal di browser ini.</p>
        <div class="flex flex-wrap items-center gap-gutter-sm pt-1">
          <button id="setReset" type="button" class="px-gutter-md py-2 rounded-full border border-light-error text-light-error hover:bg-light-error-container font-label text-label-sm transition-colors">Reset Data Demo</button>
          <span id="setResetHint" class="font-body text-body-sm text-light-on-surface-variant"></span>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('scripts')
  <script>
    (function () {
      const store = window.NubekStore;
      const esc = store.escapeHtml;
      const todayIso = new Date().toISOString().slice(0, 10);

      const elWa = document.getElementById('setWa');
      const elIg = document.getElementById('setIg');
      const elWaPrev = document.getElementById('setWaPreview');
      const elIgPrev = document.getElementById('setIgPreview');
      const elWeekday = document.getElementById('setWeekdayHours');
      const elWeekend = document.getElementById('setWeekendHours');
      const elOpen = document.getElementById('setOpenHour');
      const elClose = document.getElementById('setCloseHour');
      const elWfc = document.getElementById('setWfc');
      const elStory = document.getElementById('setStory');
      const elHoliday = document.getElementById('setHolidayNote');
      const elMsg = document.getElementById('setMsg');
      const elCloseDate = document.getElementById('setCloseDate');

      if (elCloseDate) elCloseDate.min = todayIso;

      function syncPreviews() {
        const wa = store.normalizeWa(elWa.value) || store.getState().settings.waNumber;
        const ig = store.normalizeIg(elIg.value);
        elWaPrev.textContent = 'wa.me/' + wa;
        elIgPrev.textContent = ig;
      }

      function renderSettings() {
        const st = store.getState();
        const cfg = st.settings;
        const closed = Array.isArray(cfg.closedDates) ? cfg.closedDates : [];

        elWa.value = cfg.waNumber || '6281234567890';
        elIg.value = cfg.igHandle || '@nubekcoffee';
        elWeekday.value = cfg.weekdayHours || '08:00 – 22:00 WITA';
        elWeekend.value = cfg.weekendHours || '08:00 – 23:00 WITA';
        elOpen.value = String(cfg.openHour || 8);
        elClose.value = String(cfg.closeHour || 22);
        elWfc.value = cfg.wfcStatus || 'Lega • Banyak Meja Kosong';
        elStory.value = cfg.story || '';
        elHoliday.value = cfg.holidayNote || '';
        syncPreviews();

        const wfcShort = (cfg.wfcStatus || 'Lega').split('•')[0].trim();
        document.getElementById('setStats').innerHTML = `
          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between">
            <div><span class="font-label text-label-sm text-light-on-surface-variant">Jam Operasional</span><p class="font-title text-headline-md font-extrabold text-light-primary">${esc(String(cfg.openHour || 8).padStart(2, '0'))}:00 – ${esc(String(cfg.closeHour || 22).padStart(2, '0'))}:00</p></div>
            <span class="material-symbols-outlined text-light-primary text-[28px]" aria-hidden="true">schedule</span>
          </article>
          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between">
            <div><span class="font-label text-label-sm text-light-on-surface-variant">Libur Khusus</span><p class="font-title text-headline-md font-extrabold text-light-on-surface tabular-nums">${closed.length}</p></div>
            <span class="material-symbols-outlined text-light-secondary text-[28px]" aria-hidden="true">event_busy</span>
          </article>
          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between">
            <div><span class="font-label text-label-sm text-light-on-surface-variant">Kursi WFC Live</span><p class="font-title text-title-lg font-extrabold text-light-primary">${esc(wfcShort)}</p></div>
            <span class="material-symbols-outlined text-light-primary text-[28px]" aria-hidden="true">chair_alt</span>
          </article>
        `;

        const now = new Date();
        const todayStr = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
        const openH = Number(cfg.openHour || 8);
        const closeH = Number(cfg.closeHour || 22);
        const isOpen = now.getDay() !== 1 && !closed.includes(todayStr) && now.getHours() >= openH && now.getHours() < closeH;

        document.getElementById('setLivePreview').innerHTML = `
          <div class="py-2 flex items-center justify-between gap-2"><span class="text-light-on-surface-variant">Status Sekarang</span><span class="px-2.5 py-0.5 rounded-full font-label text-label-sm ${isOpen ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-error-container text-light-on-error-container'}">${isOpen ? 'Buka Sekarang' : 'Tutup Sekarang'}</span></div>
          <div class="py-2 flex items-center justify-between gap-2"><span class="text-light-on-surface-variant">Selasa – Jumat</span><span class="font-mono text-light-on-surface">${esc(cfg.weekdayHours)}</span></div>
          <div class="py-2 flex items-center justify-between gap-2"><span class="text-light-on-surface-variant">Sabtu – Minggu</span><span class="font-mono text-light-on-surface">${esc(cfg.weekendHours)}</span></div>
          <div class="py-2 flex items-center justify-between gap-2"><span class="text-light-on-surface-variant">WhatsApp</span><a href="https://wa.me/${esc(cfg.waNumber)}" target="_blank" rel="noopener" class="text-light-primary underline">wa.me/${esc(cfg.waNumber)}</a></div>
          <div class="py-2 flex items-center justify-between gap-2"><span class="text-light-on-surface-variant">Instagram</span><span class="font-bold text-light-on-surface">${esc(cfg.igHandle)}</span></div>
          <div class="py-2 flex items-center justify-between gap-2"><span class="text-light-on-surface-variant">Status WFC</span><span class="text-light-primary font-bold">${esc(wfcShort)}</span></div>
          <div class="py-2 flex flex-col gap-1"><span class="text-light-on-surface-variant">Cuplikan Story</span><span class="text-light-on-surface line-clamp-2">${esc(cfg.story || 'Belum diisi')}</span></div>
        `;

        const closedEl = document.getElementById('setClosedList');
        closedEl.innerHTML = closed.length
          ? closed.map((d) => `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-surface-container border border-light-outline-variant font-mono text-label-sm">${esc(d)} <button type="button" data-rm-close="${esc(d)}" aria-label="Hapus ${esc(d)}" class="text-light-error font-bold hover:opacity-75">×</button></span>`).join('')
          : '<span class="font-body text-body-sm text-light-on-surface-variant">Belum ada tanggal libur khusus.</span>';
      }

      elWa.addEventListener('input', syncPreviews);
      elIg.addEventListener('input', syncPreviews);

      function checkHoursInline() {
        if (Number(elOpen.value) >= Number(elClose.value)) {
          elMsg.className = 'font-body text-body-sm text-light-error';
          elMsg.textContent = 'Jam tutup harus lebih malam dari jam buka.';
        } else if (elMsg.textContent === 'Jam tutup harus lebih malam dari jam buka.') {
          elMsg.textContent = '';
        }
      }
      elOpen.addEventListener('change', checkHoursInline);
      elClose.addEventListener('change', checkHoursInline);

      document.getElementById('setForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const wa = store.normalizeWa(elWa.value);
        const openH = Number(elOpen.value);
        const closeH = Number(elClose.value);

        if (wa.length < 9) {
          elMsg.className = 'font-body text-body-sm text-light-error';
          elMsg.textContent = 'Masukkan nomor WhatsApp yang valid.';
          return;
        }
        if (openH >= closeH) {
          elMsg.className = 'font-body text-body-sm text-light-error';
          elMsg.textContent = 'Jam tutup harus lebih malam dari jam buka.';
          return;
        }

        const st = store.getState();
        st.settings.waNumber = wa;
        st.settings.igHandle = store.normalizeIg(elIg.value);
        st.settings.weekdayHours = elWeekday.value.trim() || '08:00 – 22:00 WITA';
        st.settings.weekendHours = elWeekend.value.trim() || '08:00 – 23:00 WITA';
        st.settings.openHour = openH;
        st.settings.closeHour = closeH;
        st.settings.wfcStatus = elWfc.value;
        st.settings.story = elStory.value.trim();
        st.settings.holidayNote = elHoliday.value.trim();
        store.saveState(st);

        renderSettings();
        elMsg.className = 'font-body text-body-sm text-light-primary font-bold';
        elMsg.textContent = 'Pengaturan berhasil disimpan.';
        store.showToast('Pengaturan disimpan');
      });

      document.getElementById('setCloseAdd').addEventListener('click', function () {
        const val = elCloseDate.value;
        if (!val) return store.showToast('Pilih tanggal terlebih dahulu');
        if (val < todayIso) return store.showToast('Pilih hari ini atau tanggal mendatang');
        const st = store.getState();
        const closed = Array.isArray(st.settings.closedDates) ? st.settings.closedDates : [];
        if (closed.includes(val)) return store.showToast('Tanggal sudah ada di daftar');
        closed.push(val);
        closed.sort();
        st.settings.closedDates = closed;
        store.saveState(st);
        elCloseDate.value = '';
        renderSettings();
        store.showToast('Tanggal libur ditambahkan');
      });

      document.getElementById('setClosedList').addEventListener('click', function (e) {
        const btn = e.target.closest('[data-rm-close]');
        if (!btn) return;
        const targetDate = btn.dataset.rmClose;
        const st = store.getState();
        st.settings.closedDates = (st.settings.closedDates || []).filter((d) => d !== targetDate);
        store.saveState(st);
        renderSettings();
        store.showToast('Tanggal libur dihapus');
      });

      let resetTimer = null;
      const resetBtn = document.getElementById('setReset');
      const resetHint = document.getElementById('setResetHint');
      resetBtn.addEventListener('click', function () {
        if (!resetTimer) {
          resetBtn.textContent = 'Konfirmasi Reset';
          resetHint.textContent = 'Klik lagi dalam 4 detik untuk konfirmasi.';
          resetTimer = setTimeout(function () {
            resetTimer = null;
            resetBtn.textContent = 'Reset Data Demo';
            resetHint.textContent = '';
          }, 4000);
          return;
        }
        clearTimeout(resetTimer);
        resetTimer = null;
        resetBtn.textContent = 'Reset Data Demo';
        resetHint.textContent = '';
        store.resetState();
        renderSettings();
        store.showToast('Data demo berhasil di-reset');
      });

      renderSettings();
    })();
  </script>
@endsection
