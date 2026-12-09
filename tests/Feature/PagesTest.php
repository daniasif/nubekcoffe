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

it('renders the admin dashboard page', function () {
    $response = get(route('admin.dashboard'));

    $response->assertSuccessful()
        ->assertSee('Nubek Coffee — Admin Dashboard')
        ->assertSee('admin-ui/css/nubek.css', false)
        ->assertSee('admin-ui/js/tailwind-config.js', false)
        ->assertSee('admin-ui/js/store.js', false)
        ->assertSee('Reservasi Terdekat')
        ->assertSee('Pantauan Stok Menu');
});
