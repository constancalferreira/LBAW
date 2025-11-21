@extends('layouts.app')

@section('title', 'Auctions | ' . config('app.name'))

@section('content')
<section id="auctions">
    <h1 class="page-title">All Auctions</h1>   

    {{-- Default search form --}}
    <form action="{{ route('auctions.index') }}" method="GET" class="mb-4">
        <input type="text" name="search" placeholder="Search auctions..." value="{{ request('search') }}" class="px-3 py-2 border rounded">
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Search</button>

        {{-- Link to toggle advanced search --}}
        <a href="#" id="toggle-advanced" class="ml-2 text-blue-500 underline">Advanced Search</a>
    </form>

    {{-- Advanced search section (hidden by default) --}}
    <div id="advanced-search" style="display: none;" class="mb-4">
        <form action="{{ route('auctions.index') }}" method="GET">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search auctions..." class="px-3 py-2 border rounded">

            {{-- Exact match checkbox --}}
            <label class="ml-2">
                <input type="checkbox" name="exact" value="1" {{ request('exact') ? 'checked' : '' }}> Exact Match
            </label>

            {{-- Example additional filters --}}
            <label class="ml-2">
                Min Price: <input type="number" name="min_price" value="{{ request('min_price') }}" class="px-2 py-1 border rounded" />
            </label>
            <label class="ml-2">
                Max Price: <input type="number" name="max_price" value="{{ request('max_price') }}" class="px-2 py-1 border rounded" />
            </label>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Search</button>
        </form>
    </div>

    {{-- Render each auction using the partial --}}
    @each('partials.auction', $auctions, 'auction')
</section>
@endsection
