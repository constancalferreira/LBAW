@php
    $highestBid = $bid->auction->lastBid()?->amount ?? $bid->auction->start_price;
    $isHighest = $bid->amount == $highestBid;
    $status = $bid->auction->status;
    $isClosed = $status === 'Closed';
    $isCanceled = $status === 'Canceled';
    $isDeletedBidder = isset($bid->user) && ($bid->user->status ?? null) === 'Deleted';

    $now = now();
    $end = \Carbon\Carbon::parse($bid->auction->end_date);
    $timeLeft = $end->isFuture() ? $end->diffForHumans($now, ['parts' => 2, 'short' => true]) : 'Ended';

    // Color logic
    if ($isCanceled) {
        $cardClass = 'border-gray-300 bg-gray-100 text-gray-400';
        $buttonClass = 'bg-gray-200 text-gray-500 hover:bg-gray-300';
        $buttonText = 'Auction Canceled';
    } elseif ($isHighest && $isClosed) {
        $cardClass = 'border-yellow-400 bg-yellow-50';
        $buttonClass = 'bg-yellow-400 text-white hover:bg-yellow-500';
        $buttonText = 'You won!';
    } elseif (!$isHighest && $isClosed) {
        $cardClass = 'border-gray-400 bg-gray-100 text-gray-400';
        $buttonClass = 'bg-gray-400 text-white hover:bg-gray-500';
        $buttonText = 'Auction Closed';
    } elseif ($isHighest) {
        $cardClass = 'border-green-500 bg-green-50';
        $buttonClass = 'bg-green-600 text-white hover:bg-green-700';
        $buttonText = 'You are winning!';
    } else {
        $cardClass = 'border-red-400 bg-red-50';
        $buttonClass = 'bg-red-500 text-white hover:bg-red-800';
        $buttonText = 'Raise Bid';
    }
@endphp

<article class="border-2 {{ $cardClass }} rounded-lg shadow p-3 mb-4 flex flex-col gap-2 items-stretch" style="width:12rem;height:12rem;">
    <header class="mb-1">
        <h2 class="text-sm font-bold text-gray-800 truncate">
            <a href="{{ route('auctions.show', $bid->auction->id) }}" class="hover:underline">
                {{ $bid->auction->title }}
            </a>
        </h2>
    </header>
    <ul class="text-xs text-gray-700 space-y-1 flex-1 flex flex-col justify-center">
        <li><span class="font-semibold">Highest Bid:</span> ${{ number_format($highestBid ?? $bid->auction->start_price, 2) }}</li>
        <li><span class="font-semibold">Your Bid:</span> ${{ number_format($bid->amount, 2) }}</li>
        <li><span class="font-semibold">Time Left:</span> {{ $timeLeft }}</li>
    </ul>
    
    <div class="flex mt-1">
        <a href="{{ route('auctions.show', $bid->auction->id) }}" class="w-full px-2 py-1 rounded font-semibold shadow text-center text-xs transition {{ $buttonClass }}">
            {{ $buttonText }}
        </a>
    </div>
</article>