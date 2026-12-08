@php
    $navItems = [
        ['key' => 'dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard'],
        ['key' => 'menu', 'route' => 'admin.menu', 'icon' => 'restaurant_menu', 'label' => 'Kelola Menu'],
        ['key' => 'categories', 'route' => 'admin.categories', 'icon' => 'category', 'label' => 'Kategori Menu'],
        ['key' => 'reservations', 'route' => 'admin.reservations', 'icon' => 'event_seat', 'label' => 'Reservasi'],
        ['key' => 'gallery', 'route' => 'admin.gallery', 'icon' => 'photo_library', 'label' => 'Kelola Galeri'],
        ['key' => 'reviews', 'route' => 'admin.reviews', 'icon' => 'rate_review', 'label' => 'Kelola Ulasan'],
        ['key' => 'settings', 'route' => 'admin.settings', 'icon' => 'storefront', 'label' => 'Pengaturan Toko'],
    ];
@endphp

<aside id="admin-sidebar" class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 min-h-screen bg-light-surface-container-low border-r border-light-outline-variant justify-between">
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
      @foreach ($navItems as $item)
        @php $isActive = ($active ?? '') === $item['key']; @endphp
        <a
          href="{{ route($item['route']) }}"
          @if ($isActive) aria-current="page" @endif
          class="w-full flex items-center gap-gutter-sm px-3.5 py-2.5 rounded-lg {{ $isActive ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-on-surface' }} font-label text-label-lg transition-colors duration-state-change"
        >
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
          <span>{{ $item['label'] }}</span>
        </a>
      @endforeach
    </nav>
  </div>

  <div class="p-gutter-lg border-t border-light-outline-variant flex flex-col gap-1">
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
