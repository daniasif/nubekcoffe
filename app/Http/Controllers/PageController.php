<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    /**
     * Display the Nubek Coffee home page.
     */
    public function home(): View
    {
        return view('home.index');
    }

    /**
     * Display the spaces and reservation page.
     */
    public function places(): View
    {
        return view('places.index');
    }

    /**
     * Display the sign-in and registration page.
     */
    public function login(): View
    {
        return view('auth.login');
    }

    /**
     * Display the customer account and reservations page.
     */
    public function account(): View
    {
        return view('account.index');
    }

    /**
     * Display the admin panel page.
     */
    public function admin(): View
    {
        return view('admin.index');
    }

    /**
     * Display the Nubek Coffee admin dashboard page.
     */
    public function adminDashboard(): View
    {
        return view('admin.dashboard');
    }

    /**
     * Display the admin menu management page.
     */
    public function adminMenu(): View
    {
        return view('admin.menu');
    }

    /**
     * Display the admin menu category management page.
     */
    public function adminCategories(): View
    {
        return view('admin.categories');
    }

    /**
     * Display the admin reservation management page.
     */
    public function adminReservations(): View
    {
        return view('admin.reservations');
    }
}
