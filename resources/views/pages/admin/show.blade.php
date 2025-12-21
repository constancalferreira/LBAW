@extends('layouts.app')

@section('title', $admin->username . ' | ' . config('app.name'))

@section('content')

<section class="max-w-[1200px] w-full mx-auto px-4 mt-12 flex items-center gap-5">
    <h1 class="text-3xl font-bold">{{ $admin->name }} <span class="text-gray-500 font-normal">({{ $admin->username }})</span></h1>
</section>

<section class="max-w-[1200px] w-full mx-auto px-4 flex flex-wrap gap-12 my-8">
    
    <!-- COLUMN 1 -->
    <div class="flex-1 min-w-[300px] flex flex-col gap-10">

        <!-- ROW 1  -->
        <div class="flex flex-wrap gap-10 items-center">
            
            <div id="admin-image" class="shrink-0 w-full md:w-48 flex justify-start md:block">
                @if($admin->picture)
                    <img 
                        src="{{ asset('storage/' . $admin->picture) }}" 
                        alt="Profile Picture of {{ $admin->name }}"
                        class="w-40 h-40 md:w-full md:h-48 object-cover rounded-full md:rounded-lg border-4 shadow-md"
                    >
                @else
                    <div class="w-40 h-40 md:w-full md:h-48 rounded-full md:rounded-lg bg-primary flex items-center justify-center border-4 shadow-md">
                        <span class="text-5xl md:text-7xl font-bold text-white">{{ strtoupper(substr($admin->name, 0, 1)) }}</span>
                    </div>
                @endif
            </div>

            <div id="admin-info" class="flex-1">
                <ul class="space-y-1">
                    <li><span class="font-semibold">Email:</span> {{ $admin->email }}</li>
                    <li>
                        <span class="font-semibold">Role:</span> 
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $admin->role === 'SuperAdmin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $admin->role }}
                        </span>
                    </li>
                    <li><span class="font-semibold">Account Created:</span> {{ $admin->creation_date ? \Carbon\Carbon::parse($admin->creation_date)->format('d M Y') : 'N/A' }}</li>
                    <li><span class="font-semibold">Account Type:</span> Administrator</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- COLUMN 2 -->
    @if(Auth::guard('admin')->check())
    <div class="flex flex-col gap-2 shrink-0 min-w-[180px]">
        @if(Auth::guard('admin')->user()->role === 'SuperAdmin')
        <a href="{{ route('admin.manage') }}" class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded transition text-center">
            View All Admins
        </a>
        @endif
        <a href="{{ route('admin.dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-primary-darker font-semibold py-2 px-4 rounded transition text-center">
            Back to Dashboard
        </a>
    </div>
    @endif

</section>

@endsection


