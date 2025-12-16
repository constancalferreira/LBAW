@php
    $highestBid = $bid->auction->lastBid()?->amount ?? $bid->auction->start_price;
    $isHighest = $bid->amount == $highestBid;
    $isClosed = $bid->auction->status === 'Closed';
    $isCanceled = $bid->auction->status === 'Canceled';
    $isDeletedBidder = isset($bid->user) && ($bid->user->status ?? null) === 'Deleted';

    // Determine card class (canceled and deleted have highest priority)
    if ($isCanceled) {
        $cardClass = 'greyed-out';
    } elseif ($isHighest && $isClosed) {
        $cardClass = 'gold';
    } elseif ($isHighest) {
        $cardClass = 'highest';
    } elseif (!$isHighest && $isClosed) {
        $cardClass = 'greyed-out';
    } else {
        $cardClass = 'outbid';
    }
@endphp

<article class="card bid {{ $cardClass }}">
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
        @if($isCanceled)
            <a href="{{ route('auctions.show', $bid->auction->id) }}" class="button canceled">
                Auction Canceled
            </a>
        @elseif($isClosed)
            <a href="{{ route('auctions.show', $bid->auction->id) }}" class="button">
                {{ $isHighest ? 'You won!' : 'Auction Closed' }}
            </a>
        @else
            @if($isHighest)
                <a href="{{ route('auctions.show', $bid->auction->id) }}" class="button">
                    View Details
                </a>
            @else
                <a href="{{ route('auctions.show', $bid->auction->id) }}" class="button raise-bid">
                    Raise Bid
                </a>
            @endif
        @endif
    </div>
</article>