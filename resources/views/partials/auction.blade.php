@php
$admin = Auth::guard('admin')->user();
@endphp

<a href="{{ route('auctions.show', $auction->id) }}" class="block group" style="width:12rem;height:12rem;">
<article class="card auction rounded-lg shadow {{ $auction->status === 'Closed' ? 'opacity-70 bg-gray-50' : 'bg-white' }} flex flex-col transition ring-2 ring-transparent group-hover:ring-gray-300 cursor-pointer" style="width:100%;height:100%;">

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
                @if($auction->status === 'Closed')
                    <span class="inline-block bg-gray-300 text-gray-700 text-xs font-bold px-2 py-1 rounded">Closed</span>
                @elseif($timeLeft)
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
