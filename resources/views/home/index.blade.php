@extends('layouts.app')

@section('title', 'Nubek Coffee')
@section('view', 'home')

@section('content')
    @include('home.partials.hero')
    @include('home.partials.corners')
    @include('home.partials.story')
    @include('home.partials.menu')
    @include('home.partials.reviews')
    @include('home.partials.location')
@endsection

@section('fab')
    <a class="btn g fab" href="{{ route('places') }}" id="fab">Book</a>
@endsection
