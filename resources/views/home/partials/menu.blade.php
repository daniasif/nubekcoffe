<!-- Section 3: Katalog Menu (#menu) — Dotted-Leader Editorial List Style -->
<section id="menu" class="scroll-mt-24 py-16 md:py-20 border-b border-light-outline-variant">
    <div class="max-w-6xl mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md nubek-reveal">
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">
                Menu
            </h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">
                Harga dalam ribuan Rupiah • Status stok &amp; Best Seller diperbarui langsung dari Admin.
            </p>
        </div>

        <!-- Category Filter Pills -->
        <div id="menu-tabs-wrap" role="tablist" aria-label="Kategori Menu" class="flex flex-wrap items-center gap-gutter-sm nubek-reveal">
            <button type="button" role="tab" aria-selected="true" data-cat="all" class="menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface font-label text-label-lg transition-all duration-150 bg-transparent text-light-on-surface hover:bg-light-on-surface/10 aria-selected:bg-light-secondary aria-selected:text-light-on-secondary aria-selected:border-light-secondary aria-selected:hover:bg-light-secondary/90">
                <span>Semua</span>
            </button>
            <button type="button" role="tab" aria-selected="false" data-cat="Espresso Based" class="menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface font-label text-label-lg transition-all duration-150 bg-transparent text-light-on-surface hover:bg-light-on-surface/10 aria-selected:bg-light-secondary aria-selected:text-light-on-secondary aria-selected:border-light-secondary aria-selected:hover:bg-light-secondary/90">
                <span>Espresso Based</span>
            </button>
            <button type="button" role="tab" aria-selected="false" data-cat="Non Coffee" class="menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface font-label text-label-lg transition-all duration-150 bg-transparent text-light-on-surface hover:bg-light-on-surface/10 aria-selected:bg-light-secondary aria-selected:text-light-on-secondary aria-selected:border-light-secondary aria-selected:hover:bg-light-secondary/90">
                <span>Non Coffee</span>
            </button>
            <button type="button" role="tab" aria-selected="false" data-cat="Signature" class="menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface font-label text-label-lg transition-all duration-150 bg-transparent text-light-on-surface hover:bg-light-on-surface/10 aria-selected:bg-light-secondary aria-selected:text-light-on-secondary aria-selected:border-light-secondary aria-selected:hover:bg-light-secondary/90">
                <span>Signature</span>
            </button>
            <button type="button" role="tab" aria-selected="false" data-cat="Rice Bowl" class="menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface font-label text-label-lg transition-all duration-150 bg-transparent text-light-on-surface hover:bg-light-on-surface/10 aria-selected:bg-light-secondary aria-selected:text-light-on-secondary aria-selected:border-light-secondary aria-selected:hover:bg-light-secondary/90">
                <span>Rice Bowl</span>
            </button>
            <button type="button" role="tab" aria-selected="false" data-cat="Wok" class="menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface font-label text-label-lg transition-all duration-150 bg-transparent text-light-on-surface hover:bg-light-on-surface/10 aria-selected:bg-light-secondary aria-selected:text-light-on-secondary aria-selected:border-light-secondary aria-selected:hover:bg-light-secondary/90">
                <span>Wok</span>
            </button>
            <button type="button" role="tab" aria-selected="false" data-cat="Snack" class="menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface font-label text-label-lg transition-all duration-150 bg-transparent text-light-on-surface hover:bg-light-on-surface/10 aria-selected:bg-light-secondary aria-selected:text-light-on-secondary aria-selected:border-light-secondary aria-selected:hover:bg-light-secondary/90">
                <span>Snack</span>
            </button>
            <button type="button" role="tab" aria-selected="false" data-cat="Dessert" class="menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface font-label text-label-lg transition-all duration-150 bg-transparent text-light-on-surface hover:bg-light-on-surface/10 aria-selected:bg-light-secondary aria-selected:text-light-on-secondary aria-selected:border-light-secondary aria-selected:hover:bg-light-secondary/90">
                <span>Dessert</span>
            </button>
        </div>

        <!-- Dotted-Leader Two-Column Menu List -->
        <ul id="menu-ledger-list" class="grid grid-cols-1 md:grid-cols-2 gap-x-12 nubek-reveal">
            <li data-category="Espresso Based" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
                <img src="{{ asset('img/Espresso Based/Americano.jpg') }}" alt="Americano" class="w-11 h-11 rounded-full object-cover border-2 border-light-on-surface shrink-0">
                <div class="flex-1 min-w-0 flex items-center gap-2">
                    <span class="font-title text-title-md text-light-on-surface uppercase tracking-wide">Americano</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm shrink-0" title="Best Seller"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">workspace_premium</span>Best</span>
                    <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">23K</span>
                </div>
            </li>

            <li data-category="Signature" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
                <img src="{{ asset('img/Signature/Black Magic Woman.jpg') }}" alt="Black Magic Woman" class="w-11 h-11 rounded-full object-cover border-2 border-light-on-surface shrink-0">
                <div class="flex-1 min-w-0 flex items-center gap-2">
                    <span class="font-title text-title-md text-light-on-surface uppercase tracking-wide">Black Magic Woman</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm shrink-0" title="Best Seller"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">workspace_premium</span>Best</span>
                    <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">30K</span>
                </div>
            </li>

            <li data-category="Signature" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
                <img src="{{ asset('img/Signature/Es Kopi Susu.jpg') }}" alt="Es Kopi Susu" class="w-11 h-11 rounded-full object-cover border-2 border-light-on-surface shrink-0">
                <div class="flex-1 min-w-0 flex items-center gap-2">
                    <span class="font-title text-title-md text-light-on-surface uppercase tracking-wide">Es Kopi Susu</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm shrink-0" title="Best Seller"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">workspace_premium</span>Best</span>
                    <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">25K</span>
                </div>
            </li>

            <li data-category="Rice Bowl" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
                <img src="{{ asset('img/Rice Bowl/Beef Nubek Sauce.jpg') }}" alt="Beef Nubek Sauce" class="w-11 h-11 rounded-full object-cover border-2 border-light-on-surface shrink-0">
                <div class="flex-1 min-w-0 flex items-center gap-2">
                    <span class="font-title text-title-md text-light-on-surface uppercase tracking-wide">Beef Nubek Sauce</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm shrink-0" title="Best Seller"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">workspace_premium</span>Best</span>
                    <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">48K</span>
                </div>
            </li>

            <li data-category="Wok" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
                <div class="flex-1 min-w-0 flex items-center gap-2">
                    <span class="font-title text-title-md text-light-on-surface uppercase tracking-wide">Fried Rice</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm shrink-0" title="Best Seller"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">workspace_premium</span>Best</span>
                    <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">35K</span>
                </div>
            </li>

            <li data-category="Snack" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
                <img src="{{ asset('img/Snack/Tempe Mendoan.jpg') }}" alt="Tempe Mendoan" class="w-11 h-11 rounded-full object-cover border-2 border-light-on-surface shrink-0">
                <div class="flex-1 min-w-0 flex items-center gap-2">
                    <span class="font-title text-title-md text-light-on-surface uppercase tracking-wide">Tempe Mendoan</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm shrink-0" title="Best Seller"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">workspace_premium</span>Best</span>
                    <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">27K</span>
                </div>
            </li>
        </ul>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tabsWrap = document.getElementById('menu-tabs-wrap');
        const listEl = document.getElementById('menu-ledger-list');
        const store = window.NubekStore;
        let currentCat = 'all';

        if (store && tabsWrap && listEl) {
            const st = store.getState();
            const esc = store.escapeHtml;
            const cats = Array.isArray(st.categories) ? st.categories : [];
            const items = Array.isArray(st.menu) ? st.menu : [];

            const tabClass = 'menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface font-label text-label-lg transition-all duration-150 bg-transparent text-light-on-surface hover:bg-light-on-surface/10 aria-selected:bg-light-secondary aria-selected:text-light-on-secondary aria-selected:border-light-secondary aria-selected:hover:bg-light-secondary/90';
            tabsWrap.innerHTML = [
                `<button type="button" role="tab" aria-selected="true" data-cat="all" class="${tabClass}"><span>Semua</span></button>`,
                ...cats.map((c) => `<button type="button" role="tab" aria-selected="false" data-cat="${esc(c.name)}" class="${tabClass}"><span>${esc(c.name)}</span></button>`)
            ].join('');

            function renderLedger() {
                const filtered = currentCat === 'all' ? items : items.filter((m) => m.category === currentCat);
                listEl.innerHTML = filtered.map((m) => {
                    const soldOut = !m.available;
                    return `
                        <li data-category="${esc(m.category)}" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant ${soldOut ? 'opacity-70' : ''}">
                            ${m.image ? `<img src="${esc(m.image)}" alt="${esc(m.name)}" class="w-11 h-11 rounded-full object-cover border-2 border-light-on-surface ${soldOut ? 'grayscale' : ''} shrink-0">` : ''}
                            <div class="flex-1 min-w-0 flex items-center gap-2">
                                <span class="font-title text-title-md ${soldOut ? 'text-light-on-surface-variant line-through' : 'text-light-on-surface'} uppercase tracking-wide truncate">${esc(m.name)}</span>
                                ${m.bestSeller && !soldOut ? `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm shrink-0" title="Best Seller"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">workspace_premium</span>Best</span>` : ''}
                                ${soldOut ? `<span class="px-2 py-0.5 rounded-sm bg-light-error text-light-on-error font-label text-label-sm shrink-0">Sold out</span>` : ''}
                                <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                                <span class="font-mono text-mono-md ${soldOut ? 'text-light-on-surface-variant line-through' : 'text-light-on-surface'} tabular-nums shrink-0">${esc(store.formatShortK(m.price))}</span>
                            </div>
                        </li>
                    `;
                }).join('');
            }

            tabsWrap.addEventListener('click', (e) => {
                const tab = e.target.closest('.menu-tab');
                if (!tab) return;
                currentCat = tab.dataset.cat;
                tabsWrap.querySelectorAll('.menu-tab').forEach((t) => {
                    const active = t === tab;
                    t.setAttribute('aria-selected', String(active));
                    t.classList.toggle('bg-light-secondary', active);
                    t.classList.toggle('text-light-on-secondary', active);
                    t.classList.toggle('bg-transparent', !active);
                    t.classList.toggle('text-light-on-surface', !active);
                });
                renderLedger();
            });

            renderLedger();
        }
    });
</script>
@endpush
