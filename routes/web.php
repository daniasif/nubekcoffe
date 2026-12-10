<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/places', [PageController::class, 'places'])->name('places');
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/account', [PageController::class, 'account'])->name('account');
Route::get('/admin', [PageController::class, 'admin'])->name('admin');
Route::get('/admin/dashboard', [PageController::class, 'adminDashboard'])->name('admin.dashboard');
Route::get('/admin/menu', [PageController::class, 'adminMenu'])->name('admin.menu');
Route::get('/admin/categories', [PageController::class, 'adminCategories'])->name('admin.categories');
Route::get('/admin/reservations', [PageController::class, 'adminReservations'])->name('admin.reservations');
