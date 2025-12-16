@extends('layouts.app')

@section('title', 'Reports')

@section('content')
@php
$admin = Auth::guard('admin')->user();
@endphp

<section class="page-title">
    <h1>Reports</h1>
</section>

<div class="admin-dashboard" style="padding: 20px;">

    <form method="GET" action="{{ route('admin.reports.index') }}" style="display:flex; gap: 8px; margin-bottom: 1rem; align-items:center;">
        <input
            type="text"
            name="query"
            placeholder="Search here..."
            value="{{ old('query', $query ?? '') }}"/>

        <select name="status" style="padding:8px; width: 120px">
            <option value="all" {{ (isset($status) && $status === 'all') ? 'selected' : '' }}>All</option>
            <option value="Pending" {{ (isset($status) && $status === 'Pending') ? 'selected' : '' }}>Pending</option>
            <option value="Resolved" {{ (isset($status) && $status === 'Resolved') ? 'selected' : '' }}>Resolved</option>
            <option value="Dismissed" {{ (isset($status) && $status === 'Dismissed') ? 'selected' : '' }}>Dismissed</option>
        </select>

        <button type="submit">Search</button>
    </form>

    <section id="reports">
        @forelse ($reports as $report)
        @include('partials.report', ['report' => $report])
        @empty
        <div>
            No reports to show.
        </div>
        @endforelse
    </section>

    <div style="margin-top: 1rem;">
        {{ $reports->links() }}
    </div>
</div>
@endsection