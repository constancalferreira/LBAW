@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Your Bid History: {{ $user->name }}</h1>
        <a href="{{ route('users.show', $user->id) }}" class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded transition">Go Back</a>
    </div>

    @if($bids->isEmpty())
        <p class="text-gray-600">You have no bids yet.</p>
    @else
        <div class="overflow-x-auto rounded-lg shadow">
            <table class="min-w-full bg-white border border-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b">Auction</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b">Status</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b">Owner</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b">Amount</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b">Date of Bid</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bids as $bid)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 border-b">
                                <a href="{{ route('auctions.show', $bid->auction->id) }}" class="text-blue-600 hover:text-blue-800 underline">
                                    {{ $bid->auction->title }}
                                </a>
                            </td>
                            <td class="px-4 py-2 border-b">{{ $bid->auction->status}}</td>
                            <td class="px-4 py-2 border-b">
                                <a href="{{ route('users.show', $bid->auction->user->id) }}" class="text-blue-600 hover:text-blue-800 underline">
                                    {{ $bid->auction->user->name }}
                                </a>
                            </td>
                            <td class="px-4 py-2 border-b">{{ $bid->amount}} €</td>
                            <td class="px-4 py-2 border-b">{{ \Carbon\Carbon::parse($bid->date)->format('Y/m/d H:i:s') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
