@extends('layouts.app')

@section('title', 'Start New Auction')

@section('content')
<section class="page-title">
    <h1>Start a New Auction</h1>
</section>

<div class="form-container" style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ccc;">

    <form method="POST" action="{{ route('auctions.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- Auction Details --}}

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

        <label for="duration_value">Auction Duration</label>
        <div style="display:flex; gap:10px; align-items:center;">
            <input
                id="duration_value"
                type="number"
                name="duration_value"
                min="1"
                value="{{ old('duration_value', 1) }}"
                required>

            <select id="duration_unit" name="duration_unit" required>
                @php
                $units = ['hours', 'days', 'weeks', 'months', 'years'];
                @endphp
                @foreach($units as $unit)
                <option value="{{ $unit }}" {{ old('duration_unit') === $unit ? 'selected' : '' }}>{{ ucfirst($unit) }}</option>
                @endforeach
            </select>
        </div>

        <!-- real end_date -->
        <input type="hidden" id="end_date" name="end_date" value="{{ now()->addDay()->format('Y-m-d\TH:i') }}">
        @error('end_date') <span class="error" style="color: red;">{{ $message }}</span> @enderror

        {{-- Item Details --}}

        <h2 style="margin-top: 25px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Item Details</h2>

        <label for="item_name">Item Name</label>
        <input id="item_name" type="text" name="item_name" value="{{ old('item_name') }}" required>
        @error('item_name') <span class="error" style="color: red;">{{ $message }}</span> @enderror

        <label for="item_condition">Condition</label>
        <select id="item_condition" name="condition" required>
            <option value="" disabled selected>Select Item Condition</option>
            <option value="Excellent" {{ old('condition') == 'Excellent' ? 'selected' : '' }}>Excellent</option>
            <option value="Good" {{ old('condition') == 'Good' ? 'selected' : '' }}>Good</option>
            <option value="Bad" {{ old('condition') == 'Bad' ? 'selected' : '' }}>Bad</option>
        </select>
        @error('condition') <span class="error" style="color: red;">{{ $message }}</span> @enderror

        {{-- Images --}}

        <h2 style="margin-top: 25px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Images</h2>

        <label for="files">Upload Photos (Max 10)</label>
        <input
            id="files"
            type="file"
            name="files[]"
            accept=".png,.jpg,.jpeg,.gif"
            multiple
            required>
        @error('files') <span class="error" style="color: red;">{{ $message }}</span> @enderror
        @error('files.*') <span class="error" style="color: red;">{{ $message }}</span> @enderror

        <div id="image-preview-container"
            style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
        </div>

        {{-- Attributes --}}

        <h2 style="margin-top: 25px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Attributes (Optional, Max 10)</h2>

        <div id="new-attributes-container">
            {{-- Dynamic attribute fields will be inserted here --}}
        </div>

        <button type="button" id="add-attribute" class="button" style="background-color: #007bff; color: white; margin-top: 10px;">
            + Add Attribute
        </button>
        <small style="display: block; margin-top: 5px; color: #666;">Provide details like Color, Size, etc.</small>

        @error('new_attributes') <span class="error" style="color: red;">{{ $message }}</span> @enderror
        @error('new_attributes.*.title') <span class="error" style="color: red;">{{ $message }}</span> @enderror
        @error('new_attributes.*.description') <span class="error" style="color: red;">{{ $message }}</span> @enderror

        {{-- Submit --}}

        <div style="margin-top: 20px;">
            <button type="button" onclick="history.back()" class="button" style="background-color: gray; color: white;">
                Cancel
            </button>
            <button type="submit" class="button" style="background-color: green;">
                List Auction
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')

{{--End Date--}}
<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const durationValue = parseInt(document.getElementById('duration_value').value);
        const durationUnit = document.getElementById('duration_unit').value;
        const endDateInput = document.getElementById('end_date');

        const now = new Date();

        switch (durationUnit) {
            case 'hours':
                now.setHours(now.getHours() + durationValue);
                break;
            case 'days':
                now.setDate(now.getDate() + durationValue);
                break;
            case 'weeks':
                now.setDate(now.getDate() + durationValue * 7);
                break;
            case 'months':
                now.setMonth(now.getMonth() + durationValue);
                break;
            case 'years':
                now.setFullYear(now.getFullYear() + durationValue);
                break;
        }

        // Formato compatível com datetime-local
        const formatted = now.toISOString().slice(0, 16);
        endDateInput.value = formatted;
    });
