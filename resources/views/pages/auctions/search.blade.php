@extends('layouts.app')

@section('title', 'Search Auctions | ' . config('app.name'))

@section('content')

<div class="max-w-[1200px] mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6 mt-2">All Items</h1>
    
    <div class="flex flex-col lg:flex-row gap-6">
        {{-- Left Sidebar - Filters --}}
        <aside class="w-full lg:w-64 shrink-0">
            {{-- Mobile Filter Toggle --}}
            <button type="button" id="mobile-filter-toggle" class="lg:hidden w-full bg-primary text-white py-2 px-4 rounded mb-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span>Filters</span>
                    @php
                        $activeFilters = [];
                        if(request('search')) $activeFilters[] = 'Search';
                        if(request('category')) {
                            $cat = $categories->firstWhere('id', request('category'));
                            $activeFilters[] = $cat?->name ?? 'Category';
                        }
                        if(request('min_price') || request('max_price')) $activeFilters[] = 'Price';
                        if(request('min_start_price') || request('max_start_price') || request('min_max_price') || request('max_max_price')) $activeFilters[] = 'Advanced Price';
                        $statuses = request('status', ['Open']);
                        if($statuses != ['Open']) $activeFilters[] = 'Status';
                        if(request('condition')) $activeFilters[] = 'Condition';
                    @endphp
                    @if(count($activeFilters) > 0)
                        <span class="bg-white text-primary text-xs font-bold px-2 py-0.5 rounded-full">{{ count($activeFilters) }}</span>
                    @endif
                </div>
                <svg class="w-5 h-5 transition-transform" id="filter-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            
            {{-- Active Filters Summary (Mobile) --}}
            @if(count($activeFilters) > 0)
                <div class="lg:hidden mb-4 flex flex-wrap gap-2">
                    @foreach($activeFilters as $filter)
                        <span class="bg-primary/10 text-primary text-xs px-2 py-1 rounded">{{ $filter }}</span>
                    @endforeach
                </div>
            @endif
            
            <div id="filter-sidebar" class="hidden lg:block bg-gray-50 rounded-lg p-4 lg:sticky lg:top-4">
                <form action="{{ route('auctions.search') }}" method="GET" id="filter-form">
                    {{-- Preserve sort parameter --}}
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                    
                    {{-- Search Input --}}
                    <div class="mb-6">
                        <input type="text" name="search" placeholder="Search items..." 
                               value="{{ request('search') }}" 
                               class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>

                    <h2 class="font-bold text-lg mb-4">Categories</h2>

                    {{-- Categories --}}
                    <div class="mb-6">
                        <label class="flex items-center mb-2 hover:bg-gray-100 p-2 rounded cursor-pointer">
                            <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} 
                                   class="mr-2" onchange="this.form.submit()">
                            <span>Any category</span>
                        </label>
                        @foreach($categories ?? [] as $category)
                            <label class="flex items-center mb-2 hover:bg-gray-100 p-2 rounded cursor-pointer">
                                <input type="radio" name="category" value="{{ $category->id }}" 
                                       {{ request('category') == $category->id ? 'checked' : '' }}
                                       class="mr-2" onchange="this.form.submit()">
                                <span>{{ $category->name }}</span>
                            </label>
                        @endforeach
                    </div>

                    {{-- Price Range --}}
                    <div class="mb-6">
                        <h3 class="font-semibold mb-3">Current Bid Range</h3>
                        <div class="space-y-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <input type="number" name="min_price" placeholder="Min" 
                                           value="{{ request('min_price') }}"
                                           class="w-full px-2 py-1 border rounded text-sm">
                                    <span class="text-gray-500">-</span>
                                    <input type="number" name="max_price" placeholder="Max" 
                                           value="{{ request('max_price') }}"
                                           class="w-full px-2 py-1 border rounded text-sm">
                                </div>
                            </div>

                            <div>
                                <button type="button" id="toggle-advanced" class="text-primary hover:text-primary-dark text-sm font-semibold">
                                    Show Advanced Price Filters
                                </button>
                            </div>

                            <div id="advanced-price-filters" class="hidden space-y-3 pt-2 border-t">
                                <div>
                                    <label class="text-xs text-gray-600 mb-1 block">Start Price</label>
                                    <div class="flex items-center gap-2">
                                        <input type="number" name="min_start_price" placeholder="Min" 
                                               value="{{ request('min_start_price') }}"
                                               class="w-full px-2 py-1 border rounded text-sm">
                                        <span class="text-gray-500">-</span>
                                        <input type="number" name="max_start_price" placeholder="Max" 
                                               value="{{ request('max_start_price') }}"
                                               class="w-full px-2 py-1 border rounded text-sm">
                                    </div>
                                </div>

                                <div>
                                    <label class="text-xs text-gray-600 mb-1 block">Max Price</label>
                                    <div class="flex items-center gap-2">
                                        <input type="number" name="min_max_price" placeholder="Min" 
                                               value="{{ request('min_max_price') }}"
                                               class="w-full px-2 py-1 border rounded text-sm">
                                        <span class="text-gray-500">-</span>
                                        <input type="number" name="max_max_price" placeholder="Max" 
                                               value="{{ request('max_max_price') }}"
                                               class="w-full px-2 py-1 border rounded text-sm">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="mb-6">
                        <h3 class="font-semibold mb-3">Status</h3>
                        <label class="flex items-center mb-2">
                            <input type="checkbox" name="status[]" value="Open" 
                                   {{ in_array('Open', request('status', ['Open'])) ? 'checked' : '' }}
                                   class="mr-2">
                            <span>Active auctions</span>
                        </label>
                        <label class="flex items-center mb-2">
                            <input type="checkbox" name="status[]" value="Closed" 
                                   {{ in_array('Closed', request('status', [])) ? 'checked' : '' }}
                                   class="mr-2">
                            <span>Ended auctions</span>
                        </label>
                    </div>

                    {{-- Item Condition --}}
                    <div class="mb-6">
                        <h3 class="font-semibold mb-3">Condition</h3>
                        <label class="flex items-center mb-2">
                            <input type="checkbox" name="condition[]" value="Excellent" 
                                   {{ in_array('Excellent', request('condition', [])) ? 'checked' : '' }}
                                   class="mr-2">
                            <span>Excellent</span>
                        </label>
                        <label class="flex items-center mb-2">
                            <input type="checkbox" name="condition[]" value="Good" 
                                   {{ in_array('Good', request('condition', [])) ? 'checked' : '' }}
                                   class="mr-2">
                            <span>Good</span>
                        </label>
                        <label class="flex items-center mb-2">
                            <input type="checkbox" name="condition[]" value="Bad" 
                                   {{ in_array('Bad', request('condition', [])) ? 'checked' : '' }}
                                   class="mr-2">
                            <span>Bad</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white py-2 px-4 rounded transition">
                        Apply Filters
                    </button>
                    
                    @if(request()->hasAny(['search', 'category', 'min_price', 'max_price', 'status', 'condition']))
                        <a href="{{ route('auctions.search') }}" class="block text-center mt-2 text-primary hover:text-primary-dark text-sm">
                            Clear all filters
                        </a>
                    @endif
                </form>
            </div>
        </aside>

        {{-- Right Content - Results --}}
        <main class="flex-1">
            {{-- Sort and Count --}}
            <div class="flex items-center justify-between mb-6">
                <div class="text-gray-600">
                    <strong>{{ $auctions->count() }}</strong> items
                </div>
                
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Sort by</label>
                    <select name="sort" id="sort-select" class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="ending_soon" {{ request('sort') == 'ending_soon' ? 'selected' : '' }}>Ending soonest</option>
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newly listed</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most bids</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>
            </div>

            {{-- Auction Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @forelse($auctions as $auction)
                    @include('partials.auction', ['auction' => $auction])
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500 text-lg">No auctions found matching your criteria.</p>
                        <a href="{{ route('auctions.search') }}" class="text-primary hover:text-primary-dark mt-2 inline-block">
                            Clear filters
                        </a>
                    </div>
                @endforelse
            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile filter toggle
    const mobileToggle = document.getElementById('mobile-filter-toggle');
    const filterSidebar = document.getElementById('filter-sidebar');
    const filterIcon = document.getElementById('filter-icon');

    if (mobileToggle && filterSidebar) {
        mobileToggle.addEventListener('click', function() {
            filterSidebar.classList.toggle('hidden');
            filterIcon.classList.toggle('rotate-180');
        });
    }

    // Advanced price filters toggle
    const toggleBtn = document.getElementById('toggle-advanced');
    const advFilters = document.getElementById('advanced-price-filters');

    if (toggleBtn && advFilters) {
        // Show advanced filters if they have values
        const hasAdvancedValues = {{ request()->hasAny(['min_start_price', 'max_start_price', 'min_max_price', 'max_max_price']) ? 'true' : 'false' }};
        if (hasAdvancedValues) {
            advFilters.classList.remove('hidden');
            toggleBtn.textContent = 'Hide Advanced Price Filters';
        }

        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const isVisible = !advFilters.classList.contains('hidden');
            
            if (isVisible) {
                advFilters.classList.add('hidden');
                toggleBtn.textContent = 'Show Advanced Price Filters';
            } else {
                advFilters.classList.remove('hidden');
                toggleBtn.textContent = 'Hide Advanced Price Filters';
            }
        });
    }

    // Sort dropdown - preserve all filter parameters
    const sortSelect = document.getElementById('sort-select');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const form = document.getElementById('filter-form');
            const sortInput = form.querySelector('input[name="sort"]');
            if (sortInput) {
                sortInput.value = this.value;
            } else {
                const newInput = document.createElement('input');
                newInput.type = 'hidden';
                newInput.name = 'sort';
                newInput.value = this.value;
                form.appendChild(newInput);
            }
            form.submit();
        });
    }
});
</script>

@endsection
