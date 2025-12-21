@extends('layouts.app')

@section('title', 'Manage Auctions | Admin')

@section('content')

<section class="text-center my-8">
    <h1 class="text-3xl font-bold text-gray-800">Auctions Management</h1>
</section>

<div class="max-w-6xl mx-auto p-4 space-y-6">

    <form method="GET" class="flex flex-col sm:flex-row gap-4 items-center">
        <input
            type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="Search title or user…"
            class="flex-1 p-3 border border-gray-300 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

        <select name="status" class="p-3 border border-gray-300 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 w-40">
            <option value="">All</option>
            <option value="Open" @selected(request('status')==='Open' )>Open</option>
            <option value="Closed" @selected(request('status')==='Closed' )>Closed</option>
            <option value="Canceled" @selected(request('status')==='Canceled' )>Canceled</option>
        </select>

        <button class="bg-primary text-white px-4 py-2 rounded hover:bg-primary-dark">
            Search
        </button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($auctions as $auction)
        @include('partials.admin.admin-auction', ['auction' => $auction])
        @empty
        <p class="col-span-full text-gray-500 text-center">
            No auctions found.
        </p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $auctions->links() }}
    </div>
</div>
@endsection