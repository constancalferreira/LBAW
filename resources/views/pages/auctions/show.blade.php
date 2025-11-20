@extends('layouts.app')

@section('title', $auction->title . ' | ' . config('app.name'))

@section('content')
    <section id="auctions">
        {{-- Render a single auction using the partial --}}
        @include('partials.auction', ['auction' => $auction])
    </section>
@endsection
