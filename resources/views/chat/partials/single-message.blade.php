@php
    $isSender = isset($isSender) ? $isSender : ($message->sender_id === auth()->id());
    
    // Resolve attachment details from new relation or old column
    $hasAttachment = false;
    $attachmentUrl = null;
    $attachmentName = null;
    $attachmentType = null;
    $attachmentSize = null;
    $ext = null;

    if ($message->attachmentRelation) {
        $hasAttachment = true;
        $attachmentUrl = $message->attachmentRelation->url;
        $attachmentName = $message->attachmentRelation->file_name;
        $attachmentType = $message->attachmentRelation->file_type;
        $attachmentSize = $message->attachmentRelation->file_size;
        $ext = strtolower(pathinfo($attachmentName, PATHINFO_EXTENSION));
    } elseif ($message->attachment) {
        $hasAttachment = true;
        $attachmentUrl = $message->attachment_url;
        $attachmentName = basename($message->attachment);
        $ext = strtolower(pathinfo($message->attachment, PATHINFO_EXTENSION));
    }

    $isAudio = false;
    $isImage = false;
    $isVideo = false;

    if ($hasAttachment) {
        if ($message->attachmentRelation) {
            $isAudio = str_contains($attachmentType, 'audio');
            $isVideo = str_contains($attachmentType, 'video');
            $isImage = str_contains($attachmentType, 'image');
        } else {
            // Old system: webm and mp4 were used for voice notes / audio
            $isAudio = in_array($ext, ['webm', 'mp3', 'wav', 'ogg', 'm4a', 'mp4']);
            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
            $isVideo = false;
        }
    }
@endphp

