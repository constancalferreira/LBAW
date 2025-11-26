<article class="card auction rounded-lg shadow p-4 mb-4
    {{ $auction->status === 'Closed' ? 'opacity-70 bg-gray-50' : 'bg-white' }}">
     
    <header class="mb-2">
        <h2 class="text-xl font-semibold">
            <a href="{{ route('auctions.show', $auction->id) }}" class="hover:underline">
                {{ $auction->title }}
            </a>
        </h2>
    </header>

    <ul class="text-gray-700 mb-2 space-y-1">
        <li>{{ Str::limit($auction->description, 100) }}</li>
        <li>
            Seller: 
            <a href="{{ route('users.show', $auction->user->id) }}" class="text-blue-500 hover:underline">
                {{ $auction->user->username ?? $auction->user->name }}
            </a>
        </li>
        <li>Start Price: ${{ number_format($auction->start_price, 2) }}</li>
        <li>
            {{ $auction->lastBid()?->amount ? 'Current Bid: $' . number_format($auction->lastBid()->amount, 2) : 'No bids yet...' }}
        </li>
        <li>
            Buy Now Price: {{ $auction->max_price ? '$' . number_format($auction->max_price, 2) : 'None' }}
        </li>
        <li>Ends at: {{ \Carbon\Carbon::parse($auction->end_date)->format('d M Y H:i') }}</li>
    </ul>

    {{-- Status emphasized --}}
        <p class="font-bold text-lg mb-2
            {{ $auction->status === 'Open' ? 'text-green-600' : ($auction->status === 'Canceled' ? 'text-yellow-600' : 'text-red-600') }}">
            {{ $auction->status }}
        </p>

        {{-- Edit button if Open or Canceled --}}
        @if(isset($editable) && $editable && auth()->check() && auth()->id() === $auction->id_user && in_array($auction->status, ['Open', 'Canceled']))
            <a href="{{ route('auctions.edit', $auction->id) }}">
                <button class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                    Edit Auction
                </button>
            </a>
        @endif
    </article>
</a>

