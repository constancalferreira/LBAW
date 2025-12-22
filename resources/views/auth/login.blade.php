@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center mt-20">
    <form method="POST" action="{{ route('login') }}" class="w-full max-w-md bg-white rounded-lg shadow-lg p-8 flex flex-col gap-4 border border-gray-200" aria-labelledby="login-title">
        @csrf

        <h2 class="text-2xl font-bold text-center text-primary mb-2" id="login-title">Login</h2>

        <div>
            <label for="login" class="block text-sm font-medium text-gray-700 mb-1">E-mail/Username</label>
            <input
                id="login"
                name="login"
                type="text"
                value="{{ old('login') }}"
                required
                autofocus
                autocomplete="username"
                aria-describedby="login-desc @error('login') login-error @enderror"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm focus-visible:ring-4"
            >
            <span id="login-desc" class="sr-only">Enter your email or username to login.</span>
            @error('login')
                <span id="login-error" class="text-xs text-red-500 mt-1 block" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <div class="relative">
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    aria-describedby="password-desc @error('password') password-error @enderror"
                    class="w-full px-3 py-2 pr-10 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm focus-visible:ring-4"
                >
                <img
                    id="togglePassword"
                    src="/img/eye_closed.png"
                    alt="Show Password"
                    title="Mostrar/Ocultar password"
                    class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 cursor-pointer select-none"
                >
            </div>
            <span id="password-desc" class="sr-only">Enter your password. Minimum 8 characters.</span>
            @error('password')
                <span id="password-error" class="text-xs text-red-500 mt-1 block" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="remember" id="remember" value="1" @checked(old('remember')) class="rounded border-gray-300">
            <label for="remember" class="text-sm text-gray-700">Remember me</label>
        </div>

        <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-2 rounded transition focus-visible:ring-4">Login</button>
        <a href="{{ route('register') }}" class="w-full text-center border border-primary text-primary hover:bg-primary-lighter font-semibold py-2 rounded transition focus-visible:ring-4">Register</a>
        <a href="{{ route('login.google') }}" class="w-full text-center border bg-complementary border-complementary-dark hover:bg-complementary-dark text-white font-semibold py-2 rounded transition flex items-center justify-center gap-2 focus-visible:ring-4" aria-label="Login with Google">
            Login with Google
        </a>

        <a href="{{ route('password.request') }}" class="text-sm text-center text-primary hover:text-primary-dark focus-visible:underline">Forgot Password?</a>

        @if (session('status'))
            <p class="text-xs text-green-600 text-center mt-2" role="status">{{ session('status') }}</p>
        @endif
    </form>
</div>

<script>
    const input = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');
    toggle.addEventListener('click', () => {
        const hidden = input.type === 'password';
        input.type = hidden ? 'text' : 'password';
        toggle.src = hidden ? '/img/eye_open.png' : '/img/eye_closed.png';
    });
</script>
@endsection