<div class="flex {{ $isSender ? 'justify-end' : 'justify-start' }} mb-4 message-bubble-container" 
     data-message-id="{{ $message->id }}"
     data-sender-id="{{ $message->sender_id }}">
    <div class="max-w-[85%] sm:max-w-[70%] md:max-w-[60%] flex flex-col">
        <div class="flex {{ $isSender ? 'flex-row-reverse' : 'flex-row' }} items-center group">
            <!-- Message bubble -->
            <div class="px-4 py-2 rounded-2xl shadow-sm relative bubble-content-wrapper {{ $isSender ? 'bg-indigo-600 text-white rounded-tr-none' : 'bg-white text-gray-800 border border-gray-100 rounded-tl-none' }}">
                
                <!-- Reaction Picker (Hover Triggered) -->
                <div class="absolute -top-7 {{ $isSender ? 'left-2' : 'right-2' }} hidden group-hover:flex items-center space-x-1 bg-white border border-slate-100 px-1.5 py-0.5 rounded-full shadow-md z-30 select-none reaction-picker-bar">
                    @foreach(['👍', '❤️', '😂', '😮', '😢', '🙏'] as $emoji)
                        <button type="button" 
                                class="react-emoji-btn text-[13px] hover:scale-125 active:scale-95 transition-transform duration-100 focus:outline-none px-1 text-slate-700" 
                                data-emoji="{{ $emoji }}">
                            {{ $emoji }}
                        </button>
                    @endforeach
                </div>

                <!-- Group Sender Name -->
                @if(($message->group_id ?? false) && !$isSender)
                    <div class="text-[11px] font-bold text-indigo-600 mb-1.5 select-none">{{ $message->sender?->name ?? 'Member' }}</div>
                @endif

                <!-- Attachment if exists -->
                @if($hasAttachment)
                    @if($isAudio)
                        <!-- Custom Audio Player -->
                        <div class="my-1.5 p-2.5 rounded-xl flex items-center space-x-3 {{ $isSender ? 'bg-indigo-700/50' : 'bg-slate-50' }} border {{ $isSender ? 'border-indigo-500/30' : 'border-slate-100' }} min-w-[240px] md:min-w-[280px]">
                            <button type="button" class="play-audio-btn w-9 h-9 rounded-full flex items-center justify-center bg-indigo-500 hover:bg-indigo-600 text-white transition-colors focus:outline-none" data-src="{{ $attachmentUrl }}">
                                <svg class="w-4.5 h-4.5 play-icon" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                                <svg class="w-4.5 h-4.5 pause-icon hidden" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                                </svg>
                            </button>
                            <div class="flex-1 min-w-0">
                                <div class="audio-progress-bar h-1 bg-current opacity-25 rounded-full overflow-hidden cursor-pointer relative">
                                    <div class="audio-progress-fill h-full bg-current w-0 transition-all duration-75"></div>
                                </div>
                                <div class="flex items-center justify-between mt-1 text-[9px] {{ $isSender ? 'text-indigo-200' : 'text-slate-500' }}">
                                    <span class="audio-current-time">0:00</span>
                                    <span class="audio-duration">0:00</span>
                                </div>
                            </div>
                        </div>
                        <audio class="hidden-audio-element hidden" src="{{ $attachmentUrl }}" preload="metadata"></audio>
                    @elseif($isImage)
                        <!-- Image Attachment Thumbnail Preview -->
                        <div class="my-1.5 overflow-hidden rounded-xl border border-black/10 max-w-[200px] sm:max-w-[240px] cursor-zoom-in group-img-preview relative bg-slate-900/5">
                            <img src="{{ $attachmentUrl }}" 
                                 alt="Image attachment" 
                                 class="w-full h-auto object-cover max-h-[180px] hover:scale-105 transition-transform duration-200 image-lightbox-trigger"
                                 data-src="{{ $attachmentUrl }}" />
                            <div class="absolute inset-0 bg-black/0 transition-colors duration-150 flex items-center justify-center pointer-events-none img-preview-overlay">
                                <svg class="w-8 h-8 text-white opacity-0 transition-opacity duration-150 img-preview-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"></path>
                                </svg>
                            </div>
                        </div>
                    @elseif($isVideo)
                        <!-- Video Attachment Player -->
                        <div class="my-1.5 overflow-hidden rounded-xl border border-black/10 max-w-[280px] sm:max-w-[320px] relative bg-black/5">
                            <video src="{{ $attachmentUrl }}" 
                                   controls 
                                   preload="metadata"
                                   class="w-full h-auto max-h-[240px] rounded-xl focus:outline-none">
                            </video>
                        </div>
                    @else
                        <!-- Document/File Attachment Card -->
                        <div class="mb-2 p-2.5 rounded-xl bg-black/5 flex items-center space-x-3 border border-black/10 min-w-[200px] max-w-[280px]">
                            <div class="p-2 rounded-lg bg-white/20 text-current flex-shrink-0">
                                @if($ext === 'pdf')
                                    <!-- PDF Icon (Rose/Red) -->
                                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                    </svg>
                                @elseif(in_array($ext, ['doc', 'docx']))
                                    <!-- DOCX Icon (Blue) -->
                                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                @elseif(in_array($ext, ['zip', 'rar', '7z']))
                                    <!-- Archive Icon (Amber) -->
                                    <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                                    </svg>
                                @else
                                    <!-- Generic File Icon (Gray) -->
                                    <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold truncate {{ $isSender ? 'text-white' : 'text-gray-900' }}" title="{{ $attachmentName }}">
                                    {{ $attachmentName }}
                                </p>
                                <p class="text-[9px] {{ $isSender ? 'text-indigo-200' : 'text-gray-500' }}">
                                    @if($attachmentSize)
                                        {{ number_format($attachmentSize / 1024, 1) }} KB
                                    @else
                                        Click to download
                                    @endif
                                </p>
                            </div>
                            <a href="{{ $attachmentUrl }}" 
                               download="{{ $attachmentName }}"
                               target="_blank"
                               class="p-1.5 rounded-full hover:bg-black/10 text-current transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                            </a>
                        </div>
                    @endif
                @endif

                <!-- Poll Card if exists -->
                @if($message->poll_id && $message->poll)
                    @php
                        $poll = $message->poll;
                        $totalVotes = $poll->votes->count();
                        $userVote = $poll->votes->where('user_id', auth()->id())->first();
                        $isExpired = $poll->expires_at && $poll->expires_at->isPast();
                    @endphp
                    <div class="poll-card p-4 my-2 rounded-2xl bg-slate-50 border border-slate-200/60 min-w-[280px] max-w-[350px] text-slate-800" 
                         data-poll-id="{{ $poll->id }}" 
                         data-expired="{{ $isExpired ? 'true' : 'false' }}">
                        
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="text-sm font-extrabold text-slate-800 leading-snug">{{ $poll->question }}</h4>
                            <div class="flex items-center space-x-1 flex-shrink-0 ml-2">
                                @if($poll->is_anonymous)
                                    <span class="text-[9px] bg-slate-200 text-slate-600 px-1.5 py-0.5 rounded-full font-bold select-none" title="Votes are anonymous">👤 Anon</span>
                                @endif
                                @if($isExpired)
                                    <span class="text-[9px] bg-rose-100 text-rose-700 px-1.5 py-0.5 rounded-full font-bold select-none">🔒 Locked</span>
                                @endif
                            </div>
                        </div>

                        @if($poll->expires_at)
                            <div class="text-[10px] text-slate-400 mb-3 flex items-center select-none font-medium">
                                <svg class="w-3.5 h-3.5 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>{{ $isExpired ? 'Ended ' . $poll->expires_at->diffForHumans() : 'Ends ' . $poll->expires_at->diffForHumans() }}</span>
                            </div>
                        @endif

                        <div class="space-y-3 mt-2 options-list">
                            @foreach($poll->options as $option)
                                @php
                                    $optionVotes = $option->votes->count();
                                    $percent = $totalVotes > 0 ? round(($optionVotes / $totalVotes) * 100) : 0;
                                    $votedThis = $userVote && $userVote->option_id === $option->id;
                                @endphp
                                <div class="option-row" data-option-id="{{ $option->id }}">
                                    <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                                        <label class="flex items-center space-x-2.5 {{ $isExpired ? 'cursor-not-allowed' : 'cursor-pointer' }} select-none flex-1 min-w-0">
                                            <input type="radio" 
                                                   name="poll_{{ $poll->id }}" 
                                                   value="{{ $option->id }}" 
                                                   {{ $votedThis ? 'checked' : '' }} 
                                                   {{ $isExpired ? 'disabled' : '' }} 
                                                   class="poll-vote-radio w-4 h-4 text-indigo-600 border-slate-350 focus:ring-indigo-500 transition-colors">
                                            <span class="option-text truncate {{ $votedThis ? 'text-indigo-600 font-extrabold' : 'text-slate-700' }}">{{ $option->option_text }}</span>
                                        </label>
                                        <span class="percentage-text text-slate-500 font-extrabold flex-shrink-0 ml-2">
                                            {{ $percent }}% <span class="text-[10px] font-semibold text-slate-400">({{ $optionVotes }})</span>
                                        </span>
                                    </div>

                                    <!-- Progress bar -->
                                    <div class="w-full bg-slate-200/50 h-2 rounded-full overflow-hidden relative">
                                        <div class="bg-indigo-500 h-full transition-all duration-300 progress-bar-fill" style="width: {{ $percent }}%"></div>
                                    </div>

                                    <!-- Voters avatars (only if not anonymous and has votes) -->
                                    @if(!$poll->is_anonymous && $optionVotes > 0)
                                        <div class="flex -space-x-1.5 overflow-hidden mt-2 mb-0.5 voter-avatars-list">
                                            @foreach($option->votes as $vote)
                                                @if($vote->user)
                                                    <img class="inline-block h-5 w-5 rounded-full ring-2 ring-white object-cover select-none" 
                                                         src="{{ $vote->user->avatar_url }}" 
                                                         alt="{{ $vote->user->name }}" 
                                                         title="{{ $vote->user->name }}">
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-200/60 flex items-center justify-between text-[10px] text-slate-400 font-bold select-none">
                            <span class="total-votes-label">{{ $totalVotes }} total votes</span>
                            @if($userVote && !$isExpired)
                                <button type="button" class="clear-poll-vote-btn text-indigo-500 hover:text-indigo-700 font-extrabold focus:outline-none transition-colors" data-poll-id="{{ $poll->id }}">Remove vote</button>
                            @endif
                        </div>
                    </div>
                @else
                    <!-- Message text -->
                    @if($message->message)
                        <p class="text-sm break-words whitespace-pre-wrap leading-relaxed message-text-content">{{ $message->message }}</p>
                    @endif
                @endif

                <!-- Inline edit form (hidden by default) -->
                @if($isSender && $message->message)
                    <form class="inline-edit-form hidden mt-1.5 space-y-1.5" data-message-id="{{ $message->id }}">
                        <textarea class="w-full px-3 py-1.5 text-xs text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500" rows="2">{{ $message->message }}</textarea>
                        <div class="flex items-center justify-end space-x-2">
                            <button type="button" class="cancel-edit-btn px-2.5 py-1 text-[10px] font-semibold text-slate-500 hover:text-slate-700 bg-slate-100 hover:bg-slate-200 rounded transition-colors">Cancel</button>
                            <button type="submit" class="save-edit-btn px-2.5 py-1 text-[10px] font-semibold text-white bg-indigo-500 hover:bg-indigo-600 rounded transition-colors">Save</button>
                        </div>
                    </form>
                @endif

                <!-- URL Link Preview -->
                @if($message->link_metadata && (isset($message->link_metadata['title']) || isset($message->link_metadata['description'])))
                    @php
                        $meta = $message->link_metadata;
                        $url = $meta['url'] ?? '#';
                        $title = $meta['title'] ?? '';
                        $description = $meta['description'] ?? '';
                        $image = $meta['image'] ?? '';
                        $siteName = $meta['site_name'] ?? parse_url($url, PHP_URL_HOST);
                    @endphp
                    <a href="{{ $url }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="block mt-2 rounded-xl overflow-hidden border {{ $isSender ? 'bg-indigo-700/30 border-indigo-500/30 text-white' : 'bg-slate-50 border-slate-100 text-slate-800' }} hover:opacity-95 transition-opacity max-w-[280px] select-none">
                        @if($image)
                            <div class="h-28 w-full overflow-hidden bg-slate-100 border-b {{ $isSender ? 'border-indigo-500/20' : 'border-slate-100' }}">
                                <img src="{{ $image }}" 
                                     alt="Link preview" 
                                     class="w-full h-full object-cover" 
                                     onerror="this.style.display='none'" />
                            </div>
                        @endif
                        <div class="p-2.5 space-y-0.5">
                            @if($siteName)
                                <div class="text-[8px] uppercase tracking-wider font-bold {{ $isSender ? 'text-indigo-200' : 'text-slate-400' }} truncate">{{ $siteName }}</div>
                            @endif
                            @if($title)
                                <h4 class="text-[11px] font-bold line-clamp-2 leading-snug">{{ $title }}</h4>
                            @endif
                            @if($description)
                                <p class="text-[9px] {{ $isSender ? 'text-indigo-200' : 'text-slate-500' }} line-clamp-2 leading-normal">{{ $description }}</p>
                            @endif
                        </div>
                    </a>
                @endif

                <!-- Reactions Badge Container -->
                <div class="message-reactions-container flex flex-wrap items-center gap-1 mt-1.5 {{ $isSender ? 'justify-end' : 'justify-start' }}">
                    @if($message->reactions && $message->reactions->count() > 0)
                        @php
                            $groupedReactions = $message->reactions->groupBy('reaction');
                            $myId = auth()->id();
                        @endphp
                        @foreach($groupedReactions as $emoji => $reacts)
                            @php
                                $userReacted = $reacts->contains('user_id', $myId);
                                $userNames = $reacts->map(function($r) { return $r->user?->name ?? 'User'; })->implode(', ');
                            @endphp
                            <button type="button" 
                                    class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-full text-xs transition-colors border reaction-badge-btn {{ $userReacted ? 'bg-indigo-50 border-indigo-200 text-indigo-700' : 'bg-slate-50 border-slate-100 text-slate-500 hover:bg-slate-100' }}"
                                    data-emoji="{{ $emoji }}"
                                    title="{{ $userNames }}">
                                <span>{{ $emoji }}</span>
                                <span class="font-semibold text-[10px]">{{ $reacts->count() }}</span>
                            </button>
                        @endforeach
                    @endif
                </div>

                <!-- Timestamp & Status Checkmark -->
                <div class="flex items-center justify-end space-x-1 mt-1 text-[10px] {{ $isSender ? 'text-indigo-200' : 'text-gray-400' }}">
                    @if($message->is_edited)
                        <span class="text-[9px] font-medium mr-1 opacity-75 edited-indicator">(edited)</span>
                    @endif
                    <span>{{ $message->created_at->format('g:i A') }}</span>
                    @if($isSender && !($message->group_id ?? false))
                        <span class="message-seen-status-container inline-flex items-center" data-message-id="{{ $message->id }}">
                            @php
                                $status = $message->status ?? ($message->is_seen || $message->is_read ? 'seen' : ($message->is_delivered ? 'delivered' : 'sent'));
                            @endphp
                            @if($status === 'seen')
                                <!-- Blue double ticks (Seen status) -->
                                <svg class="w-4 h-4 text-sky-300 fill-current inline-block" viewBox="0 0 24 24">
                                    <path d="M0.75 12L7.25 18.5L21.75 4L20.34 2.59L7.25 15.68L2.16 10.59L0.75 12ZM7.25 15.68L12.5 10.43L11.09 9.02L7.25 12.86L6.5 12.11L5.09 13.52L7.25 15.68ZM14.66 9.02L13.25 10.43L18.5 15.68L23.25 10.93L21.84 9.52L18.5 12.86L14.66 9.02Z"/>
                                </svg>
                            @elseif($status === 'delivered')
                                <!-- Double grey ticks (Delivered status) -->
                                <svg class="w-4 h-4 text-slate-300 fill-current inline-block" viewBox="0 0 24 24">
                                    <path d="M0.75 12L7.25 18.5L21.75 4L20.34 2.59L7.25 15.68L2.16 10.59L0.75 12ZM7.25 15.68L12.5 10.43L11.09 9.02L7.25 12.86L6.5 12.11L5.09 13.52L7.25 15.68ZM14.66 9.02L13.25 10.43L18.5 15.68L23.25 10.93L21.84 9.52L18.5 12.86L14.66 9.02Z"/>
                                </svg>
                            @elseif($status === 'sending')
                                <!-- Clock icon (Sending status) -->
                                <svg class="w-3.5 h-3.5 text-indigo-300 inline-block animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            @else
                                <!-- Single tick (Sent status) -->
                                <svg class="w-3.5 h-3.5 text-indigo-300 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                </svg>
                            @endif
                        </span>
                    @endif
                </div>
            </div>

            <!-- Popover Menu Trigger (For all messages) -->
            <div class="relative opacity-0 group-hover:opacity-100 group-hover/msg:opacity-100 transition-opacity duration-150 mx-2 msg-actions-menu">
                <button class="p-1.5 rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors focus:outline-none toggle-msg-menu-btn" title="Message Options">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                    </svg>
                </button>
                
                <!-- Popover Menu Content -->
                <div class="absolute right-0 mt-1 w-36 bg-white border border-slate-100 rounded-xl shadow-lg z-20 py-1 hidden msg-options-dropdown">
                    @if($message->message)
                        <button type="button" class="w-full text-left px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors flex items-center space-x-1.5 convert-to-task-btn">
                            <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                            <span>Convert To Task</span>
                        </button>
                    @endif
                    @if($isSender && $message->message)
                        <button type="button" class="w-full text-left px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors flex items-center space-x-1.5 edit-msg-btn">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                            </svg>
                            <span>Edit Message</span>
                        </button>
                    @endif
                    @if($isSender)
                        <button type="button" class="w-full text-left px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50/50 transition-colors flex items-center space-x-1.5 delete-msg-btn">
                            <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            <span>Delete for all</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