</script>

{{-- Attributes --}}

<script>
    // Variables initialized globally for scope, but assigned inside the listener
    let attrIndex = 0;
    const maxAttributes = 10;

    document.addEventListener('DOMContentLoaded', function() {
        // --- IMPORTANT FIX: Declare these variables inside the listener ---
        const container = document.getElementById('new-attributes-container');
        const addButton = document.getElementById('add-attribute');

        // Check if elements were found (for debugging)
        if (!container || !addButton) {
            console.error("Critical: Attribute Container or Add Button not found. Check HTML IDs.");
            return;
        }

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
                    <label style="font-weight: bold;">Attribute ${container.children.length + 1}</label>
                    <button type="button" class="remove-attribute" style="background: none; border: none; color: red; cursor: pointer;">X Remove</button>
                </div>
                <label for="new_attributes_${index}_title" style="margin-top: 5px;">Title</label>
                <input type="text" name="new_attributes[${index}][title]" value="${title}" placeholder="e.g. Color" id="new_attributes_${index}_title" required style="width: 100%; box-sizing: border-box;">
                
                <label for="new_attributes_${index}_description">Description</label>
                <input type="text" name="new_attributes[${index}][description]" value="${description}" placeholder="e.g. Blue" id="new_attributes_${index}_description" required style="width: 100%; box-sizing: border-box;">
            `;

            // Handle removal
            div.querySelector('.remove-attribute').addEventListener('click', function() {
                div.remove();
                // Re-label attributes after removal
                Array.from(container.children).forEach((row, i) => {
                    row.querySelector('label').textContent = `Attribute ${i + 1}`;
                });
            });

            container.appendChild(div);
        }

        // Load existing failed validation attributes (must be inside DOMContentLoaded)
        @if(old('new_attributes'))
        @foreach(old('new_attributes') as $key => $attr)
        createAttributeRow("{{ $attr['title'] ?? '' }}", "{{ $attr['description'] ?? '' }}");
        @endforeach
        @endif

        // Set attrIndex to the current number of attributes plus one for correct array naming
        attrIndex = container.children.length;

        // Add button listener
        addButton.addEventListener('click', () => createAttributeRow());
    });
</script>

{{-- Images --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('files');
        const previewContainer = document.getElementById('image-preview-container');
        const maxFiles = 10;

        if (!input || !previewContainer) {
            console.error("Preview container or file input not found.");
            return;
        }

        let selectedFiles = [];

        function updatePreview() {
            previewContainer.innerHTML = "";

            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const wrapper = document.createElement('div');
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

                    // Botão X no canto superior direito da imagem
                    const removeBtn = document.createElement('button');
                    removeBtn.type = "button";
                    removeBtn.textContent = "X";
                    removeBtn.style.position = "absolute";
                    removeBtn.style.top = "2px";
                    removeBtn.style.right = "2px";
                    removeBtn.style.background = "rgba(255,255,255,0.7)";
                    removeBtn.style.border = "none";
                    removeBtn.style.color = "red";
                    removeBtn.style.cursor = "pointer";
                    removeBtn.style.fontWeight = "bold";
                    removeBtn.style.borderRadius = "50%";
                    removeBtn.style.width = "20px";
                    removeBtn.style.height = "20px";
                    removeBtn.style.display = "flex";
                    removeBtn.style.justifyContent = "center";
                    removeBtn.style.alignItems = "center";
                    removeBtn.addEventListener('click', function() {
                        selectedFiles.splice(index, 1);
                        updatePreview();
                        updateInputFiles();
                    });

                    wrapper.appendChild(img);
                    wrapper.appendChild(removeBtn);
                    previewContainer.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            });
        }

        function updateInputFiles() {
            const dataTransfer = new DataTransfer();
            selectedFiles.forEach(file => dataTransfer.items.add(file));
            input.files = dataTransfer.files;
        }

        input.addEventListener('change', function() {
            const newFiles = Array.from(input.files);
            newFiles.forEach(file => {
                if (selectedFiles.length < maxFiles && file.type.startsWith('image/')) {
                    selectedFiles.push(file);
                }
            });
            updatePreview();
            updateInputFiles();
        });
    });
</script>
@endpush