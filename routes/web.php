<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::view('/member', 'member.index')->name('member');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::view('/', 'admin.dashboard')->name('dashboard');
    Route::redirect('/dashboard', '/admin');
    Route::view('/menu', 'admin.menu')->name('menu');
    Route::view('/categories', 'admin.categories')->name('categories');
    Route::view('/reservations', 'admin.reservations')->name('reservations');
    Route::view('/gallery', 'admin.gallery')->name('gallery');
    Route::view('/reviews', 'admin.reviews')->name('reviews');
    Route::view('/settings', 'admin.settings')->name('settings');
});
