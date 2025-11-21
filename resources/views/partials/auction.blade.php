<article class="auction-card">
    <header>
        <h2>
            <a href="{{ route('auctions.show', $auction->id) }}">
                {{ $auction->title }}
            </a>
        </h2>
    </header>

    <ul>
        <li><label><span>{{ Str::limit($auction->description, 100) }}</span></label></li>
        <li><label><span>Seller: {{ $auction->user->username ?? $auction->user->name }}</span></label></li>
        <li><label><span>Start Price: ${{ number_format($auction->start_price, 2) }}</span></label></li>
        <li><label><span>Current Bid: ${{ number_format($auction->lastBid()?->amount ?? $auction->start_price, 2) }}</span></label></li>
        <li><label><span>Buy Now Price: ${{ number_format($auction->max_price, 2) }}</span></label></li>
        <li><label><span>Ends at: {{ \Carbon\Carbon::parse($auction->end_date)->format('d M Y H:i') }}</span></label></li>
        <form action="{{ route('auctions.bid', $auction) }}" method="POST">
            @csrf
            <input type="number" name="amount" required>
            <button type="submit"> Place Bid </button>
        </form>
    </ul>

    <p>
        <span class="status {{ $auction->status === 'Open' ? 'open' : 'closed' }}">
            {{ $auction->status }}
        </span>
    </p>
</article>
