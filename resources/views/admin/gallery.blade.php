@extends('layouts.admin')

@section('title', 'Admin — Kelola Galeri | Nubek Coffee')
@section('heading', 'Kelola Galeri')

@section('header-actions')
  <a href="{{ route('gallery') }}" class="shrink-0 whitespace-nowrap inline-flex items-center justify-center gap-gutter-sm px-gutter-md sm:px-gutter-lg py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-lg transition-colors duration-state-change hover:bg-light-surface-container">
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
    <span>Preview Galeri</span>
  </a>
@endsection

@section('content')
  <!-- KPI Ringkas -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-lg" id="galStats"></div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
    <!-- Form Tambah / Edit Foto -->
    <form id="galForm" novalidate class="lg:col-span-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
      <h2 id="galFormTitle" class="font-title text-title-lg text-light-on-surface">Tambah Foto Galeri</h2>
      <input id="galEditId" type="hidden">

      <div class="flex flex-col gap-gutter-xs">
        <label for="galTitle" class="font-label text-label-lg text-light-on-surface">Judul / Caption Foto</label>
        <input id="galTitle" type="text" required placeholder="Contoh: Courtyard Semi-Outdoor" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="galAlt" class="font-label text-label-lg text-light-on-surface">Deskripsi Alt (Aksesibilitas)</label>
        <input id="galAlt" type="text" placeholder="Deskripsi singkat isi foto..." class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-sm text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="galStatus" class="font-label text-label-lg text-light-on-surface">Status</label>
        <select id="galStatus" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          <option value="Aktif">Aktif (Tampil di Carousel)</option>
          <option value="Arsip">Arsip (Disembunyikan)</option>
        </select>
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="galPreset" class="font-label text-label-lg text-light-on-surface">Pilih Foto Kedai</label>
        <select id="galPreset" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-sm text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          <option value="/img/outmoment.jpg">Outdoor Garden</option>
          <option value="/img/TEMPAT/indoorac2.jpeg">Indoor AC WFC Table</option>
          <option value="/img/TEMPAT/indoorac1.jpeg">Indoor AC Lounge</option>
          <option value="/img/TEMPAT/indoorac3.jpeg">Indoor AC Sofa Corner</option>
          <option value="/img/TEMPAT/semioutdoor.jpeg">Semi-Outdoor Area</option>
          <option value="/img/TEMPAT/outdoor lt2.jpeg">Outdoor Lantai 2</option>
          <option value="/img/TEMPAT/ourdoortaman.jpeg">Outdoor Taman Malam</option>
          <option value="/img/TEMPAT/outdoorkucink.jpeg">Outdoor Courtyard</option>
          <option value="/img/storymenu.jpg">Story Menu &amp; Coffee</option>
          <option value="/img/Signature/Es Kopi Susu.jpg">Es Kopi Susu Signature</option>
          <option value="/img/Signature/Black Magic Woman.jpg">Black Magic Woman</option>
          <option value="/img/Rice Bowl/Beef Nubek Sauce.jpg">Beef Nubek Sauce</option>
          <option value="custom">Upload gambar lokal di bawah</option>
        </select>
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="galFile" class="font-label text-label-lg text-light-on-surface">Atau Upload Gambar Lokal</label>
        <input id="galFile" type="file" accept="image/*" class="w-full text-body-sm text-light-on-surface-variant file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:bg-light-secondary-container file:text-light-on-secondary-container file:font-label file:text-label-sm">
        <span class="font-body text-body-sm text-light-on-surface-variant">Foto otomatis diperkecil agar muat di penyimpanan browser.</span>
      </div>

      <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface aspect-[16/10]">
        <img id="galImgPreview" src="/img/outmoment.jpg" alt="Pratinjau foto" class="w-full h-full object-cover">
      </div>

      <div class="flex flex-wrap items-center gap-2 pt-1">
        <button id="galSubmit" type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">Tambah Foto</button>
        <button id="galCancel" type="button" class="hidden px-gutter-md py-2 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-sm hover:bg-light-surface-container">Batal Edit</button>
        <span id="galMsg" role="status" class="font-body text-body-sm"></span>
      </div>
    </form>

    <!-- Daftar Koleksi Galeri -->
    <div class="lg:col-span-7 flex flex-col gap-gutter-md">
      <div class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md flex flex-wrap items-center justify-between gap-2">
        <div id="galFilter" class="flex flex-wrap items-center gap-2">
          <button type="button" data-gf="all" class="px-3.5 py-1.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm">Semua</button>
          <button type="button" data-gf="Aktif" class="px-3.5 py-1.5 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm hover:bg-light-secondary-container">Aktif</button>
          <button type="button" data-gf="Arsip" class="px-3.5 py-1.5 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm hover:bg-light-secondary-container">Arsip</button>
        </div>
      </div>

      <div id="galAdminList" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md"></div>
    </div>
  </div>
