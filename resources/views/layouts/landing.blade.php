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

            // Sync Story copy if admin updated it
            const storyCopy = document.getElementById('story-copy');
            if (storyCopy && cfg.story) {
                storyCopy.textContent = cfg.story;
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
            if (activeSection) {
                const target = document.getElementById(activeSection);
                if (target) {
                    setTimeout(() => {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 100);
                }
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
