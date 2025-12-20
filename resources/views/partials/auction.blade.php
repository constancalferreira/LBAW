@php
$admin = Auth::guard('admin')->user();
@endphp

<a href="{{ route('auctions.show', $auction->id) }}" class="block group w-48 h-48">
<article class="card auction rounded-lg shadow {{ ($auction->status === 'Closed' || $auction->status === 'Canceled') ? 'opacity-70 bg-gray-50' : 'bg-white' }} flex flex-col transition ring-2 ring-transparent group-hover:ring-gray-300 cursor-pointer w-full h-full">

    @php
        $firstImage = optional(collect(optional($auction->item)->images)->first())->url;
        $currentBid = $auction->lastBid()?->amount;
        $end = \Carbon\Carbon::parse($auction->end_date);
        $now = \Carbon\Carbon::now();
        $timeLeft = $end->isPast() ? null : $end->diffForHumans($now, true);
    @endphp

    {{-- Top: image (2/3 of card) --}}
    <div class="w-full relative flex items-center justify-center bg-gray-100 h-2/3 overflow-hidden rounded-t-lg">
        @if($firstImage)
            <img src="{{ $firstImage }}" alt="{{ $auction->title }}" class="w-full h-full object-cover rounded-t-lg block">
        @else
            <span class="text-gray-400">No image</span>
        @endif

        @if($auction->status === 'Closed')
            <div class="absolute inset-0 flex items-center justify-center bg-gray-900/60">
                <span class="text-2xl font-bold text-white drop-shadow-lg">Closed</span>
            </div>
        @elseif($auction->status === 'Canceled')
            <div class="absolute inset-0 flex items-center justify-center bg-red-900/60">
                <span class="text-2xl font-bold text-white drop-shadow-lg">Canceled</span>
            </div>
        @endif
    </div>

    {{-- Bottom: info (1/3 of card) --}}
    <div class="p-2 h-1/3 flex flex-col justify-between">
        <div>
            <h2 class="text-sm font-semibold truncate text-gray-800 group-hover:underline">{{ $auction->title }}</h2>
        </div>

        <div class="flex items-center justify-between mt-1 text-xs text-gray-700">
            <div>
                <div class="font-medium">{{ $currentBid ? '€ '.number_format($currentBid, 2) : 'No bids yet' }}</div>
                <div class="text-[11px] text-gray-500">Current Bid</div>
            </div>

            <div class="text-right">
                @if($timeLeft && $auction->status === 'Open')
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

{{-- Admin controls (shown outside the card link) --}}
@if($admin)
<div class="mt-2 flex gap-2">
    <a href="{{ route('admin.auctions.edit', $auction->id) }}">
        <button class="px-3 py-1 bg-blue-500 text-white text-xs rounded hover:bg-blue-600 transition">
            Edit
        </button>
    </a>
    @if($auction->bids()->count() == 0)
    <form action="{{ route('admin.auctions.change', $auction->id) }}" method="POST"
        onsubmit="return confirm('{{ $auction->status == 'Open' ? 'Are you sure you want to temporarily close this auction?' : 'Are you sure you want to reopen your auction?' }}');"
        class="inline-block m-0">
        @csrf
        @method('PATCH')
        <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold py-1 px-3 text-xs rounded transition">
            {{ $auction->status == 'Open' ? 'Cancel' : 'Reopen' }}
        </button>
    </form>
    <form action="{{ route('admin.auctions.destroy', $auction->id) }}" method="POST"
        onsubmit="return confirm('Are you sure you want to delete this auction?');"
        class="inline-block m-0 p-0">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-1 px-3 text-xs rounded transition">
            Delete
        </button>
    </form>
    @endif
</div>
@endif
