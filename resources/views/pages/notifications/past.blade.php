@extends('layouts.app')

@section('title', 'Past Notifications')

@section('content')
<div class="max-w-2xl mx-auto mt-8">
    <h1 class="text-2xl font-bold mb-4">Past Notifications</h1>
    <ul class="bg-white shadow rounded divide-y divide-gray-200">
        @forelse($readNotifications as $notification)
            @include('partials.notification', ['notification' => $notification])
        @empty
            <li class="p-4 text-gray-500">No past notifications found.</li>
        @endforelse
    </ul>
</div>
@endsection
