@extends('layouts.app')

@section('title', 'Places & Reservation — Nubek Coffee')
@section('view', 'tempat')

@section('content')
<div class="view tempat">
    <div class="wrap" style="padding-bottom:40px">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <h2>Our space</h2>
            <span class="badge Confirmed" id="placesWfc">Lega • Banyak Meja Kosong</span>
        </div>
        <p style="max-width:56ch;color:var(--muted)">Cozy corners, a shared table, a quiet area and an air-conditioned room. Click a photo to choose a spot.</p>
        <div class="mosaic" id="mosaic"></div>
    </div>
    <section id="reservasi" class="dark">
        <div class="wrap">
            <h2>Reserve a spot</h2>
            <p style="max-width:56ch;opacity:.85">Pick your favorite corner, date and time. Capacity is checked hourly, so your table is safe.</p>
            <div class="rgrid">
                <div>
                    <div id="stage"></div>
                    <div class="spots" id="spots"></div>
                </div>
                <form class="form" id="rform" novalidate>
                    <label>Date<input type="date" id="rdate" required></label>
                    <div>
                        <b>Arrival time</b>
                        <div class="slots" id="slots" style="margin-top:8px"></div>
                    </div>
                    <label>
                        Guests
                        <div class="stepper">
                            <button type="button" id="gm" aria-label="Decrease">−</button>
                            <b id="gv" style="min-width:28px;text-align:center">2</b>
                            <button type="button" id="gp" aria-label="Increase">+</button>
                        </div>
                    </label>
                    <label>Notes (optional)<textarea id="rnote" rows="2" placeholder="E.g. birthday, need a power outlet"></textarea></label>
                    <div class="msg" id="rmsg" role="status"></div>
                    <p class="hint" id="authnote" style="margin:0"></p>
                    <button class="btn g" type="submit">Reserve now</button>
                    <a class="btn alt" id="wa" target="_blank" rel="noopener" href="#">Ask about parking &amp; alley access on WhatsApp</a>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
