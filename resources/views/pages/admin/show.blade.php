@extends('layouts.app')

@section('title', $admin->username . ' | ' . config('app.name'))

@section('content')
<section class="user-title" style="margin: 1em; margin-top: 3em; display: flex; align-items: center; gap: 20px;">    
    <h1>{{ $admin->name }}</h1>
</section>

<div style="margin: 2em 1em;">
    <p><strong>Username:</strong> {{ $admin->username }}</p>
    <p><strong>Email:</strong> {{ $admin->email }}</p>
    <p><strong>Role:</strong> {{ $admin->role }}</p>
    <p><strong>Created at:</strong> {{ $admin->creation_date ? \Carbon\Carbon::parse($admin->creation_date)->format('d M Y') : 'N/A' }}</p>
    <a href="{{ route('admin.panel') }}" style="background-color:#dc3545" class="button">Manage Users</a>
</div>


@endsection


