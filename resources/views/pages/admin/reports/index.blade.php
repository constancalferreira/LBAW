@extends('layouts.app')

@section('title', 'Reports')

@section('content')
@php
    $admin = Auth::guard('admin')->user();
@endphp

<section class="text-center my-8">
    <h1 class="text-3xl font-bold text-gray-800">Reports Management</h1>
</section>

<div class="max-w-6xl mx-auto p-4 space-y-6">

    <!-- Search / Filter Form -->
    <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-col sm:flex-row gap-4 items-center">
        <input
            type="text"
            name="query"
            placeholder="Search reports..."
            value="{{ old('query', $query ?? '') }}"
            class="flex-1 p-3 border border-gray-300 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
        />

        <select name="status" class="p-3 border border-gray-300 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 w-40">
            <option value="all" {{ (isset($status) && $status === 'all') ? 'selected' : '' }}>All</option>
            <option value="Pending" {{ (isset($status) && $status === 'Pending') ? 'selected' : '' }}>Pending</option>
            <option value="Resolved" {{ (isset($status) && $status === 'Resolved') ? 'selected' : '' }}>Resolved</option>
            <option value="Dismissed" {{ (isset($status) && $status === 'Dismissed') ? 'selected' : '' }}>Dismissed</option>
        </select>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded shadow transition">Search</button>
    </form>

    <!-- Reports Grid -->
    <section id="reports" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($reports as $report)
            @include('partials.report', ['report' => $report])
        @empty
            <div class="text-center text-gray-500 col-span-full p-6 border rounded">No reports to show.</div>
        @endforelse
    </section>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $reports->links() }}
    </div>
</div>
@endsection
