<!-- Section 3: Katalog Menu (#menu) — Dotted-Leader Editorial List Style -->
<section id="menu" class="py-16 md:py-20 border-b border-light-outline-variant">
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
        <div role="tablist" aria-label="Kategori Menu" class="flex flex-wrap items-center gap-gutter-sm nubek-reveal">
            <button type="button" role="tab" aria-selected="true" data-cat="all" class="menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface font-label text-label-lg transition-all duration-150 bg-transparent text-light-on-surface hover:bg-light-on-surface/10 aria-selected:bg-light-secondary aria-selected:text-light-on-secondary aria-selected:border-light-secondary aria-selected:hover:bg-light-secondary/90">
                <span>Semua</span>
            </button>
            <button type="button" role="tab" aria-selected="false" data-cat="coffee" class="menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface font-label text-label-lg transition-all duration-150 bg-transparent text-light-on-surface hover:bg-light-on-surface/10 aria-selected:bg-light-secondary aria-selected:text-light-on-secondary aria-selected:border-light-secondary aria-selected:hover:bg-light-secondary/90">
                <span>Coffee</span>
            </button>
            <button type="button" role="tab" aria-selected="false" data-cat="non-coffee" class="menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface font-label text-label-lg transition-all duration-150 bg-transparent text-light-on-surface hover:bg-light-on-surface/10 aria-selected:bg-light-secondary aria-selected:text-light-on-secondary aria-selected:border-light-secondary aria-selected:hover:bg-light-secondary/90">
                <span>Non-Coffee</span>
            </button>
            <button type="button" role="tab" aria-selected="false" data-cat="pastry" class="menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface font-label text-label-lg transition-all duration-150 bg-transparent text-light-on-surface hover:bg-light-on-surface/10 aria-selected:bg-light-secondary aria-selected:text-light-on-secondary aria-selected:border-light-secondary aria-selected:hover:bg-light-secondary/90">
                <span>Pastry &amp; Snack</span>
            </button>
            <button type="button" role="tab" aria-selected="false" data-cat="main" class="menu-tab px-gutter-lg py-2 rounded-full border-2 border-light-on-surface font-label text-label-lg transition-all duration-150 bg-transparent text-light-on-surface hover:bg-light-on-surface/10 aria-selected:bg-light-secondary aria-selected:text-light-on-secondary aria-selected:border-light-secondary aria-selected:hover:bg-light-secondary/90">
                <span>Main Course</span>
            </button>
        </div>

        <!-- Dotted-Leader Two-Column Menu List -->
        <ul id="menu-ledger-list" class="grid grid-cols-1 md:grid-cols-2 gap-x-12 nubek-reveal">
            <li data-category="coffee" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBH06gUZxBGcq8KrweeezWctbPTO4ASSuNqRZAMxt7drn_WPZAJ1EUHewPP11UDAkxWaq-HhwKBJKvntpo15Kar3JBybGMke-oXPZ-cY9wIJudYZDh9GLdUSEQYoy0vca79_ISEoYLpr4QkKdE-ESP_pzrCk3u8TR11Xj-E2kD-k74moIIj1wUUXT4ChnmY2vxx5sXgBWKXcTYB_i-s64Vkc6mdPM3j3QCkpVv0JZ3FKPZZwwMP68iS" alt="Es Kopi Susu Nubek" class="w-11 h-11 rounded-full object-cover border-2 border-light-on-surface shrink-0">
                <div class="flex-1 min-w-0 flex items-center gap-2">
                    <span class="font-title text-title-md text-light-on-surface uppercase tracking-wide">Es Kopi Susu Nubek</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm shrink-0" title="Best Seller"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">workspace_premium</span>Best</span>
                    <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">25K</span>
                </div>
            </li>

            <li data-category="coffee" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
                <div class="flex-1 min-w-0 flex items-center gap-2">
                    <span class="font-title text-title-md text-light-on-surface uppercase tracking-wide">Espresso / Americano</span>
                    <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">20K</span>
                </div>
            </li>

            <li data-category="coffee" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
                <div class="flex-1 min-w-0 flex items-center gap-2">
                    <span class="font-title text-title-md text-light-on-surface uppercase tracking-wide">Cappuccino / Latte</span>
                    <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">27K</span>
                </div>
            </li>

            <li data-category="coffee" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
                <div class="flex-1 min-w-0 flex items-center gap-2">
                    <span class="font-title text-title-md text-light-on-surface-variant uppercase tracking-wide line-through">Cold Brew Citrus</span>
                    <span class="px-2 py-0.5 rounded-sm bg-light-error text-light-on-error font-label text-label-sm shrink-0">Sold out</span>
                    <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                    <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums line-through shrink-0">28K</span>
                </div>
            </li>

            <li data-category="non-coffee" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrCtlO30ce4QfJReBSD1doussgcVqb4IWIjrp8hTjpYoOVnK3oAuGeF_KXAbz7sGTP9ZR1y1wc55hnbuRHUJS5YqbvSsO0WVCFVMy01CkA91AZBdJk3NVcmVe9H88Fkkq4eohzegyPG7kof-CiWQMqPh_kA9_WnfEkeTh9iNfEACRGS6GTZi6uIdxyxgxh9-0zQ5q6toLdjqQ2OgmCTAcMQo62rjwE_HYf5y9R498Bi5dYoFg8UABEoW430BuQ" alt="Uji Matcha Latte" class="w-11 h-11 rounded-full object-cover border-2 border-light-on-surface shrink-0">
                <div class="flex-1 min-w-0 flex items-center gap-2">
                    <span class="font-title text-title-md text-light-on-surface uppercase tracking-wide">Uji Matcha Latte</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm shrink-0" title="Best Seller"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">workspace_premium</span>Best</span>
                    <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">28K</span>
                </div>
            </li>

            <li data-category="non-coffee" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
                <div class="flex-1 min-w-0 flex items-center gap-2">
                    <span class="font-title text-title-md text-light-on-surface uppercase tracking-wide">Hojicha Oat Latte</span>
                    <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">29K</span>
                </div>
            </li>

            <li data-category="pastry" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAtK0F6w51SKWtYZbE1VqKd84t29K2pcSsq6kbCWDiIuq8uQ7Xb8zniBcxjczjWoNDxOpGcGFvcR3nn4P8ngYY1jynVwN7GnIXBshqLOWfs_RqfCk9iwGES7Cfqt6_VGDEnHzSENZAcO7MT-mrfCitJeFq9yGv5-KHXS_t7nsnf6ZBN658RpxJ5XIcPoQb_Vdg6ho-r6Dg6UHTqILYYAMbKoPD_cc9U8Hy5FLPfWn0P_opIGqHfIUB42pMZFHHTL9M" alt="Butter Croissant" class="w-11 h-11 rounded-full object-cover border-2 border-light-on-surface shrink-0">
                <div class="flex-1 min-w-0 flex items-center gap-2">
                    <span class="font-title text-title-md text-light-on-surface uppercase tracking-wide">Butter Croissant</span>
                    <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">24K</span>
                </div>
            </li>

            <li data-category="main" class="menu-item flex items-center gap-3 py-4 border-b border-light-outline-variant">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrCrzAWSJn7eHDcQNU5nfpilp4KKswESlEHoi_dfhxpoiYxrSko7CmjmXMzqmdKhxa8_3tJojqm30pSnEkO9zkHdAoXbDqCLEiTMzhJjUJY4u3jHkt1fhGTQHL9LiBQtStoP4fdRfEa-nzhhKXIvi5buv--SXu7gNOQF0oTcinSxVkSqpY3gVB0-y_PjSnyfH-U8MwMtFhhbdnSzXpXpSkqvPQTK2xzXrS7BKDiKM_z2FKvLnzbLMr3YrSAA9ydbd14e" alt="Chicken Katsu Don" class="w-11 h-11 rounded-full object-cover border-2 border-light-on-surface shrink-0">
                <div class="flex-1 min-w-0 flex items-center gap-2">
                    <span class="font-title text-title-md text-light-on-surface uppercase tracking-wide">Chicken Katsu Don</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm shrink-0" title="Best Seller"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">workspace_premium</span>Best</span>
                    <span class="flex-1 border-b-2 border-dotted border-light-outline-variant"></span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">38K</span>
                </div>
            </li>
        </ul>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const menuTabs = document.querySelectorAll('.menu-tab');
        const menuItems = document.querySelectorAll('.menu-item');
        menuTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const cat = tab.dataset.cat;
                menuTabs.forEach((t) => {
                    const active = t === tab;
                    t.setAttribute('aria-selected', String(active));
                    t.classList.toggle('bg-light-secondary', active);
                    t.classList.toggle('text-light-on-secondary', active);
                    t.classList.toggle('bg-transparent', !active);
                    t.classList.toggle('text-light-on-surface', !active);
                });
                menuItems.forEach((item) => {
                    const match = cat === 'all' || item.dataset.category === cat;
                    item.classList.toggle('hidden', !match);
                });
            });
        });
    });
</script>
@endpush
