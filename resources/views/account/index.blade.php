@extends('layouts.app')

@section('title', 'My reservations — Nubek Coffee')
@section('view', 'akun')

@section('content')
<section class="view akun">
    <div class="wrap">
        <h2>My reservations</h2>
        <p id="accHello" class="hint"></p>
        <div id="myres"></div>
        <button class="btn alt" id="logout">Sign out</button>
    </div>
</section>
@endsection
