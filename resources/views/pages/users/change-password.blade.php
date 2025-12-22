@extends('layouts.app')

@section('title', 'Change Password' | ' . $user->username)

@section('content')
<div class="container" style="max-width: 500px; margin: 4em auto;">
    <h2>Change Password</h2>

    <form method="POST" action="{{ route('users.password.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 1em;">
            <label>Current Password</label>
            <input type="password" name="current_password" class="form-control" required>
            @error('current_password') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 1em;">
            <label>New Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div style="margin-bottom: 1em;">
            <label>Confirm New Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
            @error('password') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="button">Update Password</button>
        <a href="{{ route('users.show', $user->id) }}">Cancel</a>
    </form>
</div>
@endsection