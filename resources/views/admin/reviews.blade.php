@extends('layouts.app')

@section('title', 'Admin reviews — Nubek Coffee')
@section('view', 'admin')

@section('content')
<section class="view admin ui-scope">
    <div class="wrap">
        @include('admin.partials.nav', ['active' => 'reviews', 'heading' => 'Admin reviews'])
        <div class="stats" id="revStats"></div>

        <div class="admin-bar">
            <div class="atabs" id="revFilter" style="margin:0">
                <button class="on" type="button" data-rf="all">All</button>
                <button type="button" data-rf="published">Published</button>
                <button type="button" data-rf="hidden">Hidden</button>
            </div>
            <div class="admin-bar-controls">
                <select id="revStarFilter" aria-label="Filter by rating">
                    <option value="all">All stars</option>
                    <option value="5">5 stars</option>
                    <option value="4">4 stars</option>
                    <option value="low">3 stars or lower</option>
                </select>
                <select id="revSort" aria-label="Sort reviews">
                    <option value="newest">Newest</option>
                    <option value="high">Highest rating</option>
                    <option value="low">Lowest rating</option>
                </select>
                <input id="revSearch" type="search" placeholder="Search customer, menu, or review..." aria-label="Search reviews">
            </div>
        </div>

        <div id="revAdminList"></div>
    </div>
</section>
@endsection
