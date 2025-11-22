@extends('layouts.app')

@section('title', $user->username . ' | ' . config('app.name'))

@section('content')
<section class="page-title">
    <h1>{{ $user->name }} ({{ $user->username }})</h1>
</section>

<section class="user-profile" style="display: flex; gap: 40px; margin: 2em 1em;">
    
    <div id="user-info" style="flex: 1;">
        <ul>
            <li><strong>Email:</strong> {{ $user->email }}</li>
            <li><strong>Address:</strong> {{ $user->address ?? 'N/A' }}</li>
            <li><strong>Credit:</strong> ${{ number_format($user->credit, 2) }}</li>
            <li><strong>Rating:</strong> {{ $user->rating }}/5</li>
            <li><strong>Account Created:</strong> {{ optional($user->creation_date)->format('d M Y') ?? 'N/A' }}</li>
            <li><strong>Status:</strong> {{ $user->status ?? 'Active' }}</li>
        </ul>
        <a href="{{ route('users.edit', $user->id) }}" class="button">
            Edit Profile
        </a>
    </div>
    <div class="user-actions" style="display: flex; flex-direction: column; gap: 5px; flex-shrink: 0;">        
        <a href="#mybids" class="button">My Bids</a> 
        <a href="#myauctions" class="button">My Auctions</a> 
        <a href="#mypurchases" class="button">My Purchases</a>     
        <a href="#following" class="button">Following</a>        
        <button style="background-color:blue">Add Credit </button>
        <button style="background-color:orange">Start New Auction </button>

    </div>

</section>

<section id="user-things">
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
            <p>This user has no auctions yet.</p>
        @endforelse
    </section>
     <h2>My Purchases</h2>
    <section id="mypurchases">
        <p>This user hasn't purchased anything yet.</p>
    </section>
     <h2>Following</h2>
    <section id="following">
        <p>This user isn't following any auctions yet.</p>
    </section>
</section>
@endsection
