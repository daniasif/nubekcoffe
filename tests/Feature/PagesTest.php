<?php

use function Pest\Laravel\get;

it('renders the landing page and section routes with landing layout and sections', function (string $routeName, string $expectedText) {
    $response = get(route($routeName));

    $response->assertSuccessful()
        ->assertSee('css/landing.css', false)
        ->assertSee('admin-ui/js/store.js', false)
        ->assertSee('images/nubek-logo.png', false)
        ->assertSee('id="lang"', false)
        ->assertSee('data-nav-section="home"', false)
        ->assertSee('Gg. Sari Bunga No.7, Sanur Kaja')
        ->assertSee($expectedText);
})->with([
    'home' => ['home', 'Your Cozy Corner in Sanur Kaja'],
    'about' => ['about', 'Story'],
    'menu' => ['menu', 'Menu'],
    'gallery' => ['gallery', 'Gallery'],
    'reviews' => ['reviews', 'Reviews'],
    'location' => ['location', 'Location'],
]);

it('renders places, login, and customer account pages with shared app layout', function (string $routeName, string $expectedView, string $expectedText) {
    $response = get(route($routeName));

    $response->assertSuccessful()
        ->assertSee('data-view="'.$expectedView.'"', false)
        ->assertSee('css/nubek.css', false)
        ->assertSee('js/nubek.js', false)
        ->assertSee('images/nubek-logo.png', false)
        ->assertSee('id="lang"', false)
        ->assertDontSee('id="themeToggle"', false)
        ->assertSee('Tuesday–Sunday · Gg. Sari Bunga No.7, Sanur Kaja')
        ->assertSee($expectedText);
})->with([
    'places' => ['places', 'tempat', 'Reserve a spot'],
    'login' => ['login', 'masuk', 'Your table is waiting.'],
    'account' => ['account', 'akun', 'My reservations'],
]);

it('redirects base /admin to the unified admin dashboard', function () {
    get(route('admin'))->assertRedirect(route('admin.dashboard'));
});

it('renders all 7 admin pages with the unified shared admin sidebar', function (string $routeName, string $expectedTitle, string $expectedText) {
    $response = get(route($routeName));

    $response->assertSuccessful()
        ->assertSee('<title>'.$expectedTitle.'</title>', false)
        ->assertSee('admin-ui/css/nubek.css', false)
        ->assertSee('admin-ui/js/tailwind-config.js', false)
        ->assertSee('admin-ui/js/store.js', false)
        ->assertSee('href="'.route($routeName).'" aria-current="page"', false)
        ->assertSee(route('admin.dashboard'), false)
        ->assertSee(route('admin.menu'), false)
        ->assertSee(route('admin.categories'), false)
        ->assertSee(route('admin.reservations'), false)
        ->assertSee(route('admin.gallery'), false)
        ->assertSee(route('admin.reviews'), false)
        ->assertSee(route('admin.settings'), false)
        ->assertSee($expectedText);
})->with([
    'dashboard' => ['admin.dashboard', 'Nubek Coffee — Admin Dashboard', 'Pantauan Stok Menu'],
    'menu' => ['admin.menu', 'Admin — Kelola Menu', 'Daftar Menu & Harga (CRUD)'],
    'categories' => ['admin.categories', 'Admin — Kategori Menu', 'Kelola Kategori Produk'],
    'reservations' => ['admin.reservations', 'Admin — Kelola Reservasi', 'Daftar Reservasi Meja'],
    'gallery' => ['admin.gallery', 'Admin — Kelola Galeri | Nubek Coffee', 'Tambah Foto Galeri'],
    'reviews' => ['admin.reviews', 'Admin — Kelola Ulasan | Nubek Coffee', 'Semua Bintang'],
    'settings' => ['admin.settings', 'Admin — Pengaturan Toko | Nubek Coffee', 'Pratinjau Info Kedai'],
]);
