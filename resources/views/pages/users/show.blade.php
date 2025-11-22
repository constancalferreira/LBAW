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
        
        <button>My Bids </button>
        <a href="#user-auctions" class="button">My Auctions</a>        
        <button>My Purchases </button>        
        <button>Following </button>
        <button style="background-color:blue">Add Credit </button>
        <button style="background-color:orange">My Purchases </button>

    </div>

</section>

<section id="user-auctions">
    <h2>My Auctions</h2>
    <section id="auctions">
        @forelse($user->auctions as $auction)
            @include('partials.auction', ['auction' => $auction])
        @empty
            <p>This user has no auctions yet.</p>
        @endforelse
    </section>
</section>
@endsection
