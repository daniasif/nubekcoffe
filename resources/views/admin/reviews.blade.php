@extends('layouts.app')

@section('title', 'Admin reviews — Nubek Coffee')
@section('view', 'admin')

@section('content')
<section class="view admin">
    <div class="wrap">
        @include('admin.partials.nav', ['active' => 'reviews', 'heading' => 'Admin reviews'])
        <div class="stats" id="revStats"></div>

        <div class="admin-bar">
            <div class="atabs" id="revFilter" style="margin:0">
                <button class="on" type="button" data-rf="all">All</button>
                <button type="button" data-rf="published">Published</button>
                <button type="button" data-rf="hidden">Hidden</button>
            </div>
            <input id="revSearch" type="search" placeholder="Search customer, menu, or review..." aria-label="Search reviews">
        </div>

        <div id="revAdminList"></div>
    </div>
</section>
@endsection
