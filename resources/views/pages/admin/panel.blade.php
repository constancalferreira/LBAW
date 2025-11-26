@extends('layouts.app') 

@section('content')
<section style="margin: 1em">    
    <h1> Admin Panel</h1>

    <h2> Registered Users</h2>

    <a href="{{ route('admin.users.create') }}" >Create New User</a>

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