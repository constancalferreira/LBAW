@php
    $highestBid = $bid->auction->lastBid()?->amount ?? $bid->auction->start_price;
    $isHighest = $bid->amount == $highestBid;
    $status = $bid->auction->status;
    $isClosed = $status === 'Closed';
    $isCanceled = $status === 'Canceled';
    $canReview = $isHighest && $isClosed;
    $existingReview = $canReview
        ? \App\Models\Review::where('id_sender', $user->id)
            ->where('id_auction', $bid->auction->id)
            ->first()
        : null;
    $hasReview = $existingReview !== null;

    $now = \Carbon\Carbon::now();
    $end = \Carbon\Carbon::parse($bid->auction->end_date);
    if ($isClosed || !$end->isFuture()) {
        $timeLeft = 'Finished';
    } else {
        $diff = $end->diff($now);
        $parts = [];
        if ($diff->d > 0) $parts[] = $diff->d . 'd';
        if ($diff->h > 0) $parts[] = $diff->h . 'h';
        if ($diff->i > 0 && count($parts) < 2) $parts[] = $diff->i . 'm';
        $timeLeft = $parts ? implode(' ', $parts) : 'Less than 1m';
    }

    // Color logic
    if ($isCanceled) {
        $cardClass = 'border-gray-300 bg-gray-50 text-gray-400';
        $buttonClass = 'bg-gray-200 text-gray-500 hover:bg-gray-300';
        $buttonText = 'Auction Canceled';
    } elseif ($isHighest && $isClosed) {
        $cardClass = 'border-yellow-400 bg-yellow-50';
        $buttonClass = 'bg-yellow-400 text-white hover:bg-yellow-500';
        $buttonText = $hasReview ? 'Edit Review' : 'Review';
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

<div class="h-full group">
<article class="border-2 {{ $cardClass }} rounded-xl shadow-md p-4 flex flex-col gap-3 items-stretch w-full h-full transition-all duration-300 hover:-translate-y-1 relative overflow-hidden">
    
    <header class="mb-1">
        <h2 class="text-sm font-bold text-gray-800 line-clamp-2 leading-tight">
            <a href="{{ route('auctions.show', $bid->auction->id) }}" class="hover:text-primary transition-colors">
                {{ $bid->auction->title }}
            </a>
        </h2>
    </header>
    
    <div class="flex-1 flex flex-col justify-center gap-2">
        <div class="space-y-2">
            <div class="flex justify-between items-center">
                <span class="text-xs text-gray-600 font-medium">Highest Bid</span>
                <span class="text-sm font-bold text-gray-800">${{ number_format($highestBid ?? $bid->auction->start_price, 2) }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-gray-600 font-medium">Your Bid</span>
                <span class="text-sm font-bold {{ $isHighest ? 'text-green-600' : 'text-red-600' }}">
                    ${{ number_format($bid->amount, 2) }}
                </span>
            </div>
            <div class="flex justify-between items-center pt-1 border-t border-gray-200">
                <span class="text-xs text-gray-600 font-medium flex items-center gap-1">
                    Time Left
                </span>
                <span class="text-xs font-semibold {{ $isClosed ? 'text-gray-500' : 'text-primary' }}">
                    {{ $isClosed ? 'Finished' : $timeLeft }}
                </span>
            </div>
        </div>
    </div>
    
    <div class="flex mt-2">
        @if($canReview)
        <button
            onclick="openReviewModal({{ $bid->auction->id }})"
            class="w-full px-3 py-2 rounded-lg font-bold shadow-md text-center text-xs transition-all transform hover:scale-105 bg-primary text-white hover:bg-primary-dark">
            {{ $buttonText }}
        </button>
        @else
            <a href="{{ route('auctions.show', $bid->auction->id) }}"
                class="w-full px-3 py-2 rounded-lg font-bold shadow-md text-center text-xs transition-all transform hover:scale-105 {{ $buttonClass }}">
                {{ $buttonText }}
            </a>
        @endif
    </div>
</article>
</div>

{{-- REVIEW MODAL --}}
<div
    id="review-modal-{{ $bid->auction->id }}"
    class="hidden fixed inset-0 z-50 flex items-start justify-center bg-black/60 p-4 pt-24">

    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-5">
        <h3 class="text-lg font-semibold mb-4">
            {{ $hasReview ? 'Edit your review' : 'Leave a review' }}
        </h3>

        <form
            action="{{ $hasReview
                ? route('reviews.update', $existingReview->id)
                : route('reviews.store', $bid->auction->id) }}"
            method="POST"
            class="space-y-3">

            @csrf
            @if($hasReview) @method('PATCH') @endif

            <input
                type="text"
                name="title"
                required
                placeholder="Title"
                value="{{ $hasReview ? $existingReview->title : '' }}"
                class="w-full border border-gray-200 rounded p-2">

            {{-- Stars --}}
