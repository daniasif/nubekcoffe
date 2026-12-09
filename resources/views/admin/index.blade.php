@extends('layouts.app')

@section('title', 'Admin panel — Nubek Coffee')
@section('view', 'admin')

@section('content')
<section class="view admin ui-scope stitch-shell">
    <div class="stitch-layout">
        @include('admin.partials.sidebar', ['active' => 'index'])
        <div class="stitch-main">
            @include('admin.partials.topbar', [
                'heading' => 'Admin panel',
                'subtitle' => 'Demo UI. The final version connects to the database.',
                'previewHref' => route('home') . '#menu',
                'previewLabel' => 'Preview menu',
            ])
            <div class="stitch-body">
                <div class="stats" id="stats"></div>

                <div class="card admin-toolbar-card">
                    <div class="atabs" style="margin:0">
                        <button class="on" type="button" data-t="pr">Reservations &amp; info</button>
                        <button type="button" data-t="pm">Menu</button>
                    </div>
                </div>

                <div class="aside">
                    <div id="pm" class="ap">
                        <div class="card admin-card">
                            <div>
                                <h3>Menu availability</h3>
                                <p class="hint" style="margin:4px 0 0">The Photo button marks items that have a photo (final version: image upload).</p>
                            </div>
                            <div id="amenu"></div>
                        </div>
                    </div>

                    <div id="pr" class="ap on">
                        <div class="admin-grid">
                            <div class="card admin-card">
                                <h3>Incoming reservations</h3>
                                <div id="ares"></div>
                            </div>

                            <form class="card form admin-card" id="aform">
                                <h3>Operating info</h3>
                                <label>WhatsApp number<input id="awa" inputmode="tel"></label>
                                <label>Nubek story (shown on the home page)<textarea id="astory" rows="3"></textarea></label>
                                <label>Special closure date<input type="date" id="aclose"></label>
                                <div>
                                    <button class="btn g" type="submit">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
