@extends('layouts.app')

@section('title', 'Edit Auction | ' . config('app.name'))

@section('content')
<section class="page-title">
    <h1>Edit Auction</h1>
</section>

<div class="form-container" style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ccc;">
    @php
    $isAdmin = Auth::guard('admin')->check();
    $formRoute = $isAdmin
    ? ($auction->exists ? route('admin.auctions.update', $auction->id)
    : route('admin.auctions.store'))
    : ($auction->exists ? route('auctions.update', $auction->id)
    : route('auctions.store'));
    @endphp

    <form action="{{ $formRoute }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($auction->id)
        @method('PATCH')
        @endif

        {{-- Auction Details --}}

        <h2 style="margin-top: 25px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Auction Details</h2>

        <label for="title">Auction Title</label>
        <input id="title" type="text" name="title" value="{{ old('title', $auction->title) }}" required>
        @error('title') <span class="error" style="color: red;">{{ $message }}</span> @enderror

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" required>{{ old('description', $auction->description) }}</textarea>
        @error('description') <span class="error" style="color: red;">{{ $message }}</span> @enderror

        <label for="id_category">Category</label>
        <select id="id_category" name="id_category" required>
            <option value="" disabled>Select a Category</option>
            @foreach($categories ?? \App\Models\Category::all() as $category)
            <option value="{{ $category->id }}" {{ old('id_category', $auction->id_category) == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
            @endforeach
        </select>
        @error('id_category') <span class="error" style="color: red;">{{ $message }}</span> @enderror

        <label for="start_price">Start Price (€)</label>
        <input id="start_price" type="number" name="start_price" value="{{ old('start_price', $auction->start_price) }}" min="0.01" step="0.01" required>
        @error('start_price') <span class="error" style="color: red;">{{ $message }}</span> @enderror

        <label for="max_price">Max Price (Optional, Must be higher than Start Price)</label>
        <input id="max_price" type="number" name="max_price" value="{{ old('max_price', $auction->max_price) }}" min="0.01" step="0.01">
        @error('max_price') <span class="error" style="color: red;">{{ $message }}</span> @enderror

        <label for="auction_range">Auction Duration</label>
        <input type="text" id="auction_range" placeholder="Select start and end date" style="width:100%; margin-bottom:10px;" required>

        <input type="hidden" id="start_date" name="start_date" value="{{ old('start_date', $auction->start_date->format('Y-m-d\TH:i')) }}">
        <input type="hidden" id="end_date" name="end_date" value="{{ old('end_date', $auction->end_date->format('Y-m-d\TH:i')) }}">
        @error('start_date') <span class="error" style="color: red;">{{ $message }}</span> @enderror
        @error('end_date') <span class="error" style="color: red;">{{ $message }}</span> @enderror

        {{-- Item Details --}}

        <h2 style="margin-top: 25px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Item Details</h2>

        <label for="item_name">Item Name</label>
        <input id="item_name" type="text" name="item_name" value="{{ old('item_name', $auction->item->name ?? '') }}" required>
        @error('item_name') <span class="error" style="color: red;">{{ $message }}</span> @enderror

        <label for="item_condition">Condition</label>
        <select id="item_condition" name="condition" required>
            <option value="" disabled>Select Item Condition</option>
            @php $conditions = ['Excellent', 'Good', 'Bad']; $current = old('condition', $auction->item->condition ?? ''); @endphp
            @foreach($conditions as $condition)
            <option value="{{ $condition }}" {{ $current === $condition ? 'selected' : '' }}>{{ $condition }}</option>
            @endforeach
        </select>
        @error('condition') <span class="error" style="color: red;">{{ $message }}</span> @enderror

        {{-- Images --}}
        <h2 style="margin-top: 25px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Images</h2>

        <label for="files">Upload Images (Max 10 total)</label>
        <input
            id="files"
            type="file"
            name="new_images[]"
            accept=".png,.jpg,.jpeg,.gif"
            multiple>

        <div
            id="image-preview-container"
            style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
            {{-- Existing images --}}
            @if($auction->item && $auction->item->images->count())
            @foreach($auction->item->images as $img)
            <div
                class="existing-image"
                data-id="{{ $img->id }}"
                style="position: relative; width: 120px; height: 120px;
                       border: 1px solid #ccc; border-radius: 6px; overflow: hidden;">
                <img
                    src="{{ $img->url }}"
                    style="width:100%; height:100%; object-fit:cover;">

                {{-- Remove existing image --}}
                <button
                    type="button"
                    class="remove-existing-image"
                    style="position:absolute; top:2px; right:2px;
                           background:rgba(255,255,255,0.8);
                           border:none; color:red; font-weight:bold;
                           width:0px; height:20px;
                           border-radius:50%; cursor:pointer; display:flex; line-height:20px; justify-content:center;">
                    X
                </button>

                <input type="hidden" name="existing_images[]" value="{{ $img->id }}">
            </div>
            @endforeach
            @endif
        </div>

        {{-- Attributes --}}

        <h2 style="margin-top: 25px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Attributes (Optional, Max 10)</h2>

        <div id="new-attributes-container">
            @if($auction->item && $auction->item->attributes->count() > 0)
            @foreach($auction->item->attributes as $attr)
            <div class="attribute-row" style="margin-bottom:10px; padding:10px; border:1px dashed #ccc;">
                <div style="display:flex; justify-content: space-between; align-items:center;">
                    <label style="font-weight: bold;">Attribute</label>
                    <button type="button" class="remove-attribute" style="background:none; border:none; color:red; cursor:pointer;">X Remove</button>
                </div>
                <label>Title</label>
                <input type="text" name="attributes[{{ $attr->id }}][title]" value="{{ $attr->title }}" required>
                <label>Description</label>
                <input type="text" name="attributes[{{ $attr->id }}][description]" value="{{ $attr->description }}" required>
            </div>
            @endforeach
            @endif
        </div>
        <button type="button" id="add-attribute" style="background-color: #007bff; color: white; margin-top: 10px;">+ Add Attribute</button>

        {{-- Submit --}}
        <div style="margin-top: 20px;">
            <button type="button" onclick="history.back()" style="background-color: gray; color: white;">Cancel</button>
            <button type="submit" style="background-color: green; color: white;">Save Changes</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')

{{-- Duration --}}

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<script>
document.addEventListener('DOMContentLoaded', function() {
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');

    const currentStart = new Date(startInput.value);
    const currentEnd = new Date(endInput.value);

    flatpickr("#auction_range", {
        mode: "range",
        enableTime: true,
        dateFormat: "Y-m-d H:i",
        minDate: "today",
        defaultDate: [currentStart, currentEnd],
        onClose: function(selectedDates) {
            if (selectedDates.length === 2) {
                const start = selectedDates[0];
                const end = selectedDates[1];
                const pad = n => String(n).padStart(2,'0');

                startInput.value = `${start.getFullYear()}-${pad(start.getMonth()+1)}-${pad(start.getDate())}T${pad(start.getHours())}:${pad(start.getMinutes())}`;
                endInput.value = `${end.getFullYear()}-${pad(end.getMonth()+1)}-${pad(end.getDate())}T${pad(end.getHours())}:${pad(end.getMinutes())}`;
            }
        }
    });
});
</script>

{{-- Attributes --}}

<script>
    let attrIndex = {{ $auction->item ? $auction->item->attributes->count() : 0 }};

    const maxAttributes = 10;

    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('new-attributes-container');
        const addButton = document.getElementById('add-attribute');

        function createAttributeRow(title = '', description = '') {
            if (container.children.length >= maxAttributes) {
                alert(`You can only add a maximum of ${maxAttributes} attributes.`);
                return;
            }
            const index = attrIndex++;
            const div = document.createElement('div');
            div.classList.add('attribute-row');
            div.style.marginBottom = '10px';
            div.style.padding = '10px';
            div.style.border = '1px dashed #ccc';

            div.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <label style="font-weight:bold;">Attribute ${container.children.length + 1}</label>
                <button type="button" class="remove-attribute" style="background:none; border:none; color:red; cursor:pointer;">X Remove</button>
            </div>
            <label>Title</label>
            <input type="text" name="new_attributes[${index}][title]" value="${title}" required>
            <label>Description</label>
            <input type="text" name="new_attributes[${index}][description]" value="${description}" required>
        `;
            div.querySelector('.remove-attribute').addEventListener('click', () => {
                div.remove();
                Array.from(container.children).forEach((row, i) => {
                    row.querySelector('label').textContent = `Attribute ${i+1}`;
                });
            });
            container.appendChild(div);
        }

        addButton.addEventListener('click', () => createAttributeRow());

    });
</script>

{{-- Images --}}

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('files');
        const preview = document.getElementById('image-preview-container');
        const maxImages = 10;

        let newFiles = [];

        function countTotalImages() {
            return preview.querySelectorAll('.existing-image').length + newFiles.length;
        }

        function updateNewFilesInput() {
            const dt = new DataTransfer();
            newFiles.forEach(f => dt.items.add(f));
            input.files = dt.files;
        }

        function renderNewImages() {
            // Remove old new previews
            preview.querySelectorAll('.new-image').forEach(e => e.remove());

            newFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = e => {
                    const wrapper = document.createElement('div');
                    wrapper.classList.add('new-image');
                    wrapper.style.position = "relative";
                    wrapper.style.width = "120px";
                    wrapper.style.height = "120px";
                    wrapper.style.border = "1px solid #ccc";
                    wrapper.style.borderRadius = "6px";
                    wrapper.style.overflow = "hidden";
                    wrapper.style.boxShadow = "0 2px 4px rgba(0,0,0,0.15)";

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.width = "100%";
                    img.style.height = "100%";
                    img.style.objectFit = "cover";

                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.textContent = 'X';
                    btn.style.position = "absolute";
                    btn.style.top = "2px";
                    btn.style.right = "2px";
                    btn.style.background = "rgba(255,255,255,0.7)";
                    btn.style.border = "none";
                    btn.style.color = "red";
                    btn.style.cursor = "pointer";
                    btn.style.fontWeight = "bold";
                    btn.style.borderRadius = "50%";
                    btn.style.width = "20px";
                    btn.style.height = "20px";
                    btn.style.display = "flex";
                    btn.style.justifyContent = "center";
                    btn.style.alignItems = "center";
                    btn.addEventListener('click', () => {
                        newFiles.splice(index, 1);
                        updateNewFilesInput();
                        renderNewImages();
                    });

                    wrapper.appendChild(img);
                    wrapper.appendChild(btn);
                    preview.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            });
        }

        input.addEventListener('change', function() {
            Array.from(input.files).forEach(file => {
                if (
                    file.type.startsWith('image/') &&
                    countTotalImages() < maxImages
                ) {
                    newFiles.push(file);
                }
            });

            updateNewFilesInput();
            renderNewImages();
        });

        // Remove existing images
        preview.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-existing-image')) {
                const wrapper = e.target.closest('.existing-image');
                const id = wrapper.dataset.id;

                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'remove_images[]';
                hidden.value = id;
                document.querySelector('form').appendChild(hidden);

                wrapper.remove();
            }
        });
    });
</script>
@endpush