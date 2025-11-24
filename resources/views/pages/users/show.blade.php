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

<section class="user-profile" style="display: flex; gap: 40px; margin: 2em 1em;">
    
    <div id="user-image" class="shrink-0 w-full md:w-48 flex justify-center md:block">
        <img 
            src="{{ $user->picture ?? 'https://placehold.co/180x180/2563eb/ffffff?text=' . strtoupper(substr($user->username, 0, 1)) }}" 
            alt="Profile Picture of {{ $user->name }}"
            class="w-40 h-40 md:w-full md:h-48 object-cover rounded-full md:rounded-lg border-4 border-indigo-500 shadow-md"
        >
    </div>

    <div id="user-info" style="flex: 1;">
        <ul>
            <li><strong>Email:</strong> {{ $user->email }}</li>
            <li><strong>Address:</strong> {{ $user->address ?? 'N/A' }}</li>
            @if(auth()->check() && auth()->id() === $user->id)
                <li><strong>Credit:</strong> ${{ number_format($user->credit, 2) }}</li>
            @endif
            <li><strong>Rating:</strong> {{ $user->rating }}/5</li>
            <li><strong>Account Created:</strong> {{ optional($user->creation_date)->format('d M Y') ?? 'N/A' }}</li>
            <li><strong>Status:</strong> {{ $user->status ?? 'Active' }}</li>
        </ul>
    </div>

    <!-- if i am seeing my profile... -->
    @if(auth()->check() && auth()->id() === $user->id)
    <div class="user-actions" style="display: flex; flex-direction: column; gap: 5px; flex-shrink: 0;">        
        <a href="#mybids" class="button">My Bids</a> 
        <a href="#myauctions" class="button">My Auctions</a> 
        <a href="#mypurchases" class="button">My Purchases</a>     
        <a href="#following" class="button">Following</a>        
        <button style="background-color:blue">Add Credit </button>
        <button style="background-color:orange">Start New Auction </button>

    </div>
    @endif

</section>

<section id="user-things">
    <!-- if i am seeing my profile... -->
    @if(auth()->check() && auth()->id() === $user->id)
        <h2>My Bids</h2>
        <section id="mybids">
            @forelse($user->bids as $bid)
                @include('partials.userbid', ['bid' => $bid])
            @empty
                <p>This user hasn't participated in any bids yet.</p>
            @endforelse
        </section>
        
        <h2>My Auctions</h2>
        <section id="myauctions">
            @forelse($user->auctions as $auction)
                @include('partials.auction', ['auction' => $auction, 'editable' => true])
            @empty
                <p>You have no auctions yet.</p>
            @endforelse
        </section>
        
        <h2>My Purchases</h2>
        <section id="mypurchases">
            <p>You haven't purchased anything yet.</p>
        </section>
        
        <h2>Following</h2>
        <section id="following">
            <p>You aren't following any auctions yet.</p>
        </section>

    <!-- if i am seeing other profile... -->
    @else
        <h2>{{ $user->name }}'s Auctions</h2>
        <section id="myauctions">
            @forelse($user->auctions as $auction)
                @include('partials.auction', ['auction' => $auction, 'editable' => false])
            @empty
                <p>{{ $user->name }} has no auctions yet.</p>
            @endforelse
        </section>
    @endif
</section>
@endsection
