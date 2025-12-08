@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')
<div class="admin-dashboard" style="padding: 2rem">
    <h1>Admin Dashboard</h1>

    <div style="display: flex; flex-direction: column; gap: 1rem; max-width: 300px;">
        <a class="button" href="{{ route('auctions.index') }}">Manage Auctions</a>
        <a class="button" href="{{ route('admin.panel') }}">Manage Users</a>
        <a class="button" href="#">See Reports</a>
        <a class="button" href="{{ route('admin.show', ['admin' => Auth::guard('admin')->id()]) }}">Manage Administrators</a>
    </div>
</div>
@endsection
