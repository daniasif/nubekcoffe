@extends('layouts.app')

@section('title', 'Nubek Coffee — Your Cozy Corner in Sanur Kaja')

@section('view', 'home')

@section('content')
    @include('home.partials.hero')
    @include('home.partials.story')
    @include('home.partials.menu')
    @include('home.partials.gallery')
    @include('home.partials.reviews')
    @include('home.partials.location')
@endsection
