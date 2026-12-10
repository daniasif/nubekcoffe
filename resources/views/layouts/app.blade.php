<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Nubek Coffee')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;500;700;800&family=Schoolbell&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/nubek.css') }}">
</head>
<body data-view="@yield('view', 'home')">
    <div class="prog" id="prog"></div>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <div class="toast" id="toast" role="status"></div>

    @yield('fab')

    <script>
        window.NUBEK_ROUTES = {
            home: @json(route('home')),
            places: @json(route('places')),
            login: @json(route('login')),
            account: @json(route('account')),
            admin: @json(route('admin')),
            adminDashboard: @json(route('admin.dashboard')),
            adminSettings: @json(route('admin.settings')),
            adminReviews: @json(route('admin.reviews')),
            adminGallery: @json(route('admin.gallery')),
        };
    </script>
    <script src="{{ asset('js/nubek.js') }}"></script>
</body>
</html>
