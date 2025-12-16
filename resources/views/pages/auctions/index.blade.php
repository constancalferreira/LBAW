@extends('layouts.app')

@section('title', 'Auctions | ' . config('app.name'))

@section('content')



<section id="title-section" class="mt-20">
    <h1 class="text-center mt-6 text-3xl font-semibold">Welcome to Bid n' Buy</h1>
    <p class="text-center text-gray-600">Discover amazing auctions and bid on your favorite items!</p>
</section>


<section id="search" class="mt-20 mb-10">
    <h1 class="text-center text-2xl font-semibold mb-4">Auctions</h1>
    
    {{-- Default search form partial match --}}
    <form action="{{ route('auctions.index') }}" method="GET" class="mb-8 mx-auto flex items-center gap-3 justify-center" id="search-form">
        <input type="text" name="search" placeholder="Search auctions..." value="{{ request('search') }}" class="px-3 py-2 border rounded w-80">

        {{-- Hidden advanced flag --}}
        <input type="hidden" name="advanced" id="advanced-field" value="{{ request('advanced', 0) }}">

        <div id="advanced-search" class="hidden mb-2 space-y-2">
            {{-- Start Price --}}
            <div class="flex items-center space-x-1">
                <label>Start Price:</label>
                <input type="number" name="min_start_price" value="{{ request('min_start_price') }}"
                    class="px-2 py-1 border rounded w-[10ch] max-w-[20ch] shrink-0" placeholder="Min">
                <span>to</span>
                <input type="number" name="max_start_price" value="{{ request('max_start_price') }}"
                    class="px-2 py-1 border rounded w-[10ch] max-w-[20ch] shrink-0" placeholder="Max">
            </div>

            {{-- Max Price --}}
            <div class="flex items-center space-x-1">
                <label>Max Price:</label>
                <input type="number" name="min_max_price" value="{{ request('min_max_price') }}"
                    class="px-2 py-1 border rounded w-[10ch] max-w-[10ch] shrink-0" placeholder="Min">
                <span>to</span>
                <input type="number" name="max_max_price" value="{{ request('max_max_price') }}"
                    class="px-2 py-1 border rounded w-[10ch] max-w-[10ch] shrink-0" placeholder="Max">
            </div>

            {{-- Current Max Bid --}}
            <div class="flex items-center space-x-1">
                <label>Current Max Bid:</label>
                <input type="number" name="min_current_bid" value="{{ request('min_current_bid') }}"
                    class="px-2 py-1 border rounded w-[10ch] max-w-[10ch] shrink-0" placeholder="Min">
                <span>to</span>
                <input type="number" name="max_current_bid" value="{{ request('max_current_bid') }}"
                    class="px-2 py-1 border rounded w-[10ch] max-w-[10ch] shrink-0" placeholder="Max">
            </div>
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Search</button>
        <a href="#" id="toggle-advanced" class="text-blue-500 underline">Advanced Search</a>
    </form>
</section>

<section id="auctions">
    {{-- Render each auction using the partial inside a wrapping flex container so cards line up --}}
    <div class="flex flex-wrap justify-center gap-4 mx-auto max-w-[1200px]">
        @each('partials.auction', $auctions, 'auction')
    </div>
</section>

{{-- Inline JS --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('toggle-advanced');
        const adv = document.getElementById('advanced-search');
        const advField = document.getElementById('advanced-field');

        if (toggleBtn && adv && advField) {
            toggleBtn.addEventListener('click', function(e) {
                e.preventDefault();

                // Toggle visibility
                const isVisible = adv.style.display !== 'none';
                adv.style.display = isVisible ? 'none' : 'block';

                // Update hidden field value
                advField.value = isVisible ? '0' : '1';

                // Feedback on link
                toggleBtn.textContent = isVisible ? 'Advanced Search' : 'Hide Advanced Search';
            });
        }
    });
</script>
@endsection