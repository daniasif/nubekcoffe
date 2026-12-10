@php
    /** @var array<int, array{label: string, icon: string, route: string}> $adminNavItems */
    $adminNavItems = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard'],
        ['label' => 'Kelola Menu', 'icon' => 'restaurant_menu', 'route' => 'admin.menu'],
        ['label' => 'Kategori Menu', 'icon' => 'category', 'route' => 'admin.categories'],
        ['label' => 'Reservasi', 'icon' => 'event_seat', 'route' => 'admin.reservations'],
        ['label' => 'Kelola Galeri', 'icon' => 'photo_library', 'route' => 'admin.gallery'],
        ['label' => 'Kelola Ulasan', 'icon' => 'rate_review', 'route' => 'admin.reviews'],
        ['label' => 'Pengaturan Toko', 'icon' => 'storefront', 'route' => 'admin.settings'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Nubek Coffee — Admin')</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23285A19'/%3E%3Ctext x='50%25' y='55%25' dominant-baseline='middle' text-anchor='middle' font-family='sans-serif' font-weight='800' font-size='28' fill='%23EEEBDD'%3EN%3C/text%3E%3C/svg%3E">
  <script>
    (function () {
      var loginUrl = @json(route('login'));
      var ok = false;
      try {
        var sessRaw = localStorage.getItem('nubek_coffee_session_v1');
        var sess = sessRaw ? JSON.parse(sessRaw) : null;
        if (sess && sess.role === 'admin') ok = true;
        if (!ok) {
          var demoRaw = localStorage.getItem('nubek_demo_state_v1');
          var demo = demoRaw ? JSON.parse(demoRaw) : null;
          if (demo && demo.user && demo.user.role === 'admin') {
            localStorage.setItem('nubek_coffee_session_v1', JSON.stringify(demo.user));
            ok = true;
          }
        }
      } catch (e) {}
      if (!ok) {
        try {
          sessionStorage.setItem('nubek_auth_redirect_v1', JSON.stringify({
            ret: location.pathname + location.search,
            noteMsg: 'Admin area. Sign in as admin.'
          }));
        } catch (e) {}
        location.replace(loginUrl);
      }
    })();
  </script>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script src="{{ asset('admin-ui/js/tailwind-config.js') }}"></script>
  <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;500;600;700;800&amp;family=Schoolbell&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('admin-ui/css/nubek.css') }}">
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div id="admin-backdrop" class="hidden fixed inset-0 z-40 bg-black/40 lg:hidden" aria-hidden="true"></div>
  <div class="min-h-screen flex flex-col lg:flex-row">

    <!-- Persistent Desktop Sidebar / Mobile Drawer -->
    <aside id="admin-sidebar" class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto bg-light-surface-container-low border-r border-light-outline-variant justify-between">
      <div class="p-gutter-lg flex flex-col gap-gutter-xl">
        <div class="flex items-center justify-between gap-gutter-sm">
          <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm">
            <span class="px-2.5 py-1.5 rounded-lg bg-light-primary-container text-light-on-primary font-display font-extrabold tracking-tight text-title-md leading-none shrink-0">
              NUBEK<sup class="text-[9px] ml-0.5">©</sup>
            </span>
            <span class="font-accent text-accent-sm text-light-primary-container">admin</span>
          </a>
          <button id="close-sidebar-btn" type="button" aria-label="Tutup navigasi admin" class="lg:hidden w-8 h-8 rounded-full bg-light-surface-container text-light-on-surface flex items-center justify-center">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
          </button>
        </div>

        <nav aria-label="Navigasi Admin" class="flex flex-col gap-gutter-xs">
          @foreach ($adminNavItems as $navItem)
            @php
                $isActive = request()->routeIs($navItem['route']);
            @endphp
            <a href="{{ route($navItem['route']) }}"{!! $isActive ? ' aria-current="page"' : '' !!}
               class="w-full flex items-center gap-gutter-sm px-3.5 py-2.5 rounded-lg font-label text-label-lg transition-colors duration-state-change {{ $isActive ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-on-surface' }}">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $navItem['icon'] }}</span>
              <span>{{ $navItem['label'] }}</span>
            </a>
          @endforeach
        </nav>
      </div>

      <div class="p-gutter-lg border-t border-light-outline-variant flex flex-col gap-1 bg-light-surface-container-low">
        <a href="{{ route('home') }}" class="w-full flex items-center gap-gutter-sm px-3.5 py-2 rounded-lg text-light-primary hover:bg-light-secondary-container font-label text-label-sm transition-colors">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
          <span>Lihat Beranda Publik</span>
        </a>
        <a id="admin-logout-btn" href="{{ route('login') }}" class="w-full flex items-center gap-gutter-sm px-3.5 py-2.5 rounded-lg text-light-error hover:bg-light-error-container hover:text-light-on-error-container font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
          <span>Logout</span>
        </a>
      </div>
    </aside>

    <!-- Main Content Shell -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant px-4 sm:px-gutter-lg min-h-16 sm:min-h-20 py-2.5 flex flex-wrap items-center justify-between gap-2 sm:gap-gutter-md">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <button id="open-sidebar-btn" type="button" aria-label="Buka navigasi admin" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container text-light-on-surface shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
          </button>
          <h1 class="font-headline text-xl sm:text-headline-md text-light-on-surface leading-tight truncate">@yield('heading')</h1>
        </div>

        @yield('header-actions')
      </header>

      <main class="flex-1 p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-xl @yield('main-width', 'max-w-6xl') w-full mx-auto">
        @yield('content')
      </main>
    </div>
  </div>

  <div id="admin-toast" role="status" class="hidden fixed bottom-6 right-6 z-50 px-4 py-2.5 rounded-full bg-light-on-surface text-light-surface font-label text-label-md shadow-lg"></div>

  @yield('modals')

  <script src="{{ asset('admin-ui/js/store.js') }}"></script>
  <script>
    (function () {
      const store = window.NubekStore;
      const imageBaseUrl = @json(asset('admin-ui/images'));

      /**
       * Map legacy prototype image paths (assets/images/...) to the public admin-ui folder.
       */
      window.nubekResolveImage = function (src) {
        if (!src) return '';
        if (src.startsWith('assets/images/')) {
          return imageBaseUrl + '/' + src.slice('assets/images/'.length);
        }
        return src;
      };

      store.initAdminSidebar();

      const logoutBtn = document.getElementById('admin-logout-btn');
      if (logoutBtn) {
        logoutBtn.addEventListener('click', function () {
          store.clearSession();
          try {
            const raw = localStorage.getItem('nubek_demo_state_v1');
            if (raw) {
              const demo = JSON.parse(raw);
              demo.user = null;
              localStorage.setItem('nubek_demo_state_v1', JSON.stringify(demo));
            }
          } catch (e) {}
        });
      }
    })();
  </script>
  @yield('scripts')
</body>
</html>
