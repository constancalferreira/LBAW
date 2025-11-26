<article class="card auction">
    <header>
        <h2>
            <a href="{{ route('auctions.show', $auction->id) }}">
                {{ $auction->title }}
            </a>
        </h2>
    </header>

    <ul>
        <li><label><span>{{ Str::limit($auction->description, 100) }}</span></label></li>
        <li>
            <label><span>
                Seller: 
                <a href="{{ route('users.show', $auction->user->id) }}">
                    {{ $auction->user->username ?? $auction->user->name }}
                </a>
            </span></label>
        </li>
        <li><label><span>Start Price: ${{ number_format($auction->start_price, 2) }}</span></label></li>
        <li><label><span>{{ $auction->lastBid()?->amount ? 'Current Bid: ' . number_format($auction->lastBid()->amount, 2) : 'No bids yet...'}}</span></label></li>
        <li>
            <label>
                <span>Buy Now Price: 
                    @if ($auction->max_price)
                        ${{ number_format($auction->max_price, 2) }}
                    @else 
                        None
                    @endif
                </span>
            </label>
        </li>
        <li><label><span>Ends at: {{ \Carbon\Carbon::parse($auction->end_date)->format('d M Y H:i') }}</span></label></li>
    </ul>
    <p>
        <span class="status 
            @if ($auction->status === 'Open')
                open
            @elseif ($auction->status === 'Scheduled')
                scheduled 
            @else
                closed 
            @endif
        ">
            {{ $auction->status }}
        </span>
    </p>

    <!--If editable field was passed (see users.show) and a user is logged and the owner is the logged user... -->
    @if(isset($editable) && $editable && auth()->check() && auth()->id() === $auction->id_user)
        <a href="{{ route('auctions.edit', $auction->id) }}">
            <button>Edit Auction</button>
        </a>
    @endif
</article>
