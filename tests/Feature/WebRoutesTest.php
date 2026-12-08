<?php

test('public, auth, member, and admin slash routes render successfully', function (string $uri) {
    $response = $this->get($uri);

    $response->assertStatus(200);
})->with([
    'home' => '/',
    'login' => '/login',
    'register' => '/register',
    'member' => '/member',
    'admin dashboard' => '/admin',
    'admin menu' => '/admin/menu',
    'admin categories' => '/admin/categories',
    'admin reservations' => '/admin/reservations',
    'admin gallery' => '/admin/gallery',
    'admin reviews' => '/admin/reviews',
    'admin settings' => '/admin/settings',
]);

test('admin dashboard alias redirects to /admin', function () {
    $this->get('/admin/dashboard')->assertRedirect('/admin');
});
