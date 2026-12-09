@extends('layouts.app')

@section('title', 'Admin settings — Nubek Coffee')
@section('view', 'admin')

@section('content')
<section class="view admin ui-scope stitch-shell">
    <div class="stitch-layout">
        @include('admin.partials.sidebar', ['active' => 'settings'])
        <div class="stitch-main">
            @include('admin.partials.topbar', [
                'heading' => 'Admin settings',
                'subtitle' => 'Manage WhatsApp contact, Instagram, operating hours, live seat status, and store story.',
                'previewHref' => route('home') . '#lokasi',
                'previewLabel' => 'Preview location',
            ])
            <div class="stitch-body">
                <div class="stats" id="setStats"></div>

                <div class="admin-grid">
                    <form class="card form admin-card" id="setForm" novalidate>
                        <div>
                            <h3>Store &amp; contact info</h3>
                            <p class="hint" style="margin:4px 0 0">Updates sync directly with the public home page &amp; booking hours.</p>
                        </div>

                        <label for="setWa">
                            <span>WhatsApp number</span>
                            <input id="setWa" type="tel" placeholder="081234567890 or 6281234567890" required>
                            <small class="hint" id="setWaPreview"></small>
                        </label>

                        <label for="setIg">
                            <span>Instagram</span>
                            <input id="setIg" type="text" placeholder="@nubekcoffee">
                            <small class="hint" id="setIgPreview"></small>
                        </label>

                        <div class="row">
                            <label for="setOpen">
                                <span>Opening hour</span>
                                <select id="setOpen">
                                    <option value="7">07.00</option>
                                    <option value="8">08.00</option>
                                    <option value="9">09.00</option>
                                    <option value="10">10.00</option>
                                    <option value="11">11.00</option>
                                    <option value="12">12.00</option>
                                </select>
                            </label>
                            <label for="setClose">
                                <span>Closing hour</span>
                                <select id="setClose">
                                    <option value="18">18.00</option>
                                    <option value="19">19.00</option>
                                    <option value="20">20.00</option>
                                    <option value="21">21.00</option>
                                    <option value="22">22.00</option>
                                    <option value="23">23.00</option>
                                    <option value="24">24.00</option>
                                </select>
                            </label>
                        </div>

                        <label for="setWfc">
                            <span>Live seat status</span>
                            <select id="setWfc">
                                <option value="lega">Plenty of seats</option>
                                <option value="ramai">Moderately busy</option>
                                <option value="penuh">Full</option>
                            </select>
                        </label>

                        <label for="setStory">
                            <span>Nubek story</span>
                            <textarea id="setStory" rows="4" placeholder="Leave blank to use the default story, or write a custom story..."></textarea>
                        </label>

                        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                            <button class="btn g" type="submit">Save settings</button>
                            <span class="msg" id="setMsg" role="status"></span>
                        </div>
                    </form>

                    <div class="admin-stack">
                        <div class="card admin-card">
                            <h3>Live store preview</h3>
                            <div class="live-preview" id="setLivePreview"></div>
                        </div>

                        <div class="card admin-card">
                            <h3>Special closure dates</h3>
                            <p class="hint" style="margin:0">Blocked dates cannot be selected on the reservation calendar.</p>
                            <div class="admin-inline">
                                <input id="setCloseDate" type="date" aria-label="Closure date">
                                <button class="btn g sm" id="setCloseAdd" type="button">Add closed date</button>
                            </div>
                            <div class="chips" id="setClosedList"></div>
                        </div>

                        <div class="card admin-card">
                            <h3>Reset demo data</h3>
                            <p class="hint" style="margin:0">Restore default menu flags, reservations, reviews, gallery slides, and store info stored in this browser.</p>
                            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                                <button class="btn alt sm" id="setReset" type="button">Reset demo data</button>
                                <span class="hint" id="setResetHint"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
