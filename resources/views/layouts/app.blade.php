<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <!-- Styles -->
        <!--
        <link rel="stylesheet" href="{{ asset('css/milligram.css') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        @stack('styles')
        -->
        
        <!-- Scripts -->
        @if(Auth::check())
            <script>
                window.userId = {{ Auth::id() }};
            </script>
        @endif
        @stack('scripts')

        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>
    <body class="min-h-screen flex flex-col text-primary-darker">        
        <main class="flex-1">
            <header class="bg-white shadow-sm">
                <div class="max-w-[1200px] mx-auto px-4 py-3 flex items-center justify-between gap-4">
                    {{-- Left: logo/title --}}
                    <div class="flex items-center gap-3">
                        @php
                            $admin = Auth::guard('admin')->user();
                        @endphp
                        @if($admin)
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                                <span class="text-2xl font-bold text-primary-darker hover:text-primary">Bid n' Buy</span>
                            </a>
                        @else
                            <a href="{{ route('auctions.index') }}" class="flex items-center gap-3">
                                <span class="text-xl font-bold text-primary-darker hover:text-primary">Bid n' Buy</span>
                            </a>
                        @endif
                    </div>

                    {{-- Right: auth / user links --}}
                    <div class="flex items-center gap-4">
                        @php $user = Auth::user() ?? Auth::guard('admin')->user(); @endphp
                        @if(!$user)
                            <a href="{{ route('login') }}" class="text-sm text-primary-darker hover:text-primary">Login</a>
                            <a href="{{ route('register') }}" class="text-sm text-white bg-primary hover:bg-primary-dark px-3 py-1 rounded">Register</a>
                        @else
                            @if(Auth::guard('admin')->check())
                                <a href="{{ route('admin.show', ['admin' => $user->id]) }}" title="Admin profile" class="flex items-center gap-2">
                                    <img src="{{ $admin->getProfileImage() }}" alt="" class="w-8 h-8 rounded-full object-cover">
                                    <span class="text-sm text-primary-darker hover:text-primary">{{ $admin->username ?? $admin->name }}</span>
                                </a>
                                <a href="{{ route('logout') }}" class="text-sm text-primary-darker hover:text-primary">Logout</a>
                            @else
                                @php
                                    $unreadCount = 0;
                                    if (Auth::check()) {
                                        $unreadCount = \App\Models\AuctionNotification::where('id_receiver', $user->id)
                                            ->whereHas('notification', function($q) { $q->where('is_read', false); })
                                            ->count();
                                    }
                                @endphp
                                <a href="{{ route('users.notifications', $user->id) }}" class="relative font-semibold">
                                    <span>🔔</span>
                                    @if($unreadCount > 0)
                                        <span class="absolute -top-2 -right-2 bg-rose-600 text-white text-xs rounded-full px-1.5 py-0.5 min-w-[18px] text-center">{{ $unreadCount }}</span>
                                    @endif
                                </a> |
                                <a href="{{ route('users.show', $user->id) }}" class="flex items-center gap-2">
                                    <img src="{{ $user->getProfileImage() }}" alt="" class="w-8 h-8 rounded-full object-cover">
                                    <span class="text-sm text-primary-darker hover:text-primary">{{ $user->username ?? $user->name }}</span>
                                </a>
                                <a href="{{ route('logout') }}" class="text-sm text-primary-darker hover:text-primary">Logout</a>
                            @endif
                        @endif
                    </div>
                </div>
            </header>

            <section id="content">
                @yield('content')
            </section>
        </main>

        <footer class="w-full bg-primary-light text-white py-8 mt-50 text-xs">
            <div class="max-w-[1200px] mx-auto flex flex-col md:flex-row justify-between items-start px-6 gap-8">
                <div class="flex-1 mt-5">
                    <h2 class="text-lg font-bold">Bid 'n Buy</h2>
                    <p class="text-sm opacity-90 mb-2">
                        Auctions just got easier with Bid 'n Buy! Discover a wide range of items, place your bids, and win big. Join our community of bidders and sellers today!
                    </p>
                </div>
                <div class="flex-1 flex flex-col items-end mt-5">
                    <div class="grid grid-cols-2 gap-3 w-full max-w-xs mb-7">
                        <a href="{{ route('about') }}" class="bg-white/20 hover:bg-white/30 text-white text-center py-2 rounded transition block font-semibold h-10 text-xs">About Us</a>
                        <a href="{{ route('contacts') }}" class="bg-white/20 hover:bg-white/30 text-white text-center py-2 rounded transition block font-semibold h-10 text-xs">Contacts</a>
                        <a href="{{ route('features') }}" class="bg-white/20 hover:bg-white/30 text-white text-center py-2 rounded transition block font-semibold h-10 text-xs">Main Features</a>
                        <a href="#" class="bg-white/20 hover:bg-white/30 text-white text-center py-2 rounded transition block font-semibold h-10 text-xs">Help</a>
                    </div>
                    <p class="text-xs"> &copy; {{ date('Y') }} Bid 'n Buy. All rights reserved.</p>
                </div>
            </div>

        </footer>



    </body>
</html>