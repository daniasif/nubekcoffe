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

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/nubek.css') }}">
</head>
<body data-view="@yield('view')" class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-light-secondary-container selection:text-light-on-secondary-container">
    <div class="min-h-screen flex flex-col">
        @include('partials.navbar')

        <main class="flex-1">
            @yield('content')
        </main>

        @include('partials.footer')
    </div>

    @include('partials.chatbot')

    <script>

        window.NUBEK_ROUTES = {
            home: @json(route('home')),
            places: @json(route('places')),
            login: @json(route('login')),
            account: @json(route('account')),
            admin: @json(route('admin')),
            adminSettings: @json(route('admin.settings')),
            adminReviews: @json(route('admin.reviews')),
            adminGallery: @json(route('admin.gallery')),
        };

        // Scroll reveal animation
        document.addEventListener('DOMContentLoaded', () => {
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

            // Smooth-scroll to the active section
            const activeSection = @json($activeSection ?? null);

            if (activeSection) {
                const target = document.getElementById(activeSection);

                if (target) {
                    setTimeout(() => {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }, 100);
                }
            }
        });

    </script>

    <script src="{{ asset('js/nubek.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
