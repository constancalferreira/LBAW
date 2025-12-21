@extends('layouts.app')

@section('title', 'Edit Administrator')

@section('content')

<section class="max-w-md w-full mx-auto mt-12 mb-8 px-4">
    <h1 class="text-2xl font-bold text-center mb-2">Edit Profile</h1>
    <h2 class="text-center text-gray-500 mb-6">{{ $admin->name }} <span class="text-gray-400">({{ $admin->username }})</span></h2>
</section>

@if(session('success'))
    <div class="max-w-md w-full mx-auto mb-4 px-4">
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded mb-4 text-center">
            {{ session('success') }}
        </div>
    </div>
@endif

<form action="{{ route('admin.update', $admin->id) }}" method="POST" enctype="multipart/form-data" class="max-w-md w-full mx-auto bg-white p-8 rounded-lg shadow-md flex flex-col gap-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block text-gray-700 font-semibold mb-1">Name</label>
        <input type="text" name="name" value="{{ old('name', $admin->name) }}" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
        @error('name')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="block text-gray-700 font-semibold mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $admin->email) }}" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
        @error('email')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="block text-gray-700 font-semibold mb-1">Username</label>
        <input type="text" name="username" value="{{ old('username', $admin->username) }}" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
        @error('username')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
    </div>

    <div>
        <label for="picture" class="block text-gray-700 font-semibold mt-1 mb-1">Profile Picture</label>
        <div class="flex flex-col items-center gap-2">
            <img src="{{ $admin->getProfileImage() }}" alt="Current Profile Image" class="w-28 h-28 object-cover rounded-full border-2 border-gray-300 mb-2">
            <input
                id="picture"
                name="picture"
                type="file"
                accept="image/*"
                class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
            >
            @error('picture')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
            <div id="preview-container" class="mt-2 hidden w-full flex-col items-center">
                <p class="text-xs text-gray-500 mb-1">Preview:</p>
                <img id="preview" src="" class="max-w-[200px] rounded-lg border border-gray-200 shadow" />
            </div>
        </div>
    </div>

    
    <div>
      <label for="password" class="block text-gray-500 font-semibold mb-1 mt-3">New Password (optional)</label>
      <div class="relative">
        <input
          id="password"
          name="password"
          type="password"
          autocomplete="new-password"
          class="w-full px-3 py-2 pr-10 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm"
        >
        <img
          id="togglePassword"
          src="/img/eye_closed.png"
          alt="Show Password"
          class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 cursor-pointer select-none"
        >
      </div>
      <p class="text-xs text-gray-500 mt-1">Leave blank to keep current password. Minimum 8 characters if changing.</p>
      @error('password')
        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
      @enderror
    </div>

    <div>
      <label for="password_confirmation" class="block text-sm font-medium text-gray-500 mb-1">Confirm New Password</label>
      <input
        id="password_confirmation"
        type="password"
        name="password_confirmation"
        autocomplete="new-password"
        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm"
      >
    </div>


    <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded transition">Update Profile</button>
    <a href="{{ route('admin.show', $admin->id) }}" class="w-full text-center bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-2 px-4 rounded transition">Cancel</a>
</form>

<script>
document.getElementById('picture').addEventListener('change', function (event) {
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

<script>
//preview
document.getElementById('picture').addEventListener('change', function (event) {
  const file = event.target.files[0];
  if (!file) return;

  const reader = new FileReader();

  reader.onload = function (e) {
    const img = document.getElementById('preview');
    img.src = e.target.result;
  };

  reader.readAsDataURL(file);
});

//toggle password visibility
const input = document.getElementById('password');
const toggle = document.getElementById('togglePassword');
toggle.addEventListener('click', () => {
  const hidden = input.type === 'password';
  input.type = hidden ? 'text' : 'password';
  toggle.src = hidden ? '/img/eye_open.png' : '/img/eye_closed.png';
});
</script>
@endsection
