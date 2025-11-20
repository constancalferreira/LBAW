@extends('layouts.app')

@section('title', $user->username . ' | ' . config('app.name'))

@section('content')
<section class="page-title">
    <h1>{{ $user->name }} ({{ $user->username }})</h1>
</section>

<section id="user-info">
    <h2>User Information</h2>
    <ul>
        <li><strong>Email:</strong> {{ $user->email }}</li>
        <li><strong>Address:</strong> {{ $user->address ?? 'N/A' }}</li>
        <li><strong>Credit:</strong> ${{ number_format($user->credit, 2) }}</li>
        <li><strong>Rating:</strong> {{ $user->rating }}/5</li>
        <li><strong>Account Created:</strong> {{ optional($user->creation_date)->format('d M Y') ?? 'N/A' }}</li>
        <li><strong>Status:</strong> {{ $user->status ?? 'Active' }}</li>
    </ul>
</section>

<section id="user-auctions">
    <h2>User Auctions</h2>
    <section id="auctions">
        @forelse($user->auctions as $auction)
            @include('partials.auction', ['auction' => $auction])
        @empty
            <p>This user has no auctions yet.</p>
        @endforelse
    </section>
</section>
@endsection
