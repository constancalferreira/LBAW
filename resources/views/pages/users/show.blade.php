@extends('layouts.app')

@section('title', $user->username . ' | ' . config('app.name'))

@section('content')

<header class="max-w-[1200px] w-full mx-auto px-4 mt-12 flex items-center gap-5" aria-label="User profile header">
    <!-- if i am seeing my profile... -->
    <h1 class="text-3xl font-bold" id="profile-title">{{ $user->name }} <span class="text-gray-500 font-normal">({{ $user->username }})</span></h1>
    @if(auth()->check() && auth()->id() === $user->id)
        <a href="{{ route('users.edit', $user->id) }}" class="ml-4 inline-block bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded transition" aria-label="Edit your profile">Edit Profile</a>
    @endif
</header>


<section class="max-w-[1200px] w-full mx-auto px-4 flex flex-wrap gap-12 my-8">
    
    <!-- COLUMN 1 -->
    <div class="flex-1 min-w-[300px] flex flex-col gap-10">

        <!-- ROW 1  -->
        <div class="flex flex-wrap gap-10 items-center">
            
            <div id="user-image" class="shrink-0 w-full md:w-48 flex justify-start md:block">
                <img 
                    src="{{ $user->getProfileImage() }}" 
                    alt="Profile picture of {{ $user->name }}"
                    class="w-40 h-40 md:w-full md:h-48 object-cover rounded-full md:rounded-lg border-4 shadow-md"
                    aria-labelledby="profile-title"
                >
            </div>

            <div id="user-info" class="flex-1">
                <ul class="space-y-1">
                    <li><span class="font-semibold" id="email-label">Email:</span> <span aria-labelledby="email-label">{{ $user->email }}</span></li>
                    @if(auth()->check() && auth()->id() === $user->id)
                        <li><span class="font-semibold" id="address-label">Address:</span> <span aria-labelledby="address-label">{{ $user->address ?? 'N/A' }}</span></li>
                        <li><span class="font-semibold" id="credit-label">Credit:</span> <span aria-labelledby="credit-label">${{ number_format($user->credit, 2) }}</span></li>
                    @endif
                    <li><span class="font-semibold" id="created-label">Account Created:</span> <span aria-labelledby="created-label">{{ optional($user->creation_date)->format('d M Y') ?? 'N/A' }}</span></li>
                    <li><span class="font-semibold" id="status-label">Status:</span> <span aria-labelledby="status-label">{{ $user->status ?? 'Active' }}</span></li>
                </ul>
            </div>
        </div>

        <!-- ROW 2 -->
        <div id="user-reviews" class="">
            <h2 class="text-lg font-semibold mb-1" id="user-reviews-title">What others think of me...</h2>
            <div class="mb-0" aria-labelledby="user-reviews-title">
                <strong>Rating:</strong>
                @if($user->rating==0)
                    <span>No ratings yet</span>
                @else
                <span style="color:#ffcc00; font-size:18px;" aria-label="User rating: {{ $user->rating }} out of 5 stars">
                    {{ str_repeat('★', $user->rating) }}
                </span>
                <span style="color:#ccc; font-size:18px;">
                    {{ str_repeat('★', 5 - $user->rating) }}
                </span>
                @endif
            </div>
            <a href="#reviews" class="italic text-orange-400 hover:text-orange-500 transition" aria-label="See all reviews for {{ $user->name }}">See {{$user->name}} Reviews</a>
        </div>

    </div>


    <!-- COLUMN 2 -->
    @if(auth()->check() && auth()->id() === $user->id)
    <div class="flex flex-col gap-2 shrink-0 min-w-[180px]">
        <a href="#mybids" class="bg-gray-200 hover:bg-gray-300 text-primary-darker font-semibold py-2 px-4 rounded transition text-center">My Bids</a> 
        <a href="#myauctions" class="bg-gray-200 hover:bg-gray-300 text-primary-darker font-semibold py-2 px-4 rounded transition text-center">My Auctions</a> 
        <a href="#mypurchases" class="bg-gray-200 hover:bg-gray-300 text-primary-darker font-semibold py-2 px-4 rounded transition text-center">My Purchases</a>     
        <a href="#following" class="bg-gray-200 hover:bg-gray-300 text-primary-darker font-semibold py-2 px-4 rounded transition text-center">Following</a>        
        <a href="{{ route('users.credit.show', ['user' => $user->id]) }}" class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded transition text-center">Add Credit</a>
        <a href="{{ route('auctions.create') }}" class="bg-orange-400 hover:bg-orange-500 text-white font-semibold py-2 px-4 rounded transition text-center">Start New Auction</a>
    </div>
    @endif

</section>

