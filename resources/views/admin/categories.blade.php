<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin — Kategori Menu | Nubek Coffee</title>
  @include('partials.head-assets')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col lg:flex-row">

    @include('partials.admin-sidebar', ['active' => 'categories'])

    <!-- Main Content Shell -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant px-gutter-lg h-20 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <button id="open-sidebar-btn" type="button" aria-label="Buka navigasi admin" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container text-light-on-surface">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
          </button>
          <h1 class="font-headline text-headline-md text-light-on-surface">Kategori Menu</h1>
        </div>
      </header>

      <main class="flex-1 p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-xl max-w-4xl w-full mx-auto">
        <div class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
          <div>
            <h2 class="font-title text-title-lg text-light-on-surface">Kelola Kategori Produk</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">Tambah, ubah nama, atau hapus kategori jika Nubek Coffee menambah lini baru seperti Seasonal Menu atau Beans.</p>
          </div>

          <form id="add-category-form" class="flex flex-col sm:flex-row gap-gutter-sm">
            <label for="new-category-name" class="sr-only">Nama kategori baru</label>
            <input id="new-category-name" type="text" required placeholder="Contoh: Seasonal Menu atau Beans" class="flex-1 rounded-full border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            <button type="submit" class="shrink-0 whitespace-nowrap px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
              Tambah Kategori
            </button>
          </form>

          <div id="category-list" class="divide-y divide-light-outline-variant"></div>
        </div>
      </main>
    </div>
  </div>

  <!-- Rename Category Modal -->
  <div id="rename-modal" class="hidden fixed inset-0 z-50 bg-light-on-surface/50 flex items-center justify-center p-gutter-md" role="dialog" aria-modal="true" aria-labelledby="rename-modal-title">
    <div class="w-full max-w-md rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-xl flex flex-col gap-gutter-md">
      <h2 id="rename-modal-title" class="font-headline text-headline-md text-light-on-surface">Ubah Nama Kategori</h2>
      <form id="rename-form" class="flex flex-col gap-gutter-md">
        <input type="hidden" id="rename-cat-id" value="">
        <input id="rename-cat-input" type="text" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        <div class="flex items-center justify-end gap-gutter-sm">
          <button id="cancel-rename-btn" type="button" class="px-gutter-lg py-2 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm">Batal</button>
          <button type="submit" class="px-gutter-lg py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm">Simpan</button>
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

      const form = document.getElementById('add-category-form');
      const input = document.getElementById('new-category-name');
      const list = document.getElementById('category-list');
      const renameModal = document.getElementById('rename-modal');
      const renameForm = document.getElementById('rename-form');
      const renameIdInput = document.getElementById('rename-cat-id');
      const renameNameInput = document.getElementById('rename-cat-input');

      function renderCategories() {
        const st = store.getState();
        list.innerHTML = st.categories.map((cat) => {
          const count = st.menu.filter((m) => m.category === cat.name).length;
          return `
            <div class="py-3.5 flex items-center justify-between gap-gutter-md">
              <div class="flex flex-col">
                <span class="font-title text-title-md text-light-on-surface">${esc(cat.name)}</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">${count} menu terdaftar</span>
              </div>
              <div class="flex items-center gap-gutter-xs">
                <button type="button" data-action="rename" data-id="${esc(cat.id)}" class="px-3 py-1.5 rounded-full bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high font-label text-label-sm">Ubah Nama</button>
                ${count === 0 ? `<button type="button" data-action="delete" data-id="${esc(cat.id)}" class="px-3 py-1.5 rounded-full bg-light-error-container text-light-on-error-container hover:opacity-90 font-label text-label-sm">Hapus</button>` : ''}
              </div>
            </div>
          `;
        }).join('');
      }

      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = input.value.trim();
        if (!name) return;
        const st = store.getState();
        if (!st.categories.some((c) => c.name.toLowerCase() === name.toLowerCase())) {
          st.categories.push({ id: store.slugify(name) + '-' + Date.now(), name: name });
          store.saveState(st);
          renderCategories();
        }
        input.value = '';
      });

      list.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;
        const id = btn.dataset.id;
        const action = btn.dataset.action;
        const st = store.getState();
        const idx = st.categories.findIndex((c) => c.id === id);
        if (idx === -1) return;

        if (action === 'rename') {
          renameIdInput.value = id;
          renameNameInput.value = st.categories[idx].name;
          renameModal.classList.remove('hidden');
          renameNameInput.focus();
        } else if (action === 'delete') {
          st.categories.splice(idx, 1);
          store.saveState(st);
          renderCategories();
        }
      });

      document.getElementById('cancel-rename-btn').addEventListener('click', () => renameModal.classList.add('hidden'));
      renameModal.addEventListener('click', (e) => { if (e.target === renameModal) renameModal.classList.add('hidden'); });

      renameForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const id = renameIdInput.value;
        const newName = renameNameInput.value.trim();
        if (!newName) return;
        const st = store.getState();
        const cat = st.categories.find((c) => c.id === id);
        if (cat) {
          const oldName = cat.name;
          cat.name = newName;
          st.menu.forEach((m) => {
            if (m.category === oldName) m.category = newName;
          });
          store.saveState(st);
          renderCategories();
        }
        renameModal.classList.add('hidden');
      });

      renderCategories();
    })();
  </script>
</body>
</html>
