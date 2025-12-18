<article class="card report">
    @php
    $status = $report->status;
    @endphp
    <div>
        <h4 style="font-weight:400; color:#555;">
            {{ $report->reason }}
        </h4>

        <ul style="font-size:13px; color:#666;">
            <li><strong>Date:</strong> {{ $report->date ? $report->date->format('Y-m-d H:i') : 'N/A' }}</li>

            <li>
                <strong>Status:</strong>
                @if($status == 'Pending')
                <strong style="color:darkblue">{{ $report->status }}</strong>
                @elseif($status == 'Resolved')
                <strong style="color:darkgreen">{{ $report->status }}</strong>
                @elseif($status == 'Dismissed')
                <strong style="color:darkred">{{ $report->status }}</strong>
                @endif
            </li>
            <li>
                <strong>Auction:</strong>
                @if($report->auction)
                <a href="{{ route('auctions.show', $report->auction->id) }}">{{$report->auction->title }}</a>
                @else
                N/A
                @endif
            </li>
            <li><strong>Creator:</strong>
                @if($report->creator)
                <a href="{{ route('users.show', $report->creator->id) }}">{{$report->creator->username}}</a>
                @else
                N/A
                @endif
            </li>
            @if($report->analyser)
            <li>
                <strong>Analyser:</strong>
                <a href="{{ route('admin.show', $report->analyser->id) }}">{{$report->analyser->username}}</a>
            </li>
            @endif
        </ul>
    </div>

    <div class=button-group style="display:flex;">
        @if($status == 'Pending')
        <form method="POST" action="{{ route('admin.reports.updateStatus', $report->id) }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="Resolved">
            <button type="submit" onclick="return confirm('Mark report as Resolved?')" style="background:darkgreen; color:#fff;">Resolved</button>
        </form>

        <form method="POST" action="{{ route('admin.reports.updateStatus', $report->id) }}" style="display:inline-block; margin:0;">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="Dismissed">
            <button type="submit" onclick="return confirm('Mark report as Dismissed?')" style="background:darkred; color:#fff;">Dismiss</button>
        </form>

        @else
        <form method="POST" action="{{ route('admin.reports.updateStatus', $report->id) }}" style="display:inline-block; margin:0;">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="Pending">
            <button type="submit" onclick="return confirm('Mark report as Pending?')" style="background:darkblue; color:#fff;">Pending</button>
        </form>
        @endif

        <form method="POST" action="{{ route('admin.reports.destroy', $report->id) }}" style="display:inline-block; margin:0;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('DELETE report? This cannot be undone.')" style="background:#ef4444; color:#fff;">Delete</button>
        </form>
    </div>
</article>