<article class="bg-white rounded-lg shadow-md border border-gray-200 p-6 hover:shadow-lg transition-all duration-300">
    <div class="flex items-start justify-between mb-4">
        <div class="flex items-center flex-1">
            <img src="{{ $user->getProfileImage() }}" alt="{{ $user->name }}" class="w-12 h-12 rounded-full object-cover mr-3 flex-shrink-0 border-2 border-gray-200">
            
            <div class="flex-1 min-w-0">
                <h3 class="text-lg font-semibold text-gray-900 truncate">
                    <a href="{{ route('users.show', $user->id) }}" class="hover:text-blue-600 transition-colors">
                        {{ $user->name }}
                    </a>
                </h3>
                <p class="text-sm text-gray-600 truncate">{{ '@' . $user->username }}</p>
            </div>
        </div>

        <a href="{{ route('admin.users.edit', $user->id) }}" class="ml-2 p-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit user">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
        </a>
    </div>

    
    <div class="mb-4">
        @if ($user->status === 'Active')
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                Active
            </span>
        @else
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                Blocked
            </span>
        @endif
    </div>

    
    <div class="space-y-3 mb-4">
        <div class="flex items-start">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-400 mt-0.5 mr-2 flex-shrink-0">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
            </svg>
            <span class="text-sm text-gray-600 truncate">{{ $user->email }}</span>
        </div>

        <div class="flex items-start">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-400 mt-0.5 mr-2 flex-shrink-0">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                <circle cx="12" cy="10" r="3"/>
            </svg>
            <span class="text-sm text-gray-600 truncate">{{ $user->address ?? 'No address provided' }}</span>
        </div>
    </div>

    <div class="flex gap-2 pt-4 border-t border-gray-200">
        @if ($user->status === 'Active')
            <form method="POST" action="{{ route('admin.users.block', $user->id) }}" onsubmit="return confirm('Are you sure you want to BLOCK ' + '{{ addslashes($user->name) }}' + '?');" class="flex-1">
                @csrf
                @method('PATCH')
                <button type="submit" class="w-full px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-lg hover:bg-yellow-700 transition-colors flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-2">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/>
                    </svg>
                    Block
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.users.unblock', $user->id) }}" onsubmit="return confirm('Are you sure you want to UNBLOCK ' + '{{ addslashes($user->name) }}' + '?');" class="flex-1">
                @csrf
                @method('PATCH')
                <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    Unblock
                </button>
            </form>
        @endif

        <form method="POST" action="{{ route('admin.users.delete', $user->id) }}" onsubmit="return confirm('Are you sure you want to permanently DELETE ' + '{{ addslashes($user->name) }}' + '? This action cannot be undone.');" class="flex-1">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-2">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                </svg>
                Delete
            </button>
        </form>
    </div>
</article>