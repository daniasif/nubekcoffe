<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Nubek Coffee — Your Cozy Corner in Sanur Kaja')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;500;700;800&family=Schoolbell&family=Source+Code+Pro:wght@600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script src="{{ asset('admin-ui/js/tailwind-config.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-light-secondary-container selection:text-light-on-secondary-container">
    <div class="min-h-screen flex flex-col">
        @include('partials.landing-navbar')

        <main class="flex-1">
            @yield('content')
        </main>

        @include('partials.landing-footer')
    </div>

    @include('partials.chatbot')

    <script src="{{ asset('admin-ui/js/store.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const store = window.NubekStore;
            const state = store.getState();
            const esc = store.escapeHtml;
            const cfg = state.settings || {};

            // Sync account button in navbar with logged-in session
            const sess = store.getSession();
            const navAcc = document.getElementById('landing-nav-acc');
            const navAccMob = document.getElementById('landing-nav-acc-mob');
            if (sess && navAcc) {
                const targetHref = sess.role === 'admin' ? @json(route('admin.dashboard')) : @json(route('account'));
                navAcc.href = targetHref;
                navAcc.title = sess.name + ' (' + sess.role + ')';
                navAcc.classList.remove('bg-light-surface-container-lowest', 'text-light-on-surface');
                navAcc.classList.add('bg-light-primary', 'text-light-on-primary');
                navAcc.innerHTML = `<span class="font-label text-label-sm font-bold">${esc(store.getInitials(sess.name))}</span>`;
                if (navAccMob) {
                    navAccMob.href = targetHref;
                    navAccMob.querySelector('span').textContent = sess.role === 'admin' ? 'Admin Dashboard' : 'Akun Saya (' + sess.name + ')';
                }
            }

            // Sync Hero hours & WA link from NubekStore
            const heroBadge = document.getElementById('hero-open-badge');
            const heroWa = document.getElementById('hero-wa-btn');
            if (heroBadge && cfg.weekdayHours) {
                const now = new Date();
                const closed = Array.isArray(cfg.closedDates) ? cfg.closedDates : [];
                const todayIso = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
                const openH = Number(cfg.openHour || 8);
                const closeH = Number(cfg.closeHour || 22);
                const isOpen = now.getDay() !== 1 && !closed.includes(todayIso) && now.getHours() >= openH && now.getHours() < closeH;
                heroBadge.innerHTML = `<span class="w-2.5 h-2.5 rounded-full ${isOpen ? 'bg-light-secondary-container' : 'bg-red-300'} inline-block" aria-hidden="true"></span> ${isOpen ? 'Buka Hari Ini • ' + esc(cfg.weekdayHours) : 'Tutup Sekarang • ' + esc(cfg.weekdayHours)}`;
            }
            if (heroWa && cfg.waNumber) {
                heroWa.href = 'https://wa.me/' + cfg.waNumber + '?text=' + encodeURIComponent('Halo Nubek Coffee, saya ingin tanya menu atau meja.');
            }

            // Sync Story copy if admin updated it & handle "Show more" toggle
            const storyCopy = document.getElementById('story-copy');
            const storyToggle = document.getElementById('story-toggle');
            if (storyCopy && cfg.story) {
                storyCopy.textContent = cfg.story;
            }

            let storyExpanded = false;
            function updateStoryClampUi() {
                if (!storyCopy || !storyToggle) return;
                const moreLabel = storyToggle.querySelector('[data-story-more]');
                const lessLabel = storyToggle.querySelector('[data-story-less]');
                const icon = storyToggle.querySelector('[data-story-icon]');

                if (storyExpanded) {
                    storyCopy.classList.remove('line-clamp-3');
                    storyToggle.classList.remove('hidden');
                    storyToggle.setAttribute('aria-expanded', 'true');
                    if (moreLabel) moreLabel.classList.add('hidden');
                    if (lessLabel) lessLabel.classList.remove('hidden');
                    if (icon) icon.classList.add('rotate-180');
                    return;
                }

                storyCopy.classList.add('line-clamp-3');
                storyToggle.setAttribute('aria-expanded', 'false');
                if (moreLabel) moreLabel.classList.remove('hidden');
                if (lessLabel) lessLabel.classList.add('hidden');
                if (icon) icon.classList.remove('rotate-180');

                const hasOverflow = storyCopy.scrollHeight > storyCopy.clientHeight + 1;
                storyToggle.classList.toggle('hidden', !hasOverflow);
            }

            if (storyToggle && storyCopy) {
                storyToggle.addEventListener('click', () => {
                    storyExpanded = !storyExpanded;
                    updateStoryClampUi();
                });
                updateStoryClampUi();
                window.addEventListener('resize', updateStoryClampUi);
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(updateStoryClampUi);
                }
            }

            // Sync Location hours, WFC live status & IG
            const locWeekday = document.getElementById('loc-weekday');
            const locWeekend = document.getElementById('loc-weekend');
            const locWfc = document.getElementById('loc-wfc-badge');
            const footerIgText = document.getElementById('footer-ig-text');
            const footerIgLink = document.getElementById('footer-ig-link');
            if (locWeekday && cfg.weekdayHours) locWeekday.textContent = cfg.weekdayHours;
            if (locWeekend && cfg.weekendHours) locWeekend.textContent = cfg.weekendHours;
            if (locWfc && cfg.wfcStatus) locWfc.textContent = cfg.wfcStatus;
            if (cfg.igHandle) {
                if (footerIgText) footerIgText.textContent = cfg.igHandle;
                if (footerIgLink) footerIgLink.href = 'https://instagram.com/' + cfg.igHandle.replace(/^@/, '');
            }

            // Sync Published Reviews
            const revGrid = document.getElementById('reviews-grid');
            const pubRevs = (state.reviews || []).filter((r) => r.status === 'Tampil');
            if (revGrid && pubRevs.length > 0) {
                revGrid.innerHTML = pubRevs.slice(0, 6).map((r) => `
                    <article class="p-gutter-lg rounded-xl bg-light-surface-container-lowest border-2 border-light-on-surface shadow-[4px_4px_0_#1A1A16] flex flex-col justify-between gap-gutter-md h-full transition-transform duration-150 hover:-translate-y-0.5">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center gap-1 font-mono text-mono-md text-light-primary">
                                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>${esc(r.rating || '5.0')}
                                </span>
                                ${r.vibe ? `<span class="font-accent text-accent-sm text-light-primary">${esc(r.vibe)}</span>` : ''}
                            </div>
                            <p class="font-body text-body-md text-light-on-surface text-pretty">“${esc(r.quote)}”</p>
                            ${r.reply ? `<div class="pl-3 border-l-2 border-light-primary font-body text-body-sm text-light-on-surface-variant"><strong>Nubek:</strong> ${esc(r.reply)}</div>` : ''}
                        </div>
                        <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
                            <span class="font-title text-title-md text-light-on-surface">${esc(r.name)}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">${esc(r.menu)}</span>
                        </footer>
                    </article>
                `).join('');
            }

            // Scroll reveal animation
            const revealEls = document.querySelectorAll('.nubek-reveal');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

                revealEls.forEach((el) => observer.observe(el));
            } else {
                revealEls.forEach((el) => el.classList.add('is-visible'));
            }

            // Smooth-scroll to active section (/about, /menu, /gallery, /reviews, /location)
            const activeSection = @json($activeSection ?? null);
            let spyLockUntil = 0;
            if (activeSection) {
                spyLockUntil = Date.now() + 1200;
                const target = document.getElementById(activeSection);
                if (target) {
                    setTimeout(() => {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 100);
                }
            }

            // Scroll-spy active section in Landing Navbar (integrated from Dania's update)
            const headerEl = document.querySelector('header[data-active-section]');
            if (headerEl) {
                const spyLinks = document.querySelectorAll('[data-nav-section]');
                const setActiveLink = (section) => {
                    spyLinks.forEach((link) => {
                        const isMatch = link.dataset.navSection === section;
                        link.classList.toggle('text-light-on-surface', isMatch);
                        link.classList.toggle('underline', isMatch);
                        link.classList.toggle('decoration-2', isMatch);
                        link.classList.toggle('underline-offset-4', isMatch);
                        link.classList.toggle('text-light-on-surface-variant', !isMatch);
                        if (isMatch) link.setAttribute('aria-current', 'page');
                        else link.removeAttribute('aria-current');
                    });
                };

                setActiveLink(headerEl.dataset.activeSection || 'home');

                const spySections = ['home', 'about', 'menu', 'gallery', 'reviews', 'location']
                    .map((id) => document.getElementById(id))
                    .filter(Boolean);

                const updateSpyByScroll = () => {
                    if (Date.now() < spyLockUntil || !spySections.length) return;
                    const atBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 48;
                    if (atBottom) {
                        setActiveLink(spySections[spySections.length - 1].id);
                        return;
                    }
                    const threshold = Math.max(180, window.innerHeight * 0.42);
                    let currentId = spySections[0].id;
                    for (const sec of spySections) {
                        if (sec.getBoundingClientRect().top <= threshold) {
                            currentId = sec.id;
                        }
                    }
                    setActiveLink(currentId);
                };

                let spyTicking = false;
                window.addEventListener('scroll', () => {
                    if (!spyTicking) {
                        spyTicking = true;
                        requestAnimationFrame(() => {
                            updateSpyByScroll();
                            spyTicking = false;
                        });
                    }
                }, { passive: true });
            }

            // Shared EN/ID Language Toggle synced across Landing & Public pages
            const LANG_KEY = 'nubek_lang_v1';
            const langBtn = document.getElementById('lang');
            let currentLang = 'id';
            try {
                const savedLang = localStorage.getItem(LANG_KEY);
                if (savedLang === 'en' || savedLang === 'id') {
                    currentLang = savedLang;
                } else {
                    const demoSaved = JSON.parse(localStorage.getItem('nubek_demo_state_v1') || '{}');
                    if (demoSaved && (demoSaved.lang === 'en' || demoSaved.lang === 'id')) {
                        currentLang = demoSaved.lang;
                    }
                }
            } catch (e) {}

            const LANDING_EN = {
                'Kedai kopi rumahan di dalam gang tenang Denpasar Selatan. Tempat pas buat WFC, nugas santai, atau ngopi sore tanpa bising jalan raya.': 'A home-style coffee shop tucked in a quiet South Denpasar alley. Made for WFC, calm study sessions, or afternoon coffee away from traffic.',
                'Lihat Menu': 'See Menu',
                'Hubungi Kami': 'Contact Us',
                'wfc-ready!': 'wfc-ready!',
                'Wi-Fi stabil & colokan di tiap meja': 'Fast Wi-Fi & power outlets at every table',
                'mulai 20K aja': 'starts at 20K',
                'kopi, matcha & pastry fresh': 'fresh coffee, matcha & pastry',
                'wfc-friendly • Gg. Sari Bunga No.7, Sanur Kaja • buka selasa–minggu (08:00–22:00) • kopi & matcha fresh • harga ramah di kantong •': 'wfc-friendly • Gg. Sari Bunga No.7, Sanur Kaja • open tue–sun (08:00–22:00) • fresh coffee & matcha • wallet-friendly prices •',
                'Didirikan pada 21 Desember 2019 di Jalan Hang Tuah No.63, nama "Nubek" diambil dari kata "kebun" yang dibalik—mengusung konsep kedai kopi bernuansa kebun di tengah kota dengan rumah sederhana yang sejuk dan segar. Dipilih di tengah meningkatnya permintaan kopi, Nubek Coffee hadir membawa karakter unik di Denpasar.': 'Founded on December 21, 2019 at Jalan Hang Tuah No.63, the name "Nubek" comes from "kebun" (garden) spelled backwards—bringing a garden-style coffee shop to the city in a humble, cool, and refreshing home. Born from rising coffee demand, Nubek Coffee offers a distinct character in Denpasar.',
                'Baca selengkapnya': 'Read more',
                'Tampilkan lebih sedikit': 'Show less',
                'Harga Ramah di Kantong': 'Wallet-Friendly Prices',
                'Racikan kopi susu aren, matcha premium, dan rice bowl harian mulai Rp 20.000 tanpa biaya tambahan tersembunyi.': 'Palm sugar iced coffee, premium matcha, and daily rice bowls starting from Rp 20,000 with zero hidden fees.',
                'Suasana Tenang untuk WFC': 'Calm Atmosphere for WFC',
                'Masuk gang membuat suara lalu lintas hilang. Tersedia ruang indoor ber-AC, meja kayu luas, dan courtyard rindang.': 'Tucked inside a quiet alley away from traffic. Featuring an air-conditioned room, wide wooden tables, and a shaded courtyard.',
                'Kopi & Makanan Fresh': 'Fresh Coffee & Food',
                'Biji kopi house-blend diseduh segar per pesanan, ditemani croissant hangat dan rice bowl rumahan yang dimasak saat dipesan.': 'House-blend beans brewed fresh to order, paired with warm croissants and home-cooked rice bowls made fresh.',
                'Semua': 'All',
                'Lihat Google Reviews': 'See Google Reviews',
                'Tulis Ulasan': 'Write a Review',
                'Catatan Akses Gang': 'Alley Access Note',
                'Lokasi berada di dalam gang yang tenang. Disarankan menggunakan sepeda motor untuk parkir langsung di halaman kedai, atau parkir mobil di area depan gang lalu jalan kaki 1 menit.': 'Located inside a peaceful alley. Motorbikes can park right in our yard; cars can park near the alley entrance for a 1-minute walk.',
                'Jam Operasional': 'Opening Hours',
                'Lega • Banyak Meja Kosong': 'Plenty of seats • Many spots free',
                'Cukup Ramai • Masih Ada Spot': 'Moderately busy • Spots available',
                'Penuh • Hubungi WA': 'Full • Contact WhatsApp',
                'Selasa – Jumat': 'Tuesday – Friday',
                'Sabtu – Minggu': 'Saturday – Sunday',
                'Senin': 'Monday',
                'Tutup (Istirahat)': 'Closed (Rest Day)',
                'Buka di Google Maps': 'Open in Google Maps',
                'Ajukan Reservasi': 'Book a Spot',
                'peta menuju nubek coffee': 'map to nubek coffee',
                'Jelajahi': 'Explore',
                'Ikuti Kami': 'Follow Us',
                'Tanya Nubek': 'Ask Nubek',
                'Menu Best Seller': 'Best Sellers',
                'Arah Reservasi': 'Booking Guide',
                'Jam & Lokasi': 'Hours & Location',
                'Harga dalam ribuan Rupiah • Status stok & Best Seller diperbarui langsung dari Admin.': 'Prices in thousands of Rupiah • Stock status & Best Sellers updated live from Admin.',
                'Sudut-sudut cozy untuk WFC dan racikan harian di Nubek Coffee.': 'Cozy corners for WFC and daily brews at Nubek Coffee.',
                'Cerita jujur dari teman-teman yang sudah mampir ngopi & WFC di Sanur Kaja.': 'Honest stories from friends who stopped by for coffee & WFC in Sanur Kaja.',
                'Login / Akun': 'Login / Account',
            };
            const LANDING_ID = {
                'Home': 'Beranda',
                'About': 'Tentang',
                'Gallery': 'Galeri',
                'Reviews': 'Ulasan',
                'Location': 'Lokasi',
                'Book a spot': 'Pesan tempat',
                'Story': 'Cerita',
                'your cozy corner in sanur kaja': 'sudut nyamanmu di sanur kaja',
            };
            const LANDING_EN_RX = [
                [/^Buka Hari Ini\s*•\s*(.*)$/, 'Open Today • $1'],
                [/^Tutup Sekarang\s*•\s*(.*)$/, 'Closed Now • $1'],
            ];

            function translateLandingValue(trimmed, targetLang) {
                if (targetLang === 'en') {
                    if (LANDING_EN[trimmed]) return LANDING_EN[trimmed];
                    for (const [rx, rep] of LANDING_EN_RX) {
                        if (rx.test(trimmed)) return trimmed.replace(rx, rep);
                    }
                    return null;
                }
                return LANDING_ID[trimmed] || null;
            }

            function applyLandingLang(targetLang) {
                const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
                let node;
                while ((node = walker.nextNode())) {
                    const parentName = node.parentNode ? node.parentNode.nodeName : '';
                    if (/^(SCRIPT|STYLE)$/.test(parentName)) continue;
                    if (node.__origVal === undefined) {
                        node.__origVal = node.nodeValue;
                    }
                    const base = node.__origVal;
                    const trimmed = base.trim();
                    if (!trimmed) continue;

                    const mapped = translateLandingValue(trimmed, targetLang);
                    node.nodeValue = mapped ? base.replace(trimmed, () => mapped) : base;
                }
                const chatSub = document.getElementById('chatbot-subtitle');
                if (chatSub) {
                    chatSub.textContent = targetLang === 'en' ? 'Online • Menu & Reservations' : 'Online • Menu & Reservasi';
                }
                const chatWelcome = document.getElementById('chatbot-welcome');
                if (chatWelcome) {
                    chatWelcome.innerHTML = targetLang === 'en'
                        ? 'Hi! Welcome to <strong>Nubek Coffee</strong> ☕<br>Looking for <strong>menu</strong> picks or <strong>table booking</strong> tips for WFC?'
                        : 'Halo! Selamat datang di <strong>Nubek Coffee</strong> ☕<br>Mau tanya rekomendasi <strong>menu</strong>, atau butuh arahan <strong>reservasi meja</strong> untuk WFC?';
                }
                const chatInput = document.getElementById('chatbot-input');
                if (chatInput) {
                    chatInput.placeholder = targetLang === 'en' ? 'Ask about menu or reservations...' : 'Tanya menu atau reservasi...';
                }
                document.documentElement.lang = targetLang;
                if (langBtn) langBtn.textContent = targetLang.toUpperCase();
                updateStoryClampUi();
            }

            if (langBtn) {
                applyLandingLang(currentLang);
                langBtn.addEventListener('click', () => {
                    currentLang = currentLang === 'id' ? 'en' : 'id';
                    try {
                        localStorage.setItem(LANG_KEY, currentLang);
                        const demo = JSON.parse(localStorage.getItem('nubek_demo_state_v1') || '{}');
                        demo.lang = currentLang;
                        localStorage.setItem('nubek_demo_state_v1', JSON.stringify(demo));
                    } catch (e) {}
                    applyLandingLang(currentLang);
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