<section id="user-things" class="max-w-[1200px] w-full mx-auto px-4">
    <!-- if i am seeing my profile... -->
    @if(auth()->check() && auth()->id() === $user->id)
        <hr id="mybids" class="my-8">
        <div class="mb-6">
            <div class="flex flex-wrap items-end gap-7 mb-4">
                <h2 class="text-2xl font-bold">My Bids</h2>
                
                <!-- Filter Controls -->
                <form method="GET" action="{{ route('users.show', $user) }}" class="flex flex-wrap gap-3" id="bid-filters-form">
                    <div>
                        <select name="auction_state" class="border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary" onchange="this.form.submit()">
                            <option value="all" {{ $auctionStateFilter === 'all' ? 'selected' : '' }}>All States</option>
                            <option value="open" {{ $auctionStateFilter === 'open' ? 'selected' : '' }}>Open Auction </option>
                            <option value="closed" {{ $auctionStateFilter === 'closed' ? 'selected' : '' }}>Closed Auction</option>
                            <option value="canceled" {{ $auctionStateFilter === 'canceled' ? 'selected' : '' }}>Canceled Auction</option>
                        </select>
                    </div>
                    @if($auctionStateFilter === 'all' || $auctionStateFilter === 'open')
                    <div>
                        <select name="bid_status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary" onchange="this.form.submit()">
                            <option value="all" {{ $bidStatusFilter === 'all' ? 'selected' : '' }}>All Bids</option>
                            <option value="winning" {{ $bidStatusFilter === 'winning' ? 'selected' : '' }}>Winning</option>
                            <option value="losing" {{ $bidStatusFilter === 'losing' ? 'selected' : '' }}>Losing</option>
                        </select>
                    </div>
                    @endif
                </form>
            </div>
        </div>
        
        <section class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 xl:grid-cols-5 gap-4 mx-auto max-w-[1200px] mb-8">
            @forelse($latestBids as $bid)
                @include('partials.userbid', ['bid' => $bid])
            @empty
                <p class="col-span-full text-primary-darker">You haven't placed any bids yet.</p>
            @endforelse
            
            <div class="flex items-center justify-center">
                <a href="{{ route('users.bids', $user) }}" class="text-primary-lighter hover:text-primary-light underline font-semibold text-center">
                    View Bidding History
                </a>
            </div>
        </section>


        <hr id="myauctions" class="my-8">
        <h2 class="text-2xl font-bold mb-4">My Auctions</h2>
        <section class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 xl:grid-cols-5 gap-4 mx-auto max-w-[1200px] mb-8">
            @forelse($user->auctions as $auction)
                @include('partials.auction', ['auction' => $auction, 'editable' => true])
            @empty
                <p class="col-span-full text-primary-darker">You have no auctions yet.</p>
            @endforelse
        </section>


        <hr id="mypurchases" class="my-8">
        <h2 class="text-2xl font-bold mb-4">My Purchases</h2>
        <section class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 xl:grid-cols-5 gap-4 mx-auto max-w-[1200px] mb-8">
            @forelse($purchases as $bid)
                @include('partials.userbid', ['bid' => $bid])
            @empty
                <p class="col-span-full text-primary-darker">You haven't purchased anything yet.</p>
            @endforelse
        </section>

        <hr id="following" class="my-8">
        <h2 class="text-2xl font-bold mb-4">Following</h2>
        <section class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 xl:grid-cols-5 gap-4 mx-auto max-w-[1200px] mb-8">
            @forelse($followedAuctions as $auction)
                @include('partials.auction', ['auction' => $auction, 'editable' => false])
            @empty
                <p class="col-span-full text-primary-darker">You aren't following any auctions yet.</p>
            @endforelse
        </section>

    <!-- if i am seeing other profile... -->
    @else
        <hr id="myauctions"class="my-8">
        <h2 class="text-2xl font-bold mb-4">Auctions</h2>
        <section class="flex flex-wrap justify-start gap-4 mx-auto max-w-[1200px] mb-8">
            @forelse($user->auctions as $auction)
                @include('partials.auction', ['auction' => $auction, 'editable' => false])
            @empty
                <p class="col-span-full text-gray-500">{{ $user->name }} has no auctions yet.</p>
            @endforelse
        </section>
    @endif
    
    <hr id="reviews" class="my-8">
    <h2 class="text-2xl font-bold mb-4">{{ $user->name }}'s Reviews</h2>
    <section  class="flex flex-wrap justify-start gap-4 mx-auto max-w-[1200px] mb-8">
        @forelse($user->reviewsReceived as $review)
            @include('partials.review', ['review' => $review])
        @empty
            <p class="col-span-full text-primary-darker">{{ $user->name }} has no reviews yet.</p>
        @endforelse
    </section>

</section>
@endsection
