@extends('layouts.app')

@section('title', 'Edit ' . $user->username)

@section('content')

<section class="max-w-md w-full mx-auto mt-12 mb-8 px-4">
    <h1 class="text-2xl font-bold text-center mb-2" id="edit-profile-title">Edit Profile</h1>
    <h2 class="text-center text-gray-500 mb-6">{{ $user->name }} <span class="text-gray-400">({{ $user->username }})</span></h2>
</section>


@if(session('success'))
    <div class="max-w-md w-full mx-auto mb-4 px-4">
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded mb-4 text-center">
            {{ session('success') }}
        </div>
    </div>
@endif


<form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data" class="max-w-md w-full mx-auto bg-white p-8 rounded-lg shadow-md flex flex-col gap-4">
    @csrf
    @method('PUT')

    <div>
        <label for="name" class="block text-gray-700 font-semibold mb-1">Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400" autocomplete="name">
        @error('name')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
    </div>

    <div>
        <label for="email" class="block text-gray-700 font-semibold mb-1">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400" autocomplete="email">
        @error('email')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
    </div>

    <div>
        <label for="username" class="block text-gray-700 font-semibold mb-1">Username</label>
        <input id="username" type="text" name="username" value="{{ old('username', $user->username) }}" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400" autocomplete="username">
        @error('username')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
    </div>

    <div>
        <label for="address" class="block text-gray-700 font-semibold mb-1">Address</label>
        <input id="address" type="text" name="address" value="{{ old('address', $user->address) }}" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400" autocomplete="street-address">
        @error('address')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
    </div>

    <div>
        <label for="profile_image" class="block text-gray-700 font-semibold mt-1 mb-1">Profile Picture</label>
        <div class="flex flex-col items-center gap-2">
            <img src="{{ $user->getProfileImage() }}" alt="Current Profile Image" class="w-28 h-28 object-cover rounded-full border-2 border-gray-300 mb-2" aria-labelledby="edit-profile-title">
            <input
                id="profile_image"
                name="profile_image"
                type="file"
                accept="image/*"
                class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                aria-describedby="profile_image_help"
            >
            <span id="profile_image_help" class="sr-only">Choose a new profile image (optional)</span>
            @error('profile_image')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
            <div id="preview-container" class="mt-2 hidden w-full flex-col items-center">
                <p class="text-xs text-gray-500 mb-1">Preview:</p>
                <img id="preview" src="" class="max-w-[200px] rounded-lg border border-gray-200 shadow" alt="Preview of new profile image" />
            </div>
        </div>
    </div>

    <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded transition">Update Profile</button>
    <a href="{{ route('users.password.edit', $user->id) }}" class="w-full text-center bg-gray-600 hover:bg-gray-800 text-white font-semibold py-2 px-4 rounded transition">Change Password</a>
</form>

<div class="max-w-md w-full mx-auto mt-8 mb-12 bg-red-50 border-2 border-red-200 rounded-lg p-8 shadow-md px-8">
    <h3 class="text-lg font-bold text-red-800 mb-2">Danger Zone</h3>
        <p class="text-sm text-red-700 mb-4">Once you delete your account, there is no going back. Please be certain.</p>
        <form method="POST" action="{{ route('users.destroy', $user->id) }}" onsubmit="return confirm('Are you sure you want to delete your account? This action is permanent and cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded transition duration-200 flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Delete Account Permanently
            </button>
        </form>
</div>

<script>
document.getElementById('profile_image').addEventListener('change', function (event) {
    const file = event.target.files[0];
    const previewContainer = document.getElementById('preview-container');
    const preview = document.getElementById('preview');
    if (!file) {
        preview.src = '';
        previewContainer.style.display = 'none';
        previewContainer.classList.add('hidden');
        return;
    }
    const reader = new FileReader();
    reader.onload = function (e) {
        preview.src = e.target.result;
        previewContainer.style.display = 'block';
        previewContainer.classList.remove('hidden');
    };
    reader.readAsDataURL(file);
});
</script>
@endsection
