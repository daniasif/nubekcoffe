<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin — Kelola Galeri | Nubek Coffee</title>
  @include('partials.head-assets')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col lg:flex-row">

    @include('partials.admin-sidebar', ['active' => 'gallery'])

    <!-- Main Content Shell -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant px-gutter-lg h-20 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <button id="open-sidebar-btn" type="button" aria-label="Buka navigasi admin" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container text-light-on-surface">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
          </button>
          <h1 class="font-headline text-headline-md text-light-on-surface">Kelola Galeri</h1>
        </div>

        <a href="{{ route('home') }}#gallery" class="shrink-0 whitespace-nowrap inline-flex items-center justify-center gap-gutter-sm px-gutter-md sm:px-gutter-lg py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-lg transition-colors duration-state-change hover:bg-light-surface-container">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
          <span class="hidden sm:inline">Lihat di Beranda</span>
          <span class="sm:hidden">Beranda</span>
        </a>
      </header>

      <main class="flex-1 p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-xl max-w-6xl w-full mx-auto">
        <!-- Ringkasan Galeri -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-lg items-stretch">
          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-on-surface-variant">Slide Aktif</span>
              <span id="stat-active-slides" class="font-title text-headline-lg font-extrabold text-light-primary tabular-nums">0</span>
              <span class="font-body text-body-sm text-light-on-surface-variant">Tampil di carousel beranda</span>
            </div>
            <span class="w-11 h-11 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">collections</span>
            </span>
          </article>

          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-on-surface-variant">Foto Diarsipkan</span>
              <span id="stat-archived-slides" class="font-title text-headline-lg font-extrabold text-light-on-surface tabular-nums">0</span>
              <span class="font-body text-body-sm text-light-on-surface-variant">Disimpan untuk rotasi nanti</span>
            </div>
            <span class="w-11 h-11 rounded-full bg-light-tertiary-container text-light-on-tertiary-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">inventory_2</span>
            </span>
          </article>

          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-on-surface-variant">Durasi Geser</span>
              <span class="font-title text-headline-lg font-extrabold text-light-on-surface tabular-nums">3 dtk</span>
              <span class="font-body text-body-sm text-light-on-surface-variant">Auto-slide 3 foto fokus tengah</span>
            </div>
            <span class="w-11 h-11 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">autoplay</span>
            </span>
          </article>
        </div>

        <!-- Form Tambah / Edit Slide -->
        <section id="gallery-form-panel" class="hidden rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex-col gap-gutter-md">
          <div class="flex items-center justify-between gap-gutter-md">
            <h2 id="form-panel-title" class="font-title text-title-lg text-light-on-surface">Tambah Slide Galeri Baru</h2>
            <button id="close-form-btn" type="button" aria-label="Tutup form galeri" class="w-9 h-9 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface inline-flex items-center justify-center hover:bg-light-surface-container">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
            </button>
          </div>

          <form id="gallery-slide-form" class="grid grid-cols-1 md:grid-cols-12 gap-gutter-lg items-start">
            <input type="hidden" id="slide-edit-id" value="">
            <input type="hidden" id="slide-image-value" value="/assets/images/gallery_courtyard_seating.jpg">

            <div class="md:col-span-4 flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-on-surface">Preview Foto Slide</span>
              <div class="rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-low aspect-[4/3]">
                <img id="slide-preview-img" src="/assets/images/gallery_courtyard_seating.jpg" alt="Preview slide galeri" class="w-full h-full object-cover">
              </div>
              <label class="mt-1 inline-flex items-center justify-center gap-gutter-xs px-3 py-2 rounded-full border border-dashed border-light-outline bg-light-surface text-light-on-surface font-label text-label-sm cursor-pointer hover:bg-light-surface-container">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">upload_file</span>
                <span>Upload Foto Baru</span>
                <input id="slide-file-input" type="file" accept="image/*" class="sr-only">
              </label>
            </div>

            <div class="md:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="slide-title-input" class="font-label text-label-sm text-light-on-surface">Judul Slide (Tampil di Tengah)</label>
                <input id="slide-title-input" type="text" required maxlength="32" placeholder="Contoh: Courtyard Semi-Outdoor" class="rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md px-3.5 py-2.5 focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="slide-photo-select" class="font-label text-label-sm text-light-on-surface">Atau Pilih Foto Preset</label>
                <select id="slide-photo-select" class="rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md px-3.5 py-2.5 focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                  <option value="/assets/images/gallery_courtyard_seating.jpg">Courtyard Semi-Outdoor</option>
                  <option value="/assets/images/hero_cozy_cafe.jpg">Indoor WFC Corner</option>
                  <option value="/assets/images/about_pour_over.jpg">Manual &amp; Espresso Bar</option>
                  <option value="/assets/images/menu_kopi_susu.jpg">Es Kopi Susu</option>
                  <option value="/assets/images/menu_matcha_latte.jpg">Matcha</option>
                  <option value="/assets/images/menu_butter_croissant.jpg">Pendamping Ngopi Pagi</option>
                  <option value="/assets/images/menu_chicken_katsu_don.jpg">Chicken Katsu Don</option>
                  <option value="__custom__">Foto Upload / Custom</option>
                </select>
              </div>

              <div class="flex flex-col gap-gutter-xs sm:col-span-2">
                <label for="slide-alt-input" class="font-label text-label-sm text-light-on-surface">Deskripsi Singkat / Alt Foto</label>
                <input id="slide-alt-input" type="text" required placeholder="Contoh: Area duduk semi-outdoor yang rindang dan adem untuk santai" class="rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md px-3.5 py-2.5 focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              </div>

              <div class="sm:col-span-2 flex items-center justify-end gap-gutter-sm pt-gutter-xs">
                <button id="cancel-form-btn" type="button" class="px-gutter-lg py-2.5 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-lg hover:bg-light-surface-container transition-colors">Batal</button>
                <button type="submit" class="px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors inline-flex items-center gap-gutter-xs">
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                  <span>Simpan Slide</span>
                </button>
              </div>
            </div>
          </form>
        </section>

        <!-- Daftar Foto Galeri -->
        <section class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col">
          <div class="p-gutter-lg border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
            <div>
              <h2 class="font-title text-title-lg text-light-on-surface">Daftar Foto Carousel Beranda</h2>
              <p class="font-body text-body-sm text-light-on-surface-variant">Atur urutan, judul slide tengah, dan status tampil foto di bagian Gallery Landing Page.</p>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <label for="filter-gallery-status" class="sr-only">Filter Status Foto</label>
              <select id="filter-gallery-status" class="rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-sm px-4 py-2 focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <option value="all">Semua Foto</option>
                <option value="Aktif">Aktif di Beranda</option>
                <option value="Arsip">Diarsipkan</option>
              </select>
              <button id="open-add-form-btn" type="button" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_photo_alternate</span>
                <span>Tambah Foto</span>
              </button>
            </div>
          </div>

          <div id="gallery-admin-grid" class="p-gutter-lg grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch"></div>
        </section>
      </main>
    </div>
  </div>

  <script src="{{ asset('assets/js/store.js') }}"></script>
  <script>
    (function () {
      const store = window.NubekStore;
      const esc = store.escapeHtml;
      store.initAdminSidebar();

      const gridEl = document.getElementById('gallery-admin-grid');
      const filterSelect = document.getElementById('filter-gallery-status');
      const statActive = document.getElementById('stat-active-slides');
      const statArchived = document.getElementById('stat-archived-slides');
      const formPanel = document.getElementById('gallery-form-panel');
      const formTitle = document.getElementById('form-panel-title');
      const slideForm = document.getElementById('gallery-slide-form');
      const editIdInput = document.getElementById('slide-edit-id');
      const imageValueInput = document.getElementById('slide-image-value');
      const previewImg = document.getElementById('slide-preview-img');
      const fileInput = document.getElementById('slide-file-input');
      const titleInput = document.getElementById('slide-title-input');
      const photoSelect = document.getElementById('slide-photo-select');
      const altInput = document.getElementById('slide-alt-input');

      function setPreviewImage(src) {
        imageValueInput.value = src;
        previewImg.src = src;
        const hasOption = Array.from(photoSelect.options).some((o) => o.value === src && src !== '__custom__');
        photoSelect.value = hasOption ? src : '__custom__';
      }

      photoSelect.addEventListener('change', () => {
        if (photoSelect.value !== '__custom__') {
          setPreviewImage(photoSelect.value);
        }
      });

      fileInput.addEventListener('change', () => {
        const file = fileInput.files && fileInput.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = () => {
          if (typeof reader.result === 'string') {
            setPreviewImage(reader.result);
          }
        };
        reader.readAsDataURL(file);
      });

      function openForm(slide) {
        fileInput.value = '';
        if (slide) {
          formTitle.textContent = 'Edit Slide Galeri';
          editIdInput.value = String(slide.id);
          titleInput.value = slide.title;
          altInput.value = slide.alt;
          setPreviewImage(slide.image);
        } else {
          formTitle.textContent = 'Tambah Slide Galeri Baru';
          editIdInput.value = '';
          slideForm.reset();
          setPreviewImage('/assets/images/gallery_courtyard_seating.jpg');
        }
        formPanel.classList.remove('hidden');
        formPanel.classList.add('flex');
        titleInput.focus();
      }

      function closeForm() {
        formPanel.classList.add('hidden');
        formPanel.classList.remove('flex');
      }

      function renderGalleryCards() {
        const st = store.getState();
        const slides = st.gallery;
        const activeList = slides.filter((s) => s.status === 'Aktif');
        statActive.textContent = String(activeList.length);
        statArchived.textContent = String(slides.filter((s) => s.status === 'Arsip').length);

        const filter = filterSelect.value || 'all';
        const filtered = slides.filter((s) => filter === 'all' || s.status === filter);

        gridEl.innerHTML = filtered.length === 0
          ? `<p class="md:col-span-2 lg:col-span-3 py-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada foto pada filter ini.</p>`
          : filtered.map((slide, filteredIdx) => {
            const activeOrder = activeList.findIndex((a) => a.id === slide.id);
            const orderLabel = slide.status === 'Aktif'
              ? `${String(activeOrder + 1).padStart(2, '0')} / ${String(activeList.length).padStart(2, '0')}`
              : 'Arsip';
            const statusClass = slide.status === 'Aktif'
              ? 'bg-light-secondary-container text-light-on-secondary-container'
              : 'bg-light-surface-container-high text-light-on-surface-variant';
            const toggleLabel = slide.status === 'Aktif' ? 'Arsipkan' : 'Tampilkan';
            const disableUp = filteredIdx === 0 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-light-surface-container';
            const disableDown = filteredIdx === filtered.length - 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-light-surface-container';

            return `
              <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-low overflow-hidden flex flex-col justify-between h-full">
                <div>
                  <img src="${esc(slide.image)}" alt="${esc(slide.alt)}" class="w-full h-44 object-cover">
                  <div class="p-gutter-md flex flex-col gap-gutter-xs">
                    <div class="flex items-center justify-between gap-gutter-sm">
                      <span class="font-mono text-mono-md text-light-primary tabular-nums">${orderLabel}</span>
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm ${statusClass}">${esc(slide.status)}</span>
                    </div>
                    <h3 class="font-title text-title-md text-light-on-surface">${esc(slide.title)}</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">${esc(slide.alt)}</p>
                  </div>
                </div>
                <div class="px-gutter-md py-gutter-sm border-t border-light-outline-variant bg-light-surface-container-lowest flex items-center justify-between gap-gutter-xs">
                  <div class="flex items-center gap-1">
                    <button type="button" data-action="up" data-id="${slide.id}" aria-label="Geser ke atas" class="w-8 h-8 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface inline-flex items-center justify-center ${disableUp}">
                      <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_upward</span>
                    </button>
                    <button type="button" data-action="down" data-id="${slide.id}" aria-label="Geser ke bawah" class="w-8 h-8 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface inline-flex items-center justify-center ${disableDown}">
                      <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_downward</span>
                    </button>
                  </div>
                  <div class="flex items-center gap-gutter-xs">
                    <button type="button" data-action="edit" data-id="${slide.id}" class="px-3 py-1.5 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-sm hover:bg-light-surface-container">Edit</button>
                    <button type="button" data-action="toggle" data-id="${slide.id}" class="px-3 py-1.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm hover:bg-light-primary-container">${toggleLabel}</button>
                    <button type="button" data-action="delete" data-id="${slide.id}" aria-label="Hapus slide" class="w-8 h-8 rounded-full text-light-error hover:bg-light-error-container hover:text-light-on-error-container inline-flex items-center justify-center transition-colors">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                    </button>
                  </div>
                </div>
              </article>
            `;
          }).join('');
      }

      gridEl.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;
        const id = Number(btn.dataset.id);
        const action = btn.dataset.action;
        const st = store.getState();
        const filter = filterSelect.value || 'all';
        const filteredIds = st.gallery.filter((s) => filter === 'all' || s.status === filter).map((s) => s.id);
        const fIdx = filteredIds.indexOf(id);
        const idx = st.gallery.findIndex((s) => s.id === id);
        if (idx === -1 || fIdx === -1) return;

        if (action === 'edit') {
          openForm(st.gallery[idx]);
          return;
        }
        if (action === 'toggle') {
          st.gallery[idx].status = st.gallery[idx].status === 'Aktif' ? 'Arsip' : 'Aktif';
        } else if (action === 'up' && fIdx > 0) {
          const swapIdx = st.gallery.findIndex((s) => s.id === filteredIds[fIdx - 1]);
          const tmp = st.gallery[swapIdx];
          st.gallery[swapIdx] = st.gallery[idx];
          st.gallery[idx] = tmp;
        } else if (action === 'down' && fIdx < filteredIds.length - 1) {
          const swapIdx = st.gallery.findIndex((s) => s.id === filteredIds[fIdx + 1]);
          const tmp = st.gallery[swapIdx];
          st.gallery[swapIdx] = st.gallery[idx];
          st.gallery[idx] = tmp;
        } else if (action === 'delete') {
          if (!window.confirm(`Hapus foto "${st.gallery[idx].title}" dari galeri?`)) {
            return;
          }
          st.gallery.splice(idx, 1);
        }
        store.saveState(st);
        renderGalleryCards();
      });

      document.getElementById('open-add-form-btn').addEventListener('click', () => openForm(null));
      document.getElementById('close-form-btn').addEventListener('click', closeForm);
      document.getElementById('cancel-form-btn').addEventListener('click', closeForm);

      slideForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const editId = editIdInput.value ? Number(editIdInput.value) : null;
        const titleVal = titleInput.value.trim();
        const imageVal = imageValueInput.value || '/assets/images/gallery_courtyard_seating.jpg';
        const altVal = altInput.value.trim();
        if (!titleVal || !altVal) return;

        const st = store.getState();
        if (editId !== null) {
          const item = st.gallery.find((s) => s.id === editId);
          if (item) {
            item.title = titleVal;
            item.image = imageVal;
            item.alt = altVal;
          }
        } else {
          const nextId = st.gallery.reduce((max, s) => Math.max(max, s.id), 0) + 1;
          st.gallery.push({
            id: nextId,
            title: titleVal,
            alt: altVal,
            image: imageVal,
            status: 'Aktif'
          });
        }
        store.saveState(st);
        closeForm();
        renderGalleryCards();
      });

      filterSelect.addEventListener('change', renderGalleryCards);
      renderGalleryCards();
    })();
  </script>
</body>
</html>
