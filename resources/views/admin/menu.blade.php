@extends('layouts.admin')

@section('title', 'Admin — Kelola Menu')
@section('heading', 'Kelola Menu')

@section('header-actions')
  <button id="open-add-modal-btn" type="button" class="shrink-0 whitespace-nowrap inline-flex items-center justify-center gap-1.5 sm:gap-gutter-sm px-3.5 sm:px-gutter-lg py-2 sm:py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm sm:text-label-lg transition-colors duration-state-change hover:bg-light-primary-container">
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
    <span>Tambah Menu</span>
  </button>
@endsection

@section('content')
  <div class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col">
    <div class="p-gutter-lg border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
      <div>
        <h2 class="font-title text-title-lg text-light-on-surface">Daftar Menu &amp; Harga (CRUD)</h2>
        <p class="font-body text-body-sm text-light-on-surface-variant">Perbarui foto, harga Rupiah, label Best Seller, atau status stok Tersedia / Habis—langsung sinkron ke Beranda.</p>
      </div>
      <div class="flex items-center gap-gutter-sm">
        <label for="filter-category" class="sr-only">Filter Kategori</label>
        <select id="filter-category" class="rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-sm px-4 py-2 focus:border-light-primary focus:ring-1 focus:ring-light-primary"></select>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
            <th class="py-3.5 px-gutter-lg font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Menu</th>
            <th class="py-3.5 px-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Kategori</th>
            <th class="py-3.5 px-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Harga</th>
            <th class="py-3.5 px-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Ketersediaan</th>
            <th class="py-3.5 px-gutter-lg font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="menu-table-body" class="divide-y divide-light-outline-variant"></tbody>
      </table>
    </div>
  </div>
@endsection

