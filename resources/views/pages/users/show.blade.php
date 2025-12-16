@extends('layouts.app')

@section('title', $user->username . ' | ' . config('app.name'))

@section('content')
<section class="user-title" style="margin: 1em; margin-top: 3em; display: flex; align-items: center; gap: 20px;">    
    <h1>{{ $user->name }} ({{ $user->username }})</h1>
    <!-- if i am seeing my profile... -->
        @if(auth()->check() && auth()->id() === $user->id)
            <a href="{{ route('users.edit', $user->id) }}" class="button">Edit Profile</a>
        @endif
</section>

<section class="user-profile" style="display: flex; gap: 3em; margin: 2em 1em; flex-wrap: wrap;">
    
    <!-- COLUMN 1 -->
    <div class="main-profile-column" style="flex: 1; display: flex; flex-direction: column; gap: 2.5em; min-width: 300px;">
        
        <!-- ROW 1  -->
        <div class="profile-details-row" style="display: flex; gap: 40px; flex-wrap: wrap;">

            <div id="user-image" class="shrink-0 w-full md:w-48 flex justify-center md:block">
                <img 
                    src="{{ $user->getProfileImage() }}" 
                    alt="Profile Picture of {{ $user->name }}"
                    class="w-40 h-40 md:w-full md:h-48 object-cover rounded-full md:rounded-lg border-4 shadow-md"
                >
            </div>

            <div id="user-info" style="flex: 1;">
                <ul>
                    <li><strong>Email:</strong> {{ $user->email }}</li>
                    <li><strong>Address:</strong> {{ $user->address ?? 'N/A' }}</li>
                    @if(auth()->check() && auth()->id() === $user->id)
                        <li><strong>Credit:</strong> ${{ number_format($user->credit, 2) }}</li>
                    @endif
                    <li><strong>Account Created:</strong> {{ optional($user->creation_date)->format('d M Y') ?? 'N/A' }}</li>
                    <li><strong>Status:</strong> {{ $user->status ?? 'Active' }}</li>
                </ul>
            </div>
        </div>

        <!-- ROW 2 -->
        <div id="user-reviews" class="">
            <h4>What do people think of me...</h4>
            <div class="mb-0"><strong>Rating:</strong> {{ $user->rating }}/5</div>
            <a href="#reviews" class="italic text-orange-300!">See {{$user->name}} Reviews</a>
        </div>

    </div>


    <!-- COLUMN 2 -->
    @if(auth()->check() && auth()->id() === $user->id)
    <div class="user-actions" style="display: flex; flex-direction: column; gap: 5px; flex-shrink: 0;">        
        <a href="#mybids" class="button">My Bids</a> 
        <a href="#myauctions" class="button">My Auctions</a> 
        <a href="#mypurchases" class="button">My Purchases</a>     
        <a href="#following" class="button">Following</a>        
        <button class="bg-blue-600! hover:bg-blue-800! text-white font-semibold py-2 px-4 rounded transition">Add Credit</button>
        <a href="{{ route('auctions.create') }}" class="bg-orange-400! hover:bg-orange-500! text-white font-semibold py-2 px-4 rounded transition button">Start New Auction</a>

        <!-- Delete account button -->
        <form method="POST" action="{{ route('users.destroy', $user->id) }}" onsubmit="return confirm('Are you sure you want to delete your account? This action is permanent.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-600! hover:bg-red-700! text-white font-semibold py-2 px-4 rounded transition">Delete Account</button>
        </form>

    </div>
    @endif

</section>

<section id="user-things">
    <!-- if i am seeing my profile... -->
    @if(auth()->check() && auth()->id() === $user->id)
        <hr>
        <h2>My Bids</h2>
        <section id="mybids">
            @forelse($latestBids as $bid)
                @include('partials.userbid', ['bid' => $bid])
            @empty
                <p>You haven't placed any bids yet.</p>
            @endforelse
        </section>
        <hr>
        <h2>My Auctions</h2>
        <section id="myauctions">
            @forelse($user->auctions as $auction)
                @include('partials.auction', ['auction' => $auction, 'editable' => true])
            @empty
                <p>You have no auctions yet.</p>
            @endforelse
        </section>
        <hr>
        <h2>My Purchases</h2>
        <section id="mypurchases">
            @forelse($purchases as $bid)
                @include('partials.userbid', ['bid' => $bid])
            @empty
                <p>You haven't purchased anything yet.</p>
            @endforelse
        </section>
        <hr>
        <h2>Following</h2>
        <section id="following">
            <p>You aren't following any auctions yet.</p>
        </section>

    <!-- if i am seeing other profile... -->
    @else
        <hr>
        <h2>Auctions</h2>
        <section id="myauctions">
            @forelse($user->auctions as $auction)
                @include('partials.auction', ['auction' => $auction, 'editable' => false])
            @empty
                <p>{{ $user->name }} has no auctions yet.</p>
            @endforelse
        </section>
    @endif

    <hr>
    <h2>{{ $user->name }}'s Reviews</h2>
    <section id="reviews">
        @forelse($user->reviewsReceived as $review)
            <div class="review-card border rounded p-3 mb-2">
                <p>
                    <strong>From:</strong>
                    @if($review->sender)
                        <a href="{{ route('users.show', $review->sender->id) }}">
                            {{ $review->sender->name }}
                        </a>
                    @else
                        Deleted user
                    @endif
                </p>

                <p>
                    <strong>Auction:</strong>
                    @if($review->auction)
                        <a href="{{ route('auctions.show', $review->auction->id) }}">
                            {{ $review->auction->title }}
                        </a>
                    @else
                        [Deleted auction]
                    @endif
                </p>

                <p><strong>Rating:</strong> {{ $review->rating }}/5</p>
                <p>{{ $review->comment }}</p>
            </div>
        @empty
            <p>{{ $user->name }} has no reviews yet.</p>
        @endforelse
    </section>

</section>
@endsection
