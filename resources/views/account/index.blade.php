@extends('layouts.app')

@section('title', 'My reservations — Nubek Coffee')
@section('view', 'akun')

@section('content')
<section class="view akun ui-scope account-shell">
    <div class="wrap account-wrap">
        <div class="card account-hero">
            <div class="account-ident">
                <div class="account-avatar" id="accAvatar" aria-hidden="true">U</div>
                <div>
                    <h1>My reservations</h1>
                    <p id="accHello" class="hint" style="margin:4px 0 0"></p>
                </div>
            </div>
            <div class="account-hero-actions">
                <a class="btn g sm" href="{{ route('places') }}">Book a spot</a>
                <button class="btn alt sm" id="logout" type="button">Sign out</button>
            </div>
        </div>

        <div class="stats" id="accStats"></div>

        <div class="admin-grid">
            <div class="admin-stack">
                <div class="card admin-card">
                    <div class="admin-bar" style="margin:0">
                        <h2>Reservation history</h2>
                        <div class="atabs" id="accFilter" style="margin:0">
                            <button class="on" type="button" data-af="all">All</button>
                            <button type="button" data-af="active">Active</button>
                            <button type="button" data-af="Completed">Completed</button>
                            <button type="button" data-af="Cancelled">Cancelled</button>
                        </div>
                    </div>
                    <div id="myres"></div>
                </div>

                <form class="card form admin-card" id="accRevForm" novalidate>
                    <h2>Write a review</h2>
                    <div class="row">
                        <label for="accRevMenu">
                            <span>Menu item</span>
                            <select id="accRevMenu"></select>
                        </label>
                        <label for="accRevStar">
                            <span>Stars</span>
                            <select id="accRevStar">
                                <option value="5.0">5 ★</option>
                                <option value="4.0">4 ★</option>
                                <option value="3.0">3 ★</option>
                                <option value="2.0">2 ★</option>
                                <option value="1.0">1 ★</option>
                            </select>
                        </label>
                    </div>
                    <label for="accRevText">
                        <span>Your review</span>
                        <textarea id="accRevText" rows="3" required placeholder="Share your experience at Nubek Coffee..."></textarea>
                    </label>
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                        <button class="btn g sm" type="submit">Send review</button>
                        <span class="msg" id="accRevMsg" role="status"></span>
                    </div>
                </form>
            </div>

            <div class="admin-stack">
                <form class="card form admin-card" id="accProfileForm" novalidate>
                    <h2>Account details</h2>
                    <label for="accNameInput">
                        <span>Display name</span>
                        <input id="accNameInput" type="text" required placeholder="Your name">
                    </label>
                    <label>
                        <span>Email</span>
                        <input id="accEmailInput" type="email" readonly>
                    </label>
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                        <button class="btn g sm" type="submit">Update name</button>
                        <span class="msg" id="accMsg" role="status"></span>
                    </div>
                </form>

                <div class="card admin-card">
                    <h2>Quick links</h2>
                    <div class="account-links">
                        <a class="btn alt sm" href="{{ route('places') }}">Browse spaces</a>
                        <a class="btn alt sm" href="{{ route('menu') }}">See the menu</a>
                        <a class="btn alt sm" id="accWa" target="_blank" rel="noopener" href="#">Contact WhatsApp</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