<div class="flex items-center gap-2">
    <div id="stars-{{ $bid->auction->id }}" class="flex gap-1 text-2xl">
        @for($i = 1; $i <= 5; $i++)
            <button type="button" class="star-btn" data-value="{{ $i }}" aria-label="Rate {{ $i }}">
                <svg class="w-6 h-6 transition-colors duration-200" viewBox="0 0 24 24" fill="{{ $hasReview && $i <= $existingReview->rating ? '#f6c14b' : 'none' }}" stroke="{{ $hasReview && $i <= $existingReview->rating ? '#f6c14b' : '#cbd5e1' }}" stroke-width="1.5">
                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                </svg>
            </button>
        @endfor
    </div>
    <input
        type="number"
        id="rating-input-{{ $bid->auction->id }}"
        name="rating"
        value="{{ $hasReview ? $existingReview->rating : 0 }}"
        min="1"
        max="5"
        class="sr-only"
        required>
</div>

            <textarea
                name="comment"
                rows="4"
                placeholder="Comment (optional)"
                class="w-full border border-gray-200 rounded p-2 resize-y">{{ $hasReview ? $existingReview->comment : '' }}</textarea>

            <div class="flex justify-end gap-2 pt-3">
                <button
                    type="button"
                    onclick="closeReviewModal({{ $bid->auction->id }})"
                    class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700">
                    Save
                </button>
            </div>
        </form>

        @if($hasReview)
            <form
                action="{{ route('reviews.destroy', $existingReview->id) }}"
                method="POST"
                class="mt-3 text-right">
                @csrf @method('DELETE')
                <button class="text-sm text-rose-600 hover:underline">
                    Delete review
                </button>
            </form>
        @endif
    </div>
</div>

<script>
    window.openReviewModal = function (auctionId) {
        document.getElementById(`review-modal-${auctionId}`).classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    window.closeReviewModal = function (auctionId) {
        document.getElementById(`review-modal-${auctionId}`).classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    window.setRating = function (auctionId, value) {
        document.getElementById(`rating-input-${auctionId}`).value = value;
    }
</script>

<script>
    function initStars(auctionId) {
        const starsContainer = document.getElementById(`stars-${auctionId}`);
        const ratingInput = document.getElementById(`rating-input-${auctionId}`);
        const stars = starsContainer.querySelectorAll('button.star-btn');

        stars.forEach(star => {
            star.addEventListener('click', () => {
                const value = parseInt(star.dataset.value);
                ratingInput.value = value;

                stars.forEach(s => {
                    const svg = s.querySelector('svg');
                    if (parseInt(s.dataset.value) <= value) {
                        svg.setAttribute('fill', '#f6c14b');
                        svg.setAttribute('stroke', '#f6c14b');
                        svg.classList.add('scale-110'); // pequena animação
                        setTimeout(() => svg.classList.remove('scale-110'), 150);
                    } else {
                        svg.setAttribute('fill', 'none');
                        svg.setAttribute('stroke', '#cbd5e1');
                    }
                });
            });

            // Hover effect
            star.addEventListener('mouseenter', () => {
                const hoverValue = parseInt(star.dataset.value);
                stars.forEach(s => {
                    const svg = s.querySelector('svg');
                    if (parseInt(s.dataset.value) <= hoverValue) {
                        svg.setAttribute('fill', '#f6c14b');
                        svg.setAttribute('stroke', '#f6c14b');
                    } else {
                        svg.setAttribute('fill', 'none');
                        svg.setAttribute('stroke', '#cbd5e1');
                    }
                });
            });

            star.addEventListener('mouseleave', () => {
                const currentValue = parseInt(ratingInput.value);
                stars.forEach(s => {
                    const svg = s.querySelector('svg');
                    if (parseInt(s.dataset.value) <= currentValue) {
                        svg.setAttribute('fill', '#f6c14b');
                        svg.setAttribute('stroke', '#f6c14b');
                    } else {
                        svg.setAttribute('fill', 'none');
                        svg.setAttribute('stroke', '#cbd5e1');
                    }
                });
            });
        });
    }

    // Inicializa para cada modal (chame isto depois de abrir o modal)
    window.openReviewModal = function (auctionId) {
        document.getElementById(`review-modal-${auctionId}`).classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        initStars(auctionId); // ativa animação das estrelas
    }

    window.closeReviewModal = function (auctionId) {
        document.getElementById(`review-modal-${auctionId}`).classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
</script>