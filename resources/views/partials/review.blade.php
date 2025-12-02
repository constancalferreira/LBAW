<div class="review-card border rounded p-3 mb-3 shadow-sm">

    {{-- Heading: Title --}}
    <h4 class="mb-2" style="font-weight:600;">
        {{ $review->title }}
    </h4>

    {{-- Sender --}}
    <p class="mb-1">
        <strong>From:</strong>
        @if($review->sender)
            <a href="{{ route('users.show', $review->sender->id) }}" class="text-blue-500 hover:underline">
                {{ $review->sender->name }} ({{ $review->sender->username }})
            </a>
        @else
            <span class="text-gray-500">[Deleted User]</span>
        @endif
    </p>

    {{-- Auction --}}
    <p class="mb-1">
        <strong>Auction:</strong>
        @if($review->auction)
            <a href="{{ route('auctions.show', $review->auction->id) }}" class="text-blue-500 hover:underline">
                {{ $review->auction->title }}
            </a>
        @else
            <span class="text-gray-500">[Deleted Auction]</span>
        @endif
    </p>

    {{-- Rating (★) --}}
    <p class="mb-1">
        <strong>Rating:</strong>
        <span style="color:#ffcc00; font-size:18px;">
            {{ str_repeat('★', $review->rating) }}
        </span>
        <span style="color:#ccc; font-size:18px;">
            {{ str_repeat('★', 5 - $review->rating) }}
        </span>
    </p>

    {{-- Comment --}}
    @if($review->comment)
        <p class="mt-2">{{ $review->comment }}</p>
    @endif

</div>
