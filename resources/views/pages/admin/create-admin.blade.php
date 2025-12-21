@extends('layouts.app')

@section('title', 'Create New Administrator')

@section('content')


<section class="max-w-md w-full mx-auto mt-12 mb-8 px-4">
    <h1 class="text-2xl font-bold text-center mb-2">Create New Administrator</h1>
</section>


<div class="flex justify-center items-center mt-10">
  <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data" class="w-full max-w-lg bg-white rounded-lg shadow-lg p-8 flex flex-col gap-4 border border-gray-200">
    @csrf
    @if ($errors->any())
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-2">
        <ul class="list-disc list-inside text-sm">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div>
      <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
      <input
        id="name"
        type="text"
        name="name"
        value="{{ old('name') }}"
        required
        autofocus
        autocomplete="name"
        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm"
      >
      @error('name')
        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
      @enderror
    </div>

    <div>
      <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
      <input
        id="username"
        type="text"
        name="username"
        value="{{ old('username') }}"
        required
        autocomplete="username"
        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm"
      >
      @error('username')
        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
      @enderror
    </div>

    <div>
      <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-Mail Address</label>
      <input
        id="email"
        type="email"
        name="email"
        value="{{ old('email') }}"
        required
        autocomplete="email"
        inputmode="email"
        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm"
      >
      @error('email')
        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
      @enderror
    </div>

    <div>
      <label for="picture" class="block text-sm font-medium text-gray-700 mb-1">Profile Picture</label>
      <input
        id="picture"
        type="file"
        name="picture"
        accept="image/png,image/jpg,image/jpeg,image/gif"
        class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
      >
      @error('picture')
        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
      @enderror
    </div>

    <div id="preview-container" class="mt-2 hidden">
      <p class="text-xs text-gray-500 mb-1">Preview:</p>
      <img id="preview" src="" class="max-w-[200px] rounded-lg border border-gray-200 shadow" />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
      <input
        type="text"
        value="Moderator"
        disabled
        class="w-full px-3 py-2 border border-gray-300 rounded bg-gray-100 text-gray-600 cursor-not-allowed text-sm"
      >
      <input type="hidden" name="role" value="Moderator">
      <p class="text-xs text-gray-500 mt-1">New admins are created as Moderators by default</p>
    </div>

    <div>
      <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
      <div class="relative">
        <input
          id="password"
          name="password"
          type="password"
          required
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
      <p class="text-xs text-gray-500 mt-1">Minimum 8 characters</p>
      @error('password')
        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
      @enderror
    </div>

    <div>
      <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
      <input
        id="password_confirmation"
        type="password"
        name="password_confirmation"
        required
        autocomplete="new-password"
        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm"
      >
    </div>

    <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-2 rounded transition">
      Create Administrator
    </button>
    <a href="{{ route('admin.manage') }}" class="w-full text-center border border-gray-500 text-gray-700 hover:bg-gray-100 font-semibold py-2 rounded transition">
      Cancel
    </a>
  </form>
</div>

<div class="flex justify-center mt-6">
  <a href="{{ route('admin.manage') }}" class="text-primary hover:text-primary-dark">
    ← Back to Manage Administrators
  </a>
</div>

<script>
//preview
document.getElementById('picture').addEventListener('change', function (event) {
  const file = event.target.files[0];
  if (!file) return;

  const reader = new FileReader();

  reader.onload = function (e) {
    const img = document.getElementById('preview');
    img.src = e.target.result;
    document.getElementById('preview-container').style.display = 'block';
    document.getElementById('preview-container').classList.remove('hidden');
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
