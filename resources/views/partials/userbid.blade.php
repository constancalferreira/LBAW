@php
    $highestBid = $bid->auction->bids->max('amount');
    $isHighest = $bid->amount == $highestBid;
@endphp

<article class="card bid {{ $isHighest ? 'highest' : 'outbid' }}">
    <header>
        <h2>
            <a href="{{ route('auctions.show', $bid->auction->id) }}">
                {{ $bid->auction->title }}
            </a>
        </h2>
    </header>

    <ul>
        <li><strong>Your Bid:</strong> ${{ number_format($bid->amount, 2) }}</li>

        <li><strong>Highest Bid:</strong> 
            ${{ number_format($highestBid ?? $bid->auction->start_price, 2) }}
        </li>

        <li><strong>Seller:</strong> {{ $bid->auction->user->username }}</li>

        <li><strong>Ends at:</strong> 
            {{ \Carbon\Carbon::parse($bid->auction->end_date)->format('d M Y H:i') }}
        </li>
    </ul>
    
    <div class="bid-actions">
        @if($isHighest)
            <!-- User is highest bidder -->
            <a href="{{ route('auctions.show', $bid->auction->id) }}" class="button">
                View Details
            </a>
        @else
            <!-- User is outbid -->
            <a href="{{ route('auctions.show', $bid->auction->id) }}" class="button raise-bid">
                Raise Bid
            </a>
        @endif
    </div>
</article>