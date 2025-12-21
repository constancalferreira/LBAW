@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
<section class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Category: {{ $category->name }}</h1>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg p-6">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="block text-gray-700 font-semibold mb-2">
                        Category Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                           value="{{ old('name', $category->name) }}"
                           required
                           maxlength="250"
                           placeholder="Enter category name">
                </div>

                <div class="mb-6">
                    <label for="description" class="block text-gray-700 font-semibold mb-2">
                        Description <span class="text-red-500">*</span>
                    </label>
                    <textarea name="description" 
                              id="description" 
                              rows="4"
                              class="w-full px-3 py-2 border @error('description') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                              required
                              maxlength="500"
                              placeholder="Enter category description">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-sm mt-1">Maximum 500 characters</p>
                </div>

                @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->role === 'SuperAdmin')
                <div class="mb-6">
                    <label for="id_administrator" class="block text-gray-700 font-semibold mb-2">
                        Assigned Administrator
                    </label>
                    <select name="id_administrator" 
                            id="id_administrator"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        @foreach(\App\Models\Administrator::orderBy('name')->get() as $admin)
                            <option value="{{ $admin->id }}" {{ $category->id_administrator == $admin->id ? 'selected' : '' }}>
                                {{ $admin->name }} ({{ $admin->username }}) - {{ $admin->role }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-gray-500 text-sm mt-1">Only SuperAdmins can reassign categories</p>
                </div>
                @endif

                <div class="mb-6 p-4 bg-gray-50 rounded">
                    <p class="text-sm text-gray-600">
                        <strong>Auctions in this category:</strong> {{ $category->auctions()->count() }}
                    </p>
                </div>

                <div class="flex gap-3">
                    <button type="submit" 
                            class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-6 rounded transition">
                        Update Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}" 
                       class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-6 rounded transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
