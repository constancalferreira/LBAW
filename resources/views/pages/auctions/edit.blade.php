@extends('layouts.app')

@section('title', 'Edit Auction | ' . config('app.name'))

@section('content')
<section id="edit-auction" class="px-6 py-8 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Edit Auction</h1>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 text-green-600 font-semibold">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Messages --}}
    @if ($errors->any())
        <div class="mb-4 text-red-600">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('auctions.update', $auction->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Title --}}
        <div class="mb-4">
            <label for="title" class="block font-medium mb-1">Title:</label>
            <input type="text" name="title" id="title" value="{{ old('title', $auction->title) }}"
                   class="px-3 py-2 border rounded w-full">
        </div>

        {{-- Description --}}
        <div class="mb-4">
            <label for="description" class="block font-medium mb-1">Description:</label>
            <textarea name="description" id="description" class="px-3 py-2 border rounded w-full"
                      rows="4">{{ old('description', $auction->description) }}</textarea>
        </div>

        {{-- Start Price --}}
        <div class="mb-4">
            <label for="start_price" class="block font-medium mb-1">Start Price (€):</label>
            <input type="number" name="start_price" id="start_price"
                   value="{{ old('start_price', $auction->start_price) }}" step="0.01"
                   class="px-3 py-2 border rounded w-full">
        </div>

        {{-- Max Price / Buy Now --}}
        <div class="mb-4">
            <label for="max_price" class="block font-medium mb-1">Buy Now (€):</label>
            <input type="number" name="max_price" id="max_price"
                   value="{{ old('max_price', $auction->max_price) }}" step="0.01"
                   class="px-3 py-2 border rounded w-full">
        </div>

        {{-- End Date --}}
        <div class="mb-6">
            <label for="end_date" class="block font-medium mb-1">
                End Date (must be after {{ $auction->start_date->format('Y-m-d H:i') }}):
            </label>
            <input type="datetime-local" name="end_date" id="end_date"
                   value="{{ old('end_date', $auction->end_date->format('Y-m-d\TH:i')) }}"
                   class="px-3 py-2 border rounded w-full">
        </div>

        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Save Changes
        </button>
    </form>
</section>
@endsection
