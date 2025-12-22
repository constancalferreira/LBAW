@props(['notification', 'isNew' => false])

@php
    $notificationStyles = [
        'BidPlaced' => ['label' => 'New Bid', 'bg' => 'bg-blue-50', 'border' => 'border-blue-400'],
        'BidSurpassed' => ['label' => 'Bid Surpassed', 'bg' => 'bg-orange-50', 'border' => 'border-orange-400'],
        'AuctionWon' => ['label' => 'Auction Won', 'bg' => 'bg-green-50', 'border' => 'border-green-400'],
        'AuctionEnded' => ['label' => 'Auction Ended', 'bg' => 'bg-gray-100', 'border' => 'border-gray-400'],
        'AuctionCanceled' => ['label' => 'Canceled', 'bg' => 'bg-red-50', 'border' => 'border-red-400'],
        'AuctionEndingSoon' => ['label' => 'Ending Soon', 'bg' => 'bg-yellow-50', 'border' => 'border-yellow-400'],
        'ReviewUser' => ['label' => 'New Review', 'bg' => 'bg-purple-50', 'border' => 'border-purple-400'],
        'ReviewAuction' => ['label' => 'New Review', 'bg' => 'bg-purple-50', 'border' => 'border-purple-400'],
        'AuctionFollow' => ['label' => 'New Follower', 'bg' => 'bg-indigo-50', 'border' => 'border-indigo-400'],
        'UserBlocked' => ['label' => 'Account Status', 'bg' => 'bg-red-50', 'border' => 'border-red-400'],
    ];

    $style = $notificationStyles[$notification->type] ?? ['label' => $notification->type, 'bg' => 'bg-gray-100', 'border' => 'border-gray-400'];
    $auction = $notification->auction ?? (isset($notification->review) && $notification->review ? $notification->review->auction : null);
    $currentUser = auth()->user();
    
    // Determine relationships
    $isOwner = $auction && $currentUser && $auction->id_user === $currentUser->id;
    $hasBid = $auction && $currentUser && $auction->bids()->where('id_user', $currentUser->id)->exists();
    $isFollower = $auction && $currentUser && $auction->followers()->where('id', $currentUser->id)->exists();
    
    // Get actual current bid (not start price)
    $actualCurrentBid = $auction ? $auction->currentBid() : null;
@endphp

