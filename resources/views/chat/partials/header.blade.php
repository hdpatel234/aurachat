<div class="flex items-center justify-between h-full">
    <div class="flex items-center">
        <!-- Back Button to return to all chats / empty state -->
        <button id="back-to-list-btn" class="mr-3 text-gray-500 hover:text-indigo-600 focus:outline-none transition-colors duration-150" title="Return to all chats">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>

        <div class="relative flex-shrink-0">
            <img class="h-10 w-10 rounded-full object-cover shadow-sm" 
                 src="{{ $contact->avatar_url }}" 
                 alt="{{ $contact->name }}">
            @if(!($isGroup ?? false))
                <div class="absolute bottom-0 right-0 h-3 w-3 rounded-full border-2 border-white status-indicator-header {{ $contact->status?->is_online ? 'bg-emerald-500' : 'bg-gray-400' }}"
                     id="header-status-dot"></div>
            @endif
        </div>

        <div class="ml-3 flex-1 min-w-0 pr-2">
            <h3 class="text-sm font-semibold text-gray-900 leading-tight truncate">{{ $contact->name }}</h3>
            <p class="text-xs text-gray-500 leading-none mt-0.5" id="header-status-text">
                @if($isGroup ?? false)
                    @if($contact->description)
                        <span class="block text-[11px] text-indigo-500 font-medium mb-0.5 truncate max-w-[280px]" title="{{ $contact->description }}">{{ $contact->description }}</span>
                    @endif
                    Group ({{ $contact->members->count() }} members): {{ $contact->members->pluck('name')->take(3)->implode(', ') }}{{ $contact->members->count() > 3 ? '...' : '' }}
                @else
                    @if($contact->status?->is_online)
                        Active now
                    @else
                        Last seen {{ $contact->status?->last_seen ? $contact->status->last_seen->diffForHumans() : 'never' }}
                    @endif
                @endif
            </p>
        </div>
    </div>

    @if($isGroup ?? false)
        <div class="flex items-center space-x-2 flex-shrink-0" id="group-header-actions-container">
            <button type="button" 
                    id="toggle-summary-btn" 
                    class="px-3 py-1.5 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition-all flex items-center space-x-1.5 shadow-sm"
                    title="View Conversation Summary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span>Summary</span>
            </button>
            <button type="button" 
                    id="toggle-memory-btn" 
                    class="px-3 py-1.5 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition-all flex items-center space-x-1.5 shadow-sm"
                    title="View Conversation Memory">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <span>Memory</span>
            </button>
            <button type="button" 
                    id="open-tasks-btn" 
                    class="px-3 py-1.5 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition-all flex items-center space-x-1.5 shadow-sm"
                    title="View Tasks">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                <span>Tasks</span>
                <span id="tasks-badge" class="{{ ($pendingTasksCount ?? 0) > 0 ? '' : 'hidden' }} ml-1 px-1.5 py-0.5 text-[10px] font-bold bg-indigo-600 text-white rounded-full">{{ $pendingTasksCount ?? 0 }}</span>
            </button>
            @php
                $currentUserMember = $contact->members->firstWhere('id', auth()->id());
                $isAdmin = $currentUserMember && $currentUserMember->pivot->role === 'admin';
            @endphp
            
            @if($isAdmin)
                <button type="button" 
                        id="open-manage-group-btn" 
                        data-group-id="{{ $contact->id }}" 
                        class="px-3 py-1.5 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition-all flex items-center space-x-1.5 shadow-sm"
                        title="Manage Group Details & Admins">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span>Manage Group</span>
                </button>
            @endif
            <button type="button" 
                    id="leave-group-btn" 
                    data-group-id="{{ $contact->id }}" 
                    class="px-3 py-1.5 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl transition-all flex items-center space-x-1.5 shadow-sm"
                    title="Leave Group">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                <span class="hidden sm:inline">Leave Group</span>
            </button>
            <button type="button" 
                    id="delete-conversation-btn" 
                    data-id="{{ $contact->id }}" 
                    data-is-group="true"
                    class="px-3 py-1.5 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl transition-all flex items-center space-x-1.5 shadow-sm"
                    title="Delete group conversation history">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                <span class="hidden sm:inline">Delete Chat</span>
            </button>
        </div>
    @else
        <div class="flex items-center space-x-2 flex-shrink-0" id="contact-header-actions-container">
            <button type="button" 
                    id="toggle-summary-btn" 
                    class="px-3 py-1.5 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition-all flex items-center space-x-1.5 shadow-sm"
                    title="View Conversation Summary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span>Summary</span>
            </button>
            <button type="button" 
                    id="toggle-memory-btn" 
                    class="px-3 py-1.5 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition-all flex items-center space-x-1.5 shadow-sm"
                    title="View Conversation Memory">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <span>Memory</span>
            </button>
            <button type="button" 
                    id="open-tasks-btn" 
                    class="px-3 py-1.5 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition-all flex items-center space-x-1.5 shadow-sm"
                    title="View Tasks">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                <span>Tasks</span>
                <span id="tasks-badge" class="{{ ($pendingTasksCount ?? 0) > 0 ? '' : 'hidden' }} ml-1 px-1.5 py-0.5 text-[10px] font-bold bg-indigo-600 text-white rounded-full">{{ $pendingTasksCount ?? 0 }}</span>
            </button>
            @php
                $user = auth()->user();
                $isBlocked = $user->hasBlocked($contact->id);
                $isMuted = $user->hasMuted($contact->id);
            @endphp
            <button type="button" 
                    id="mute-contact-btn" 
                    data-contact-id="{{ $contact->id }}" 
                    class="px-3 py-1.5 text-xs font-semibold rounded-xl transition-all flex items-center space-x-1.5 shadow-sm {{ $isMuted ? 'text-amber-600 bg-amber-50 hover:bg-amber-100' : 'text-gray-600 bg-gray-50 hover:bg-gray-100' }}"
                    title="{{ $isMuted ? 'Unmute notifications' : 'Mute notifications' }}">
                <span class="mute-icon-wrapper">
                    @if($isMuted)
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5.586 15H4a1 1 0 01-1-1v-3a1 1 0 011-1h1.586l4.707-4.707C10.923 4.663 12 5.109 12 6v12c0 .891-1.077 1.337-1.707.707L5.586 15z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"></path>
                        </svg>
                    @else
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                    @endif
                </span>
                <span class="mute-btn-text hidden sm:inline">{{ $isMuted ? 'Muted' : 'Mute' }}</span>
            </button>

            <button type="button" 
                    id="block-contact-btn" 
                    data-contact-id="{{ $contact->id }}" 
                    class="px-3 py-1.5 text-xs font-semibold rounded-xl transition-all flex items-center space-x-1.5 shadow-sm {{ $isBlocked ? 'text-red-700 bg-red-50 hover:bg-red-100' : 'text-gray-600 bg-gray-50 hover:bg-gray-100' }}"
                    title="{{ $isBlocked ? 'Unblock user' : 'Block user' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                </svg>
                <span class="block-btn-text hidden sm:inline">{{ $isBlocked ? 'Blocked' : 'Block' }}</span>
            </button>
            <button type="button" 
                    id="delete-conversation-btn" 
                    data-id="{{ $contact->id }}" 
                    data-is-group="false"
                    class="px-3 py-1.5 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl transition-all flex items-center space-x-1.5 shadow-sm"
                    title="Delete conversation history">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                <span class="hidden sm:inline">Delete Chat</span>
            </button>
        </div>
    @endif
</div>
