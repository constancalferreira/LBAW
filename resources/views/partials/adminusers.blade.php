<article class="card" >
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

    <a href="{{ route('users.edit', $user->id) }}"> Edit Profile</a>
    @if ($user->status === 'Active')
        <form method="POST" action="{{ route('admin.users.block', $user->id) }}" onsubmit="return confirm('Are you sure you want to BLOCK {{ $user->name }}?');">
            @csrf
            @method('PATCH')
            <button>Block User</button>
        </form>
    @else
        <form method="POST" action="{{ route('admin.users.unblock', $user->id) }}" onsubmit="return confirm('Are you sure you want to UNBLOCK {{ $user->name }}?');">
            @csrf
            @method('PATCH')
            <button type="submit">Unblock User</button>
        </form>
    @endif
    <form method="POST" action="{{ route('admin.users.delete', $user->id) }}" onsubmit="return confirm('Are you sure you want to DELETE {{ $user->name }}?');">
        @csrf
        @method('DELETE')
        <button>Delete User</button>
    </form>
</article>