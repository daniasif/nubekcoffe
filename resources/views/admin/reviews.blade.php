@extends('layouts.admin')

@section('title', 'Admin — Kelola Ulasan | Nubek Coffee')
@section('heading', 'Kelola Ulasan')

@section('header-actions')
  <a href="{{ route('reviews') }}" class="shrink-0 whitespace-nowrap inline-flex items-center justify-center gap-gutter-sm px-gutter-md sm:px-gutter-lg py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-lg transition-colors duration-state-change hover:bg-light-surface-container">
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
    <span>Preview Ulasan</span>
  </a>
@endsection

@section('content')
  <!-- KPI Ringkas -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-lg" id="revStats"></div>

  <!-- Toolbar Filter & Pencarian -->
  <div class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md md:p-gutter-lg flex flex-wrap items-center justify-between gap-gutter-md">
    <div id="revFilter" class="flex flex-wrap items-center gap-2">
      <button type="button" data-rf="all" class="px-3.5 py-1.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm">Semua</button>
      <button type="button" data-rf="Tampil" class="px-3.5 py-1.5 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm hover:bg-light-secondary-container">Tampil</button>
      <button type="button" data-rf="Menunggu" class="px-3.5 py-1.5 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm hover:bg-light-secondary-container">Menunggu</button>
      <button type="button" data-rf="Disembunyikan" class="px-3.5 py-1.5 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm hover:bg-light-secondary-container">Disembunyikan</button>
    </div>

    <div class="flex flex-wrap items-center gap-2 flex-1 justify-end">
      <select id="revStarFilter" aria-label="Filter rating" class="rounded-lg border border-light-outline-variant bg-light-surface px-3 py-2 font-label text-label-sm text-light-on-surface">
        <option value="all">Semua Bintang</option>
        <option value="5">5 Bintang</option>
        <option value="4">4 Bintang</option>
        <option value="low">3 Bintang atau Kurang</option>
      </select>
      <select id="revSort" aria-label="Urutkan ulasan" class="rounded-lg border border-light-outline-variant bg-light-surface px-3 py-2 font-label text-label-sm text-light-on-surface">
        <option value="newest">Terbaru</option>
        <option value="high">Rating Tertinggi</option>
        <option value="low">Rating Terendah</option>
      </select>
      <input id="revSearch" type="search" placeholder="Cari nama, menu, atau ulasan..." aria-label="Cari ulasan" class="flex-1 min-w-[240px] rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2 font-body text-body-sm text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
    </div>
  </div>

  <!-- Daftar Ulasan -->
  <div id="revAdminList" class="flex flex-col gap-gutter-md"></div>
@endsection

