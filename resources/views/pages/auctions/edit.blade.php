@extends('layouts.app')

@section('title', 'Edit Auction | ' . config('app.name'))

@section('content')
<section id="edit-auction">
    <h1 class="page-title">Edit Auction</h1>

    <form action="{{ route('auctions.update', $auction->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="mb-4">
            <label for="title">Title:</label>
            <input type="text" name="title" id="title" value="{{ old('title', $auction->title) }}" class="px-3 py-2 border rounded w-full">
        </div>

        <div class="mb-4">
            <label for="description">Description:</label>
            <textarea name="description" id="description" class="px-3 py-2 border rounded w-full">{{ old('description', $auction->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label for="start_price">Start Price:</label>
            <input type="number" name="start_price" id="start_price" value="{{ old('start_price', $auction->start_price) }}" class="px-3 py-2 border rounded w-full">
        </div>

        <div class="mb-5">
            <label for="max_price">Buy Now:</label>
            <input type="number" name="max_price" id="max_price" value="{{ old('max_price', $auction->max_price) }}" class="px-3 py-2 border rounded w-full">
        </div>

       <div class="mb-6">
            <label for="end_date">End Date:</label>
            <input type="datetime-local" name="end_date" id="end_date"
                value="{{ old('end_date', $auction->end_date->format('Y-m-d\TH:i')) }}"
                class="px-3 py-2 border rounded w-full">
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save Changes</button>
    </form>
</section>
@endsection
