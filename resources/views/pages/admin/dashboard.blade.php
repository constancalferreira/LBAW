@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')

@php
    $admin = Auth::guard('admin')->user();
@endphp

<section class="text-center my-8">
    <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
</section>

<div class="max-w-lg mx-auto p-6 bg-white shadow-md rounded-lg border border-gray-200">

    <div class="flex flex-col gap-4">
        <a href="{{ route('admin.auctions.index') }}" 
           class="w-full text-white bg-blue-700 hover:bg-blue-800 font-semibold py-3 px-4 rounded text-center transition">
           Manage Auctions
        </a>
        <a href="{{ route('admin.panel') }}" 
           class="w-full text-white bg-indigo-600 hover:bg-indigo-700 font-semibold py-3 px-4 rounded text-center transition">
           Manage Users
        </a>
        <a href="{{ route('admin.categories.index') }}" 
           class="w-full text-white bg-green-600 hover:bg-green-700 font-semibold py-3 px-4 rounded text-center transition">
           Manage Categories
        </a>
        <a href="{{ route('admin.reports.index') }}" 
           class="w-full text-white bg-blue-500 hover:bg-blue-600 font-semibold py-3 px-4 rounded text-center transition">
           See Reports
        </a>
        @if($admin->role == 'SuperAdmin')
        <a href="{{ route('admin.show', ['admin' => Auth::guard('admin')->id()]) }}" 
           class="w-full text-white bg-gray-900 hover:bg-gray-800 font-semibold py-3 px-4 rounded text-center transition">
           Manage Administrators
        </a>
        @endif
    </div>
</div>
@endsection
