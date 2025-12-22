@extends('layouts.app')

@section('title', $auction->title . ' | ' . config('app.name'))

@section('content')
<div class="max-w-[1200px] w-full mx-auto px-4 mt-10 gap-5 overflow-x-hidden">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

        {{-- LEFT: Main content (imagens + descrição) --}}
        <div class="md:col-span-2 space-y-6">

            {{-- CATEGORY + ACTIONS --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span
                        class="inline-block text-xs font-semibold uppercase tracking-wide text-indigo-700 bg-indigo-100 px-2 py-1 rounded">
                        {{ $auction->category->name ?? 'No category' }}
                    </span>
                    <div class="text-sm text-gray-500">• {{ $auction->followers->count() }}
                        follower{{ $auction->followers->count() == 1 ? '' : 's' }}</div>
                    @auth
                    @if(
                    $auction->user &&
                    $auction->user->id !== Auth::id() &&
                    $auction->status === 'Open'
                    )
                    @if(!$auction->isFollowedBy(Auth::user()))
                    <form action="{{ route('auctions.follow', $auction) }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium
                                       text-indigo-700 bg-indigo-50 border border-indigo-200 rounded-full
                                       hover:bg-indigo-100 hover:border-indigo-300 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Follow
                        </button>
                    </form>
                    @else
                    <form action="{{ route('auctions.unfollow', $auction) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium
                                       text-rose-700 bg-rose-50 border border-rose-200 rounded-full
                                       hover:bg-rose-100 hover:border-rose-300 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6"></path>
                            </svg>
                            Unfollow
                        </button>
                    </form>
                    @endif
                    @endif
                    @endauth


                </div>

                @php
                $user = Auth::user();
                $isOwner = $user && $auction->user && $auction->user->id === $user->id;
                $base = $isOwner ? 'auctions' : 'admin.auctions';
                $admin = Auth::guard('admin')->user();
                $isEditable = $auction->end_date > now();
                $noBids = !$auction->lastBid();
                $open = $auction->status != 'Closed';
                @endphp

                @if((($isOwner && $noBids) || $admin) && $isEditable && $open)
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route($base . '.edit', $auction->id) }}" class="inline-block">
                        <button
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded-md shadow-sm text-sm transition">
                            Edit
                        </button>
                    </a>
                    @if($noBids)
                    <form action="{{ route($base . '.change', $auction->id) }}" method="POST"
                        onsubmit="return confirm('{{ $auction->status == 'Open' ? 'Are you sure you want to temporarily close this auction?' : 'Are you sure you want to reopen your auction?' }}');"
                        class="inline">
                        @csrf @method('PATCH')
                        <button
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-md text-sm shadow-sm transition">
                            {{ $auction->status == 'Open' ? 'Close' : 'Reopen' }}
                        </button>
                    </form>

                    <form action="{{ route($base . '.destroy', $auction->id) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this auction?');" class="inline">
                        @csrf @method('DELETE')
                        <button
                            class="bg-rose-600 hover:bg-rose-700 text-white px-3 py-2 rounded-md text-sm shadow-sm transition">
                            Delete
                        </button>
                    </form>
                    @endif
                </div>
                @endif
            </div>

            {{-- TITLE --}}
            <div>
                <h1 class="text-3xl md:text-4xl font-extrabold leading-tight text-gray-900">
                    {{ $auction->title }}
                </h1>
                <p class="text-lg text-gray-600 mt-1">{{ optional($auction->item)->name ?? 'No item name available' }}
                </p>
            </div>

            {{-- IMAGE HERO + THUMBNAILS --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-50 to-white p-4 md:p-8">
                    @php $images = collect(optional($auction->item)->images ?? []); @endphp
                    @if($images->count() > 0)
                        <div class="flex flex-col gap-4">
                            <div class="relative flex justify-center items-center">
                                <img id="main-image" src="{{ $images[0]->url }}" alt="{{ $auction->title }}"
                                    class="rounded-lg shadow-md w-full max-h-[420px] md:max-h-[520px] object-contain bg-white border border-gray-100" >
                                @if($images->count() > 1)
                                    <button id="prevBtn" aria-label="Previous image"
                                        class="absolute left-2 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white p-2 rounded-full shadow text-xl">‹</button>
                                    <button id="nextBtn" aria-label="Next image"
                                        class="absolute right-2 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white p-2 rounded-full shadow text-xl">›</button>
                                @endif
                                <button id="open-lightbox" aria-label="Open image lightbox"
                                    class="absolute right-2 bottom-2 bg-black/70 text-white px-3 py-1.5 rounded-md text-xs hover:bg-black/80">View</button>
                            </div>
                            @if($images->count() > 1)
                                <div class="flex gap-2 justify-center items-center overflow-x-auto py-1">
                                    @foreach($images as $index => $img)
                                        <button class="thumb group relative rounded-md overflow-hidden border-2 border-transparent focus:outline-none focus:border-indigo-500 transition" data-index="{{ $index }}">
                                            <img src="{{ $img->url }}" alt="Thumbnail {{ $index + 1 }}" class="w-16 h-12 object-contain group-hover:opacity-80 transition" >
                                            @if($index === 0)
                                                <span class="absolute inset-0 border-2 border-indigo-500 rounded-md pointer-events-none"></span>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        {{-- Lightbox modal --}}
                        <div id="lightbox" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/80 p-4">
                            <div class="max-w-3xl w-full">
                                <div class="relative">
                                    <img id="lightbox-img" src="{{ $images[0]->url }}" alt="Lightbox image"
                                        class="w-full max-h-[70vh] object-contain rounded-md bg-white" >
                                    <button id="close-lightbox" class="absolute right-3 top-3 bg-white/90 rounded-full p-2 shadow">✕</button>
                                    <button id="lb-prev" class="absolute left-3 top-1/2 -translate-y-1/2 bg-white/90 rounded-full p-2 shadow">‹</button>
                                    <button id="lb-next" class="absolute right-12 top-1/2 -translate-y-1/2 bg-white/90 rounded-full p-2 shadow">›</button>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="p-12 text-center text-gray-400">No images available.</div>
                    @endif
                </div>
            </div>

            {{-- CONDITION --}}
            <div class="bg-white p-5 rounded-lg shadow-sm">
                <h3 class="text-lg font-semibold mb-2">Condition</h3>
                <p class="text-gray-700 break-words">
                    {{ $auction->item->condition ?? 'No condition available.' }}
                </p>
            </div>

            {{-- DESCRIPTION --}}
            <div class="bg-white p-5 rounded-lg shadow-sm">
                <h3 class="text-lg font-semibold mb-2">Description</h3>

                <div class="prose prose-gray max-w-none
                                prose-p:leading-relaxed
                                break-words hyphens-auto">
                    {!! nl2br(e($auction->description ?? 'No description available.')) !!}
                </div>
            </div>


            {{-- ATTRIBUTES --}}
            <div class="bg-white p-5 rounded-lg shadow-sm">
                <h3 class="text-lg font-semibold mb-3">Details</h3>
                @if(optional($auction->item)->attributes && collect($auction->item->attributes)->count() > 0)
                <dl class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach(collect($auction->item->attributes) as $attr)
                    <div class="border border-gray-100 rounded-lg p-4 flex flex-col">
                        <dt class="text-sm font-medium text-gray-500 mb-1 break-words">
                            {{ $attr->title }}
                        </dt>
                        <dd class="text-gray-800 break-words">
                            {{ $attr->description }}
                        </dd>
                    </div>
                    @endforeach
                </dl>
                @else
                <p class="text-gray-400">No attributes available.</p>
                @endif
            </div>

            @php
            $hasReview = isset($existingReview) && $existingReview !== null;
            @endphp


            {{-- SELLER + REVIEW --}}
            <div class="bg-white p-5 rounded-lg shadow-sm">
                <div class="flex items-start gap-4">
                    @if($auction->user)
                    <img src="{{ $auction->user->getProfileImage() }}" alt="Seller"
                        class="w-16 h-16 rounded-full object-cover shadow-sm">
                    <div class="flex-1">
                        <a href="{{ route('users.show', $auction->user->id) }}"
                            class="text-lg font-semibold hover:underline text-gray-900">
                            {{ $auction->user->username ?? $auction->user->name }}
                        </a>
                        <p class="text-sm text-gray-500 mt-1">Seller since
                            {{ optional($auction->user->creation_date)->format('M Y') ?? '—' }}
                        </p>
                        <strong>Rating:</strong>
                        @if($auction->user->rating==0)
                        No ratings yet
                        @else
                        <span style="color:#ffcc00; font-size:18px;">
                            {{ str_repeat('★', $auction->user->rating) }}
                        </span>
                        <span style="color:#ccc; font-size:18px;">
                            {{ str_repeat('★', 5 - $auction->user->rating) }}
                        </span>
                        @endif
                    </div>
                    @auth
                    @php
                    $status = $auction->status;
                    $highestBid = $auction->lastBid()?->amount ?? $auction->start_price;
                    $notOwner = $auction->user->id != Auth::user()->id;
                    $isClosed = $status === 'Closed';
                    $canReview = $highestBid && $isClosed && $notOwner;
                    @endphp
                    @if($canReview)
                    <button onclick="document.getElementById('review-box').classList.toggle('hidden')"
                        class="ml-auto bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded-md text-sm">
                        {{ $hasReview ? 'Edit Review' : 'Review' }} </button>
                    @endif
                    @endauth
                    @else
                    <p class="text-gray-400">No seller information available.</p>
                    @endif
                </div>

                {{-- Review box --}}
                <div id="review-box" class="hidden mt-4">
                    <form
                        action="{{ $hasReview ? route('reviews.update', $existingReview->id) : route('reviews.store', $auction->id) }}"
                        method="POST" class="space-y-3">
                        @csrf @if($hasReview) @method('PATCH') @endif
                        <input type="text" name="title" required placeholder="Title"
                            value="{{ $hasReview ? $existingReview->title : '' }}"
                            class="w-full border border-gray-200 rounded p-2">
                        <div class="flex items-center gap-2">
                            <div id="stars" class="flex gap-1 text-2xl">
                                @for($i = 1; $i <= 5; $i++)
                                    <button type="button" class="star-btn" data-value="{{ $i }}" aria-label="Rate {{ $i }}">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24"
                                        fill="{{ $hasReview && $i <= $existingReview->rating ? '#f6c14b' : 'none' }}"
                                        stroke="{{ $hasReview && $i <= $existingReview->rating ? '#f6c14b' : '#cbd5e1' }}"
                                        stroke-width="1.5">
                                        <path
                                            d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"></path>
                                    </svg>
                                    </button>
                                    @endfor
                            </div>
                            <input type="number" name="rating" id="rating-input"
                                value="{{ $hasReview ? $existingReview->rating : 0 }}" min="1" max="5" class="sr-only"
                                required>
                        </div>
                        <textarea name="comment" rows="4" placeholder="Comment (optional)"
                            class="w-full border border-gray-200 rounded p-2 resize-y">{{ $hasReview ? $existingReview->comment : '' }}</textarea>

                        <div class="flex gap-3">
                            <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Submit</button>
                            <button type="button"
                                onclick="document.getElementById('review-box').classList.add('hidden')"
                                class="bg-gray-300 hover:bg-gray-400 px-4 py-2 rounded">Cancel</button>
                            @if($hasReview)
                            <form action="{{ route('reviews.destroy', $existingReview->id) }}" method="POST"
                                class="inline">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="bg-rose-600 hover:bg-rose-700 text-white px-3 py-2 rounded">Delete</button>
                            </form>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- LATEST REVIEWS (accordion) --}}
            <div class="bg-white p-5 rounded-xl shadow-sm">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Reviews given to this user</h3>

                    @if($allReviews->count() > 2)
                    <button id="toggle-reviews" class="text-sm font-medium text-indigo-600 hover:underline"
                        onclick="toggleReviews()">
                        Show all
                    </button>
                    @endif
                </div>

                <div id="reviews-list" class="mt-4 space-y-4">
                    @foreach($allReviews as $index => $review)
                    <article class="p-4 border border-gray-100 rounded-lg bg-gray-50
                               {{ $index >= 2 ? 'hidden extra-review' : '' }}">

                        {{-- Stars --}}
                        <div class="flex items-center text-yellow-400 mb-1">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="text-lg">
                                {{ $i <= $review->rating ? '★' : '☆' }}
                                </span>
                                @endfor
                        </div>

                        {{-- Title --}}
                        <h4 class="font-semibold text-gray-800 leading-tight">
                            {{ $review->title }}
                        </h4>

                        {{-- Comment --}}
                        @if($review->comment)
                        <p class="mt-2 text-gray-700 text-sm leading-relaxed">
                            {{ $review->comment }}
                        </p>
                        @endif

                        {{-- Meta --}}
                        <div class="mt-3 text-xs text-gray-500 flex flex-wrap gap-x-1">
                            <span>By</span>
                            <a href="{{ route('users.show', $review->sender->id) }}"
                                class="hover:underline font-medium">
                                {{ $review->sender->username ?? $review->sender->name }}
                            </a>
                            <span>·</span>
                            <span>On</span>
                            <a href="{{ route('auctions.show', $review->auction->id) }}" class="hover:underline">
                                {{ $review->auction->title }}
                            </a>
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- RIGHT: Sticky sidebar with price + bid --}}
        <aside class="md:sticky md:top-24 space-y-5">

            <div class="bg-gradient-to-br from-white to-indigo-50 border border-gray-50 rounded-xl p-5 shadow-md space-y-5">

                {{-- Countdown / start date --}}
                @if($auction->start_date > now())
                <p class="text-sm text-gray-500 mb-0">Starts on</p>
                <div class="text-lg font-semibold text-gray-900">{{ $auction->start_date }}</div>
                @else
                <p class="text-sm text-gray-500 mb-0">Time remaining</p>
                <div id="countdown" data-end="{{ $auction->end_date }}" class="text-2xl font-bold text-indigo-700 mt-1">
                </div>
                @endif

                {{-- PRICES --}}
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div>
                        <p class="text-xs text-gray-500">Start Price</p>
                        <div class="text-lg font-semibold">
                            {{ $auction->start_price ? "€ " . $auction->start_price : "—" }}
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Buy now</p>
                        <div class="text-lg font-semibold"> {{ $maxBid ? "€ $maxBid" : "—" }} </div>
                    </div>
                </div>

                {{-- CURRENT BID --}}
                <div class="mt-4">
                    <p class="text-xs text-gray-500">Current Bid</p>
                    <div class="text-3xl font-extrabold text-gray-900 mt-1">
                        {{ $auction->lastBid()?->amount ? '€ ' . $auction->lastBid()?->amount : 'No bids yet' }}
                    </div>
                </div>

                {{-- BID AND AUTO-BID FORM --}}
                @php
                $userCredit = Auth::check() ? Auth::user()->credit : 0;
                $minBid = $currentBid;
                $canPlaceBid = $userCredit >= $minBid;
                $canBuyNow = $userCredit >= $maxBid;
                $userIsWinning = Auth::check() && $auction->lastBid() && $auction->lastBid()->id_user === Auth::id();
                $currentBid = $auction->lastBid()?->amount ?? $auction->start_price;
                $addCreditUrl = Auth::check() ? route('users.credit.add', Auth::id()) : route('login');
                @endphp

                {{-- feedback messages --}}
                <div class="text-sm mt-2 mb-4">
                    @if($auction->status !== 'Open')
                    <div class="text-rose-600 text-center">This auction is not open.</div>
                    @elseif($auction->start_date > now())
                    <div class="text-rose-600 text-center">This auction has not started yet.</div>
                    @elseif(!$user)
                    <div class="text-rose-600 text-center">You must log in to bid.</div>
                    @elseif($auction->user && $auction->user->id === $user->id)
                    <div class="text-rose-600 text-center">You are the owner; you cannot bid.</div>
                    @elseif($userIsWinning)
                    <div class="text-emerald-600 text-center">You are winning! No need to bid.</div>
                    @elseif(session('bid_error'))
                    <div class="text-rose-600 text-center">{{ session('bid_error') }}</div>
                    @elseif(!$canPlaceBid)
                    <div class="text-rose-600 text-center">Insufficient credit</div>
                    @endif
                </div>

                {{-- NORMAL BID FORM --}}
                <form id="bid-form-{{ $auction->id }}" action="{{ route('auctions.bid', $auction) }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="auction_id" value="{{ $auction->id }}">

                    <input type="number" name="amount" step="0.01" min="{{ $minBid }}" placeholder="Your bid..." required
                        class="w-full p-3 border border-gray-200 rounded" id="bid-amount-input-{{ $auction->id }}">

                    {{-- Place Bid --}}
                    <button type="submit"
                        onclick="if(!{{ $canPlaceBid ? 'true' : 'false' }}) { 
                        event.preventDefault(); 
                        if(confirm('Insufficient credit. Add credit?')) { 
                        window.location='{{ $addCreditUrl }}'; 
                        } 
                        }"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded font-semibold disabled:opacity-20"
                        @if($auction->status !== 'Open' || !$user || ($auction->user && $auction->user->id === $user->id) || $userIsWinning || $auction->start_date > now()) disabled @endif>
                        Place bid
                    </button>

                    {{-- Buy Now --}}
                    @if($maxBid)
                    <button type="button"
                            onclick="if({{ $canBuyNow ? 'true' : 'false' }}){ buyNow({{ $auction->id }}, {{ $maxBid }}) } else { if(confirm('Insufficient credit. Add credit?')) { window.location='{{ $addCreditUrl }}'; } }"
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 rounded font-semibold disabled:opacity-20"
                            @if($auction->status !== 'Open' || !$user || ($auction->user && $auction->user->id === $user->id) || $auction->start_date > now()) disabled @endif>
                        Buy Now for € {{ number_format($maxBid,2) }}
                    </button>
                    @endif
                </form>

                @php
                $autoBidStep = max(0.01, $auction->max_price * 0.005);
                $autoBidMin = $currentBid + $autoBidStep;
                $autoBidDisabled =
                    $auction->status !== 'Open' ||
                    !$user ||
                    ($auction->user && $auction->user->id === $user->id) ||
                    $userIsWinning ||
                    $auction->start_date > now();
                @endphp

                {{-- AUTO-BID FORM --}}
                <div class="pt-1">
                    <button type="button"
                            onclick="toggleAutoBid()"
                            class="flex items-center justify-between w-full text-sm font-medium text-indigo-600">
                        Auto bidding
                        <span id="autoBidChevron">▸</span>
                    </button>

                    @php
                        $currentAutoBid = null;
                        if (Auth::check()) {
                            $currentAutoBid = $auction->autoBids()->where('id_user', Auth::id())->latest('date')->first();
                        }
                        $autoBidIsActive = $currentAutoBid && $currentAutoBid->max_amount > $currentBid;
                    @endphp

                    <div id="autoBidBox" class="hidden mt-4 space-y-3">
                        @if($autoBidIsActive)
                            <div class="text-indigo text-sm">
                                <strong>You are currently auto-bidding</strong><br>
                                Until: <span class="font-semibold">€ {{ number_format($currentAutoBid->max_amount, 2) }}</span><br>
                                With a step of: <span class="font-semibold">€ {{ number_format($currentAutoBid->step, 2) }}</span>
                            </div>
                        @else
                        <form action="{{ route('auctions.autoBid', $auction) }}" method="POST" class="space-y-3">
                            @csrf
                            <p class="text-xs text-gray-500">
                                We will automatically bid for you up to your maximum and with the interval you define.
                            </p>
                            <input type="hidden" name="auction_id" value="{{ $auction->id }}">
                            <input
                                type="number"
                                name="auto_bid_max"
                                step="0.01"
                                min="{{ $autoBidMin }}"
                                placeholder="Maximum auto-bid amount..."
                                required
                                class="w-full p-3 border rounded {{ $autoBidDisabled ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                {{ $autoBidDisabled ? 'readonly' : '' }}
                            >
                            <input
                                type="number"
                                name="auto_bid_step"
                                step="0.01"
                                min="{{ $autoBidStep }}"
                                placeholder="Increment step..."
                                required
                                class="w-full p-3 border rounded {{ $autoBidDisabled ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                {{ $autoBidDisabled ? 'readonly' : '' }}
                            >
                            <button
                                onclick="return handleAutoBidClick({{ $canBuyNow ? 'true' : 'false' }}, {{ $autoBidDisabled ? 'true' : 'false' }})"
                                type="submit"
                                class="w-full bg-complementary hover:bg-complementary-dark text-white py-2 rounded font-semibold disabled:opacity-20"
                            >
                                Enable Auto-Bid
                            </button>
                        </form>
                        @endif
                    </div>
                </div>

            </div>

            {{-- LATEST BIDDERS --}}
            <div class="bg-white border border-gray-50 rounded-xl p-4 shadow-sm">
                <h4 class="font-semibold text-gray-900">Latest Bidders</h4>
                @if($latestBids->count() > 0)
                <div class="overflow-x-auto mt-3">
                    <table class="min-w-full text-gray-700 text-sm">
                        <tbody id="latest-bids">
                            @foreach($latestBids as $bid)
                            @php $isDeletedBidder = $bid->user && $bid->user->status === 'Deleted'; @endphp
                            <tr>
                                <td class="py-1 pr-4 {{ $isDeletedBidder ? 'text-gray-400 italic' : '' }}">{{ $bid->user->name ?? 'Unknown user' }}</td>
                                <td class="py-1 pr-4 block md:hidden lg:block">{{ $bid->date->diffForHumans() }}</td>
                                <td class="py-1">€ {{ $bid->amount }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tbody id="all-bids" class="hidden">
                            @foreach($allBids as $bid)
                            @php $isDeletedBidder = $bid->user && $bid->user->status === 'Deleted'; @endphp
                            <tr>
                                <td class="py-1 pr-4 {{ $isDeletedBidder ? 'text-gray-400 italic' : '' }}">{{ $bid->user->name ?? 'Unknown user' }}</td>
                                <td class="py-1 pr-4 block md:hidden lg:block">{{ $bid->date->diffForHumans() }}</td>
                                <td class="py-1">€ {{ $bid->amount }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if($allBids->count() > 5)
                <button id="toggle-bids"
                    class="mt-3 w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded">Show All Bids</button>
                @endif
                @else
                <p class="text-gray-400 mt-2">No bids yet.</p>
                @endif
            </div>
        
            {{-- REPORT BUTTON --}}

            <div class="md:sticky md:top-24">
                @auth
                @if($auction->user && $auction->user->id !== Auth::id())
                @php
                $alreadyReported = \App\Models\Report::where('id_creator', Auth::id())->where('id_auction', $auction->id)->exists();
                @endphp

                <div class=" p-4 text-center mt-4">
                    @if(!$alreadyReported)
                    <button onclick="openReportModal()" class="text-sm text-rose-600 underline">Report this auction</button>
                    @else
                    <p class="text-sm text-gray-500">You already reported this auction.</p>
                    @endif
                </div>
                @endif
                @endauth
                
            </div>
        </aside>
    </div>
</div>

<script>
        window.auctionId = {{ $auction->id }};
</script>

{{-- Report modal --}}
<div id="report-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
    <div class="bg-white w-full max-w-md rounded-lg p-5">
        <h3 class="text-lg font-semibold">Report auction</h3>
        <form action="{{ route('reports.store', $auction->id) }}" method="POST" class="mt-3">
            @csrf
            <textarea name="reason" required rows="4" placeholder="Describe the reason..."
                class="w-full border border-gray-200 rounded p-2"></textarea>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" onclick="closeReportModal()"
                    class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded bg-rose-600 text-white hover:bg-rose-700">Submit
                    report</button>
            </div>
        </form>
    </div>
</div>

{{-- LIGHTBOX & GALLERY JS (vanilla, touch friendly) --}}
    <script>
        window.auctionId = {{ $auction->id }};
    </script>

    {{-- LIGHTBOX & GALLERY JS (vanilla, touch friendly) --}}
    <script>
        (function () {
            // elements
            const thumbs = document.querySelectorAll('.thumb');
            const mainImage = document.getElementById('main-image');
            const images = @json(optional($auction->item)->images ? collect($auction->item->images)->map(fn($i) => $i->url)->values() : []);
            let current = 0;

            function setMain(idx) {
                if (!images[idx]) return;
                current = idx;
                mainImage.src = images[idx];
                // highlight thumb
                thumbs.forEach(t => t.classList.remove('ring-2', 'ring-indigo-500'));
                if (thumbs[idx]) thumbs[idx].classList.add('ring-2', 'ring-indigo-500');
                // also update lightbox image if open
                const lbImg = document.getElementById('lightbox-img');
                if (lbImg) lbImg.src = images[idx];
            }

            thumbs.forEach(btn => {
                btn.addEventListener('click', () => setMain(parseInt(btn.dataset.index)));
            });

            // prev/next buttons
            const prev = document.getElementById('prevBtn');
            const next = document.getElementById('nextBtn');
            if (prev) prev.addEventListener('click', () => setMain((current - 1 + images.length) % images.length));
            if (next) next.addEventListener('click', () => setMain((current + 1) % images.length));

            // touch swipe on main image
            (function () {
                const el = document.getElementById('main-image-wrapper') || mainImage;
                let startX = 0;
                el && el.addEventListener('touchstart', (e) => startX = e.changedTouches[0].clientX);
                el && el.addEventListener('touchend', (e) => {
                    const endX = e.changedTouches[0].clientX;
                    const diff = endX - startX;
                    if (Math.abs(diff) > 40) {
                        if (diff < 0) setMain((current + 1) % images.length);
                        else setMain((current - 1 + images.length) % images.length);
                    }
                });
            })();

            // lightbox
            const lightbox = document.getElementById('lightbox');
            const openLB = document.getElementById('open-lightbox');
            const closeLB = document.getElementById('close-lightbox');
            const lbPrev = document.getElementById('lb-prev');
            const lbNext = document.getElementById('lb-next');
            if (openLB) openLB.addEventListener('click', () => {
                lightbox.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            });
            if (closeLB) closeLB.addEventListener('click', () => {
                lightbox.classList.add('hidden');
                document.body.style.overflow = 'auto';
            });
            if (lbPrev) lbPrev.addEventListener('click', () => setMain((current - 1 + images.length) % images.length));
            if (lbNext) lbNext.addEventListener('click', () => setMain((current + 1) % images.length));
            if (lightbox) lightbox.addEventListener('click', (e) => {
                if (e.target === lightbox) {
                    lightbox.classList.add('hidden');
                    document.body.style.overflow = 'auto';
                }
            });

            // set initial
            setMain(0);

            // stars rating (review)
            const stars = document.querySelectorAll('.star-btn');
            const ratingInput = document.getElementById('rating-input');
            stars.forEach(s => {
                s.addEventListener('click', () => {
                    const v = parseInt(s.dataset.value);
                    ratingInput.value = v;
                    stars.forEach(btn => {
                        const svg = btn.querySelector('svg');
                        if (parseInt(btn.dataset.value) <= v) {
                            svg.setAttribute('fill', '#f6c14b');
                            svg.setAttribute('stroke', '#f6c14b');
                        } else {
                            svg.setAttribute('fill', 'none');
                            svg.setAttribute('stroke', '#cbd5e1');
                        }
                    });
                });
            });

            // toggle bids & reviews
            const toggleBids = document.getElementById('toggle-bids');
            if (toggleBids) {
                toggleBids.addEventListener('click', () => {
                    const all = document.getElementById('all-bids');
                    const latest = document.getElementById('latest-bids');
                    const hidden = all.classList.contains('hidden');
                    if (hidden) {
                        all.classList.remove('hidden');
                        latest.classList.add('hidden');
                        toggleBids.textContent = 'Show Less';
                    } else {
                        all.classList.add('hidden');
                        latest.classList.remove('hidden');
                        toggleBids.textContent = 'Show All Bids';
                    }
                });
            }

            const toggleRev = document.getElementById('toggle-reviews');
            if (toggleRev) {
                toggleRev.addEventListener('click', () => {
                    const all = document.getElementById('all-reviews');
                    const latest = document.getElementById('latest-reviews');
                    const hidden = all.classList.contains('hidden');
                    if (hidden) {
                        all.classList.remove('hidden');
                        latest.classList.add('hidden');
                        toggleRev.textContent = 'Show Less';
                    } else {
                        all.classList.add('hidden');
                        latest.classList.remove('hidden');
                        toggleRev.textContent = 'Show All';
                    }
                });
            }

            // report modal
            window.openReportModal = function () {
                document.getElementById('report-modal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
            window.closeReportModal = function () {
                document.getElementById('report-modal').classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        })();
    </script>

    {{-- Countdown --}}
    <script>
        (function () {
            const countdownEl = document.getElementById('countdown');
            if (!countdownEl) return;
            const end = new Date(countdownEl.dataset.end);

            function update() {
                const now = new Date();
                let diff = end - now;
                if (diff <= 0) {
                    countdownEl.textContent = 'Finished';
                    return;
                }
                const d = Math.floor(diff / 86400000);
                diff %= 86400000;
                const h = Math.floor(diff / 3600000);
                diff %= 3600000;
                const m = Math.floor(diff / 60000);
                const s = Math.floor((diff % 60000) / 1000);
                countdownEl.textContent = `${d}d ${h}h ${m}m ${s}s`;
            }
            update();
            setInterval(update, 1000);
        })();
    </script>

    {{-- Reviews --}}
    <script>
        function toggleReviews() {
            const hidden = document.querySelectorAll('.extra-review');
            const button = document.getElementById('toggle-reviews');

            hidden.forEach(el => el.classList.toggle('hidden'));

            button.textContent =
                button.textContent === 'Show all'
                    ? 'Show less'
                    : 'Show all';
        }
    </script>


    {{-- Buy Now --}}
    <script>
        function buyNow(auctionId, maxBid) {
            if (confirm(`Are you sure you want to buy this auction for €${maxBid}?`)) {
                const form = document.getElementById(`bid-form-${auctionId}`);
                const input = form.querySelector('input[name="amount"]');
                input.value = maxBid; // define o valor do Buy Now
                form.submit();
            }
        }

        // Toggle advanced bidding (auto-bid) form
        function toggleAutoBid() {
            const box = document.getElementById('autoBidBox');
            const chevron = document.getElementById('autoBidChevron');
            if (box.classList.contains('hidden')) {
                box.classList.remove('hidden');
                chevron.textContent = '▾';
            } else {
                box.classList.add('hidden');
                chevron.textContent = '▸';
            }
        }
    </script>

    <script>
    function handleAutoBidClick(canBuyNow, isDisabled) {

        // UI-disabled state
        if (isDisabled) {
            alert('You cannot enable auto-bid in the current state.');
            return false;
        }

        // Credit check
        if (!canBuyNow) {
            if (confirm('Insufficient credit. Add credit?')) {
                window.location.href = "{{ $addCreditUrl }}";
            }
            return false;
        }

        // Final confirmation
        return confirm('Are you sure you want to enable auto-bid?');
    }
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('bid-amount-input-{{ $auction->id }}');
        if (!input) return;
        const currentBid = {{ $auction->lastBid()?->amount ?? 'null' }};
                    const maxBid = {{ $maxBid ?? 'null' }};
        input.addEventListener('input', function() {
            let value = parseFloat(input.value);
                        if (currentBid !== null && value <= currentBid) {
                            input.setCustomValidity('Please enter a value greater than ' + currentBid);
                        } else if (maxBid !== null && value > maxBid) {
                            input.setCustomValidity('No need for a bid higher than €' + maxBid + ". Use Buy Now button instead.");
                        } else {
                            input.setCustomValidity('');
                        }
        });
        input.addEventListener('invalid', function() {
                        let value = parseFloat(input.value);
                        if (currentBid !== null && value <= currentBid) {
                            input.setCustomValidity('Please enter a value greater than ' + currentBid);
                        } else if (maxBid !== null && value > maxBid) {
                            input.setCustomValidity('No need for a bid higher than €' + maxBid + ". Use Buy Now button instead.");
                        } else {
                            input.setCustomValidity('');
                        }
        });
    });
    </script>

@endsection