@section('modals')
  <!-- Modal Tambah / Edit Menu -->
  <div id="menu-modal" class="hidden fixed inset-0 z-50 bg-light-on-surface/50 flex items-center justify-center p-gutter-md" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="w-full max-w-lg rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-xl flex flex-col gap-gutter-lg max-h-[90vh] overflow-y-auto">
      <header class="flex items-center justify-between gap-gutter-sm">
        <h2 id="modal-title" class="font-headline text-headline-md text-light-on-surface">Tambah Menu</h2>
        <button id="close-modal-btn" type="button" aria-label="Tutup modal" class="w-9 h-9 rounded-full bg-light-surface-container text-light-on-surface flex items-center justify-center hover:bg-light-surface-container-high">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </header>

      <form id="menu-form" class="flex flex-col gap-gutter-md">
        <input type="hidden" id="menu-edit-id" value="">

        <div class="flex flex-col gap-gutter-xs">
          <label for="menu-image-select" class="font-label text-label-lg text-light-on-surface">Foto Produk</label>
          <select id="menu-image-select" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            <option value="">Tanpa Foto</option>
            <option value="/img/Espresso Based/Espresso.jpg">Espresso</option>
            <option value="/img/Espresso Based/Americano.jpg">Americano</option>
            <option value="/img/Espresso Based/Piccolo.jpg">Piccolo</option>
            <option value="/img/picolo.jpg">Cappucino / Latte</option>
            <option value="/img/Non-Coffee/Matcha.jpeg">Matcha</option>
            <option value="/img/Non-Coffee/Tea.jpg">Tea</option>
            <option value="/img/Non-Coffee/Lemon Tea.jpg">Lemon Tea</option>
            <option value="/img/Signature/Black Magic Woman.jpg">Black Magic Woman</option>
            <option value="/img/Signature/Es Kopi Susu.jpg">Es Kopi Susu</option>
            <option value="/img/Signature/Tonic Espresso.jpg">Tonic Espresso</option>
            <option value="/img/Rice Bowl/Beef Nubek Sauce.jpg">Beef Nubek Sauce</option>
            <option value="/img/Wok/Fried Noodle.jpeg">Fried Noodle</option>
            <option value="/img/Snack/Tempe Mendoan.jpg">Tempe Mendoan</option>
            <option value="/img/Snack/French Fries.jpg">French Fries</option>
            <option value="/img/Snack/Sistagor.jpeg">Sistagor</option>
          </select>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="menu-name-input" class="font-label text-label-lg text-light-on-surface">Nama Menu</label>
          <input id="menu-name-input" type="text" placeholder="Contoh: Es Kopi Susu Nubek" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <label for="menu-price-input" class="font-label text-label-lg text-light-on-surface">Harga (Rp)</label>
            <input id="menu-price-input" type="number" min="1000" step="1000" placeholder="25000" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </div>
          <div class="flex flex-col gap-gutter-xs">
            <label for="menu-category-input" class="font-label text-label-lg text-light-on-surface">Kategori</label>
            <select id="menu-category-input" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"></select>
          </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="menu-desc-input" class="font-label text-label-lg text-light-on-surface">Deskripsi Singkat</label>
          <textarea id="menu-desc-input" rows="2" placeholder="Ceritakan bahan utama atau rasa menu..." class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"></textarea>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md pt-gutter-xs border-t border-light-outline-variant">
          <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
            <input id="menu-available-input" type="checkbox" checked class="rounded border-light-outline-variant text-light-secondary focus:ring-light-secondary">
            <span class="font-label text-label-lg text-light-on-surface">Stok Tersedia</span>
          </label>
          <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
            <input id="menu-bestseller-input" type="checkbox" class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
            <span class="font-label text-label-lg text-light-on-surface">Tandai Best Seller</span>
          </label>
        </div>

        <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm">
          <button id="cancel-modal-btn" type="button" class="px-gutter-lg py-2.5 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-high">Batal</button>
          <button type="submit" class="px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">Simpan Menu</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@section('scripts')
  <script>
    (function () {
      const store = window.NubekStore;
      const esc = store.escapeHtml;
      const resolveImage = window.nubekResolveImage;

      const filterSelect = document.getElementById('filter-category');
      const tbody = document.getElementById('menu-table-body');
      const modal = document.getElementById('menu-modal');
      const modalTitle = document.getElementById('modal-title');
      const menuForm = document.getElementById('menu-form');
      const editIdInput = document.getElementById('menu-edit-id');
      const imgSelect = document.getElementById('menu-image-select');
      const nameInput = document.getElementById('menu-name-input');
      const priceInput = document.getElementById('menu-price-input');
      const catInput = document.getElementById('menu-category-input');
      const descInput = document.getElementById('menu-desc-input');
      const availInput = document.getElementById('menu-available-input');
      const bestInput = document.getElementById('menu-bestseller-input');
      const defaultImage = imgSelect.options[0].value;

      function populateCategorySelects() {
        const st = store.getState();
        filterSelect.innerHTML = '<option value="all">Semua Kategori</option>' +
          st.categories.map((c) => `<option value="${esc(c.name)}">${esc(c.name)}</option>`).join('');
        catInput.innerHTML = st.categories.map((c) => `<option value="${esc(c.name)}">${esc(c.name)}</option>`).join('');
      }

      function renderTable() {
        const st = store.getState();
        const catFilter = filterSelect.value || 'all';
        const rows = st.menu.filter((m) => catFilter === 'all' || m.category === catFilter);

        tbody.innerHTML = rows.length === 0
          ? `<tr><td colspan="5" class="py-8 text-center font-body text-body-md text-light-on-surface-variant">Tidak ada menu pada kategori ini.</td></tr>`
          : rows.map((m) => {
            const availBadge = m.available
              ? 'bg-light-secondary-container text-light-on-secondary-container'
              : 'bg-light-error-container text-light-on-error-container';
            const dotCls = m.available ? 'bg-light-secondary' : 'bg-light-error';
            const availLabel = m.available ? 'Tersedia' : 'Habis';
            const thumbHtml = m.image
              ? `<img src="${esc(resolveImage(m.image))}" alt="${esc(m.name)}" class="w-12 h-12 rounded-md object-cover border border-light-outline-variant shrink-0 ${m.available ? '' : 'grayscale'}">`
              : `<span class="w-12 h-12 rounded-md bg-light-surface-container border border-light-outline-variant flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px] text-light-on-surface-variant" aria-hidden="true">restaurant_menu</span></span>`;
            return `
              <tr class="hover:bg-light-surface-container-low transition-colors">
                <td class="py-3.5 px-gutter-lg min-w-[260px]">
                  <div class="flex items-center gap-gutter-md">
                    ${thumbHtml}
                    <div class="flex flex-col gap-0.5">
                      <div class="flex items-center gap-gutter-xs flex-wrap">
                        <span class="font-title text-title-md text-light-on-surface">${esc(m.name)}</span>
                        ${m.bestSeller ? '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm whitespace-nowrap shrink-0">Best Seller</span>' : ''}
                      </div>
                      <span class="font-body text-body-sm text-light-on-surface-variant">${esc(m.description || '')}</span>
                    </div>
                  </div>
                </td>
                <td class="py-3.5 px-gutter-md font-body text-body-sm text-light-on-surface whitespace-nowrap">${esc(m.category)}</td>
                <td class="py-3.5 px-gutter-md font-mono text-mono-md text-light-on-surface tabular-nums whitespace-nowrap">${esc(store.formatRupiah(m.price))}</td>
                <td class="py-3.5 px-gutter-md whitespace-nowrap">
                  <button type="button" data-action="toggle-stock" data-id="${m.id}" role="switch" aria-checked="${m.available}" class="inline-flex items-center gap-gutter-xs px-3 py-1 rounded-full ${availBadge} font-label text-label-sm whitespace-nowrap">
                    <span class="w-2 h-2 rounded-full ${dotCls}"></span>
                    <span>${availLabel}</span>
                  </button>
                </td>
                <td class="py-3.5 px-gutter-lg text-right">
                  <div class="inline-flex items-center gap-gutter-xs">
                    <button type="button" data-action="edit" data-id="${m.id}" class="px-3 py-1.5 rounded-full bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high font-label text-label-sm">Edit</button>
                    <button type="button" data-action="delete" data-id="${m.id}" class="px-3 py-1.5 rounded-full bg-light-error-container text-light-on-error-container hover:opacity-90 font-label text-label-sm">Hapus</button>
                  </div>
                </td>
              </tr>
            `;
          }).join('');
      }

      function openModal(item) {
        if (item) {
          modalTitle.textContent = 'Edit Menu';
          editIdInput.value = String(item.id);
          const resolvedImg = item.image ? resolveImage(item.image) : '';
          imgSelect.value = resolvedImg;
          if (imgSelect.value !== resolvedImg) imgSelect.value = defaultImage;
          nameInput.value = item.name;
          priceInput.value = String(item.price);
          catInput.value = item.category;
          descInput.value = item.description || '';
          availInput.checked = !!item.available;
          bestInput.checked = !!item.bestSeller;
        } else {
          modalTitle.textContent = 'Tambah Menu Baru';
          menuForm.reset();
          editIdInput.value = '';
          availInput.checked = true;
        }
        modal.classList.remove('hidden');
        nameInput.focus();
      }

      function closeModal() {
        modal.classList.add('hidden');
      }

      document.getElementById('open-add-modal-btn').addEventListener('click', () => openModal(null));
      document.getElementById('close-modal-btn').addEventListener('click', closeModal);
      document.getElementById('cancel-modal-btn').addEventListener('click', closeModal);
      modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

      tbody.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;
        const id = Number(btn.dataset.id);
        const action = btn.dataset.action;
        const st = store.getState();
        const idx = st.menu.findIndex((m) => m.id === id);
        if (idx === -1) return;

        if (action === 'toggle-stock') {
          st.menu[idx].available = !st.menu[idx].available;
          store.saveState(st);
          renderTable();
        } else if (action === 'edit') {
          openModal(st.menu[idx]);
        } else if (action === 'delete') {
          if (!window.confirm(`Hapus menu "${st.menu[idx].name}"?`)) return;
          st.menu.splice(idx, 1);
          store.saveState(st);
          renderTable();
        }
      });

      menuForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = nameInput.value.trim();
        const price = Number(priceInput.value) || 0;
        if (!name || price <= 0) return;

        const st = store.getState();
        const editId = editIdInput.value ? Number(editIdInput.value) : null;
        const payload = {
          name: name,
          category: catInput.value,
          price: price,
          description: descInput.value.trim(),
          image: imgSelect.value,
          available: availInput.checked,
          bestSeller: bestInput.checked
        };

        if (editId !== null) {
          const item = st.menu.find((m) => m.id === editId);
          if (item) Object.assign(item, payload);
        } else {
          const nextId = st.menu.reduce((max, m) => Math.max(max, m.id), 0) + 1;
          st.menu.push(Object.assign({ id: nextId }, payload));
        }

        store.saveState(st);
        closeModal();
        renderTable();
      });

      filterSelect.addEventListener('change', renderTable);
      populateCategorySelects();
      renderTable();
    })();
  </script>
@endsection