@section('scripts')
  <script>
    (function () {
      const store = window.NubekStore;
      const esc = store.escapeHtml;

      let statusFilter = 'all';
      let starFilter = 'all';
      let sortBy = 'newest';
      let searchQuery = '';
      let delConfirmId = null;
      let replyOpenId = null;

      function statusBadgeCls(st) {
        if (st === 'Tampil') return 'bg-light-secondary-container text-light-on-secondary-container';
        if (st === 'Menunggu') return 'bg-amber-100 text-amber-900';
        return 'bg-light-surface-container text-light-on-surface-variant';
      }

      function renderReviews() {
        const state = store.getState();
        const reviews = state.reviews || [];

        const shownCount = reviews.filter((r) => r.status === 'Tampil').length;
        const hiddenCount = reviews.filter((r) => r.status !== 'Tampil').length;
        const avg = reviews.length
          ? (reviews.reduce((sum, r) => sum + (Number(r.rating) || 5), 0) / reviews.length).toFixed(1)
          : '0.0';

        document.getElementById('revStats').innerHTML = `
          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between">
            <div><span class="font-label text-label-sm text-light-on-surface-variant">Ditampilkan</span><p class="font-title text-headline-md font-extrabold text-light-primary tabular-nums">${shownCount}</p></div>
            <span class="material-symbols-outlined text-light-primary text-[28px]" aria-hidden="true">visibility</span>
          </article>
          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between">
            <div><span class="font-label text-label-sm text-light-on-surface-variant">Menunggu / Arsip</span><p class="font-title text-headline-md font-extrabold text-light-on-surface tabular-nums">${hiddenCount}</p></div>
            <span class="material-symbols-outlined text-light-secondary text-[28px]" aria-hidden="true">pending_actions</span>
          </article>
          <article class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between">
            <div><span class="font-label text-label-sm text-light-on-surface-variant">Rata-rata Rating</span><p class="font-title text-headline-md font-extrabold text-light-primary tabular-nums">${avg} ★</p></div>
            <span class="material-symbols-outlined text-light-primary text-[28px]" aria-hidden="true">star</span>
          </article>
        `;

        const q = searchQuery.trim().toLowerCase();
        let list = reviews.filter((r) => {
          if (statusFilter !== 'all' && r.status !== statusFilter) return false;
          const score = Number(r.rating) || 5;
          if (starFilter === '5' && score < 5) return false;
          if (starFilter === '4' && (score < 4 || score >= 5)) return false;
          if (starFilter === 'low' && score > 3) return false;
          if (q && !(String(r.name) + ' ' + String(r.menu) + ' ' + String(r.quote) + ' ' + String(r.reply || '')).toLowerCase().includes(q)) return false;
          return true;
        });

        if (sortBy === 'high') list = [...list].sort((a, b) => Number(b.rating) - Number(a.rating));
        if (sortBy === 'low') list = [...list].sort((a, b) => Number(a.rating) - Number(b.rating));

        const listEl = document.getElementById('revAdminList');
        listEl.innerHTML = list.length === 0
          ? `<div class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-8 text-center font-body text-body-md text-light-on-surface-variant">Tidak ada ulasan yang cocok dengan filter ini.</div>`
          : list.map((r) => {
              const stars = Math.max(1, Math.min(5, Math.round(Number(r.rating) || 5)));
              const isShown = r.status === 'Tampil';
              const confirming = String(delConfirmId) === String(r.id);
              const replying = String(replyOpenId) === String(r.id);
              return `
                <article class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col md:flex-row md:items-start justify-between gap-gutter-md">
                  <div class="flex-1 min-w-0 flex flex-col gap-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="font-mono text-mono-md text-light-primary font-bold">${'★'.repeat(stars)}${'☆'.repeat(5 - stars)}</span>
                      <span class="font-title text-title-md text-light-on-surface">${esc(r.name)}</span>
                      <span class="font-body text-body-sm text-light-on-surface-variant">• ${esc(r.menu)} • ${esc(r.date || '')}</span>
                      ${r.vibe ? `<span class="px-2 py-0.5 rounded-full bg-light-surface-container text-light-on-surface-variant font-accent text-accent-sm">${esc(r.vibe)}</span>` : ''}
                    </div>
                    <p class="font-body text-body-md text-light-on-surface text-pretty">“${esc(r.quote)}”</p>
                    ${r.reply ? `<div class="mt-1 pl-3 border-l-4 border-light-primary font-body text-body-sm text-light-on-surface-variant"><strong class="text-light-on-surface">Balasan Nubek:</strong> ${esc(r.reply)}</div>` : ''}
                    ${replying ? `
                      <form data-rr-form="${r.id}" class="mt-2 flex flex-wrap items-center gap-2">
                        <input type="text" name="reply" value="${esc(r.reply || '')}" placeholder="Tulis balasan singkat dari kedai..." class="flex-1 min-w-[220px] rounded-lg border border-light-outline-variant bg-light-surface px-3 py-1.5 font-body text-body-sm text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                        <button type="submit" class="px-3.5 py-1.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm">Simpan Balasan</button>
                      </form>
                    ` : ''}
                  </div>

                  <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <span class="px-3 py-1 rounded-full font-label text-label-sm ${statusBadgeCls(r.status)}">${esc(r.status)}</span>
                    <button type="button" data-rr="${r.id}" class="px-3 py-1.5 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container font-label text-label-sm">${r.reply ? 'Edit Balasan' : 'Balas'}</button>
                    <button type="button" data-rt="${r.id}" class="px-3 py-1.5 rounded-full ${isShown ? 'bg-light-surface-container text-light-on-surface' : 'bg-light-primary text-light-on-primary'} font-label text-label-sm">${isShown ? 'Sembunyikan' : 'Tampilkan'}</button>
                    <button type="button" data-rd="${r.id}" class="px-3 py-1.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-sm">${confirming ? 'Konfirmasi Hapus' : 'Hapus'}</button>
                  </div>
                </article>
              `;
            }).join('');
      }

      document.getElementById('revFilter').addEventListener('click', function (e) {
        const btn = e.target.closest('button[data-rf]');
        if (!btn) return;
        statusFilter = btn.dataset.rf;
        document.querySelectorAll('#revFilter button').forEach((b) => {
          const active = b === btn;
          b.className = active
            ? 'px-3.5 py-1.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm'
            : 'px-3.5 py-1.5 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm hover:bg-light-secondary-container';
        });
        renderReviews();
      });

      document.getElementById('revStarFilter').addEventListener('change', function () {
        starFilter = this.value;
        renderReviews();
      });
      document.getElementById('revSort').addEventListener('change', function () {
        sortBy = this.value;
        renderReviews();
      });
      document.getElementById('revSearch').addEventListener('input', function () {
        searchQuery = this.value;
        renderReviews();
      });

      const listEl = document.getElementById('revAdminList');
      listEl.addEventListener('submit', function (e) {
        const form = e.target.closest('[data-rr-form]');
        if (!form) return;
        e.preventDefault();
        const st = store.getState();
        const target = st.reviews.find((r) => String(r.id) === String(form.dataset.rrForm));
        if (target) {
          target.reply = form.elements.reply.value.trim();
          replyOpenId = null;
          store.saveState(st);
          renderReviews();
          store.showToast(target.reply ? 'Balasan disimpan' : 'Balasan dihapus');
        }
      });

      listEl.addEventListener('click', function (e) {
        const rep = e.target.closest('[data-rr]');
        if (rep) {
          const id = rep.dataset.rr;
          replyOpenId = String(replyOpenId) === String(id) ? null : id;
          delConfirmId = null;
          renderReviews();
          const inp = listEl.querySelector('input[name="reply"]');
          if (inp) inp.focus();
          return;
        }
        const tog = e.target.closest('[data-rt]');
        if (tog) {
          const st = store.getState();
          const target = st.reviews.find((r) => String(r.id) === String(tog.dataset.rt));
          if (target) {
            target.status = target.status === 'Tampil' ? 'Disembunyikan' : 'Tampil';
            delConfirmId = null;
            store.saveState(st);
            renderReviews();
            store.showToast(target.status === 'Tampil' ? 'Ulasan ditampilkan' : 'Ulasan disembunyikan');
          }
          return;
        }
        const del = e.target.closest('[data-rd]');
        if (del) {
          const id = del.dataset.rd;
          if (String(delConfirmId) !== String(id)) {
            delConfirmId = id;
            renderReviews();
            return;
          }
          delConfirmId = null;
          const st = store.getState();
          st.reviews = st.reviews.filter((r) => String(r.id) !== String(id));
          store.saveState(st);
          renderReviews();
          store.showToast('Ulasan dihapus');
        }
      });

      renderReviews();
    })();
  </script>
@endsection
