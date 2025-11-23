@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
    @csrf

    <label for="name">Name</label>
    <input
        id="name"
        type="text"
        name="name"
        value="{{ old('name') }}"
        required
        autofocus
        autocomplete="name"
    >
    @error('name')
      <span class="error">{{ $message }}</span>
    @enderror

    <label for="username">Username</label>
    <input
        id="username"
        type="text"
        name="username"
        value="{{ old('username') }}"
        required
        autocomplete="username"
    >
    @error('username')
      <span class="error">{{ $message }}</span>
    @enderror

    <label for="email">E-Mail Address</label>
    <input
        id="email"
        type="email"
        name="email"
        value="{{ old('email') }}"
        required
        autocomplete="email"
        inputmode="email"
    >
    @error('email')
      <span class="error">{{ $message }}</span>
    @enderror

    <label for="address">Address</label>
    <input
        id="address"
        type="text"
        name="address"
        value="{{ old('address') }}"
        required
        autocomplete="street-address"
    >
    @error('address')
      <span class="error">{{ $message }}</span>
    @enderror

    <label for="picture">Profile Picture</label>
    <input
        id="picture"
        type="file"
        name="picture"
        accept="image/*"
    >
    @error('picture')
      <span class="error">{{ $message }}</span>
    @enderror

    <div id="preview-container" style="margin-top: 10px; display:none;">
        <p>Preview:</p>
        <img id="preview" src="" style="max-width: 200px; border-radius:8px;">
    </div>

    <label for="password">Password</label>
    <input
        id="password"
        type="password"
        name="password"
        required
        autocomplete="new-password"
    >
    @error('password')
      <span class="error">{{ $message }}</span>
    @enderror

    <label for="password-confirm">Confirm Password</label>
    <input
        id="password-confirm"
        type="password"
        name="password_confirmation"
        required
        autocomplete="new-password"
    >

    <button type="submit">Register</button>
    <a class="button button-outline" href="{{ route('login') }}">Login</a>
</form>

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
    };

    reader.readAsDataURL(file);
});
</script>
@endsection