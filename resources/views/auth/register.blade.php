@extends('layouts.app')

@section('content')

<div class="flex justify-center items-center mt-20">
  <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data"
        class="w-full max-w-lg bg-white rounded-lg shadow-lg p-8 flex flex-col gap-4 border border-gray-200" aria-labelledby="register-title">
    @csrf

    <h2 class="text-2xl font-bold text-center text-primary mb-2" id="register-title">Register</h2>

    {{-- Name --}}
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
        aria-describedby="name-desc @error('name') name-error @enderror"
        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm focus-visible:ring-4"
      >
      <span id="name-desc" class="sr-only">Enter your full name.</span>
      <p class="text-xs text-gray-500 mt-1">Enter your full name.</p>
      @error('name')
        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
      @enderror
    </div>

    {{-- Username --}}
    <div>
      <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
      <input
        id="username"
        type="text"
        name="username"
        value="{{ old('username') }}"
        required
        autocomplete="username"
        aria-describedby="username-desc @error('username') username-error @enderror"
        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm focus-visible:ring-4"
      >
      <span id="username-desc" class="sr-only">Must be unique, no spaces.</span>
      <p class="text-xs text-gray-500 mt-1">Must be unique, no spaces.</p>
      @error('username')
        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
      @enderror
    </div>

    {{-- Email --}}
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
        aria-describedby="email-desc @error('email') email-error @enderror"
        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm focus-visible:ring-4"
      >
      <span id="email-desc" class="sr-only">Use a valid email (example@example.com).</span>
      <p class="text-xs text-gray-500 mt-1">Use a valid email (example@example.com).</p>
      @error('email')
        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
      @enderror
    </div>

    {{-- Address --}}
    <div>
      <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
      <input
        id="address"
        type="text"
        name="address"
        value="{{ old('address') }}"
        required
        autocomplete="street-address"
        aria-describedby="address-desc @error('address') address-error @enderror"
        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm focus-visible:ring-4"
      >
      <span id="address-desc" class="sr-only">Enter your full address (street, number, and city).</span>
      <p class="text-xs text-gray-500 mt-1">Enter your full address (street, number, and city).</p>
      @error('address')
        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
      @enderror
    </div>

    {{-- Profile Picture --}}
    <div>
      <label for="picture" class="block text-sm font-medium text-gray-700 mb-1">Profile Picture</label>
      <input
        id="picture"
        type="file"
        name="picture"
        accept="image/*"
        aria-describedby="picture-desc @error('picture') picture-error @enderror"
        class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4
               file:rounded file:border-0 file:text-sm file:font-semibold
               file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
      >
      <span id="picture-desc" class="sr-only">Recommended size up to 2MB.</span>
      <p class="text-xs text-gray-500 mt-1">Recommended size up to 2MB.</p>
      @error('picture')
        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
      @enderror
    </div>

    {{-- Preview --}}
    <div id="preview-container" class="mt-2 hidden">
      <p class="text-xs text-gray-500 mb-1">Preview:</p>
      <img id="preview" src="" class="max-w-[200px] rounded-lg border border-gray-200 shadow" alt="Profile picture preview" />
    </div>

    {{-- Password --}}
    <div>
      <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
      <div class="relative">
        <input
          id="password"
          name="password"
          type="password"
          required
          autocomplete="new-password"
          aria-describedby="password-desc @error('password') password-error @enderror"
          class="w-full px-3 py-2 pr-10 border border-gray-300 rounded
                 focus:outline-none focus:ring-2 focus:ring-primary text-sm focus-visible:ring-4"
        >
        <img
          id="togglePassword"
          src="/img/eye_closed.png"
          alt="Show/Hide password"
          title="Show/Hide password"
          class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 cursor-pointer select-none"
        >
        <span id="password-desc" class="sr-only">Minimum 8 characters. Use letters, numbers, and special characters.</span>
      </div>
      <p class="text-xs text-gray-500 mt-1">Minimum 8 characters. Use letters, numbers, and special characters.</p>

      {{-- Password strength --}}
      <div class="mt-2 h-2 w-full bg-gray-200 rounded">
        <div id="password-strength-bar" class="h-2 rounded transition-all"></div>
      </div>
      <p id="password-strength-text" class="text-xs mt-1"></p>

      @error('password')
        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
      @enderror
    </div>

    {{-- Confirm Password --}}
    <div>
      <label for="password-confirm" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
      <input
        id="password-confirm"
        type="password"
        name="password_confirmation"
        required
        autocomplete="new-password"
        aria-describedby="password-confirm-desc"
        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm focus-visible:ring-4"
      >
      <span id="password-confirm-desc" class="sr-only">Repeat exactly the password chosen above.</span>
      <p class="text-xs text-gray-500 mt-1">Repeat exactly the password chosen above.</p>
    </div>

    <button type="submit"
            class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-2 rounded transition focus-visible:ring-4">
      Register
    </button>

    <a href="{{ route('login') }}"
       class="w-full text-center border border-primary text-primary hover:bg-primary-lighter
              font-semibold py-2 rounded transition focus-visible:ring-4">
      Login
    </a>
  </form>
</div>

<script>
// Image preview
document.getElementById('picture').addEventListener('change', function (event) {
  const file = event.target.files[0];
  if (!file) return;

  const reader = new FileReader();
  reader.onload = function (e) {
    document.getElementById('preview').src = e.target.result;
    document.getElementById('preview-container').classList.remove('hidden');
  };
  reader.readAsDataURL(file);
});

// Toggle password visibility
const input = document.getElementById('password');
const toggle = document.getElementById('togglePassword');
toggle.addEventListener('click', () => {
  const hidden = input.type === 'password';
  input.type = hidden ? 'text' : 'password';
  toggle.src = hidden ? '/img/eye_open.png' : '/img/eye_closed.png';
});

// Password strength meter
const strengthBar = document.getElementById('password-strength-bar');
const strengthText = document.getElementById('password-strength-text');

input.addEventListener('input', () => {
  const val = input.value;
  let strength = 0;

  if (val.length >= 8) strength += 1;
  if (/[A-Z]/.test(val)) strength += 1;
  if (/[0-9]/.test(val)) strength += 1;
  if (/[^A-Za-z0-9]/.test(val)) strength += 1;

  switch (strength) {
    case 0:
      strengthBar.style.width = '0%';
      strengthBar.className = 'h-2 rounded transition-all bg-gray-300';
      strengthText.textContent = '';
      break;
    case 1:
      strengthBar.style.width = '25%';
      strengthBar.className = 'h-2 rounded transition-all bg-red-500';
      strengthText.textContent = 'Very weak';
      break;
    case 2:
      strengthBar.style.width = '50%';
      strengthBar.className = 'h-2 rounded transition-all bg-yellow-500';
      strengthText.textContent = 'Weak';
      break;
    case 3:
      strengthBar.style.width = '75%';
      strengthBar.className = 'h-2 rounded transition-all bg-blue-500';
      strengthText.textContent = 'Good';
      break;
    case 4:
      strengthBar.style.width = '100%';
      strengthBar.className = 'h-2 rounded transition-all bg-green-500';
      strengthText.textContent = 'Very good';
      break;
  }
});
</script>

@endsection
