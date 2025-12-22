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
    