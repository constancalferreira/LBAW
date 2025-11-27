<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/milligram.css') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        @stack('styles')

        <!-- Scripts -->
        <script src="{{ asset('js/app.js') }}" defer></script>
        @stack('scripts')

        @vite('resources/css/app.css')

    </head>
    <body>
        <main>
            <header>
                <h1><a href="{{ route('auctions.index') }}">Bid n' Buy</a></h1>
                <nav>
                    @php
                        $user = Auth::user() ?? Auth::guard('admin')->user();
                    @endphp

                    @if(!$user)
                        <a href="{{ route('login') }}">Login</a> |
                        <a href="{{ route('register') }}">Register</a>
                    @else
                        @if(Auth::guard('admin')->check())
                            <a href="{{ route('admin.show', ['admin' => $user->id]) }}" title="Admin profile">{{ $user->username ?? $user->name }}</a> |
                            <a href="{{ route('logout') }}">Logout</a>
                        @else
                            <a href="{{ route('users.show', $user->id) }}">
                                {{ $user->username ?? $user->name }}
                            </a> |
                            <a href="{{ route('logout') }}">Logout</a>
                        @endif
                    @endif
                </nav>
            </header>

            <section id="content">
                @yield('content')
            </section>
        </main>
    </body>
</html>