@extends('layouts.app')
 
@section('title', 'Start New Auction')

@section('content')
<div class="max-w-[1200px] mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-primary-darker mb-8 text-center">Start a New Auction</h1>

    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-lg p-8 border border-gray-200">
        <form method="POST" action="{{ route('auctions.store') }}" enctype="multipart/form-data" class="flex flex-col gap-6">
            @csrf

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

                    {{-- Auction Title --}}
                    <div>
                        <div class="flex items-center gap-2">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Auction Title</label>
                            <span class="relative group cursor-pointer text-gray-400">
                                &#x2753;
                                <span class="absolute left-1/2 -translate-x-1/2 bottom-full mb-2 w-64 p-2 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 transition-opacity z-10 pointer-events-none">
                                    Enter a concise and descriptive title for your auction item.
                                </span>
                            </span>
                        </div>
                        <input id="title" type="text" name="title" value="{{ old('title') }}" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                        @error('title') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <div class="flex items-center gap-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <span class="relative group cursor-pointer text-gray-400">
                                &#x2753;
                                <span class="absolute left-1/2 -translate-x-1/2 bottom-full mb-2 w-64 p-2 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 transition-opacity z-10 pointer-events-none">
                                    Provide detailed information about your item to attract buyers.
                                </span>
                            </span>
                        </div>
                        <textarea id="description" name="description" rows="5" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm">{{ old('description') }}</textarea>
                        @error('description') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Category --}}
                    <div>
                        <label for="id_category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <small class="block text-xs text-gray-500 mb-1">Select the most relevant category for your item.</small>
                        <select id="id_category" name="id_category" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                            <option value="" disabled selected>Select a Category</option>
                            @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('id_category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('id_category') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Start Price --}}
                    <div>
                        <div class="flex items-center gap-2">
                            <label for="start_price" class="block text-sm font-medium text-gray-700 mb-1">Start Price (€)</label>
                            <span class="relative group cursor-pointer text-gray-400">
                                &#x2753;
                                <span class="absolute left-1/2 -translate-x-1/2 bottom-full mb-2 w-64 p-2 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 transition-opacity z-10 pointer-events-none">
                                    Minimum price at which your auction will start.
                                </span>
                            </span>
                        </div>
                        <input id="start_price" type="number" name="start_price" value="{{ old('start_price') }}" min="0.01" step="0.01" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                        @error('start_price') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Max Price --}}
                    <div>
                        <label for="max_price" class="block text-sm font-medium text-gray-700 mb-1">
                            Max Price (Optional, Must be higher than Start Price)
                        </label>
                        <small class="block text-xs text-gray-500 mb-1">
                            A maximum price you can set for a user to buy your item immediately.
                        </small>
                        <input id="max_price" type="number" name="max_price" value="{{ old('max_price') }}" min="0.01" step="0.01" 
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                        @error('max_price') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Auction Duration --}}
                    <div>
                        <label for="auction_range" class="block text-sm font-medium text-gray-700 mb-1">
                            Auction Duration
                        </label>
                        <small class="block text-xs text-gray-500 mb-1">
                            Select start and end date. End date must be after start date.
                        </small>
                        <input type="text" id="auction_range" placeholder="Select start and end date" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm mb-2">
                    </div>

                </div>
            </div>

            <!-- Hidden dates -->
            <input type="hidden" id="start_date" name="start_date" value="{{ now()->addDay()->format('Y-m-d\TH:i') }}">
            <input type="hidden" id="end_date" name="end_date" value="{{ now()->addDay()->format('Y-m-d\TH:i') }}">
            @error('end_date') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror

            {{-- Item Details --}}
            <div>
                <h2 class="text-xl font-bold text-primary mb-4 pb-2 border-b border-gray-300">Item Details</h2>

                <div class="flex flex-col gap-4">
                    {{-- Item Name --}}
                    <div>
                        <div class="flex items-center gap-2">
                            <label for="item_name" class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                            <span class="relative group cursor-pointer text-gray-400">
                                &#x2753;
                                <span class="absolute left-1/2 -translate-x-1/2 bottom-full mb-2 w-64 p-2 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 transition-opacity z-10 pointer-events-none">
                                    Enter the name of the item being auctioned.
                                </span>
                            </span>
                        </div>
                        <input id="item_name" type="text" name="item_name" value="{{ old('item_name') }}" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                        @error('item_name') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Item Condition --}}
                    <div>
                        <label for="item_condition" class="block text-sm font-medium text-gray-700 mb-1">Condition</label>
                        <small class="block text-xs text-gray-500 mb-1">Select the current condition of the item.</small>
                        <select id="item_condition" name="condition" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                            <option value="" disabled selected>Select Item Condition</option>
                            <option value="Excellent" {{ old('condition') == 'Excellent' ? 'selected' : '' }}>Excellent</option>
                            <option value="Good" {{ old('condition') == 'Good' ? 'selected' : '' }}>Good</option>
                            <option value="Bad" {{ old('condition') == 'Bad' ? 'selected' : '' }}>Bad</option>
                        </select>
                        @error('condition') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- Images --}}
            <div>
                <h2 class="text-xl font-bold text-primary mb-4 pb-2 border-b border-gray-300">Images</h2>
                <div>
                    <label for="files" class="block text-sm font-medium text-gray-700 mb-1">Upload Photos (Max 10)</label>
                    <small class="block text-xs text-gray-500 mb-1">Allowed formats: PNG, JPG, JPEG, GIF.</small>
                    <input
                        id="files"
                        type="file"
                        name="files[]"
                        accept=".png,.jpg,.jpeg,.gif"
                        multiple
                        required
                        class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    @error('files') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    @error('files.*') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    <div id="image-preview-container" class="flex flex-wrap gap-3 mt-4"></div>
                </div>
            </div>

            {{-- Attributes --}}
            <div>
                <h2 class="text-xl font-bold text-primary mb-4 pb-2 border-b border-gray-300">Attributes (Optional, Max 10)</h2>
                <div id="new-attributes-container" class="flex flex-col gap-3"></div>
                <button type="button" id="add-attribute" 
                    class="mt-3 bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded transition">
                    + Add Attribute
                </button>
                <small class="block mt-2 text-xs text-gray-600">Optional details like Color, Size, etc.</small>

                @error('new_attributes') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                @error('new_attributes.*.title') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                @error('new_attributes.*.description') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            {{-- Submit --}}
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="history.back()" 
                    class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded transition">
                    Cancel
                </button>
                <button type="submit" 
                    class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded transition">
                    List Auction
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
{{-- Flatpickr CSS e JS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auction Duration
    flatpickr("#auction_range", {
        mode: "range",
        enableTime: true,
        dateFormat: "Y-m-d H:i",
        minDate: "today",
        onClose: function(selectedDates) {
            if (selectedDates.length === 2) {
                const start = selectedDates[0];
                const end = selectedDates[1];
                const pad = n => String(n).padStart(2, '0');
                document.getElementById('start_date').value =
                    `${start.getFullYear()}-${pad(start.getMonth()+1)}-${pad(start.getDate())}T${pad(start.getHours())}:${pad(start.getMinutes())}`;
                document.getElementById('end_date').value =
                    `${end.getFullYear()}-${pad(end.getMonth()+1)}-${pad(end.getDate())}T${pad(end.getHours())}:${pad(end.getMinutes())}`;
            }
        }
    });

    // Attributes
    let attrIndex = 0;
    const maxAttributes = 10;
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
                <label style="font-weight: bold;">Attribute ${container.children.length + 1}</label>
                <button type="button" class="remove-attribute" style="background: none; border: none; color: red; cursor: pointer;">X Remove</button>
            </div>
            <label for="new_attributes_${index}_title" style="margin-top: 5px;">Title</label>
            <input type="text" name="new_attributes[${index}][title]" value="${title}" placeholder="e.g. Color" id="new_attributes_${index}_title" required style="width: 100%; box-sizing: border-box;">
            
            <label for="new_attributes_${index}_description">Description</label>
            <input type="text" name="new_attributes[${index}][description]" value="${description}" placeholder="e.g. Blue" id="new_attributes_${index}_description" required style="width: 100%; box-sizing: border-box;">
        `;

        div.querySelector('.remove-attribute').addEventListener('click', function() {
            div.remove();
            Array.from(container.children).forEach((row, i) => {
                row.querySelector('label').textContent = `Attribute ${i + 1}`;
            });
        });

        container.appendChild(div);
    }

    @if(old('new_attributes'))
    @foreach(old('new_attributes') as $key => $attr)
    createAttributeRow("{{ $attr['title'] ?? '' }}", "{{ $attr['description'] ?? '' }}");
    @endforeach
    @endif

    attrIndex = container.children.length;
    addButton.addEventListener('click', () => createAttributeRow());

    // Images
    const input = document.getElementById('files');
    const previewContainer = document.getElementById('image-preview-container');
    const maxFiles = 10;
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
