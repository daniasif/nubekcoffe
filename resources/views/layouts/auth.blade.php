<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Akun Member — Nubek Coffee')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;500;700;800&family=Schoolbell&family=Source+Code+Pro:wght@600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/nubek.css') }}">
</head>
<body>
    <header class="auth-topbar">
        <div class="container auth-topbar__inner">
            <a href="{{ route('home') }}" class="brand-link" aria-label="Beranda Nubek Coffee">
                <img src="{{ asset('images/nubek-logo.png') }}" alt="Logo Nubek Coffee" class="brand-logo">
                <span class="brand-sub">sanur kaja</span>
            </a>

            <a href="{{ route('home') }}#reviews" class="auth-top-back">
                <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Website</span>
            </a>
        </div>
    </header>

    <main class="auth-page">
        <div class="auth-shell">
            <aside class="auth-showcase" aria-label="Identitas Nubek Coffee">
                <div class="auth-showcase__top">
                    <div class="auth-sticker-logo">
                        <img src="{{ asset('images/nubek-logo.png') }}" alt="Nubek Coffee" class="brand-logo">
                    </div>

                    <p class="auth-showcase__eyebrow">your cozy corner in sanur kaja</p>
                    <h2 class="auth-showcase__title">@yield('showcase_title', 'Nubek Coffee Sanur Kaja')</h2>
                </div>

                <div class="auth-showcase__meta">
                    <div class="auth-meta-pill">
                        <span class="material-symbols-outlined" aria-hidden="true">location_on</span>
                        <span>Gg. Sari Bunga No.7, Sanur Kaja, Bali</span>
                    </div>
                    <div class="auth-meta-pill">
                        <span class="material-symbols-outlined" aria-hidden="true">schedule</span>
                        <span>Selasa – Minggu • 08:00 – 22:00 WITA</span>
                    </div>
                </div>
            </aside>

            <section class="auth-panel" aria-label="@yield('panel_label', 'Formulir Akun')">
                <nav class="auth-tabs" aria-label="Pilih Masuk atau Daftar">
                    <a href="{{ route('login') }}" class="auth-tab {{ request()->routeIs('login') ? 'is-active' : '' }}">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="auth-tab {{ request()->routeIs('register') ? 'is-active' : '' }}">
                        Daftar Akun
                    </a>
                </nav>

                @yield('content')
            </section>
        </div>
    </main>

    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.password-toggle').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const input = document.getElementById(btn.dataset.toggleTarget);
                    const icon = btn.querySelector('.material-symbols-outlined');
                    if (!input || !icon) {
                        return;
                    }
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    icon.textContent = isPassword ? 'visibility_off' : 'visibility';
                    btn.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
                });
            });
        });
    </script>
</body>
</html>
