@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf

    <label for="login">E-mail/Username</label>
    <input
        id="login"
        name="login"
        type="text"
        value="{{ old('login') }}"
        required
        autofocus
        autocomplete="username"
    >
    @error('login')
        <span id="login-error" class="error" role="alert">
            {{ $message }}
        </span>
    @enderror

    <label for="password" >Password</label>
    <input
        id="password"
        name="password"
        type="password"
        required
        autocomplete="current-password"
    >
    @error('password')
        <span id="password-error" class="error" role="alert">
            {{ $message }}
        </span>
    @enderror

    <label>
        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
        Remember me
    </label>

    <button type="submit">Login</button>
    <a class="button button-outline" href="{{ route('register') }}">Register</a>
    
    <a href="{{ route('login.google') }}" class="button button-google">Login with Google</a>

    <a href="{{ route('password.request') }}">Forgot Password?</a>

    @if (session('status'))
        <p class="success" role="status">{{ session('status') }}</p>
    @endif
</form>
@endsection