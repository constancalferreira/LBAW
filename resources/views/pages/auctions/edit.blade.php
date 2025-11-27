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

    <form action="{{ $auction->id ? route('auctions.update', $auction->id) 
                              : route('auctions.store') }}"
        method="POST"
        enctype="multipart/form-data">
        @csrf

        @if($auction->id)
        @method('PATCH')
        @endif

        {{-- Auction fields --}}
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

        <div class="mb-4">
            <label for="max_price">Buy Now / Maximum Bid:</label>
            <input type="number" name="max_price" id="max_price" value="{{ old('max_price', $auction->max_price) }}" class="px-3 py-2 border rounded w-full">
        </div>

        <div class="mb-4">
            <label for="end_date">End Date:</label>
            <input type="datetime-local" name="end_date" id="end_date"
                   value="{{ old('end_date', $auction->end_date->format('Y-m-d\TH:i')) }}"
                   class="px-3 py-2 border rounded w-full">
        </div>

        {{-- Category --}}
        <div class="mb-4">
            <label for="category_id">Category:</label>
            <select name="category_id" id="category_id" class="px-3 py-2 border rounded w-full">
                @foreach(\App\Models\Category::all() as $category)
                <option value="{{ $category->id }}"
                    {{ $auction->id_category == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Item fields --}}
        <h3 class="mt-6">Item</h3>
        <div class="mb-4">
            <label for="item_name">Item Name:</label>
            <input type="text" name="item_name" id="item_name" value="{{ old('item_name', $auction->item->name ?? '') }}" class="px-3 py-2 border rounded w-full">
        </div>

        <div class="mb-4">
            <label for="item_condition">Item Condition:</label>
            <select name="item_condition" id="item_condition" class="px-3 py-2 border rounded w-full">
                @php
                $conditions = ['Bad', 'Good', 'Excellent'];
                $current = old('item_condition', $auction->item->condition ?? '');
                @endphp
                @foreach($conditions as $condition)
                <option value="{{ $condition }}" {{ $current === $condition ? 'selected' : '' }}>
                    {{ $condition }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Images --}}
        <h3 class="mt-6">Images (Max 10)</h3>
        @if($auction->item && $auction->item->images->count() > 0)
        <ul>
            @foreach($auction->item->images as $img)
            <li class="flex items-center gap-2 mb-2">
                <img src="{{ $img->image }}" style="width:80px;height:80px;object-fit:cover;">
                <label>
                    Replace:
                    <input type="file" name="images[{{ $img->id }}]">
                </label>
                <label>
                    <input type="checkbox" name="remove_images[]" value="{{ $img->id }}"> Remove
                </label>
            </li>
            @endforeach
        </ul>
        @endif
        <div class="mb-4">
            <label>Add New Images:</label>
            <input type="file" name="new_images[]" id="new_images" multiple accept="image/*">
            <div id="new-images-preview" class="flex gap-2 mt-2"></div>
        </div>

        {{-- Attributes --}}
        <h3 class="mt-6">Attributes (Max 10)</h3>
        @if($auction->item && $auction->item->attributes->count() > 0)
        @foreach($auction->item->attributes as $attr)
        <div class="mb-2 flex items-center gap-2">
            <input type="text" name="attributes[{{ $attr->id }}][title]" value="{{ $attr->title }}" placeholder="Title" class="px-2 py-1 border rounded">
            <input type="text" name="attributes[{{ $attr->id }}][description]" value="{{ $attr->description }}" placeholder="Description" class="px-2 py-1 border rounded">
            <label><input type="checkbox" name="remove_attributes[]" value="{{ $attr->id }}"> Remove</label>
        </div>
        @endforeach
        @endif
        <div class="mb-4">
            <label>Add New Attribute:</label>
            <div id="new-attributes"></div>
            <button type="button" id="add-attribute" class="px-3 py-1 bg-gray-200 rounded">Add Attribute</button>
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save Changes</button>
    </form>
    @if($auction->id)
        <form action="{{ route('auctions.change', $auction->id) }}" method="POST" class="inline-block"
            onsubmit="return confirm('{{ $auction->status == 'Open' ? 'Are you sure you want to temporarily close this auction?' : 'Are you sure you want to reopen your auction?' }}');">
            @csrf
            @method('PATCH')

            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">
                {{ $auction->status == 'Open' ? 'Cancel Auction' : 'Reopen Auction' }}
            </button>
        </form>
        <form action="{{ route('auctions.destroy', $auction->id) }}" method="POST" class="inline-block"
            onsubmit="return confirm('Are you sure you want to delete this auction permanantly');">
            @csrf
            @method('DELETE')

            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">
                Delete Auction
            </button>
        </form>
    @endif
</section>

<script>
    let attrIndex = 0;
    document.getElementById('add-attribute').addEventListener('click', function() {
        const container = document.getElementById('new-attributes');
        const div = document.createElement('div');
        div.classList.add('mb-2');
        div.innerHTML = `
        <input type="text" name="new_attributes[${attrIndex}][title]" placeholder="Title" class="px-2 py-1 border rounded">
        <input type="text" name="new_attributes[${attrIndex}][description]" placeholder="Description" class="px-2 py-1 border rounded">
    `;
        container.appendChild(div);
        attrIndex++;
    });

    document.getElementById('new_images').addEventListener('change', function(e) {
        const preview = document.getElementById('new-images-preview');
        preview.innerHTML = '';
        const files = e.target.files;
        Array.from(files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(ev) {
                const img = document.createElement('img');
                img.src = ev.target.result;
                img.style.width = '80px';
                img.style.height = '80px';
                img.style.objectFit = 'cover';
                preview.appendChild(img);
            }
            reader.readAsDataURL(file);
        });
    });
</script>
@endsection