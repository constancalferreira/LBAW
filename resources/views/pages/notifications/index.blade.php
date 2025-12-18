@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="max-w-2xl mx-auto mt-8">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Notifications</h1>
        <a href="{{ route('notifications.past') }}" class="px-4 py-2">View Past Notifications</a>
    </div>
    <ul class="bg-white shadow rounded divide-y divide-gray-200">
        @forelse($newNotifications as $notification)
            @include('partials.notification', [
                'notification' => $notification,
                'isNew' => in_array($notification->id_notification, $newNotificationIds ?? [])
            ])
        @empty
            <li class="p-4 text-gray-500">No notifications found.</li>
        @endforelse
    </ul>
</div>
@endsection
