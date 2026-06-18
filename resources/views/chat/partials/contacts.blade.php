@forelse($contacts as $contact)
    @php
        $chatType = $contact->is_group ? 'group' : 'user';
        $chatRowId = "chat-row-{$chatType}-{$contact->id}";
        $lastTimeId = "last-time-{$chatType}-{$contact->id}";
        $lastMsgId = "last-msg-{$chatType}-{$contact->id}";
        $unreadCountId = "unread-count-{$chatType}-{$contact->id}";
    @endphp

    <div class="flex items-center px-4 py-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer transition-colors duration-150 contact-item"
         data-id="{{ $contact->id }}"
         data-is-group="{{ $contact->is_group ? 'true' : 'false' }}"
         id="{{ $chatRowId }}">
        
        <!-- Avatar and Status Indicator -->
        <div class="relative flex-shrink-0">
            <img class="h-11 w-11 rounded-full object-cover shadow-sm ring-2 {{ $contact->is_group ? 'ring-indigo-100 bg-indigo-50' : 'ring-slate-100 bg-slate-50' }}" 
                 src="{{ $contact->avatar_url }}" 
                 alt="{{ $contact->name }}">
            
            @if(!$contact->is_group)
                <div class="absolute bottom-0 right-0 h-3.5 w-3.5 rounded-full border-2 border-white status-indicator {{ $contact->status?->is_online ? 'bg-emerald-500' : 'bg-gray-400' }}"
                     id="status-dot-user-{{ $contact->id }}"></div>
            @else
                <div class="absolute bottom-0 right-0 h-3.5 w-3.5 rounded-full border-2 border-white bg-indigo-500 flex items-center justify-center text-[8px] text-white font-bold">G</div>
            @endif
        </div>

        <!-- Details -->
        <div class="ml-3 flex-1 min-w-0">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-gray-900 truncate contact-name flex items-center">
                    <span>{{ $contact->name }}</span>
                    <span id="mute-icon-{{ $chatType }}-{{ $contact->id }}" class="mute-icon-container {{ (isset($contact->is_muted) && $contact->is_muted) ? '' : 'hidden' }}">
                        <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" title="Muted">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"></path>
                        </svg>
                    </span>
                </p>
                <span class="text-xs text-gray-500 last-message-time" id="{{ $lastTimeId }}">
                    {{ $contact->last_message ? $contact->last_message->created_at->diffForHumans(null, true) : '' }}
                </span>
            </div>
            <div class="flex items-center justify-between mt-1">
                <p class="text-xs text-gray-500 truncate pr-2 last-message-preview" id="{{ $lastMsgId }}">
                    @if($contact->last_message)
                        @if($contact->last_message->attachment)
                            <span class="flex items-center text-indigo-500 font-medium">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                File Attachment
                            </span>
                        @else
                            @if($contact->is_group)
                                <span class="font-semibold text-slate-700">{{ $contact->last_message->sender?->id == auth()->id() ? 'You' : $contact->last_message->sender?->name }}:</span> {{ $contact->last_message->message }}
                            @else
                                {{ $contact->last_message->message }}
                            @endif
                        @endif
                    @else
                        No messages yet
                    @endif
                </p>
                <!-- Unread Count Badge -->
                <span class="inline-flex items-center justify-center h-5 px-1.5 text-xs font-bold leading-none text-white bg-indigo-600 rounded-full unread-badge {{ $contact->unread_count > 0 ? '' : 'hidden' }}"
                      id="{{ $unreadCountId }}">
                    {{ $contact->unread_count }}
                </span>
            </div>
        </div>
    </div>
@empty
    <div class="flex flex-col items-center justify-center p-8 text-center text-gray-500">
        <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
        <p class="text-sm font-medium">No active chats found</p>
    </div>
@endforelse
