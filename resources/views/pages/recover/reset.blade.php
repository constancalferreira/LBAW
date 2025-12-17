@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Choose New Password</h2>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <label for="email">Email Address</label>
        <input id="email" type="email" name="email" value="{{ request()->email }}" required readonly>

        <label for="password">New Password</label>
        <input id="password" type="password" name="password" required autofocus>

        <label for="password_confirmation">Confirm New Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>

        @error('password')
            <span class="error">{{ $message }}</span>
        @enderror

        <button type="submit">Update Password</button>
    </form>
</div>
@endsection