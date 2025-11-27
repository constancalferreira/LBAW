@extends('layouts.app') 

@section('content')
<section style="margin: 1em">    
    <h1>Admin Panel</h1>
        
    <div style=" display: flex; align-items: center; justify-content: space-between;">
        <h2>Users</h2>
        <a href="{{ route('admin.users.create') }}" class="btn">Create New User</a>    
    </div>

    <form action="{{ route('admin.panel') }}" method="GET" class="mb-4">
        <div style="display: flex; gap: 0.5em; align-items: center;">
            <input type="text" name="query" class="form-control" placeholder="Search users by name, username, or email..." value="{{ request('query') ?? '' }}" style="flex-grow: 1; padding: 0.5em; border: 1px solid #ccc; border-radius: 0.5em;">
            
            <button> Search</button>
            
            @if(request('query'))
                <a href="{{ route('admin.panel') }}" style="padding: 0.5em 1em; color: #6B7280;">Clear</a>
            @endif
        </div>
    </form>
    
    <div id="user-list-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @if($userCount > 0)
            @foreach($users as $user)
                @include('partials.adminusers', ['user' => $user])
            @endforeach
        @else
            <div class="alert alert-warning text-center" role="alert" style="grid-column: 1 / -1; padding: 1em; background-color: #FEF3C7; border: 1px solid #FCD34D; border-radius: 0.5em;">
                No users found in the system.
            </div>
        @endif
    </div>
</section>
@endsection