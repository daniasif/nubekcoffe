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
        return view('home.index', ['activeSection' => 'home']);
    }

    /**
     * Display the landing page scrolled to the About section.
     */
    public function about(): View
    {
        return view('home.index', ['activeSection' => 'about']);
    }

    /**
     * Display the landing page scrolled to the Menu section.
     */
    public function menu(): View
    {
        return view('home.index', ['activeSection' => 'menu']);
    }

    /**
     * Display the landing page scrolled to the Gallery section.
     */
    public function gallery(): View
    {
        return view('home.index', ['activeSection' => 'gallery']);
    }

    /**
     * Display the landing page scrolled to the Reviews section.
     */
    public function reviews(): View
    {
        return view('home.index', ['activeSection' => 'reviews']);
    }

    /**
     * Display the landing page scrolled to the Location section.
     */
    public function location(): View
    {
        return view('home.index', ['activeSection' => 'location']);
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
     * Display the admin store settings page.
     */
    public function adminSettings(): View
    {
        return view('admin.settings');
    }

    /**
     * Display the admin reviews moderation page.
     */
    public function adminReviews(): View
    {
        return view('admin.reviews');
    }

    /**
     * Display the admin gallery manager page.
     */
    public function adminGallery(): View
    {
        return view('admin.gallery');
    }
}
