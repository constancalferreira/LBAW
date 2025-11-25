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
    <input name="profile_image" type="file">
    @error('profile_image')<div>{{ $message }}</div>@enderror
    
    <button type="submit">Update Profile</button>
</form>
@endsection