@endsection

@section('scripts')
  <script>
    (function () {
      const store = window.NubekStore;
      const esc = store.escapeHtml;
      const resolveImg = window.nubekResolveImage || ((s) => s);

      let galFilter = 'all';
      let galCustomData = '';
      let delConfirmId = null;

      function resizeImageFile(file) {
        return new Promise((resolve, reject) => {
          const reader = new FileReader();
          reader.onerror = () => reject(new Error('Read failed'));
          reader.onload = () => {
            const im = new Image();
            im.onerror = () => reject(new Error('Invalid image'));
            im.onload = () => {
              const maxW = 900;
              const scale = Math.min(1, maxW / im.width);
              const canvas = document.createElement('canvas');
              canvas.width = Math.round(im.width * scale);
              canvas.height = Math.round(im.height * scale);
              canvas.getContext('2d').drawImage(im, 0, 0, canvas.width, canvas.height);
              resolve(canvas.toDataURL('image/jpeg', 0.78));
            };
            im.src = reader.result;
          };
          reader.readAsDataURL(file);
        });
      }

      const elForm = document.getElementById('galForm');
      const elEditId = document.getElementById('galEditId');
      const elTitle = document.getElementById('galTitle');
      const elAlt = document.getElementById('galAlt');
      const elStatus = document.getElementById('galStatus');
      const elPreset = document.getElementById('galPreset');
      const elFile = document.getElementById('galFile');
      const elPreview = document.getElementById('galImgPreview');
      const elFormTitle = document.getElementById('galFormTitle');
      const elSubmit = document.getElementById('galSubmit');
      const elCancel = document.getElementById('galCancel');
      const elMsg = document.getElementById('galMsg');

      function resetForm() {
        elEditId.value = '';
        elTitle.value = '';
        elAlt.value = '';
        elStatus.value = 'Aktif';
        elPreset.value = '/img/outmoment.jpg';
        elFile.value = '';
        galCustomData = '';
        elPreview.src = '/img/outmoment.jpg';
        elFormTitle.textContent = 'Tambah Foto Galeri';
        elSubmit.textContent = 'Tambah Foto';
        elCancel.classList.add('hidden');
      }

      function getFiltered(all) {
        return all.filter((g) => {
          if (galFilter === 'Aktif') return g.status === 'Aktif';
          if (galFilter === 'Arsip') return g.status !== 'Aktif';
          return true;
        });
      }

      function renderGallery() {
        const state = store.getState();
        const all = state.gallery || [];
        const activeCount = all.filter((g) => g.status === 'Aktif').length;
        const archCount = all.filter((g) => g.status !== 'Aktif').length;

        document.getElementById('galStats').innerHTML = `
          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between">
            <div><span class="font-label text-label-sm text-light-on-surface-variant">Slide Aktif</span><p class="font-title text-headline-md font-extrabold text-light-primary tabular-nums">${activeCount}</p></div>
            <span class="material-symbols-outlined text-light-primary text-[28px]" aria-hidden="true">photo_library</span>
          </article>
          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between">
            <div><span class="font-label text-label-sm text-light-on-surface-variant">Diarsipkan</span><p class="font-title text-headline-md font-extrabold text-light-on-surface tabular-nums">${archCount}</p></div>
            <span class="material-symbols-outlined text-light-secondary text-[28px]" aria-hidden="true">archive</span>
          </article>
          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between">
            <div><span class="font-label text-label-sm text-light-on-surface-variant">Total Foto</span><p class="font-title text-headline-md font-extrabold text-light-primary tabular-nums">${all.length}</p></div>
            <span class="material-symbols-outlined text-light-primary text-[28px]" aria-hidden="true">collections</span>
          </article>
        `;

        const items = getFiltered(all);
        const editingId = elEditId.value;
        const listEl = document.getElementById('galAdminList');

        listEl.innerHTML = items.length === 0
          ? `<div class="sm:col-span-2 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada foto di filter ini.</div>`
          : items.map((g, pos) => {
              const fullIdx = all.findIndex((x) => String(x.id) === String(g.id));
              const active = g.status === 'Aktif';
              const confirming = String(delConfirmId) === String(g.id);
              const isEditing = editingId && String(editingId) === String(g.id);
              return `
                <article class="rounded-xl bg-light-surface-container-lowest border ${isEditing ? 'border-2 border-light-primary ring-2 ring-light-primary/25' : 'border-light-outline-variant'} p-gutter-md flex flex-col gap-gutter-sm">
                  <div class="rounded-lg overflow-hidden border border-light-outline-variant aspect-[16/10] bg-light-surface">
                    <img src="${esc(resolveImg(g.image))}" alt="${esc(g.alt || g.title)}" class="w-full h-full object-cover">
                  </div>
                  <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                      <p class="font-title text-title-md text-light-on-surface truncate">${esc(g.title)}</p>
                      <p class="font-mono text-label-sm text-light-on-surface-variant">Urutan #${fullIdx + 1}</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm shrink-0 ${active ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-container text-light-on-surface-variant'}">${active ? 'Aktif' : 'Arsip'}</span>
                  </div>
                  <div class="flex flex-wrap gap-1.5 pt-1">
                    <button type="button" data-gm="up|${g.id}" ${pos === 0 ? 'disabled' : ''} class="px-2.5 py-1 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-sm disabled:opacity-40">Naik</button>
                    <button type="button" data-gm="down|${g.id}" ${pos === items.length - 1 ? 'disabled' : ''} class="px-2.5 py-1 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-sm disabled:opacity-40">Turun</button>
                    <button type="button" data-ge="${g.id}" class="px-2.5 py-1 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-sm">Edit</button>
                    <button type="button" data-gt="${g.id}" class="px-2.5 py-1 rounded-full ${active ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container text-light-on-surface'} font-label text-label-sm">${active ? 'Arsipkan' : 'Tampilkan'}</button>
                    <button type="button" data-gd="${g.id}" class="px-2.5 py-1 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-sm">${confirming ? 'Konfirmasi' : 'Hapus'}</button>
                  </div>
                </article>
              `;
            }).join('');
      }

      elPreview.addEventListener('error', function () {
        elPreview.src = '/img/outmoment.jpg';
        elMsg.className = 'font-body text-body-sm text-light-error';
        elMsg.textContent = 'Gagal memuat file gambar.';
      });

      elPreset.addEventListener('change', function () {
        if (elPreset.value !== 'custom') {
          galCustomData = '';
          elFile.value = '';
          elPreview.src = elPreset.value;
        } else if (galCustomData) {
          elPreview.src = galCustomData;
        }
      });

      elFile.addEventListener('change', async function () {
        const file = elFile.files && elFile.files[0];
        if (!file) return;
        try {
          galCustomData = await resizeImageFile(file);
          elPreset.value = 'custom';
          elPreview.src = galCustomData;
          elMsg.textContent = '';
        } catch (err) {
          elFile.value = '';
          elMsg.className = 'font-body text-body-sm text-light-error';
          elMsg.textContent = 'Gagal memuat file gambar.';
          store.showToast('Gagal memuat gambar');
        }
      });

      elCancel.addEventListener('click', function () {
        resetForm();
        elMsg.textContent = '';
        renderGallery();
      });

      elForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const title = elTitle.value.trim();
        if (!title) {
          elMsg.className = 'font-body text-body-sm text-light-error';
          elMsg.textContent = 'Isi judul foto terlebih dahulu.';
          return;
        }
        const image = elPreset.value === 'custom'
          ? (galCustomData || elPreview.getAttribute('src'))
          : elPreset.value;
        const alt = elAlt.value.trim() || title;
        const status = elStatus.value;
        const editId = elEditId.value;
        const st = store.getState();

        if (editId) {
          const target = st.gallery.find((g) => String(g.id) === String(editId));
          if (target) {
            target.title = title;
            target.alt = alt;
            target.status = status;
            target.image = image;
          }
          elMsg.className = 'font-body text-body-sm text-light-primary font-bold';
          elMsg.textContent = 'Foto berhasil diperbarui.';
          store.showToast('Foto diperbarui');
        } else {
          st.gallery.push({ id: Date.now(), title, alt, status, image });
          elMsg.className = 'font-body text-body-sm text-light-primary font-bold';
          elMsg.textContent = 'Foto berhasil ditambahkan.';
          store.showToast('Foto ditambahkan');
        }
        store.saveState(st);
        resetForm();
        renderGallery();
      });

      document.getElementById('galFilter').addEventListener('click', function (e) {
        const btn = e.target.closest('button[data-gf]');
        if (!btn) return;
        galFilter = btn.dataset.gf;
        document.querySelectorAll('#galFilter button').forEach((b) => {
          const active = b === btn;
          b.className = active
            ? 'px-3.5 py-1.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm'
            : 'px-3.5 py-1.5 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm hover:bg-light-secondary-container';
        });
        renderGallery();
      });

      document.getElementById('galAdminList').addEventListener('click', function (e) {
        const mv = e.target.closest('[data-gm]');
        if (mv) {
          const [dir, id] = mv.dataset.gm.split('|');
          const st = store.getState();
          const visible = getFiltered(st.gallery);
          const visPos = visible.findIndex((g) => String(g.id) === String(id));
          const targetVisPos = dir === 'up' ? visPos - 1 : visPos + 1;
          if (visPos >= 0 && targetVisPos >= 0 && targetVisPos < visible.length) {
            const idx = st.gallery.findIndex((g) => String(g.id) === String(visible[visPos].id));
            const swap = st.gallery.findIndex((g) => String(g.id) === String(visible[targetVisPos].id));
            if (idx >= 0 && swap >= 0) {
              [st.gallery[idx], st.gallery[swap]] = [st.gallery[swap], st.gallery[idx]];
              delConfirmId = null;
              store.saveState(st);
              renderGallery();
            }
          }
          return;
        }
        const ed = e.target.closest('[data-ge]');
        if (ed) {
          const st = store.getState();
          const item = st.gallery.find((g) => String(g.id) === String(ed.dataset.ge));
          if (!item) return;
          elEditId.value = item.id;
          elTitle.value = item.title;
          elAlt.value = item.alt || '';
          elStatus.value = item.status || 'Aktif';
          const resolved = resolveImg(item.image);
          const hasOpt = [...elPreset.options].some((o) => o.value === resolved);
          if (hasOpt) {
            elPreset.value = resolved;
            galCustomData = '';
          } else {
            elPreset.value = 'custom';
            galCustomData = resolved;
          }
          elPreview.src = resolved;
          elFormTitle.textContent = 'Edit Foto Galeri';
          elSubmit.textContent = 'Perbarui Foto';
          elCancel.classList.remove('hidden');
          elMsg.textContent = '';
          renderGallery();
          elForm.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
          elTitle.focus();
          return;
        }
        const tg = e.target.closest('[data-gt]');
        if (tg) {
          const st = store.getState();
          const item = st.gallery.find((g) => String(g.id) === String(tg.dataset.gt));
          if (item) {
            item.status = item.status === 'Aktif' ? 'Arsip' : 'Aktif';
            delConfirmId = null;
            store.saveState(st);
            renderGallery();
            store.showToast(item.status === 'Aktif' ? 'Foto ditampilkan' : 'Foto diarsipkan');
          }
          return;
        }
        const dl = e.target.closest('[data-gd]');
        if (dl) {
          const id = dl.dataset.gd;
          if (String(delConfirmId) !== String(id)) {
            delConfirmId = id;
            renderGallery();
            return;
          }
          delConfirmId = null;
          const st = store.getState();
          st.gallery = st.gallery.filter((g) => String(g.id) !== String(id));
          store.saveState(st);
          renderGallery();
          store.showToast('Foto dihapus');
        }
      });

      renderGallery();
    })();
  </script>
@endsection
