<!-- Section 6: Lokasi & Jam Operasional (#location) -->
<section id="location" class="scroll-mt-24 py-16 md:py-20 bg-light-surface-container-low">
    <div class="max-w-6xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <div class="lg:col-span-6 flex flex-col gap-gutter-lg nubek-reveal">
            <div>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">
                    Location
                </h2>
                <p class="font-title text-title-lg text-light-on-surface mt-2">
                    Gg. Sari Bunga No.7, Sanur Kaja, Denpasar Selatan
                </p>
            </div>

            <!-- Info Akses Gang -->
            <div class="p-gutter-lg rounded-xl bg-light-surface-container-lowest border-2 border-dashed border-light-on-surface flex items-start gap-gutter-md">
                <span class="material-symbols-outlined text-light-primary text-[24px] shrink-0" aria-hidden="true">two_wheeler</span>
                <div class="flex flex-col gap-1">
                    <h3 class="font-title text-title-md text-light-on-surface">Catatan Akses Gang</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">
                        Lokasi berada di dalam gang yang tenang. Disarankan menggunakan sepeda motor untuk parkir langsung di halaman kedai, atau parkir mobil di area depan gang lalu jalan kaki 1 menit.
                    </p>
                </div>
            </div>

            <!-- Jam Operasional & Status WFC -->
            <div class="p-gutter-lg rounded-xl bg-light-surface-container-lowest border-2 border-light-on-surface flex flex-col gap-gutter-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 class="font-title text-title-md text-light-on-surface">Jam Operasional</h3>
                    <span id="loc-wfc-badge" class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Lega • Banyak Meja Kosong</span>
                </div>
                <dl class="divide-y divide-light-outline-variant">
                    <div class="py-2 flex items-center justify-between">
                        <dt class="font-body text-body-md text-light-on-surface">Selasa – Jumat</dt>
                        <dd id="loc-weekday" class="font-mono text-mono-md text-light-primary tabular-nums">08:00 – 22:00 WITA</dd>
                    </div>
                    <div class="py-2 flex items-center justify-between">
                        <dt class="font-body text-body-md text-light-on-surface">Sabtu – Minggu</dt>
                        <dd id="loc-weekend" class="font-mono text-mono-md text-light-primary tabular-nums">08:00 – 23:00 WITA</dd>
                    </div>
                    <div class="py-2 flex items-center justify-between">
                        <dt class="font-body text-body-md text-light-error">Senin</dt>
                        <dd class="font-label text-label-lg text-light-error">Tutup (Istirahat)</dd>
                    </div>
                </dl>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-md">
                <a href="https://maps.google.com/?q=Gg.+Sari+Bunga+No.7,+Sanur+Kaja,+Denpasar+Selatan" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg border-2 border-light-on-surface shadow-[4px_4px_0_#1A1A16] transition-transform duration-150 hover:-translate-y-0.5">
                    <span class="material-symbols-outlined text-[18px] text-light-on-primary" aria-hidden="true">map</span>
                    <span class="text-light-on-primary">Buka di Google Maps</span>
                </a>
                <a href="{{ route('places') }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-surface-container-lowest text-light-on-surface font-label text-label-lg border-2 border-light-on-surface hover:bg-light-secondary-container transition-colors duration-150">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">event_seat</span>
                    <span>Ajukan Reservasi</span>
                </a>
            </div>
        </div>

        <!-- Embedded Map Card -->
        <div class="lg:col-span-6 rounded-xl overflow-hidden border-2 border-light-on-surface shadow-[6px_6px_0_#1A1A16] bg-light-surface-container-lowest flex flex-col nubek-reveal">
            <div class="p-gutter-md bg-light-primary text-light-on-primary flex items-center justify-between border-b-2 border-light-on-surface">
                <span class="font-accent text-accent-md">peta menuju nubek coffee</span>
                <span class="font-mono text-mono-md">Sanur Kaja</span>
            </div>
            <div class="aspect-[4/3] w-full bg-light-surface-container-low relative">
                <iframe
                    title="Peta Lokasi Nubek Coffee Sanur Kaja"
                    src="https://maps.google.com/maps?q=Gg.%20Sari%20Bunga%20No.7,%20Sanur%20Kaja,%20Denpasar%20Selatan&t=&z=16&ie=UTF8&iwloc=&output=embed"
                    class="w-full h-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>
</section>
