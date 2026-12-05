<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Display the Nubek Coffee review, location, and footer showcase views.
     */
    public function index(): View
    {
        $reviews = [
            [
                'author' => 'Nadya Pratiwi',
                'menu' => 'Uji Matcha Latte',
                'tag' => 'wfc friendly',
                'rating' => '5.0',
                'comment' => 'Tempatnya tenang banget di dalam gang, cocok buat WFC pagi-pagi sambil minum matcha latte dan croissant hangat.',
                'source' => 'Website Review',
            ],
            [
                'author' => 'Raka Mahendra',
                'menu' => 'Es Kopi Susu',
                'tag' => 'harga ramah',
                'rating' => '5.0',
                'comment' => 'Kopi susu aren-nya balance, nggak kemanisan. Area courtyard sore hari adem banget buat ngobrol santai.',
                'source' => 'Website Review',
            ],
            [
                'author' => 'Sinta Dewi',
                'menu' => 'Chicken Katsu Don',
                'tag' => 'tenang & cozy',
                'rating' => '5.0',
                'comment' => 'Hidden gem Sanur Kaja! Harga mahasiswa tapi rasanya niat banget. Colokan banyak dan Wi-Fi stabil buat meeting.',
                'source' => 'Website Review',
            ],
        ];

        $mapsConfig = config('services.google_maps');
        $encodedQuery = urlencode((string) $mapsConfig['place_query']);
        $embedKey = $mapsConfig['embed_key'] ?? null;

        $embedUrl = filled($embedKey)
            ? "https://www.google.com/maps/embed/v1/place?key={$embedKey}&q={$encodedQuery}&zoom=17"
            : "https://maps.google.com/maps?q={$encodedQuery}&t=&z=17&ie=UTF8&iwloc=&output=embed";

        $location = [
            'name' => 'Nubek Coffee',
            'address' => 'Gg. Sari Bunga No.7, Sanur Kaja, Denpasar Selatan',
            'city' => 'Kota Denpasar, Bali 80239',
            'access_note' => 'Lokasi berada di dalam gang yang tenang. Disarankan menggunakan sepeda motor untuk parkir langsung di halaman kedai, atau parkir mobil di area depan gang lalu jalan kaki 1 menit.',
            'share_url' => (string) $mapsConfig['share_url'],
            'directions_url' => (string) $mapsConfig['directions_url'],
            'embed_url' => $embedUrl,
            'hours' => [
                ['days' => 'Selasa – Jumat', 'time' => '08:00 – 22:00 WITA', 'closed' => false],
                ['days' => 'Sabtu – Minggu', 'time' => '08:00 – 23:00 WITA', 'closed' => false],
                ['days' => 'Senin', 'time' => 'Tutup (Istirahat)', 'closed' => true],
            ],
        ];

        return view('home', [
            'reviews' => $reviews,
            'location' => $location,
        ]);
    }

    /**
     * Display the view-only login page before writing a website review.
     */
    public function login(): View
    {
        return view('auth.login');
    }

    /**
     * Display the view-only sign-up / registration page.
     */
    public function register(): View
    {
        return view('auth.register');
    }
}
