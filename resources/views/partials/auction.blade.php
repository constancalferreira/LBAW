
<a href="{{ route('auctions.show', $auction->id) }}" class="block group" style="width:12rem;height:12rem;">
<article class="card auction rounded-lg shadow mb-4 {{ $auction->status === 'Closed' ? 'opacity-70 bg-gray-50' : 'bg-white' }} flex flex-col transition ring-2 ring-transparent group-hover:ring-gray-300 cursor-pointer" style="width:100%;height:100%;">

    @php
        $firstImage = optional(collect(optional($auction->item)->images)->first())->url;
        $currentBid = $auction->lastBid()?->amount;
        $end = \Carbon\Carbon::parse($auction->end_date);
        $now = \Carbon\Carbon::now();
        $timeLeft = $end->isPast() ? null : $end->diffForHumans($now, true);
    @endphp

    {{-- Top: image (2/3 of card) --}}
    <div class="w-full" style="height:66%; overflow:hidden; background:#f3f4f6; display:flex; align-items:center; justify-content:center;">
        @if($firstImage)
            <img src="{{ $firstImage }}" alt="{{ $auction->title }}" class="w-full h-full object-cover rounded-lg" style="display:block;">
        @else
            <span class="text-gray-400">No image</span>
        @endif
    </div>

    {{-- Bottom: info (1/3 of card) --}}
    <div class="p-2" style="height:34%; display:flex; flex-direction:column; justify-content:space-between;">
        <div>
            <h2 class="text-sm font-semibold truncate text-gray-800 group-hover:underline">{{ $auction->title }}</h2>
        </div>

        <div class="flex items-center justify-between mt-1 text-xs text-gray-700">
            <div>
                <div class="font-medium">{{ $currentBid ? '€ '.number_format($currentBid, 2) : 'No bids yet' }}</div>
                <div class="text-[11px] text-gray-500">Current Bid</div>
            </div>

            <div class="text-right">
                @if($timeLeft)
                    <div class="font-medium">{{ $timeLeft }} left</div>
                    <div class="text-[11px] text-gray-500">Time remaining</div>
                @else
                    <div class="font-medium text-red-600">Finished</div>
                @endif
            </div>
        </div>
    </div>

</article>
</a>


