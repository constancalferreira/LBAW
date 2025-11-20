@extends('layouts.app')

@section('title', 'Auctions | ' . config('app.name'))

@section('content')
<section id="auctions">
    <h1 class="page-title">All Auctions</h1>   

    {{-- Render each card using the partial --}}
    @each('partials.auction', $auctions, 'auction')
</section>
@endsection
