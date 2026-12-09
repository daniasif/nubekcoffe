<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/places', [PageController::class, 'places'])->name('places');
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/account', [PageController::class, 'account'])->name('account');
Route::get('/admin', [PageController::class, 'admin'])->name('admin');
Route::get('/admin/settings', [PageController::class, 'adminSettings'])->name('admin.settings');
Route::get('/admin/reviews', [PageController::class, 'adminReviews'])->name('admin.reviews');
Route::get('/admin/gallery', [PageController::class, 'adminGallery'])->name('admin.gallery');
