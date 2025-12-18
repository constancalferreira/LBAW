@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Reset Password</h2>
    
    @if (session('status'))
        <p class="success">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <label for="email">Your registered email</label>
        <input id="email" type="email" name="email" placeholder="Email" required autofocus>
        @error('email')
            <span class="error">{{ $message }}</span>
        @enderror
        <button type="submit">Send Reset Link</button>
    </form>
</div>
@endsection