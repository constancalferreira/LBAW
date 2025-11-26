@extends('layouts.app')

@section('title', 'Edit ' . $user->username)

@section('content')
<section class="page-title">
    <h1>{{ $user->name }} ({{ $user->username }})</h1>
</section>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Name:</label>
    <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
    @error('name')<div>{{ $message }}</div>@enderror

    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
    @error('email')<div>{{ $message }}</div>@enderror

    <label>Username:</label>
    <input type="text" name="username" value="{{ old('username', $user->username) }}" required>
    @error('username')<div>{{ $message }}</div>@enderror

    <label>Address:</label>
    <input type="text" name="address" value="{{ old('address', $user->address) }}">
    @error('address')<div>{{ $message }}</div>@enderror

    <label>Profile Picture:</label>
    <input name="profile_image" type="file" id="profile_image">
    @error('profile_image')<div>{{ $message }}</div>@enderror
    
    <div id="profile-preview" class="mt-2">
        @if($user->profile_image)
            <img src="{{ $user->getProfileImage() }}" alt="Profile Image" style="width:120px;height:120px;object-fit:cover;">
        @endif
    </div>

    <button type="submit">Update Profile</button>
</form>
<script>
    const input = document.getElementById('profile_image');
    const previewContainer = document.getElementById('profile-preview');

    input.addEventListener('change', function(e) {
        previewContainer.innerHTML = ''; // limpa preview antigo
        const file = e.target.files[0];
        if(file) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                const img = document.createElement('img');
                img.src = ev.target.result;
                img.style.width = '120px';
                img.style.height = '120px';
                img.style.objectFit = 'cover';
                previewContainer.appendChild(img);
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
