@php
    $status = $report->status;
    $statusColor = match($status) {
        'Pending' => 'blue',
        'Resolved' => 'green',
        'Dismissed' => 'red',
        default => 'gray'
    };
@endphp

<article class="bg-white border border-gray-200 rounded-lg shadow hover:shadow-lg transition overflow-hidden flex flex-col">
    
    <!-- Status Ribbon -->
    <div class="px-4 py-2 bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800 font-semibold text-sm">
        {{ $status }}
    </div>

    <div class="p-4 flex-1 flex flex-col justify-between">
        <!-- Report Info -->
        <div class="space-y-2">
            <h4 class="text-gray-800 font-semibold text-lg">{{ $report->reason }}</h4>

            <ul class="text-gray-600 text-sm space-y-1">
                <li><strong>Date:</strong> {{ $report->date ? $report->date->format('Y-m-d H:i') : 'N/A' }}</li>
                <li>
                    <strong>Auction:</strong>
                    @if($report->auction)
                        <a href="{{ route('auctions.show', $report->auction->id) }}" class="text-blue-600 hover:underline">{{ $report->auction->title }}</a>
                    @else
                        N/A
                    @endif
                </li>
                <li>
                    <strong>Creator:</strong>
                    @if($report->creator)
                        <a href="{{ route('users.show', $report->creator->id) }}" class="text-blue-600 hover:underline">{{ $report->creator->username }}</a>
                    @else
                        N/A
                    @endif
                </li>
                @if($report->analyser)
                    <li>
                        <strong>Analyser:</strong>
                        <a href="{{ route('admin.show', $report->analyser->id) }}" class="text-blue-600 hover:underline">{{ $report->analyser->username }}</a>
                    </li>
                @endif
            </ul>
        </div>

        <!-- Action Buttons -->
        <div class="mt-4 flex flex-wrap gap-2">
            @if($status == 'Pending')
                <form method="POST" action="{{ route('admin.reports.updateStatus', $report->id) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="Resolved">
                    <button type="submit" onclick="return confirm('Mark report as Resolved?')"
                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded shadow transition w-full sm:w-auto">Resolved</button>
                </form>

                <form method="POST" action="{{ route('admin.reports.updateStatus', $report->id) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="Dismissed">
                    <button type="submit" onclick="return confirm('Mark report as Dismissed?')"
                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded shadow transition w-full sm:w-auto">Dismiss</button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.reports.updateStatus', $report->id) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="Pending">
                    <button type="submit" onclick="return confirm('Mark report as Pending?')"
                        class="bg-blue-800 hover:bg-blue-900 text-white px-3 py-1 rounded shadow transition w-full sm:w-auto">Pending</button>
                </form>
            @endif

            <form method="POST" action="{{ route('admin.reports.destroy', $report->id) }}">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('DELETE report? This cannot be undone.')"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded shadow transition w-full sm:w-auto">Delete</button>
            </form>
        </div>
    </div>
</article>
