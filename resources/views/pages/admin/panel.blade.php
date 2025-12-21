@extends('layouts.app')

@section('title', 'Admin Panel - Manage Users')

@section('content')
<div class="bg-gradient-to-b from-gray-50 to-white py-8 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Admin Panel</h1>
                <p class="mt-1 text-sm text-gray-600">Manage users and their accounts</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors shadow-md hover:shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Create New User
            </a>
        </div>
    </div>
</div>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class=" p-6 mb-8">
        <form action="{{ route('admin.panel') }}" method="GET">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-400">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        name="query" 
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                        placeholder="Search users by name, username, or email..."
                        value="{{ request('query') ?? '' }}"
                    >
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors shadow-md hover:shadow-lg whitespace-nowrap">
                        <span class="hidden sm:inline">Search</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="sm:hidden">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </button>
                    @if(request('query'))
                        <a href="{{ route('admin.panel') }}" class="px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition-colors whitespace-nowrap">
                            Clear
                        </a>
                    @endif
                </div>
            </div>
            @if(request('query'))
                <div class="mt-3 text-sm text-gray-600">
                    Showing results for: <span class="font-semibold text-gray-900">"{{ request('query') }}"</span>
                </div>
            @endif
        </form>
    </div>

    
    <div>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">
                User List
                @if(request('query'))
                    <span class="text-sm font-normal text-gray-600">({{ $userCount }} results)</span>
                @endif
            </h2>
            <div class="text-sm text-gray-600">
                {{ $userCount }} {{ $userCount === 1 ? 'user' : 'users' }} total
            </div>
        </div>

        @if($userCount > 0)
            <div id="user-list-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($users as $user)
                    @include('partials.adminusers', ['user' => $user])
                @endforeach
            </div>

            @if(method_exists($users, 'links'))
                <div class="mt-8">
                    {{ $users->links() }}
                </div>
            @endif
        @else
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-8 text-center">
                <div class="flex justify-center mb-4">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-yellow-600">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">No Users Found</h3>
                <p class="text-gray-600 mb-4">
                    @if(request('query'))
                        No users match your search criteria. Try a different search term.
                    @else
                        There are no users in the system yet.
                    @endif
                </p>
                @if(request('query'))
                    <a href="{{ route('admin.panel') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        View All Users
                    </a>
                @else
                    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        Create First User
                    </a>
                @endif
            </div>
        @endif
    </div>

</section>
@endsection