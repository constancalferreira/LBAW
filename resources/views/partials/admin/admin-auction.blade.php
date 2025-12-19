@php
    $base = 'admin.auctions';
@endphp

<div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 p-5 flex flex-col justify-between">

    {{-- Header --}}
    <div class="space-y-2">
        <h3 class="text-lg font-semibold text-gray-900 leading-snug">
            <a
                href="{{ route('auctions.show', $auction) }}"
                class="transition-colors group-hover:text-indigo-600"
            >
                {{ $auction->title }}
            </a>
        </h3>

        <p class="text-sm text-gray-500 line-clamp-2">
            {{ $auction->description }}
        </p>

        {{-- Owner --}}
        <div class="text-sm text-gray-400">
            by
            <a
                href="{{ route('users.show', $auction->user->id) }}"
                class="font-medium text-indigo-600 hover:text-indigo-700 hover:underline transition"
            >
                {{ $auction->user->username }}
            </a>
        </div>
    </div>

    {{-- Meta --}}
    <div class="mt-4 flex items-center justify-between text-sm">
        <div class="text-gray-500">
            <span class="uppercase tracking-wide text-xs text-gray-400">Category</span>
            <div class="font-medium text-gray-700">
                {{ $auction->category->name }}
            </div>
        </div>

        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
            @if($auction->status === 'Open') bg-green-50 text-green-700 ring-1 ring-green-200
            @elseif($auction->status === 'Closed') bg-gray-100 text-gray-700 ring-1 ring-gray-200
            @else bg-red-50 text-red-700 ring-1 ring-red-200 @endif">
            {{ $auction->status }}
        </span>
    </div>

    {{-- Price --}}
    <div class="mt-3 text-base font-semibold text-indigo-600">
        €{{ number_format($auction->lastBid()?->amount ?? $auction->start_price, 2) }}
    </div>

    {{-- Divider --}}
    <div class="my-4 h-px bg-gray-100"></div>

    {{-- Actions --}}
    <div class="flex flex-wrap gap-2">
        @if($auction->status != 'Closed' && $auction->end_date > now())
            {{-- Edit --}}
            <a
                href="{{ route($base.'.edit', $auction->id) }}"
                class="inline-flex items-center justify-center px-3 py-2 rounded-lg text-sm font-medium
                   bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm transition"
            >
                Edit
            </a>
            @if(!$auction->lastBid())
            {{-- Close / Reopen --}}
            <form
                action="{{ route($base.'.change', $auction->id) }}"
                method="POST"
                onsubmit="return confirm('{{ $auction->status === 'Open'
                    ? 'Are you sure you want to temporarily close this auction?'
                    : 'Are you sure you want to reopen this auction?' }}');"
            >
                @csrf
                @method('PATCH')

                <button
                    class="inline-flex items-center justify-center px-3 py-2 rounded-lg text-sm font-medium
                           bg-amber-500 text-white hover:bg-amber-600 shadow-sm transition"
                >
                    {{ $auction->status === 'Open' ? 'Close' : 'Reopen' }}
                </button>
            </form>
            {{-- Delete --}}
            <form
                action="{{ route($base.'.destroy', $auction->id) }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete this auction?');"
            >
                @csrf
                @method('DELETE')

                <button
                    class="inline-flex items-center justify-center px-3 py-2 rounded-lg text-sm font-medium
                           bg-rose-600 text-white hover:bg-rose-700 shadow-sm transition"
                >
                    Delete
                </button>
            </form>
            @endif
        @endif
    </div>
</div>
