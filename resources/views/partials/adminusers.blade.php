@php
    // Set status to Active if null, then normalize
    $status = $user->status ?? 'Active'; 
    $cardClass = 'border-secondary'; // Default border color
    $statusClass = 'bg-secondary';
    
    // Determine card styling and status color based on user status
    switch ($status) {
        case 'Active':
            $cardClass = 'border-success shadow-sm';
            $statusClass = 'bg-success';
            break;
        case 'Suspended':
            $cardClass = 'border-warning shadow';
            $statusClass = 'bg-warning text-dark';
            break;
        case 'Banned':
            $cardClass = 'border-danger shadow-lg';
            $statusClass = 'bg-danger';
            break;
        default:
            $cardClass = 'border-secondary shadow-sm';
            $statusClass = 'bg-secondary';
    }
@endphp

<article class="card {{ $cardClass }} mb-3" >
    <div class="card-body d-flex flex-column">

    <header>
        <h3>
            <a href="{{ route('users.show', $user->id) }}">{{ $user->name }}</a>
        </h3>
    </header>

    <ul>
        <li><strong>Status:</strong> {{ $user->status }}</li>
        <li><strong>Username:</strong> {{ $user->username }}</li>
        <li><strong>Email:</strong> {{  $user->email }}</li>
        <li><strong>Address:</strong> {{ $user->address ?? 'N/A' }}</li>
    </ul>

        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-primary flex-grow-1"> Edit Profile</a>
    </div>
</article>