<div class="{{ $style['bg'] }} border-l-4 {{ $style['border'] }} rounded-lg p-4 mb-3 hover:shadow-md transition-shadow">
    <div class="flex items-start justify-between gap-4">
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-1.5">
                <span class="font-semibold text-gray-800">{{ $style['label'] }}</span>
                @if($isNew)
                    <span class="bg-[#4d75ca] text-white text-xs px-2 py-0.5 rounded-full">New</span>
                @endif
            </div>

            @if($auction || in_array($notification->type, ['UserBlocked']))
                <div class="mb-1.5">
                    @if($notification->type === 'BidPlaced')
                        @if($isOwner)
                            <p class="text-gray-700 text-sm">
                                Someone placed a bid on your auction
                                @if($actualCurrentBid)
                                    : <span class="font-semibold">€{{ number_format($actualCurrentBid, 2) }}</span>
                                @endif
                            </p>
                        @elseif($hasBid)
                            <p class="text-gray-700 text-sm">
                                New bid placed
                                @if($actualCurrentBid)
                                    : <span class="font-semibold">€{{ number_format($actualCurrentBid, 2) }}</span>
                                @endif
                            </p>
                        @else
                            <p class="text-gray-700 text-sm">
                                Someone placed a bid
                                @if($actualCurrentBid)
                                    : <span class="font-semibold">€{{ number_format($actualCurrentBid, 2) }}</span>
                                @endif
                            </p>
                        @endif
                    
                    @elseif($notification->type === 'BidSurpassed')
                        <p class="text-gray-700 text-sm">
                            You've been outbid!
                            @if($actualCurrentBid)
                                Current bid: <span class="font-semibold">€{{ number_format($actualCurrentBid, 2) }}</span>
                            @endif
                        </p>
                    
                    @elseif($notification->type === 'AuctionWon')
                        <p class="text-gray-700 text-sm">
                            Congratulations! You won this auction
                            @if($actualCurrentBid)
                                with <span class="font-semibold">€{{ number_format($actualCurrentBid, 2) }}</span>
                            @endif
                        </p>
                    
                    @elseif($notification->type === 'AuctionEnded')
                        @if($isOwner)
                            <p class="text-gray-700 text-sm">
                                Your auction has ended
                                @if($actualCurrentBid)
                                    . Final price: <span class="font-semibold">€{{ number_format($actualCurrentBid, 2) }}</span>
                                @else
                                    with no bids
                                @endif
                            </p>
                        @elseif($hasBid)
                            <p class="text-gray-700 text-sm">
                                This auction has ended
                                @if($actualCurrentBid)
                                    . Final price: <span class="font-semibold">€{{ number_format($actualCurrentBid, 2) }}</span>
                                @endif
                            </p>
                        @else
                            <p class="text-gray-700 text-sm">
                                This auction you were following has ended
                                @if($actualCurrentBid)
                                    . Final price: <span class="font-semibold">€{{ number_format($actualCurrentBid, 2) }}</span>
                                @else
                                    with no bids
                                @endif
                            </p>
                        @endif
                    
                    @elseif($notification->type === 'AuctionCanceled')
                        @if($isOwner)
                            <p class="text-gray-700 text-sm">Your auction was canceled</p>
                        @elseif($hasBid)
                            <p class="text-gray-700 text-sm">An auction you bid on was canceled</p>
                        @else
                            <p class="text-gray-700 text-sm">An auction you were following was canceled</p>
                        @endif
                    
                    @elseif($notification->type === 'AuctionEndingSoon')
                        @if($isOwner)
                            <p class="text-gray-700 text-sm">
                                Your auction ends in 5 minutes!
                                @if($actualCurrentBid)
                                    Current bid: <span class="font-semibold">€{{ number_format($actualCurrentBid, 2) }}</span>
                                @else
                                    No bids yet
                                @endif
                            </p>
                        @elseif($hasBid)
                            <p class="text-gray-700 text-sm">
                                An auction you're bidding on ends in 5 minutes!
                                @if($actualCurrentBid)
                                    Current bid: <span class="font-semibold">€{{ number_format($actualCurrentBid, 2) }}</span>
                                @endif
                            </p>
                        @else
                            <p class="text-gray-700 text-sm">
                                An auction you're following ends in 5 minutes!
                                @if($actualCurrentBid)
                                    Current bid: <span class="font-semibold">€{{ number_format($actualCurrentBid, 2) }}</span>
                                @else
                                    No bids yet
                                @endif
                            </p>
                        @endif
                    @elseif($notification->type === 'AuctionFollow')
                        <p class="text-gray-700 text-sm">
                            Someone started following your auction
                        </p>
                    @elseif(in_array($notification->type, ['ReviewAuction', 'ReviewUser']))
                        <p class="text-gray-700 text-sm">
                            You received a new review
                            @if($notification->type === 'ReviewAuction' && $auction)
                                for this auction
                            @endif
                        </p>
                    @endif
                </div>

                @if($auction)
                    <a href="{{ route('auctions.show', $auction->id) }}" class="text-[#4d75ca] hover:text-[#3a5ba0] font-medium text-sm hover:underline">
                        {{ $auction->title }}
                    </a>
                @else
                    @if(isset($notification->review) && $notification->review && isset($notification->review->sender))
                        <a href="{{ route('users.show', $notification->review->sender->id) }}" class="text-[#4d75ca] hover:text-[#3a5ba0] font-medium text-sm hover:underline">
                            {{ $notification->review->sender->name }}
                        </a>
                    @elseif(isset($notification->actor) && $notification->actor)
                        <a href="{{ route('users.show', $notification->actor->id) }}" class="text-[#4d75ca] hover:text-[#3a5ba0] font-medium text-sm hover:underline">
                            {{ $notification->actor->name }}
                        </a>
                    @else
                        <p class="text-gray-500 text-sm italic">Related item deleted</p>
                    @endif
                @endif

                <p class="text-xs text-gray-500 mt-1">{{ $notification->notification->date->diffForHumans() }}</p>
            @else
                <p class="text-gray-500 text-sm italic">Auction deleted</p>
            @endif
        </div>

        <div class="flex items-center gap-2 flex-shrink-0">
            @if($auction)
                <a href="{{ route('auctions.show', $auction->id) }}" 
                   class="px-3 py-1.5 bg-[#4d75ca] text-white text-sm rounded hover:bg-[#3a5ba0] transition">
                    View
                </a>
            @endif
            
            @if($notification->notification->is_read)
                <form method="POST" action="{{ route('notifications.markUnread', $notification->notification->id) }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-white text-gray-700 text-sm rounded border border-gray-300 hover:bg-gray-50 transition">
                        Unread
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('notifications.markRead', $notification->notification->id) }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-white text-gray-700 text-sm rounded border border-gray-300 hover:bg-gray-50 transition">
                        Read
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>