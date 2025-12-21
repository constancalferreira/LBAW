@extends('layouts.app')

@section('content')
<div class="max-w-[1200px] mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Your Bid History: {{ $user->name }}</h1>
        <a href="{{ route('users.show', $user->id) }}" class="bg-primary-light hover:bg-primary text-white font-semibold py-2 px-4 rounded transition">Go Back</a>
    </div>

    <!-- Filter Controls -->
    <div class="mb-8">
        <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
                <form method="GET" action="{{ route('users.bids', $user) }}" class="flex flex-wrap gap-4 flex-1">
                    <div class="flex-1 min-w-[200px]">
                        <label for="auction_state" class="block text-sm font-medium text-gray-700 mb-2">Auction State</label>
                        <select name="auction_state" id="auction_state" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" onchange="this.form.submit()">
                            <option value="all" {{ $auctionStateFilter === 'all' ? 'selected' : '' }}>All States</option>
                            <option value="open" {{ $auctionStateFilter === 'open' ? 'selected' : '' }}>Open</option>
                            <option value="closed" {{ $auctionStateFilter === 'closed' ? 'selected' : '' }}>Closed </option>
                            <option value="canceled" {{ $auctionStateFilter === 'canceled' ? 'selected' : '' }}>Canceled</option>
                        </select>
                    </div>
                    @if($auctionStateFilter === 'all' || $auctionStateFilter === 'open')
                    <div class="flex-1 min-w-[200px]">
                        <label for="bid_status" class="block text-sm font-medium text-gray-700 mb-2">Bid Status</label>
                        <select name="bid_status" id="bid_status" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" onchange="this.form.submit()">
                            <option value="all" {{ $bidStatusFilter === 'all' ? 'selected' : '' }}>All Bids</option>
                            <option value="winning" {{ $bidStatusFilter === 'winning' ? 'selected' : '' }}>Winning</option>
                            <option value="losing" {{ $bidStatusFilter === 'losing' ? 'selected' : '' }}>Outbid</option>
                        </select>
                    </div>
                    @endif
                    <input type="hidden" name="view" value="{{ request('view', 'table') }}">
                </form>

                <!-- View Toggle -->
                <div class="hidden lg:flex gap-2 border-2 border-gray-300 rounded-lg p-1">
                    <a href="{{ route('users.bids', array_merge(['user' => $user], request()->all(), ['view' => 'table'])) }}" 
                       class="px-4 py-2 rounded transition {{ request('view', 'table') === 'table' ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </a>
                    <a href="{{ route('users.bids', array_merge(['user' => $user], request()->all(), ['view' => 'cards'])) }}" 
                       class="px-4 py-2 rounded transition {{ request('view') === 'cards' ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                    </a>
                </div>
            </div>
            
            <!-- View Mode Explanation -->
            <div class="mt-4 hidden lg:block">
                <div class="bg-blue-50 border border-blue-200 text-blue-900 rounded-lg px-4 py-3 text-sm">
                    <strong>Note:</strong> The <span class="font-semibold">table view</span> displays <u>all</u> your bids, while the <span class="font-semibold">card view</span> only shows your latest bid per auction.
                </div>
            </div>
        </div>
    </div>

    @php
        $isCardView = request('view') === 'cards';
        $displayBids = $isCardView ? $uniqueBids : $bids;
    @endphp
    @if($displayBids->isEmpty())
        <p class="text-gray-600">No bids to show.</p>
    @else
        @if($isCardView)
            <!-- Cards View -->
            <section class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                @foreach($displayBids as $bid)
                    @include('partials.userbid', ['bid' => $bid, 'user' => $user])
                @endforeach
            </section>
        @else
            <!-- Table View - Desktop Only -->
            <div class="hidden lg:block overflow-x-auto rounded-lg shadow-lg">
                <table class="min-w-full bg-white">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Auction</th>
                        <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Bid Status</th>
                        <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Highest Bid</th>
                        <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Your Bid</th>
                        <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Date</th>
                        <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($displayBids as $bid)
                        @php
                            $highestBid = $bid->auction->lastBid()?->amount ?? $bid->auction->start_price;
                            $isHighest = $bid->amount == $highestBid;
                            $status = $bid->auction->status;
                            $isClosed = $status === 'Closed';
                            $isCanceled = $status === 'Canceled';
                            // Row color logic matching the cards
                            if ($isCanceled) {
                                $rowClass = 'bg-gray-50';
                                $badgeClass = 'bg-gray-400 text-white';
                                $badgeText = 'Canceled';
                            } elseif ($isHighest && $isClosed) {
                                $rowClass = 'bg-yellow-50';
                                $badgeClass = 'bg-yellow-400 text-white';
                                $badgeText = 'Won';
                            } elseif (!$isHighest && $isClosed) {
                                $rowClass = 'bg-gray-100';
                                $badgeClass = 'bg-gray-400 text-white';
                                $badgeText = 'Lost';
                            } elseif ($isHighest) {
                                $rowClass = 'bg-green-50';
                                $badgeClass = 'bg-green-600 text-white';
                                $badgeText = 'Winning';
                            } else {
                                $rowClass = 'bg-red-50';
                                $badgeClass = 'bg-red-500 text-white';
                                $badgeText = 'Outbid';
                            }
                        @endphp
                        <tr class="{{ $rowClass }} hover:shadow-md transition-shadow">
                            <td class="px-6 py-4">
                                <a href="{{ route('auctions.show', $bid->auction->id) }}" class="text-primary-dark font-semibold hover:text-primary underline">
                                    {{ $bid->auction->title }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $status === 'Open' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $status === 'Closed' ? 'bg-gray-200 text-gray-700' : '' }}
                                    {{ $status === 'Canceled' ? 'bg-gray-300 text-gray-600' : '' }}">
                                    {{ $status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $badgeClass }}">
                                    {{ $badgeText }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                €{{ number_format($highestBid, 2) }}
                            </td>
                            <td class="px-6 py-4 font-semibold {{ $isHighest ? 'text-green-700' : 'text-red-600' }}">
                                €{{ number_format($bid->amount, 2) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ \Carbon\Carbon::parse($bid->date)->format('Y/m/d H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('auctions.show', $bid->auction->id) }}" 
                                   class="inline-block px-4 py-2 bg-primary-dark hover:bg-primary-darker text-white text-xs font-semibold rounded transition">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- Small Screen -->
        <section class="lg:hidden grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($displayBids as $bid)
                @include('partials.userbid', ['bid' => $bid, 'user' => $user])
            @endforeach
        </section>
        @endif
    @endif
</div>
@endsection
