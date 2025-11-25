@extends('layouts.app')

@section('title', 'Start New Auction')

@section('content')
    <section class="page-title">
        <h1>Start a New Auction</h1>
    </section>

    <div class="form-container" style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ccc;">
        
        <form method="POST" action="{{ route('auctions.store') }}" enctype="multipart/form-data">
            @csrf

            <h2 style="margin-top: 25px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Item Details</h2>

            <label for="item_name">Item Name</label>
            <input id="item_name" type="text" name="item_name" value="{{ old('item_name') }}" required>
            @error('item_name') <span class="error" style="color: red;">{{ $message }}</span> @enderror

            <label for="item_condition">Condition</label>
            <select id="item_condition" name="condition" required> <option value="" disabled selected>Select Item Condition</option>
                <option value="Excellent" {{ old('condition') == 'Excellent' ? 'selected' : '' }}>Excellent</option>
                <option value="Good" {{ old('condition') == 'Good' ? 'selected' : '' }}>Good</option>
                <option value="Bad" {{ old('condition') == 'Bad' ? 'selected' : '' }}>Bad</option>
            </select>
            @error('condition') <span class="error" style="color: red;">{{ $message }}</span> @enderror

            <h2 style="margin-top: 25px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Images</h2>

            <label for="files">Upload Photos (Max 10)</label>
            <input 
                id="files" 
                type="file" 
                name="files[]" 
                accept=".png,.jpg,.jpeg,.gif" 
                multiple 
                required 
                {{-- 'files[]' allows the browser to select multiple files --}}
            >
            @error('files') <span class="error" style="color: red;">{{ $message }}</span> @enderror
            @error('files.*') <span class="error" style="color: red;">{{ $message }}</span> @enderror

            <h2 style="margin-top: 25px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Auction Details</h2>

            <label for="title">Auction Title</label>
            <input id="title" type="text" name="title" value="{{ old('title') }}" required>
            @error('title') <span class="error" style="color: red;">{{ $message }}</span> @enderror
            
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
            @error('description') <span class="error" style="color: red;">{{ $message }}</span> @enderror
            
            <label for="id_category">Category</label>
            <select id="id_category" name="id_category" required>
                <option value="" disabled selected>Select a Category</option>
                {{-- $categories is passed from AuctionController@create --}}
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('id_category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('id_category') <span class="error" style="color: red;">{{ $message }}</span> @enderror

            <label for="start_price">Start Price (€)</label>
            <input id="start_price" type="number" name="start_price" value="{{ old('start_price') }}" min="0.01" step="0.01" required>
            @error('start_price') <span class="error" style="color: red;">{{ $message }}</span> @enderror

            <label for="max_price">Max Price (Optional, Must be higher than Start Price)</label>
            <input id="max_price" type="number" name="max_price" value="{{ old('max_price') }}" min="0.01" step="0.01">
            @error('max_price') <span class="error" style="color: red;">{{ $message }}</span> @enderror

            <label for="start_date">Auction Start Time (Optional, Must be higher than the Current Date)</label>
            <input id="start_date" type="datetime-local" name="start_date" value="{{ old('start_date') }}">
            @error('start_date') <span class="error" style="color: red;">{{ $message }}</span> @enderror
            
            <label for="end_date">Auction End Time</label>
            <input id="end_date" type="datetime-local" name="end_date" value="{{ old('end_date') }}" required>
            @error('end_date') <span class="error" style="color: red;">{{ $message }}</span> @enderror
            
            <div style="margin-top: 20px;">
                <button type="submit" class="button" style="background-color: green;">
                    List Auction
                </button>
            </div>
        </form>
    </div>
@endsection