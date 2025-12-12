@extends('layouts.app')

@section('content')
<h1>Your Bid History: {{ $user->name }}</h1>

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
                    <td>{{ $bid->auction->title }}</td>
                    <td>{{ $bid->auction->status}}</td>
                    <td>{{ $bid->auction->user->name}}</td>
                    <td>{{ $bid->amount}} €</td>
                    <td>{{ $bid->date}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
