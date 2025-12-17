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
        @if(Auth::check())
            <script>
                window.userId = {{ Auth::id() }};
            </script>
        @endif
        @stack('scripts')

        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>
    <body class="min-h-screen flex flex-col">        
        <main class="flex-1">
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
                            <a href="{{ route('users.notifications', $user->id) }}" class="font-semibold">🔔</a> |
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

        <footer class="w-full bg-[#4d75ca] text-white py-8 mt-150">
            <div class="max-w-[1200px] mx-auto flex flex-col md:flex-row justify-between items-start px-6 gap-8">
                <div class="flex-1 mt-5">
                    <h2 class="text-3xl font-bold">Bid 'n Buy</h2>
                    <p class="text-xl opacity-90 mb-2">
                        Auctions just got easier with Bid 'n Buy! Discover a wide range of items, place your bids, and win big. Join our community of bidders and sellers today!
                    </p>
                </div>
                <div class="flex-1 flex flex-col items-end mt-5">
                    <div class="grid grid-cols-2 gap-4 w-full max-w-xl mb-7">
                        <a href="#" class="bg-white/20 hover:bg-white/30 text-white text-center py-4 rounded transition block w-full font-semibold h-16">About Us</a>
                        <a href="#" class="bg-white/20 hover:bg-white/30 text-white text-center py-4 rounded transition block w-full font-semibold h-16">Contacts</a>
                        <a href="#" class="bg-white/20 hover:bg-white/30 text-white text-center py-4 rounded transition block w-full font-semibold h-16">Main Features</a>
                        <a href="#" class="bg-white/20 hover:bg-white/30 text-white text-center py-4 rounded transition block w-full font-semibold h-16">Help</a>
                    </div>
                    <p class="text-[1.2rem]"> &copy; {{ date('Y') }} Bid 'n Buy. All rights reserved.</p>
                </div>
            </div>

        </footer>



    </body>
</html>