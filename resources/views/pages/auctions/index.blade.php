@extends('layouts.app')

@section('title', 'Auctions | ' . config('app.name'))

@section('content')

@php
$admin = Auth::guard('admin')->user();
@endphp

@if(!$admin)
<section id="title-section" class="mt-20 mb-20">
    <h1 class="text-center mt-6 text-3xl font-semibold">Welcome to Bid n' Buy</h1>
    <p class="text-center text-gray-600">Discover amazing auctions and bid on your favorite items!</p>
</section>
@else
<section class="page-title">
    <h1 class="text-center mt-6 mb-6 text-3xl font-semibold">Manage Auctions</h1>
</section>
@endif

<section id="auctions" class="max-w-[1200px] mx-auto px-4 mb-12">

    
    {{-- Categories Section --}}
    <div class="mb-10">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold">Browse by Category</h2>
        </div>
        <div class="flex overflow-x-auto gap-3 pb-4">
            @foreach($categories as $category)
                <a href="{{ route('auctions.search', ['category' => $category->id]) }}" 
                   class="shrink-0 block group w-35 h-15">
                    <div class="bg-primary-lighter rounded-lg shadow hover:shadow-lg transition flex flex-col items-center justify-center gap-3 border-2 border-transparent group-hover:border-primary ring-2 ring-transparent group-hover:ring-gray-300 cursor-pointer" style="width:100%;height:100%;">
                        <h3 class="font-semibold text-lg text-center px-4">{{ $category->name }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Ending Soon Section --}} 
    <div class="mb-10">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold">Ending Soon</h2>
            <a href="{{ route('auctions.search', ['sort' => 'ending_soon']) }}" class="text-primary hover:text-primary-dark font-semibold flex items-center gap-1">
                Show all
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
        <div class="flex overflow-x-auto gap-3 pb-4">
            @foreach($auctions->where('status', 'Open')->where('end_date', '>', now())->sortBy(function($auction) { return $auction->end_date; })->take(6) as $auction)
                <div class="shrink-0 w-50">
                    @include('partials.auction', ['auction' => $auction])
                </div>
            @endforeach
        </div>
    </div>

    {{-- Recently Added Section --}}
    <div class="mb-10">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold">Recently Added</h2>
            <a href="{{ route('auctions.search', ['sort' => 'newest']) }}" class="text-primary hover:text-primary-dark font-semibold flex items-center gap-1">
                Show all
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
        <div class="flex overflow-x-auto gap-3 pb-4">
            @foreach($auctions->sortByDesc('start_date')->take(6) as $auction)
                <div class="shrink-0 w-50">
                    @include('partials.auction', ['auction' => $auction])
                </div>
            @endforeach
        </div>
    </div>

    {{-- Popular Section --}}
    <div class="mb-10">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold">Popular Auctions</h2>
            <a href="{{ route('auctions.search', ['sort' => 'popular']) }}" class="text-primary hover:text-primary-dark font-semibold flex items-center gap-1">
                Show all
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
        <div class="flex overflow-x-auto gap-3 pb-4">
            @foreach($auctions->sortByDesc(function($auction) { return $auction->bids->count(); })->take(6) as $auction)
                <div class="shrink-0 w-50">
                    @include('partials.auction', ['auction' => $auction])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection