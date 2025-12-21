@extends('layouts.app')

@section('title', 'Edit Auction | ' . config('app.name'))

@section('content')
<div class="max-w-[1200px] mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-primary-darker mb-8 text-center">Edit Auction</h1>

    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-lg p-8 border border-gray-200">
        @php
            $isAdmin = Auth::guard('admin')->check();
            $formRoute = $isAdmin
                ? route('admin.auctions.update', $auction->id)
                : ($auction->exists ? route('auctions.update', $auction->id) : route('auctions.store'));
        @endphp

        <form action="{{ $formRoute }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
            @csrf
            @if($auction->id)
                @method('PATCH')
            @endif

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded">
                    <strong>Oops! There were some problems with your input:</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Auction Details --}}
            <div>
                <h2 class="text-xl font-bold text-primary mb-4 pb-2 border-b border-gray-300">Auction Details</h2>

                <div class="flex flex-col gap-4">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Auction Title</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $auction->title) }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                        @error('title') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea id="description" name="description" rows="5" required
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm">{{ old('description', $auction->description) }}</textarea>
                        @error('description') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="id_category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select id="id_category" name="id_category" required
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                            <option value="" disabled>Select a Category</option>
                            @foreach($categories ?? \App\Models\Category::all() as $category)
                                <option value="{{ $category->id }}" {{ old('id_category', $auction->id_category) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_category') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="start_price" class="block text-sm font-medium text-gray-700 mb-1">Start Price (€)</label>
                        <input id="start_price" type="number" name="start_price" value="{{ old('start_price', $auction->start_price) }}" min="0.01" step="0.01" required
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                        @error('start_price') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="max_price" class="block text-sm font-medium text-gray-700 mb-1">Max Price (Optional)</label>
                        <input id="max_price" type="number" name="max_price" value="{{ old('max_price', $auction->max_price) }}" min="0.01" step="0.01"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                        @error('max_price') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="auction_range" class="block text-sm font-medium text-gray-700 mb-1">Auction Duration</label>
                        <input type="text" id="auction_range" placeholder="Select start and end date" required
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm mb-2">
                        <input type="hidden" id="start_date" name="start_date" value="{{ old('start_date', $auction->start_date->format('Y-m-d\TH:i')) }}">
                        <input type="hidden" id="end_date" name="end_date" value="{{ old('end_date', $auction->end_date->format('Y-m-d\TH:i')) }}">
                    </div>
                </div>
            </div>

            {{-- Item Details --}}
            <div>
                <h2 class="text-xl font-bold text-primary mb-4 pb-2 border-b border-gray-300">Item Details</h2>

                <div class="flex flex-col gap-4">
                    <div>
                        <label for="item_name" class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                        <input id="item_name" type="text" name="item_name" value="{{ old('item_name', $auction->item->name ?? '') }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                        @error('item_name') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="item_condition" class="block text-sm font-medium text-gray-700 mb-1">Condition</label>
                        <select id="item_condition" name="condition" required
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                            <option value="" disabled>Select Item Condition</option>
                            @php $conditions = ['Excellent', 'Good', 'Bad']; $current = old('condition', $auction->item->condition ?? ''); @endphp
                            @foreach($conditions as $condition)
                                <option value="{{ $condition }}" {{ $current === $condition ? 'selected' : '' }}>{{ $condition }}</option>
                            @endforeach
                        </select>
                        @error('condition') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- Images --}}
            <div>
                <h2 class="text-xl font-bold text-primary mb-4 pb-2 border-b border-gray-300">Images</h2>
                <input
                    id="files"
                    type="file"
                    name="new_images[]"
                    accept=".png,.jpg,.jpeg,.gif"
                    multiple
                    class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                >

                <div id="image-preview-container" class="flex flex-wrap gap-3 mt-4">
                    @if($auction->item && $auction->item->images->count())
                        @foreach($auction->item->images as $img)
                        <div class="existing-image relative w-28 h-28 border rounded overflow-hidden shadow" data-id="{{ $img->id }}">
                            <img src="{{ $img->url }}" class="w-full h-full object-cover">
                            <button type="button" class="remove-existing-image absolute top-1 right-1 bg-white text-red-600 rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold">X</button>
                            <input type="hidden" name="existing_images[]" value="{{ $img->id }}">
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Attributes --}}
            <div>
                <h2 class="text-xl font-bold text-primary mb-4 pb-2 border-b border-gray-300">Attributes (Optional, Max 10)</h2>

                <div id="new-attributes-container" class="flex flex-col gap-3">
                    @if($auction->item && $auction->item->attributes->count() > 0)
                        @foreach($auction->item->attributes as $attr)
                        <div class="attribute-row p-3 border border-dashed rounded flex flex-col gap-1">
                            <div class="flex justify-between items-center">
                                <label class="font-bold">Attribute</label>
                                <button type="button" class="remove-attribute text-red-600 font-bold">X Remove</button>
                            </div>
                            <input type="text" name="attributes[{{ $attr->id }}][title]" value="{{ $attr->title }}" placeholder="Title" required
                                class="w-full px-2 py-1 border border-gray-300 rounded text-sm">
                            <input type="text" name="attributes[{{ $attr->id }}][description]" value="{{ $attr->description }}" placeholder="Description" required
                                class="w-full px-2 py-1 border border-gray-300 rounded text-sm">
                        </div>
                        @endforeach
                    @endif
                </div>

                <button type="button" id="add-attribute"
                    class="mt-3 bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded transition w-max">
                    + Add Attribute
                </button>
            </div>

            {{-- Submit --}}
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="history.back()"
                    class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded transition">
                    Cancel
                </button>
                <button type="submit"
                    class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Duration
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    const currentStart = new Date(startInput.value);
    const currentEnd = new Date(endInput.value);
    flatpickr("#auction_range", {
        mode: "range",
        enableTime: true,
        dateFormat: "Y-m-d H:i",
        defaultDate: [currentStart, currentEnd],
        onClose: function(selectedDates) {
            if (selectedDates.length === 2) {
                const pad = n => String(n).padStart(2,'0');
                const start = selectedDates[0];
                const end = selectedDates[1];
                startInput.value = `${start.getFullYear()}-${pad(start.getMonth()+1)}-${pad(start.getDate())}T${pad(start.getHours())}:${pad(start.getMinutes())}`;
                endInput.value = `${end.getFullYear()}-${pad(end.getMonth()+1)}-${pad(end.getDate())}T${pad(end.getHours())}:${pad(end.getMinutes())}`;
            }
        }
    });

    // Attributes
    let attrIndex = {{ $auction->item ? $auction->item->attributes->count() : 0 }};
    const maxAttributes = 10;
    const container = document.getElementById('new-attributes-container');
    const addButton = document.getElementById('add-attribute');

    function createAttributeRow(title='', description='') {
        if (container.children.length >= maxAttributes) { alert(`Max ${maxAttributes} attributes.`); return; }
        const index = attrIndex++;
        const div = document.createElement('div');
        div.classList.add('attribute-row', 'p-3','border','border-dashed','rounded','flex','flex-col','gap-1');
        div.innerHTML = `
            <div class="flex justify-between items-center">
                <label class="font-bold">Attribute ${container.children.length + 1}</label>
                <button type="button" class="remove-attribute text-red-600 font-bold">X Remove</button>
            </div>
            <input type="text" name="new_attributes[${index}][title]" value="${title}" placeholder="Title" required class="w-full px-2 py-1 border border-gray-300 rounded text-sm">
            <input type="text" name="new_attributes[${index}][description]" value="${description}" placeholder="Description" required class="w-full px-2 py-1 border border-gray-300 rounded text-sm">
        `;
        div.querySelector('.remove-attribute').addEventListener('click', () => { div.remove(); });
        container.appendChild(div);
    }
    addButton.addEventListener('click', ()=>createAttributeRow());

    // Images
    const input = document.getElementById('files');
    const preview = document.getElementById('image-preview-container');
    let newFiles = [];

    function countTotalImages() { return preview.querySelectorAll('.existing-image, .new-image').length; }

    function updateInputFiles() {
        const dt = new DataTransfer();
        newFiles.forEach(f => dt.items.add(f));
        input.files = dt.files;
    }

    function renderNewImages() {
        preview.querySelectorAll('.new-image').forEach(e => e.remove());
        newFiles.forEach((file,index)=>{
            const reader = new FileReader();
            reader.onload = e=>{
                const wrapper = document.createElement('div');
                wrapper.classList.add('new-image','relative','w-28','h-28','border','rounded','overflow-hidden','shadow');
                const img = document.createElement('img');
                img.src=e.target.result; img.className='w-full h-full object-cover';
                const btn = document.createElement('button');
                btn.type='button'; btn.textContent='X';
                btn.className='absolute top-1 right-1 bg-white text-red-600 rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold';
                btn.addEventListener('click',()=>{
                    newFiles.splice(index,1);
                    updateInputFiles(); renderNewImages();
                });
                wrapper.appendChild(img); wrapper.appendChild(btn);
                preview.appendChild(wrapper);
            };
            reader.readAsDataURL(file);
        });
    }

    input.addEventListener('change',function(){
        Array.from(input.files).forEach(file=>{
            if(file.type.startsWith('image/') && countTotalImages() < 10) newFiles.push(file);
        });
        updateInputFiles(); renderNewImages();
    });

    // Remove existing
    preview.addEventListener('click', function(e){
        if(e.target.classList.contains('remove-existing-image')){
            const wrapper = e.target.closest('.existing-image');
            const id = wrapper.dataset.id;
            const hidden = document.createElement('input');
            hidden.type='hidden'; hidden.name='remove_images[]'; hidden.value=id;
            document.querySelector('form').appendChild(hidden);
            wrapper.remove();
        }
    });
});
</script>
@endpush
