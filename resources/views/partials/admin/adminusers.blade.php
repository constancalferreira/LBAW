<article class="bg-white rounded-lg shadow-md p-6 border border-gray-200 hover:shadow-lg transition">

    <div class="flex justify-between items-start mb-4">
        <h3 class="text-xl font-bold text-gray-900">
            <a href="{{ route('users.show', $user->id) }}" class="hover:text-primary transition">{{ $user->name }}</a>
        </h3>
        @if ($user->status !== 'Deleted')
            <a href="{{ route('admin.users.edit', $user->id) }}" class="text-primary hover:text-primary-dark font-semibold text-sm">Edit</a>
        @endif
    </div>

    <ul class="space-y-2 mb-4">
        <li class="text-sm">
            <strong class="text-gray-700">Status:</strong> 
            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $user->status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                {{ $user->status }}
            </span>
        </li>
        <li class="text-sm"><strong class="text-gray-700">Username:</strong> <span class="text-gray-900">{{ $user->username }}</span></li>
        <li class="text-sm"><strong class="text-gray-700">Email:</strong> <span class="text-gray-900">{{ $user->email }}</span></li>
        <li class="text-sm"><strong class="text-gray-700">Address:</strong> <span class="text-gray-900">{{ $user->address ?? 'N/A' }}</span></li>
    </ul>

    <div class="flex flex-col gap-2">
        @if ($user->status === 'Active')
            <form method="POST" action="{{ route('admin.users.block', $user->id) }}" onsubmit="return confirm('Are you sure you want to BLOCK {{ $user->name }}?');">
                @csrf
                @method('PATCH')
                <button class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded transition">
                    Block User
                </button>
            </form>
        @elseif ($user->status === 'Blocked')
            <form method="POST" action="{{ route('admin.users.unblock', $user->id) }}" onsubmit="return confirm('Are you sure you want to UNBLOCK {{ $user->name }}?');">
                @csrf
                @method('PATCH')
                <button class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded transition">
                    Unblock User
                </button>
            </form>
        @endif
        
        @if ($user->status !== 'Deleted')
            <form method="POST" action="{{ route('admin.users.delete', $user->id) }}" onsubmit="return confirm('Are you sure you want to DELETE {{ $user->name }}?');">
                @csrf
                @method('DELETE')
                <button class="w-full bg-red-500 hover:bg-red-800 text-white font-semibold py-2 px-4 rounded transition">
                    Delete User
                </button>
            </form>
        @endif
    </div>
</article>