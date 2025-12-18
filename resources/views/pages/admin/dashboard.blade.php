@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')

@php
    $admin = Auth::guard('admin')->user();
@endphp

<section class="page-title">
    <h1>Admin Dashboard</h1>
</section>

<div class="admin-dashboard" style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ccc;">

    <div style="display: flex; flex-direction: column; gap: 1rem;">
        <a class="button" href="{{ route('auctions.index') }}" style="background-color: #1e40af;">Manage Auctions</a>
        <a class="button" href="{{ route('admin.panel') }}" style="background-color: #2563eb;">Manage Users</a>
        <a class="button" href="{{ route('admin.reports.index') }}" style="background-color: #3b82f6;">See Reports</a>
        @if($admin->role == 'SuperAdmin')
        <a class="button" href="{{ route('admin.show', ['admin' => Auth::guard('admin')->id()]) }}" style="background-color: #0f172a;">Manage Administrators</a>
        @endif
    </div>
</div>
@endsection
