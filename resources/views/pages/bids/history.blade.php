@extends('layouts.app')

@section('content')
<h1>Your Bid History: {{ $user->name }}</h1>
<a href="{{ route('users.show', $user->id) }}" class="bg-blue-600 hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded transition button">Go Back</a>


@if($bids->isEmpty())
    <p>You have no bids yet.</p>
@else
    <table>
        <thead>
            <tr>
                <th>Auction</th>
                <th>Status </th>
                <th>Owner</th>
                <th>Amount</th>
                <th>Date of Bid</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bids as $bid)
                <tr>
                    <td>
                        <a href="{{ route('auctions.show', $bid->auction->id) }}"
                            class="text-blue-600 hover:text-blue-800 underline">
                            {{ $bid->auction->title }}
                        </a>
                    </td>
                    <td>{{ $bid->auction->status}}</td>
                    <td>
                        <a href="{{ route('users.show', $bid->auction->user->id) }}"
                            class="text-blue-600 hover:text-blue-800 underline">
                            {{ $bid->auction->user->name }}
                        </a>
                    </td>
                    <td>{{ $bid->amount}} €</td>
                    <td>{{ \Carbon\Carbon::parse($bid->date)->format('Y/m/d H:i:s') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
