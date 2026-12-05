<?php

test('home page renders landing navbar, review, location, and footer sections', function () {
    $response = $this->get('/');

    $response->assertStatus(200)
        ->assertSee('Home')
        ->assertSee('About')
        ->assertSee('Menu')
        ->assertSee('Gallery')
        ->assertSee('Book a spot')
        ->assertSee('Login Member')
        ->assertSee('Reviews')
        ->assertSee('Tulis Ulasan')
        ->assertSee(route('login'), false)
        ->assertDontSee('open-review-modal', false)
        ->assertSee('See Google Reviews')
        ->assertSee('Nadya Pratiwi')
        ->assertSee('Location')
        ->assertSee('Gg. Sari Bunga No.7, Sanur Kaja, Denpasar Selatan')
        ->assertSee('https://maps.app.goo.gl/69tnLEzPW99nGZCSA?g_st=iw', false)
        ->assertSee('maps.google.com/maps?q=', false)
        ->assertSee('images/nubek-logo.png', false)
        ->assertSee('css/nubek.css', false);
});

test('login page renders professional sign-in view and link to register', function () {
    $response = $this->get('/login');

    $response->assertStatus(200)
        ->assertSee('Masuk ke Akun')
        ->assertSee('Masuk dengan Google')
        ->assertDontSee('Booking Spot WFC')
        ->assertDontSee('Terintegrasi Admin')
        ->assertSee(route('register'), false)
        ->assertSee('images/nubek-logo.png', false);
});

test('register page renders professional sign-up view and link to login', function () {
    $response = $this->get('/register');

    $response->assertStatus(200)
        ->assertSee('Buat Akun Baru')
        ->assertSee('Daftar dengan Google')
        ->assertSee(route('login'), false)
        ->assertSee('images/nubek-logo.png', false);
});
