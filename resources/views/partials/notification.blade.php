@props(['notification'])

<div class="bg-white shadow-md rounded-lg p-4 mb-4 flex items-center justify-between border border-gray-200">
    <div>
        <div>{{ $notification->type }}</div>
        <div class="text-gray-700">
            on: <a href="{{ route('auctions.show', $notification->auction->id) }}">{{ $notification->auction->title }}</a>
        </div>
        <div class="text-xs mt-1">{{ $notification->notification->date->format('d M Y H:i') }}</div>
    </div>
    <div class="flex items-center">
        @if($notification->notification->is_read)
            <form method="POST" action="{{ route('notifications.markUnread', $notification->notification->id) }}" class="inline">
                @csrf
                <button type="submit">Mark as Unread</button>
            </form>
        @else
            <form method="POST" action="{{ route('notifications.markRead', $notification->notification->id) }}" class="inline">
                @csrf
                <button type="submit">Mark as Read</button>
            </form>
        @endif
    </div>
</div>
