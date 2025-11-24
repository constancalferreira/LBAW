@extends('layouts.app')

@section('title', 'Auctions | ' . config('app.name'))

@section('content')
<section id="auctions">
    <h1 class="page-title">All Auctions</h1>   

    {{-- Default search form partial match --}}
    <form action="{{ route('auctions.index') }}" method="GET" class="mb-4" id="search-form">
        <input type="text" name="search" placeholder="Search auctions..." value="{{ request('search') }}" class="px-3 py-2 border rounded">

        {{-- Hidden advanced flag --}}
        <input type="hidden" name="advanced" id="advanced-field" value="{{ request('advanced', 0) }}">

        <div id="advanced-search" style="display: none;" class="mb-2">
            <label class="ml-2">
                Min Price: <input type="number" name="min_price" value="{{ request('min_price') }}" class="px-2 py-1 border rounded" />
            </label>
            <label class="ml-2">
                Max Price: <input type="number" name="max_price" value="{{ request('max_price') }}" class="px-2 py-1 border rounded" />
            </label>
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Search</button>
        <a href="#" id="toggle-advanced" class="ml-2 text-blue-500 underline">Advanced Search</a>
    </form>


    {{-- Render each auction using the partial --}}
    @each('partials.auction', $auctions, 'auction')
</section>

{{-- Inline JS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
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
