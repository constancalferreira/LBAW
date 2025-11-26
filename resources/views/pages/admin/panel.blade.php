@extends('layouts.app') 

@section('content')
<div class="container-fluid py-4"> {{-- Changed to container-fluid for maximum width --}}
    <div class="card shadow-lg border-0 rounded-lg">
        <h1> Admin Panel</h1>
        <h2> Registered Users</h2>
            @if($userCount > 0)
                @foreach($users as $user)
                    @include('partials.adminusers', ['user' => $user])
                @endforeach
            @else
                <div class="alert alert-warning text-center" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> No users found in the system.
                </div>
            @endif
            <div class="d-flex justify-content-end mt-4">
                <a href="{{ route('home') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i> Back to Home</a>
            </div>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection