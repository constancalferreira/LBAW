@extends('layouts.app') 

@section('content')
<section class="max-w-[1200px] container mx-auto px-4 py-8">    
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-800">User Management</h1>
        <a href="{{ route('admin.users.create') }}" class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded transition">
            Create New User
        </a>    
    </div>

    <form action="{{ route('admin.panel') }}" method="GET" class="mb-6">
        <div class="flex gap-2 items-center">
            <input type="text" 
                   name="query" 
                   class="grow px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" 
                   placeholder="Search users by name, username, or email..." 
                   value="{{ request('query') ?? '' }}">
            
            <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-6 rounded-lg transition">
                Search
            </button>
            
            @if(request('query'))
                <a href="{{ route('admin.panel') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800 font-semibold">
                    Clear
                </a>
            @endif
        </div>
    </form>
    
    <div id="user-list-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @if($userCount > 0)
            @foreach($users as $user)
                @include('partials.admin.adminusers', ['user' => $user])
            @endforeach
        @else
            <div class="col-span-full bg-yellow-50 border border-yellow-200 text-yellow-800 text-center py-8 px-4 rounded-lg">
                <p class="text-lg font-semibold">No users found in the system.</p>
            </div>
        @endif
    </div>

    <div class="mt-8">
        <a href="{{ route('admin.dashboard') }}" class="text-primary hover:text-primary-dark">
            ← Back to Dashboard
        </a>
    </div>
</section>
@endsection