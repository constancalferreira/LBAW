@extends('layouts.app')

@section('title', 'Manage Admins')

@section('content')
<section class="max-w-[1200px] container mx-auto px-4 py-8">    
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Admin Management</h1>
        <a href="{{ route('admin.create') }}" class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded transition">
            Create New Admin
        </a>    
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.manage') }}" method="GET" class="mb-6">
        <div class="flex gap-2 items-center">
            <input type="text" 
                   name="query" 
                   class="grow px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" 
                   placeholder="Search admins by name, username, or email..." 
                   value="{{ request('query') ?? '' }}">
            
            <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-6 rounded-lg transition">
                Search
            </button>
            
            @if(request('query'))
                <a href="{{ route('admin.manage') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800 font-semibold">
                    Clear
                </a>
            @endif
        </div>
    </form>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($admins as $admin)
            <article class="bg-white rounded-lg shadow-md p-6 border border-gray-200 hover:shadow-lg transition">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-xl font-bold text-gray-900">
                        <a href="{{ route('admin.show', $admin->id) }}" class="hover:text-primary transition">{{ $admin->name }}</a>
                    </h3>
                    <div class="flex gap-2">
                            <a href="{{ route('admin.edit', $admin->id) }}" class="text-primary hover:text-primary-dark font-semibold text-sm">Edit</a>
                    </div>
                </div>

                <ul class="space-y-2 mb-4">
                    <li class="text-sm">
                        <strong class="text-gray-700">Role:</strong> 
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $admin->role === 'SuperAdmin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $admin->role }}
                        </span>
                    </li>
                    <li class="text-sm"><strong class="text-gray-700">Username:</strong> <span class="text-gray-900">{{ $admin->username }}</span></li>
                    <li class="text-sm"><strong class="text-gray-700">Email:</strong> <span class="text-gray-900">{{ $admin->email }}</span></li>
                    <li class="text-sm"><strong class="text-gray-700">Created:</strong> <span class="text-gray-900">{{ \Carbon\Carbon::parse($admin->creation_date)->format('M d, Y') }}</span></li>
                </ul>

                <div class="flex flex-col gap-2">
                    @if($admin->role !== 'SuperAdmin' && $admin->id !== Auth::guard('admin')->id())
                        <form action="{{ route('admin.delete', $admin->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete {{ $admin->name }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-500 hover:bg-red-800 text-white font-semibold py-2 px-4 rounded transition">
                                Delete Admin
                            </button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="col-span-full bg-yellow-50 border border-yellow-200 text-yellow-800 text-center py-8 px-4 rounded-lg">
                <p class="text-lg font-semibold">No administrators found in the system.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        <a href="{{ route('admin.dashboard') }}" class="text-primary hover:text-primary-dark">
            ← Back to Dashboard
        </a>
    </div>
</section>
@endsection
