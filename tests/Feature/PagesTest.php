<?php

use function Pest\Laravel\get;

it('renders the home page with navbar, footer, and home sections', function (string $routeName, string $expectedView, string $expectedText) {
    $response = get(route($routeName));

    $response->assertSuccessful()
        ->assertSee('data-view="'.$expectedView.'"', false)
        ->assertSee('css/nubek.css', false)
        ->assertSee('js/nubek.js', false)
        ->assertSee('Tuesday–Sunday · Gg. Sari Bunga No.7')
        ->assertSee($expectedText);
})->with([
    'home' => ['home', 'home', 'Corners of Nubek'],
    'places' => ['places', 'tempat', 'Reserve a spot'],
    'login' => ['login', 'masuk', 'Your table is waiting.'],
    'account' => ['account', 'akun', 'My reservations'],
    'admin' => ['admin', 'admin', 'Admin panel'],
]);

it('renders the admin pages with the shared admin layout', function (string $routeName, string $expectedTitle, string $expectedText) {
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
        ->assertSee($expectedText);
})->with([
    'dashboard' => ['admin.dashboard', 'Nubek Coffee — Admin Dashboard', 'Pantauan Stok Menu'],
    'menu' => ['admin.menu', 'Admin — Kelola Menu', 'Daftar Menu & Harga (CRUD)'],
    'categories' => ['admin.categories', 'Admin — Kategori Menu', 'Kelola Kategori Produk'],
    'reservations' => ['admin.reservations', 'Admin — Kelola Reservasi', 'Daftar Reservasi Meja'],
]);
