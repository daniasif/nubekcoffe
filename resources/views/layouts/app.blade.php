<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Nubek Coffee')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;500;700;800&family=Schoolbell&display=swap" rel="stylesheet">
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
