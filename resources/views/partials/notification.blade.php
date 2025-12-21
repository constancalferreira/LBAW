@props(['notification', 'isNew' => false])

<div class="{{ $isNew ? 'bg-primary-light/20 border-l-4 border-primary' : 'bg-white' }} shadow-md rounded-lg p-6 mb-4 flex items-center justify-between border border-gray-200 hover:shadow-lg transition-shadow duration-200">
    <div class="flex-1">
        <div class="flex items-center gap-3 mb-2">
            <span class="text-lg font-semibold text-gray-900">{{ $notification->type }}</span>
            @if($isNew)
                <span class="bg-primary text-white text-xs font-bold px-3 py-1 rounded-full animate-pulse">NEW!</span>
            @endif
        </div>
        <div class="text-gray-600 mb-1">
            @if($notification->auction)
                on: <a href="{{ route('auctions.show', $notification->auction->id) }}" class="text-primary hover:text-primary-dark font-medium hover:underline transition-colors">{{ $notification->auction->title }}</a>
            @else
                on: <span class="text-gray-500 italic">(Auction deleted)</span>
            @endif
        </div>
        <div class="text-sm text-gray-500 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ $notification->notification->date->format('d M Y H:i') }}
        </div>
    </div>
    <div class="flex items-center ml-4">
        @if($notification->notification->is_read)
            <form method="POST" action="{{ route('notifications.markUnread', $notification->notification->id) }}" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium transition-colors duration-200 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Mark as Unread
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('notifications.markRead', $notification->notification->id) }}" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark font-medium transition-colors duration-200 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Mark as Read
                </button>
            </form>
        @endif
    </div>
</div>
