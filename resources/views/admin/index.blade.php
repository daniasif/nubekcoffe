@extends('layouts.app')

@section('title', 'Admin panel — Nubek Coffee')
@section('view', 'admin')

@section('content')
<section class="view admin">
    <div class="wrap">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <h2>Admin panel</h2>
            <button class="btn alt sm" id="logout2">Sign out</button>
        </div>
        <p class="hint">Demo UI. The final version connects to the database.</p>
        <div class="stats" id="stats"></div>
        <div class="atabs">
            <button class="on" data-t="pr">Reservations &amp; info</button>
            <button data-t="pm">Menu</button>
        </div>
        <div class="aside">
            <div id="pm" class="ap">
                <h3>Menu availability</h3>
                <p class="hint">The Photo button marks items that have a photo (final version: image upload).</p>
                <div id="amenu"></div>
            </div>
            <div id="pr" class="ap on">
                <h3>Incoming reservations</h3>
                <div id="ares"></div>
                <h3 style="margin-top:26px">Operating info</h3>
                <form class="form" id="aform" style="border-color:var(--ink)">
                    <label>WhatsApp number<input id="awa" inputmode="tel"></label>
                    <label>Nubek story (shown on the home page)<textarea id="astory" rows="3"></textarea></label>
                    <label>Special closure date<input type="date" id="aclose"></label>
                    <button class="btn" type="submit">Save</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
