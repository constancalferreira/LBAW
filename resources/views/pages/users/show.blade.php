@extends('layouts.app')

@section('title', $user->username . ' | ' . config('app.name'))

@section('content')

<section class="max-w-[1200px] w-full mx-auto px-4 mt-12 flex items-center gap-5">
    <h1 class="text-3xl font-bold">{{ $user->name }} <span class="text-gray-500 font-normal">({{ $user->username }})</span></h1>
    <!-- if i am seeing my profile... -->
    @if(auth()->check() && auth()->id() === $user->id)
        <a href="{{ route('users.edit', $user->id) }}" class="ml-4 inline-block bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded transition">Edit Profile</a>
    @endif
</section>


<section class="max-w-[1200px] w-full mx-auto px-4 flex flex-wrap gap-12 my-8">
    
    <!-- COLUMN 1 -->
    <div class="flex-1 min-w-[300px] flex flex-col gap-10">

        <!-- ROW 1  -->
        <div class="flex flex-wrap gap-10 items-center">
            
            <div id="user-image" class="shrink-0 w-full md:w-48 flex justify-start md:block">
                <img 
                    src="{{ $user->getProfileImage() }}" 
                    alt="Profile Picture of {{ $user->name }}"
                    class="w-40 h-40 md:w-full md:h-48 object-cover rounded-full md:rounded-lg border-4 shadow-md"
                >
            </div>

            <div id="user-info" class="flex-1">
                <ul class="space-y-1">
                    <li><span class="font-semibold">Email:</span> {{ $user->email }}</li>
                    <li><span class="font-semibold">Address:</span> {{ $user->address ?? 'N/A' }}</li>
                    @if(auth()->check() && auth()->id() === $user->id)
                        <li><span class="font-semibold">Credit:</span> ${{ number_format($user->credit, 2) }}</li>
                    @endif
                    <li><span class="font-semibold">Account Created:</span> {{ optional($user->creation_date)->format('d M Y') ?? 'N/A' }}</li>
                    <li><span class="font-semibold">Status:</span> {{ $user->status ?? 'Active' }}</li>
                </ul>
            </div>
        </div>

        <!-- ROW 2 -->
        <div id="user-reviews" class="">
            <h4 class="text-lg font-semibold mb-1">What do people think of me...</h4>
            <div class="mb-0"><span class="font-semibold">Rating:</span> {{ $user->rating }}/5</div>
            <a href="#reviews" class="italic text-orange-400 hover:text-orange-500 transition">See {{$user->name}} Reviews</a>
        </div>

    </div>


    <!-- COLUMN 2 -->
    @if(auth()->check() && auth()->id() === $user->id)
    <div class="flex flex-col gap-2 shrink-0 min-w-[180px]">
        <a href="#mybids" class="bg-gray-200 hover:bg-gray-300 text-primary-darker font-semibold py-2 px-4 rounded transition text-center">My Bids</a> 
        <a href="#myauctions" class="bg-gray-200 hover:bg-gray-300 text-primary-darker font-semibold py-2 px-4 rounded transition text-center">My Auctions</a> 
        <a href="#mypurchases" class="bg-gray-200 hover:bg-gray-300 text-primary-darker font-semibold py-2 px-4 rounded transition text-center">My Purchases</a>     
        <a href="#following" class="bg-gray-200 hover:bg-gray-300 text-primary-darker font-semibold py-2 px-4 rounded transition text-center">Following</a>        
        <button class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded transition">Add Credit</button>
        <a href="{{ route('auctions.create') }}" class="bg-orange-400 hover:bg-orange-500 text-white font-semibold py-2 px-4 rounded transition text-center">Start New Auction</a>
    </div>
    @endif

</section>

<section id="user-things" class="max-w-[1200px] w-full mx-auto px-4">
    <!-- if i am seeing my profile... -->
    @if(auth()->check() && auth()->id() === $user->id)
        <hr class="my-8">
        <h2 class="text-2xl font-bold mb-4">My Bids</h2>
        <section id="mybids" class="flex flex-wrap justify-start gap-4 mx-auto max-w-[1200px] mb-8">
            @forelse($latestBids as $bid)
                @include('partials.userbid', ['bid' => $bid])
            @empty
                <p class="col-span-full text-primary-darker">You haven't placed any bids yet.</p>
            @endforelse
        </section>
        <hr class="my-8">
        <h2 class="text-2xl font-bold mb-4">My Auctions</h2>
        <section id="myauctions" class="flex flex-wrap justify-start gap-4 mx-auto max-w-[1200px] mb-8">
            @forelse($user->auctions as $auction)
                @include('partials.auction', ['auction' => $auction, 'editable' => true])
            @empty
                <p class="col-span-full text-primary-darker">You have no auctions yet.</p>
            @endforelse
        </section>
        <hr class="my-8">
        <h2 class="text-2xl font-bold mb-4">My Purchases</h2>
        <section id="mypurchases" class="flex flex-wrap justify-start gap-4 mx-auto max-w-[1200px] mb-8">
            @forelse($purchases as $bid)
                @include('partials.userbid', ['bid' => $bid])
            @empty
                <p class="col-span-full text-primary-darker">You haven't purchased anything yet.</p>
            @endforelse
        </section>

        <hr class="my-8">
        <h2 class="text-2xl font-bold mb-4">Following</h2>
        <section id="following" class="mb-8">
            @forelse($followedAuctions as $auction)
                @include('partials.auction', ['auction' => $auction, 'editable' => false])
            @empty
                <p class="text-primary-darker">You aren't following any auctions yet.</p>
            @endforelse
        </section>

    <!-- if i am seeing other profile... -->
    @else
        <hr class="my-8">
        <h2 class="text-2xl font-bold mb-4">Auctions</h2>
        <section id="myauctions" class="flex flex-wrap justify-start gap-4 mx-auto max-w-[1200px] mb-8">
            @forelse($user->auctions as $auction)
                @include('partials.auction', ['auction' => $auction, 'editable' => false])
            @empty
                <p class="col-span-full text-gray-500">{{ $user->name }} has no auctions yet.</p>
            @endforelse
        </section>
    @endif
    
    <hr class="my-8">
    <h2 class="text-2xl font-bold mb-4">{{ $user->name }}'s Reviews</h2>
    <section id="reviews" class="flex flex-wrap justify-start gap-4 mx-auto max-w-[1200px] mb-8">
        @forelse($user->reviewsReceived as $review)
            <div class="border rounded-lg p-4 shadow-sm bg-white">
                <p>
                    <span class="font-semibold">From:</span>
                    @if($review->sender)
                        <a href="{{ route('users.show', $review->sender->id) }}" class="text-primary hover:underline">
                            {{ $review->sender->name }}
                        </a>
                    @else
                        <span class="text-gray-400">Deleted user</span>
                    @endif
                </p>

                <p>
                    <span class="font-semibold">Auction:</span>
                    @if($review->auction)
                        <a href="{{ route('auctions.show', $review->auction->id) }}" class="text-primary hover:underline">
                            {{ $review->auction->title }}
                        </a>
                    @else
                        <span class="text-gray-400">[Deleted auction]</span>
                    @endif
                </p>
                <p><span class="font-semibold">Rating:</span> {{ $review->rating }}/5</p>
                <p class="mt-2 text-primary-darker">{{ $review->comment }}</p>
            </div>
        @empty
            <p class="col-span-full text-primary-darker">{{ $user->name }} has no reviews yet.</p>
        @endforelse
    </section>

</section>
@endsection
