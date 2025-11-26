@extends('layouts.app') 

@section('content')
<section style="margin: 1em">    
    <h1> Admin Panel</h1>

    <h2> Users</h2>

     <a href="{{ route('admin.users.create') }}" >Create New User</a>


    <form action="{{ route('admin.panel') }}" method="GET" class="mb-4">
        <div>
            <input type="text" name="query" class="form-control" placeholder="Search users by name, username, or email..." value="{{ request('query') ?? '' }}">
            <button > Search</button>
            @if(request('query'))
                <a href="{{ route('admin.panel') }}">Clear</a>
            @endif
        </div>
    </form>

    @if($userCount > 0)
        @foreach($users as $user)
            @include('partials.adminusers', ['user' => $user])
        @endforeach
    @else
        <div class="alert alert-warning text-center" role="alert">
            No users found in the system.
        </div>
    @endif
    
    <a href="{{ route('home') }}"> Back to Home</a>
</section>
@endsection