<x-app-layout>
    <style>
        /* Fallback CSS to guarantee hover reactions and image overlay visibility independent of Tailwind version */
        .group:hover .reaction-picker-bar {
            display: flex !important;
        }
        .group-img-preview:hover .img-preview-overlay {
            background-color: rgba(0, 0, 0, 0.15) !important;
        }
        .group-img-preview:hover .img-preview-icon {
            opacity: 1 !important;
        }
        
        /* Premium custom styles for emoji palette grid items */
        .palette-emoji-btn:hover {
            background-color: #f1f5f9 !important;
            transform: scale(1.15);
        }
        .palette-emoji-btn:active {
            transform: scale(0.9);
        }
    </style>
    <div class="py-0 sm:py-6 h-[calc(100vh-64px)] overflow-hidden bg-slate-50">
        <div class="max-w-7xl mx-auto h-full px-0 sm:px-6 lg:px-8">
            <div class="bg-white rounded-none sm:rounded-2xl shadow-none sm:shadow-sm border-0 sm:border border-slate-100 h-full flex overflow-hidden">
                
                <!-- Left Sidebar -->
                <div id="sidebar-panel" class="w-full lg:w-96 flex flex-col border-r border-slate-100 bg-white h-full flex-shrink-0 transition-all duration-300">
                    <!-- My Profile Section -->
                    <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                        <div class="flex items-center space-x-3">
                            <img class="h-10 w-10 rounded-full object-cover ring-2 ring-indigo-50" 
                                 src="{{ auth()->user()->avatar_url }}" 
                                 alt="{{ auth()->user()->name }}">
                            <div class="min-w-0">
                                <h2 class="text-sm font-bold text-slate-800 truncate">{{ auth()->user()->name }}</h2>
                                <p class="text-xs text-emerald-600 font-semibold flex items-center">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                                    Online
                                </p>
                            </div>
                        </div>
                        <button id="open-create-group-btn" class="p-2 rounded-xl text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="Create New Group">
                            <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Search Input & Create Group Button -->
                    <div class="p-4 border-b border-slate-100 flex items-center space-x-2">
                        <div class="relative flex-1">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </span>
                            <input type="text" 
                                   id="search-input" 
                                   class="w-full pl-9 pr-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors" 
                                   placeholder="Search chats...">
                        </div>
                        <button id="open-create-group-btn-alt" class="px-3.5 py-2 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-sm transition-all hover:shadow-indigo-100 flex items-center space-x-1.5 whitespace-nowrap" title="Create New Group">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span>New Group</span>
                        </button>
                    </div>

                    <!-- Contacts List -->
                    <div id="contacts-list" class="flex-1 overflow-y-auto divide-y divide-slate-50">
                        @include('chat.partials.contacts', ['contacts' => $contacts])
                    </div>
                </div>

                <!-- Right Chat Panel -->
                <div id="chat-panel" class="flex-1 flex flex-col bg-slate-50 h-full relative hidden lg:flex">
                    
                    <!-- Empty Chat State -->
                    <div id="chat-empty-state" class="flex-1 flex flex-col items-center justify-center p-8 text-center bg-slate-50 h-full">
                        <div class="max-w-md flex flex-col items-center">
                            <div class="w-20 h-20 rounded-3xl bg-indigo-50/80 flex items-center justify-center text-indigo-600 mb-6 shadow-sm border border-indigo-100/50">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                            </div>
                            <h2 class="text-lg font-bold text-slate-800 mb-2">Start Messaging</h2>
                            <p class="text-sm text-slate-500 mb-6 leading-relaxed">Select a user from the sidebar to open a private conversation. You can send real-time text messages, images, and PDF documents.</p>
                            <div class="px-3.5 py-2 bg-indigo-50/50 border border-indigo-100/50 rounded-xl text-indigo-600 text-xs font-semibold flex items-center shadow-sm">
                                <span class="flex h-2 w-2 relative mr-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                </span>
                                Real-Time Broadcaster Enabled
                            </div>
                        </div>
                    </div>

                    <!-- Active Chat View (Hidden by default) -->
                    <div id="chat-active-view" class="hidden flex flex-col h-full min-h-0 bg-slate-100">
                        <!-- Chat Header -->
                        <div id="chat-header" class="h-16 border-b border-slate-200/60 bg-white px-6 py-3 flex-shrink-0 shadow-sm z-10">
                            <!-- Populated via AJAX -->
                        </div>

                        <!-- Chat Messages Screen -->
                        <div id="chat-messages" class="flex-1 overflow-y-auto bg-slate-100 min-h-0 relative">
                            <!-- Populated via AJAX -->
                        </div>

                        <!-- Typing Indicator Banner -->
                        <div id="typing-indicator" class="h-6 px-6 text-xs text-indigo-600 font-semibold bg-slate-100 flex items-center hidden flex-shrink-0 animate-pulse">
                            <span>Typing...</span>
                        </div>

                        <!-- Form Bottom Section -->
                        <form id="chat-form" class="border-t border-slate-200/60 bg-white px-4 py-3 flex items-center space-x-3 flex-shrink-0 z-10" enctype="multipart/form-data">
                            @csrf
                            <!-- Attachment Trigger -->
                            <div class="relative">
                                <input type="file" id="attachment-input" name="attachment" class="hidden" accept=".jpg,.png,.pdf,.webm,.mp3,.wav,.ogg,.m4a,.mp4">
                                <button type="button" id="attachment-btn" class="p-2 rounded-xl text-slate-400 hover:text-indigo-600 hover:bg-slate-50 focus:outline-none transition-colors duration-150" title="Attach Files (Max 5MB)">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Audio Record Trigger -->
                            <div class="relative">
                                <button type="button" id="record-audio-btn" class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-slate-50 focus:outline-none transition-colors duration-150" title="Record Voice Note">
                                    <svg class="w-6 h-6 mic-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path>
                                    </svg>
                                    <span class="recording-indicator hidden flex h-3 w-3 absolute top-1 right-1">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-3 w-3 bg-rose-500"></span>
                                    </span>
                                </button>
                            </div>

                            <!-- Emoji Picker Trigger & Dropdown -->
                            <div class="relative" id="emoji-picker-container">
                                <button type="button" id="emoji-picker-btn" class="p-2 rounded-xl text-slate-400 hover:text-indigo-600 hover:bg-slate-50 focus:outline-none transition-colors duration-150" title="Choose Emoji">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </button>
                                
                                <!-- Emoji Palette Popover -->
                                <div id="emoji-palette-popover" class="absolute z-50 hidden" style="bottom: 100%; left: 0; margin-bottom: 8px; width: 280px; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); padding: 12px; flex-direction: column;">
                                    <!-- Mode Switcher -->
                                    <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; margin-bottom: 8px;">
                                        <span style="font-size: 10px; font-weight: bold; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; user-select: none;">Emoji Mode</span>
                                        <div style="display: flex; align-items: center; background-color: #f1f5f9; padding: 2px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                            <button type="button" id="emoji-mode-insert" style="padding: 2px 8px; font-size: 9px; font-weight: bold; border-radius: 6px; cursor: pointer; border: none; background-color: #ffffff; color: #4f46e5; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); transition: all 0.2s;" data-mode="insert">
                                                Insert
                                            </button>
                                            <button type="button" id="emoji-mode-send" style="padding: 2px 8px; font-size: 9px; font-weight: bold; border-radius: 6px; cursor: pointer; border: none; background-color: transparent; color: #64748b; transition: all 0.2s;" data-mode="send">
                                                Quick Send
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Emojis Grid -->
                                    <div style="display: grid; grid-template-columns: repeat(6, 1fr); gap: 6px; max-height: 180px; overflow-y: auto; padding-right: 4px;">
                                        @foreach(['😀', '😂', '😍', '👍', '❤️', '🔥', '🎉', '🚀', '👏', '🙏', '😢', '😡', '😮', '🤔', '😎', '💩', '👀', '✨', '💯', '🌟', '🤝', '🥳', '💡', '🤫', '🤦', '🤷', '🌈', '🍕', '🍺', '☕'] as $emoji)
                                            <button type="button" class="palette-emoji-btn" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; font-size: 18px; border-radius: 8px; border: none; background: transparent; cursor: pointer; transition: all 0.15s;" data-emoji="{{ $emoji }}">
                                                {{ $emoji }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Selected File Badge -->
                            <div id="file-badge" class="hidden flex items-center space-x-1 px-2.5 py-1.5 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-semibold max-w-[150px]">
                                <span id="file-name" class="truncate">file.pdf</span>
                                <button type="button" id="remove-file-btn" class="text-indigo-400 hover:text-indigo-700 focus:outline-none">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>

                            <!-- Text Input -->
                            <input type="text" 
                                   id="message-input" 
                                   name="message" 
                                   autocomplete="off"
                                   class="flex-1 border-slate-200 focus:border-indigo-500 focus:ring focus:ring-indigo-100 rounded-xl px-4 py-2.5 text-sm transition-shadow duration-150" 
                                   placeholder="Type a message..." 
                                   maxlength="1000">

                            <!-- Send Button -->
                            <button type="submit" id="send-btn" class="p-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white rounded-xl shadow-sm hover:shadow transition-all duration-150 focus:outline-none flex items-center justify-center">
                                <svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                            </button>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Create Group Modal -->
    <div id="create-group-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl border border-slate-100 overflow-hidden transform transition-all duration-300 scale-95 opacity-0" id="create-group-modal-content">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-800">Create New Group Chat</h3>
                <button id="close-create-group-modal" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form id="create-group-form" action="{{ route('chat.group.create') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label for="group-name" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Group Name</label>
                    <input type="text" 
                           id="group-name" 
                           name="name" 
                           required 
                           class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors" 
                           placeholder="e.g. Project Alpha, Family Chat">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Select Members</label>
                    <div class="max-h-60 overflow-y-auto border border-slate-100 rounded-xl divide-y divide-slate-50 px-2 bg-slate-50/50">
                        @foreach($contacts as $contact)
                            @if(!($contact->is_group ?? false))
                                <label class="flex items-center space-x-3 py-3 px-2 cursor-pointer hover:bg-white rounded-lg transition-colors select-none">
                                    <input type="checkbox" 
                                           name="member_ids[]" 
                                           value="{{ $contact->id }}" 
                                           class="w-4.5 h-4.5 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500 transition-colors">
                                    <img class="w-8 h-8 rounded-full object-cover ring-1 ring-slate-100" src="{{ $contact->avatar_url }}" alt="{{ $contact->name }}">
                                    <span class="text-sm font-semibold text-slate-700">{{ $contact->name }}</span>
                                </label>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                    <button type="button" 
                            id="cancel-create-group" 
                            class="px-4 py-2.5 text-sm font-semibold text-slate-500 hover:text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                        Cancel
                    </button>
                    <button type="submit" 
                            id="submit-create-group" 
                            class="px-4 py-2.5 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-sm transition-all hover:shadow-indigo-100">
                        Create Group
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Manage Group Modal -->
    <div id="manage-group-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl border border-slate-100 overflow-hidden transform transition-all duration-300 scale-95 opacity-0" id="manage-group-modal-content">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-800">Manage Group</h3>
                <button id="close-manage-group-modal" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="p-6 space-y-6">
                <!-- Group Details Form -->
                <form id="edit-group-details-form" class="space-y-4">
                    @csrf
                    <div>
                        <label for="edit-group-name" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Group Name</label>
                        <input type="text" id="edit-group-name" name="name" required class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors">
                    </div>
                    <div>
                        <label for="edit-group-description" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Description</label>
                        <textarea id="edit-group-description" name="description" rows="3" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors" placeholder="What is this group about?"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold shadow-sm transition-all hover:shadow-indigo-100">
                        Update Info
                    </button>
                </form>

                <hr class="border-slate-100">

                <!-- Admin Management -->
                <div>
                    <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Group Members & Roles</h4>
                    <div id="group-members-role-list" class="max-h-60 overflow-y-auto border border-slate-100 rounded-xl divide-y divide-slate-100 bg-slate-50/50 px-3 py-1">
                        <!-- Dynamically filled members list -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fullscreen Lightbox Modal -->
    <div id="image-lightbox" class="fixed inset-0 z-50 bg-black/90 backdrop-blur-sm hidden flex-col items-center justify-center p-4">
        <!-- Close Button -->
        <button type="button" id="close-lightbox-btn" class="absolute top-4 right-4 p-2 rounded-full bg-white/10 text-white hover:bg-white/20 active:scale-95 transition-all duration-150 focus:outline-none" title="Close Lightbox">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <!-- Image Container -->
        <div class="max-w-full max-h-[85vh] flex items-center justify-center">
            <img id="lightbox-image" src="" alt="Enlarged image" class="max-w-full max-h-[85vh] rounded-lg shadow-2xl object-contain transition-transform duration-300" />
        </div>
        <!-- Actions (Download) -->
        <div class="mt-4 flex items-center space-x-3">
            <a id="lightbox-download-link" href="" download class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/10 text-white hover:bg-white/20 transition-all flex items-center space-x-1.5 shadow-sm">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                <span>Download Image</span>
            </a>
        </div>
    </div>

    <script id="unread-messages-data" type="application/json">
        @json($unreadMessages ?? [])
    </script>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let activeContactId = null;
            let isActiveGroup = false;
            let typingTimeout = null;
            let isTypingState = false;
            let onlineUsers = new Set();
            const mutedContacts = new Set(@json($mutedUserIds ?? []));

            // Modal elements
            const openCreateGroupBtn = document.getElementById('open-create-group-btn');
            const createGroupModal = document.getElementById('create-group-modal');
            const createGroupModalContent = document.getElementById('create-group-modal-content');
            const closeCreateGroupModal = document.getElementById('close-create-group-modal');
            const cancelCreateGroup = document.getElementById('cancel-create-group');
            const createGroupForm = document.getElementById('create-group-form');

            // Open modal
            const openModalAction = () => {
                if (!createGroupModal) return;
                createGroupModal.classList.remove('hidden');
                // Add transition animation
                setTimeout(() => {
                    createGroupModalContent.classList.remove('scale-95', 'opacity-0');
                    createGroupModalContent.classList.add('scale-100', 'opacity-100');
                }, 50);
            };

            if (openCreateGroupBtn) {
                openCreateGroupBtn.addEventListener('click', openModalAction);
            }

            const openCreateGroupBtnAlt = document.getElementById('open-create-group-btn-alt');
            if (openCreateGroupBtnAlt) {
                openCreateGroupBtnAlt.addEventListener('click', openModalAction);
            }

            // Close modal helper
            function hideCreateGroupModal() {
                if (!createGroupModal) return;
                createGroupModalContent.classList.remove('scale-100', 'opacity-100');
                createGroupModalContent.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    createGroupModal.classList.add('hidden');
                    createGroupForm.reset();
                }, 300);
            }

            if (closeCreateGroupModal) closeCreateGroupModal.addEventListener('click', hideCreateGroupModal);
            if (cancelCreateGroup) cancelCreateGroup.addEventListener('click', hideCreateGroupModal);

            // Close modal when clicking outside content
            if (createGroupModal) {
                createGroupModal.addEventListener('click', (e) => {
                    if (e.target === createGroupModal) hideCreateGroupModal();
                });
            }

            // Handle group creation via AJAX
            if (createGroupForm) {
                createGroupForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const submitBtn = document.getElementById('submit-create-group');
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50');

                    const formData = new FormData(this);
                    fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('opacity-50');

                        if (data.success) {
                            hideCreateGroupModal();
                            
                            // Reload contacts list
                            fetch(`{{ route('dashboard') }}`, {
                                headers: { 'X-Requested-With': 'XMLHttpRequest' }
                            })
                            .then(res => res.text())
                            .then(html => {
                                contactsList.innerHTML = html;
                                bindContactClicks();
                                
                                // Open newly created group chat automatically!
                                openContactChat(data.group.id, true);
                            })
                            .catch(err => console.error('Error reloading sidebar:', err));
                        } else {
                            alert('Validation Error: ' + JSON.stringify(data.errors));
                        }
                    })
                    .catch(err => {
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('opacity-50');
                        console.error('Error creating group:', err);
                    });
                });
            }

            // Manage Group Modal & Dropdown logic
            const manageGroupModal = document.getElementById('manage-group-modal');
            const manageGroupModalContent = document.getElementById('manage-group-modal-content');
            const closeManageGroupModal = document.getElementById('close-manage-group-modal');
            const editGroupDetailsForm = document.getElementById('edit-group-details-form');
            const groupMembersRoleList = document.getElementById('group-members-role-list');

            function hideManageGroupModal() {
                if (!manageGroupModal) return;
                manageGroupModalContent.classList.remove('scale-100', 'opacity-100');
                manageGroupModalContent.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    manageGroupModal.classList.add('hidden');
                    editGroupDetailsForm.reset();
                }, 300);
            }

            if (closeManageGroupModal) {
                closeManageGroupModal.addEventListener('click', hideManageGroupModal);
            }
            if (manageGroupModal) {
                manageGroupModal.addEventListener('click', (e) => {
                    if (e.target === manageGroupModal) hideManageGroupModal();
                });
            }

            // Click delegator for header group action button & options dropdown toggle
            document.addEventListener('click', function(e) {
                const menuBtn = document.getElementById('group-actions-menu-btn');
                const dropdown = document.getElementById('group-actions-menu-dropdown');
                if (menuBtn && menuBtn.contains(e.target)) {
                    dropdown.classList.toggle('hidden');
                    return;
                }
                if (dropdown && !dropdown.contains(e.target) && (!menuBtn || !menuBtn.contains(e.target))) {
                    dropdown.classList.add('hidden');
                }
            });

            // Delegate leave group click
            document.addEventListener('click', function(e) {
                const leaveBtn = e.target.closest('#leave-group-btn');
                if (leaveBtn) {
                    const groupId = leaveBtn.getAttribute('data-group-id');
                    if (confirm('Are you sure you want to leave this group?')) {
                        fetch(`/chat/group/${groupId}/leave`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                alert(data.message);
                                window.location.reload();
                            } else {
                                alert(data.message || 'Error leaving group.');
                            }
                        })
                        .catch(err => console.error('Error leaving group:', err));
                    }
                }
            });

            // Delegate manage group click
            document.addEventListener('click', function(e) {
                const manageBtn = e.target.closest('#open-manage-group-btn');
                if (manageBtn) {
                    const groupId = manageBtn.getAttribute('data-group-id');
                    fetch(`/chat/group/${groupId}/details`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                // Populate form details
                                document.getElementById('edit-group-name').value = data.group.name;
                                document.getElementById('edit-group-description').value = data.group.description || '';
                                editGroupDetailsForm.setAttribute('action', `/chat/group/${data.group.id}/update`);

                                // Populate members list
                                groupMembersRoleList.innerHTML = '';
                                const isCurrentUserAdmin = data.members.find(m => m.id === {{ auth()->id() }})?.role === 'admin';

                                data.members.forEach(member => {
                                    const item = document.createElement('div');
                                    item.className = 'flex items-center justify-between py-2.5';
                                    
                                    const leftDiv = document.createElement('div');
                                    leftDiv.className = 'flex items-center space-x-2.5';
                                    
                                    const avatar = document.createElement('img');
                                    avatar.className = 'w-8 h-8 rounded-full object-cover ring-1 ring-slate-100';
                                    avatar.src = member.avatar_url;
                                    
                                    const nameSpan = document.createElement('span');
                                    nameSpan.className = 'text-xs font-semibold text-slate-700';
                                    nameSpan.innerText = member.name;

                                    leftDiv.appendChild(avatar);
                                    leftDiv.appendChild(nameSpan);

                                    const rightDiv = document.createElement('div');
                                    rightDiv.className = 'flex items-center space-x-2';

                                    if (member.role === 'admin') {
                                        const badge = document.createElement('span');
                                        badge.className = 'px-2 py-0.5 text-[10px] font-bold bg-indigo-50 text-indigo-600 rounded-full border border-indigo-100';
                                        badge.innerText = 'Admin';
                                        rightDiv.appendChild(badge);
                                        
                                        // Allow demoting if user is admin and not demoting themselves
                                        if (isCurrentUserAdmin && member.id !== {{ auth()->id() }}) {
                                            const demoteBtn = document.createElement('button');
                                            demoteBtn.type = 'button';
                                            demoteBtn.className = 'text-[10px] text-slate-400 hover:text-rose-600 font-semibold px-2 py-0.5 rounded hover:bg-rose-50 transition-colors';
                                            demoteBtn.innerText = 'Demote';
                                            demoteBtn.addEventListener('click', () => toggleAdminRole(groupId, member.id, 'member'));
                                            rightDiv.appendChild(demoteBtn);
                                        }
                                    } else {
                                        const badge = document.createElement('span');
                                        badge.className = 'px-2 py-0.5 text-[10px] font-medium bg-slate-100 text-slate-600 rounded-full';
                                        badge.innerText = 'Member';
                                        rightDiv.appendChild(badge);

                                        // Allow promoting to admin
                                        if (isCurrentUserAdmin) {
                                            const promoteBtn = document.createElement('button');
                                            promoteBtn.type = 'button';
                                            promoteBtn.className = 'text-[10px] text-slate-400 hover:text-indigo-600 font-semibold px-2 py-0.5 rounded hover:bg-indigo-50 transition-colors';
                                            promoteBtn.innerText = 'Make Admin';
                                            promoteBtn.addEventListener('click', () => toggleAdminRole(groupId, member.id, 'admin'));
                                            rightDiv.appendChild(promoteBtn);
                                        }
                                    }

                                    item.appendChild(leftDiv);
                                    item.appendChild(rightDiv);
                                    groupMembersRoleList.appendChild(item);
                                });

                                // Show modal
                                manageGroupModal.classList.remove('hidden');
                                setTimeout(() => {
                                    manageGroupModalContent.classList.remove('scale-95', 'opacity-0');
                                    manageGroupModalContent.classList.add('scale-100', 'opacity-100');
                                }, 50);
                            }
                        })
                        .catch(err => console.error('Error fetching group details:', err));
                }
            });

            // Toggle admin role helper
            function toggleAdminRole(groupId, userId, newRole) {
                fetch(`/chat/group/${groupId}/member/${userId}/role`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ role: newRole })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Refresh details modal content
                        const openManageBtn = document.querySelector(`#open-manage-group-btn`);
                        if (openManageBtn) openManageBtn.click();
                    } else {
                        alert(data.message || 'Error updating member role.');
                    }
                })
                .catch(err => console.error('Error toggling admin role:', err));
            }

            // Submit edit group details form
            if (editGroupDetailsForm) {
                editGroupDetailsForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const url = this.getAttribute('action');
                    const formData = new FormData(this);
                    
                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            hideManageGroupModal();
                            window.location.reload();
                        } else {
                            alert('Validation Error: ' + JSON.stringify(data.errors));
                        }
                    })
                    .catch(err => console.error('Error updating group details:', err));
                });
            }

            // Request browser notification permission
            if (window.Notification && Notification.permission !== "granted") {
                Notification.requestPermission();
            }

            // Browser Notification Helper
            function showBrowserNotification(title, options) {
                if (!window.Notification || Notification.permission !== "granted") {
                    return;
                }
                const notification = new Notification(title, {
                    icon: options.icon || '/storage/avatar-placeholder.png',
                    body: options.body || '',
                    tag: 'chat-notification',
                    ...options
                });

                notification.onclick = function() {
                    window.focus();
                    if (options.data && options.data.senderId) {
                        // Open the chat with the sender
                        openContactChat(options.data.senderId, options.data.isGroup || false);
                    }
                    notification.close();
                };
            }

            const myId = {{ auth()->id() }};
            const searchInput = document.getElementById('search-input');
            const contactsList = document.getElementById('contacts-list');
            const chatPanel = document.getElementById('chat-panel');
            const sidebarPanel = document.getElementById('sidebar-panel');
            const chatEmptyState = document.getElementById('chat-empty-state');
            const chatActiveView = document.getElementById('chat-active-view');
            
            const chatHeader = document.getElementById('chat-header');
            const chatMessages = document.getElementById('chat-messages');
            const chatForm = document.getElementById('chat-form');
            const messageInput = document.getElementById('message-input');
            const typingIndicator = document.getElementById('typing-indicator');

            const attachmentBtn = document.getElementById('attachment-btn');
            const attachmentInput = document.getElementById('attachment-input');
            const fileBadge = document.getElementById('file-badge');
            const fileName = document.getElementById('file-name');
            const removeFileBtn = document.getElementById('remove-file-btn');

            // Emoji Palette Picker Logic
            const emojiPickerBtn = document.getElementById('emoji-picker-btn');
            const emojiPalettePopover = document.getElementById('emoji-palette-popover');
            const emojiModeInsert = document.getElementById('emoji-mode-insert');
            const emojiModeSend = document.getElementById('emoji-mode-send');
            let currentEmojiMode = 'insert'; // 'insert' or 'send'

            if (emojiPickerBtn && emojiPalettePopover) {
                emojiPickerBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (emojiPalettePopover.style.display === 'flex' || !emojiPalettePopover.classList.contains('hidden')) {
                        emojiPalettePopover.style.display = 'none';
                        emojiPalettePopover.classList.add('hidden');
                        emojiPalettePopover.classList.remove('flex');
                    } else {
                        emojiPalettePopover.style.display = 'flex';
                        emojiPalettePopover.classList.remove('hidden');
                        emojiPalettePopover.classList.add('flex');
                    }
                });
                
                // Hide popover when clicking outside
                document.addEventListener('click', function(e) {
                    if (!emojiPalettePopover.contains(e.target) && e.target !== emojiPickerBtn) {
                        emojiPalettePopover.style.display = 'none';
                        emojiPalettePopover.classList.add('hidden');
                        emojiPalettePopover.classList.remove('flex');
                    }
                });

                // Mode toggle listeners
                if (emojiModeInsert && emojiModeSend) {
                    emojiModeInsert.addEventListener('click', function(e) {
                        e.stopPropagation();
                        currentEmojiMode = 'insert';
                        emojiModeInsert.className = "px-2 py-0.5 text-[9px] font-bold rounded-md bg-white text-indigo-600 shadow-sm transition-all focus:outline-none";
                        emojiModeSend.className = "px-2 py-0.5 text-[9px] font-bold rounded-md text-slate-500 hover:text-slate-700 transition-all focus:outline-none";
                    });

                    emojiModeSend.addEventListener('click', function(e) {
                        e.stopPropagation();
                        currentEmojiMode = 'send';
                        emojiModeSend.className = "px-2 py-0.5 text-[9px] font-bold rounded-md bg-white text-indigo-600 shadow-sm transition-all focus:outline-none";
                        emojiModeInsert.className = "px-2 py-0.5 text-[9px] font-bold rounded-md text-slate-500 hover:text-slate-700 transition-all focus:outline-none";
                    });
                }

                // Grid click handler
                emojiPalettePopover.addEventListener('click', function(e) {
                    const emojiBtn = e.target.closest('.palette-emoji-btn');
                    if (emojiBtn) {
                        e.stopPropagation();
                        const emoji = emojiBtn.getAttribute('data-emoji');
                        if (currentEmojiMode === 'insert') {
                            // Insert emoji at cursor position in messageInput
                            const startPos = messageInput.selectionStart;
                            const endPos = messageInput.selectionEnd;
                            const text = messageInput.value;
                            messageInput.value = text.substring(0, startPos) + emoji + text.substring(endPos);
                            messageInput.focus();
                            // Set cursor position after the emoji
                            const newPos = startPos + emoji.length;
                            messageInput.setSelectionRange(newPos, newPos);
                        } else if (currentEmojiMode === 'send') {
                            // Quick Send - immediately submit the emoji as a message
                            if (!activeContactId) return;
                            
                            // Temporarily set input value to emoji, submit the form
                            messageInput.value = emoji;
                            
                            // Trigger submit programmatically by simulating a click/submit
                            // Note: form listener will capture this
                            const submitBtn = document.getElementById('send-btn');
                            if (submitBtn) {
                                submitBtn.click();
                            }
                            
                            // Hide picker
                            emojiPalettePopover.style.display = 'none';
                            emojiPalettePopover.classList.add('hidden');
                            emojiPalettePopover.classList.remove('flex');
                        }
                    }
                });
            }

            // Fullscreen Lightbox logic
            const lightbox = document.getElementById('image-lightbox');
            const lightboxImg = document.getElementById('lightbox-image');
            const lightboxDownload = document.getElementById('lightbox-download-link');
            const closeLightboxBtn = document.getElementById('close-lightbox-btn');

            document.addEventListener('click', function(e) {
                const imgTrigger = e.target.closest('.image-lightbox-trigger');
                if (imgTrigger) {
                    const src = imgTrigger.getAttribute('data-src');
                    lightboxImg.src = src;
                    lightboxDownload.href = src;
                    lightbox.classList.remove('hidden');
                    lightbox.classList.add('flex');
                }
            });

            const closeLightbox = () => {
                if (lightbox) {
                    lightbox.classList.add('hidden');
                    lightbox.classList.remove('flex');
                }
                if (lightboxImg) lightboxImg.src = '';
                if (lightboxDownload) lightboxDownload.href = '';
            };

            if (closeLightboxBtn) {
                closeLightboxBtn.addEventListener('click', closeLightbox);
            }
            if (lightbox) {
                lightbox.addEventListener('click', function(e) {
                    if (e.target === lightbox || e.target.closest('.max-w-full') === null && e.target !== lightboxImg) {
                        closeLightbox();
                    }
                });
            }

            // Emoji Reaction Toggle logic
            document.addEventListener('click', function(e) {
                const reactBtn = e.target.closest('.react-emoji-btn');
                const badgeBtn = e.target.closest('.reaction-badge-btn');
                
                if (reactBtn || badgeBtn) {
                    const btn = reactBtn || badgeBtn;
                    const emoji = btn.getAttribute('data-emoji');
                    const container = btn.closest('.message-bubble-container');
                    const messageId = container.getAttribute('data-message-id');
                    
                    fetch(`/chat/message/${messageId}/react`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ reaction: emoji })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            updateReactionsUI(messageId, data.reactions);
                        }
                    })
                    .catch(err => console.error('Error toggling reaction:', err));
                }
            });

            // Update Reactions HTML list helper
            function updateReactionsUI(messageId, reactions) {
                const containers = document.querySelectorAll(`.message-bubble-container[data-message-id="${messageId}"] .message-reactions-container`);
                
                containers.forEach(container => {
                    if (!reactions || reactions.length === 0) {
                        container.innerHTML = '';
                        return;
                    }
                    
                    const groups = {};
                    reactions.forEach(r => {
                        if (!groups[r.reaction]) {
                            groups[r.reaction] = [];
                        }
                        groups[r.reaction].push(r);
                    });
                    
                    let html = '';
                    const myId = parseInt('{{ auth()->id() }}');
                    
                    Object.keys(groups).forEach(emoji => {
                        const reacts = groups[emoji];
                        const userReacted = reacts.some(r => r.user_id === myId);
                        const userNames = reacts.map(r => r.user ? r.user.name : 'User').join(', ');
                        
                        html += `
                            <button type="button" 
                                    class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-full text-xs transition-colors border reaction-badge-btn ${userReacted ? 'bg-indigo-50 border-indigo-200 text-indigo-700' : 'bg-slate-50 border-slate-100 text-slate-500 hover:bg-slate-100'}"
                                    data-emoji="${emoji}"
                                    title="${userNames}">
                                <span>${emoji}</span>
                                <span class="font-semibold text-[10px]">${reacts.length}</span>
                            </button>
                        `;
                    });
                    
                    container.innerHTML = html;
                });
            }

            // Event delegation for Block and Mute buttons in the chat header
            document.addEventListener('click', function(e) {
                const muteBtn = e.target.closest('#mute-contact-btn');
                if (muteBtn) {
                    const contactId = muteBtn.getAttribute('data-contact-id');
                    fetch(`/chat/${contactId}/mute`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            // Update UI state
                            const textSpan = muteBtn.querySelector('.mute-btn-text');
                            const iconWrapper = muteBtn.querySelector('.mute-icon-wrapper');
                            
                            if (data.is_muted) {
                                muteBtn.classList.remove('text-gray-600', 'bg-gray-50', 'hover:bg-gray-100');
                                muteBtn.classList.add('text-amber-600', 'bg-amber-50', 'hover:bg-amber-100');
                                textSpan.textContent = 'Muted';
                                muteBtn.title = 'Unmute notifications';
                                
                                // Set slashed bell icon
                                iconWrapper.innerHTML = `
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5.586 15H4a1 1 0 01-1-1v-3a1 1 0 011-1h1.586l4.707-4.707C10.923 4.663 12 5.109 12 6v12c0 .891-1.077 1.337-1.707.707L5.586 15z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"></path>
                                    </svg>
                                `;
                                
                                // Add to muted set on frontend
                                mutedContacts.add(parseInt(contactId));
                                
                                // Update sidebar list icon
                                const sidebarMuteIcon = document.getElementById(`mute-icon-user-${contactId}`);
                                if (sidebarMuteIcon) {
                                    sidebarMuteIcon.classList.remove('hidden');
                                }
                            } else {
                                muteBtn.classList.remove('text-amber-600', 'bg-amber-50', 'hover:bg-amber-100');
                                muteBtn.classList.add('text-gray-600', 'bg-gray-50', 'hover:bg-gray-100');
                                textSpan.textContent = 'Mute';
                                muteBtn.title = 'Mute notifications';
                                
                                // Set normal bell icon
                                iconWrapper.innerHTML = `
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                    </svg>
                                `;
                                
                                // Remove from muted set
                                mutedContacts.delete(parseInt(contactId));
                                
                                // Update sidebar list icon
                                const sidebarMuteIcon = document.getElementById(`mute-icon-user-${contactId}`);
                                if (sidebarMuteIcon) {
                                    sidebarMuteIcon.classList.add('hidden');
                                }
                            }
                        }
                    })
                    .catch(err => console.error(err));
                }

                const blockBtn = e.target.closest('#block-contact-btn');
                if (blockBtn) {
                    const contactId = blockBtn.getAttribute('data-contact-id');
                    fetch(`/chat/${contactId}/block`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const textSpan = blockBtn.querySelector('.block-btn-text');
                            const messageInput = document.getElementById('message-input');
                            const sendBtn = document.getElementById('send-btn');
                            const attachmentBtn = document.getElementById('attachment-btn');
                            const recordAudioBtn = document.getElementById('record-audio-btn');

                            if (data.is_blocked) {
                                blockBtn.classList.remove('text-gray-600', 'bg-gray-50', 'hover:bg-gray-100');
                                blockBtn.classList.add('text-red-700', 'bg-red-50', 'hover:bg-red-100');
                                textSpan.textContent = 'Blocked';
                                blockBtn.title = 'Unblock user';

                                // Disable message input
                                messageInput.disabled = true;
                                sendBtn.disabled = true;
                                if (attachmentBtn) attachmentBtn.disabled = true;
                                if (recordAudioBtn) recordAudioBtn.disabled = true;
                                messageInput.placeholder = "You have blocked this contact. Unblock to message.";
                                
                                messageInput.classList.add('bg-slate-100', 'cursor-not-allowed');
                                sendBtn.classList.add('opacity-50', 'cursor-not-allowed');
                                if (attachmentBtn) attachmentBtn.classList.add('opacity-50', 'cursor-not-allowed');
                                if (recordAudioBtn) recordAudioBtn.classList.add('opacity-50', 'cursor-not-allowed');
                            } else {
                                blockBtn.classList.remove('text-red-700', 'bg-red-50', 'hover:bg-red-100');
                                blockBtn.classList.add('text-gray-600', 'bg-gray-50', 'hover:bg-gray-100');
                                textSpan.textContent = 'Block';
                                blockBtn.title = 'Block user';

                                // Enable message input
                                messageInput.disabled = false;
                                sendBtn.disabled = false;
                                if (attachmentBtn) attachmentBtn.disabled = false;
                                if (recordAudioBtn) recordAudioBtn.disabled = false;
                                messageInput.placeholder = "Type a message...";

                                messageInput.classList.remove('bg-slate-100', 'cursor-not-allowed');
                                sendBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                                if (attachmentBtn) attachmentBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                                if (recordAudioBtn) recordAudioBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                            }
                        }
                    })
                    .catch(err => console.error(err));
                }

                const deleteBtn = e.target.closest('#delete-conversation-btn');
                if (deleteBtn) {
                    if (!confirm('Are you sure you want to delete this entire conversation? This action cannot be undone.')) {
                        return;
                    }
                    const targetId = deleteBtn.getAttribute('data-id');
                    const isGroup = deleteBtn.getAttribute('data-is-group') === 'true';
                    
                    fetch(`/chat/${targetId}/delete?is_group=${isGroup}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            // Clear message display
                            const chatMessages = document.getElementById('chat-messages');
                            if (chatMessages) {
                                chatMessages.innerHTML = `
                                    <div class="flex flex-col items-center justify-center h-full text-slate-400">
                                        <svg class="w-12 h-12 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                        </svg>
                                        <span class="text-sm">Conversation history deleted.</span>
                                    </div>
                                `;
                            }
                            
                            // Update last message preview in sidebar
                            const lastMsgEl = document.getElementById(`last-msg-${isGroup ? 'group' : 'user'}-${targetId}`);
                            if (lastMsgEl) {
                                lastMsgEl.textContent = 'No messages yet';
                            }
                            const lastTimeEl = document.getElementById(`last-time-${isGroup ? 'group' : 'user'}-${targetId}`);
                            if (lastTimeEl) {
                                lastTimeEl.textContent = '';
                            }
                            
                            // Show alert
                            alert(data.message);
                        }
                    })
                    .catch(err => console.error(err));
                }
            });

            // Scroll to bottom helper
            function scrollToBottom() {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            // Audio Player and Voice Recording Support
            let mediaRecorder = null;
            let audioChunks = [];
            let isRecording = false;

            const recordAudioBtn = document.getElementById('record-audio-btn');
            const recordingIndicator = recordAudioBtn ? recordAudioBtn.querySelector('.recording-indicator') : null;

            function formatTime(secs) {
                if (isNaN(secs)) return '0:00';
                const m = Math.floor(secs / 60);
                const s = Math.floor(secs % 60);
                return `${m}:${s < 10 ? '0' : ''}${s}`;
            }

            function initAudioPlayers() {
                document.querySelectorAll('.play-audio-btn').forEach(btn => {
                    if (btn.dataset.initialized) return;
                    btn.dataset.initialized = 'true';
                    
                    const container = btn.closest('.message-bubble-container');
                    const audio = container.querySelector('.hidden-audio-element');
                    const progressBar = container.querySelector('.audio-progress-bar');
                    const progressFill = container.querySelector('.audio-progress-fill');
                    const currentTimeEl = container.querySelector('.audio-current-time');
                    const durationEl = container.querySelector('.audio-duration');
                    const playIcon = btn.querySelector('.play-icon');
                    const pauseIcon = btn.querySelector('.pause-icon');

                    if (audio) {
                        audio.addEventListener('loadedmetadata', () => {
                            durationEl.innerText = formatTime(audio.duration);
                        });
                        if (audio.readyState >= 1) {
                            durationEl.innerText = formatTime(audio.duration);
                        }

                        btn.addEventListener('click', () => {
                            // Pause any other playing audios
                            document.querySelectorAll('.hidden-audio-element').forEach(otherAudio => {
                                if (otherAudio !== audio && !otherAudio.paused) {
                                    otherAudio.pause();
                                    const otherBtn = otherAudio.closest('.message-bubble-container').querySelector('.play-audio-btn');
                                    if (otherBtn) {
                                        otherBtn.querySelector('.play-icon').classList.remove('hidden');
                                        otherBtn.querySelector('.pause-icon').classList.add('hidden');
                                    }
                                }
                            });

                            if (audio.paused) {
                                audio.play();
                                playIcon.classList.add('hidden');
                                pauseIcon.classList.remove('hidden');
                            } else {
                                audio.pause();
                                playIcon.classList.remove('hidden');
                                pauseIcon.classList.add('hidden');
                            }
                        });

                        audio.addEventListener('timeupdate', () => {
                            const pct = (audio.currentTime / audio.duration) * 100;
                            progressFill.style.width = pct + '%';
                            currentTimeEl.innerText = formatTime(audio.currentTime);
                        });

                        audio.addEventListener('ended', () => {
                            playIcon.classList.remove('hidden');
                            pauseIcon.classList.add('hidden');
                            progressFill.style.width = '0%';
                            currentTimeEl.innerText = '0:00';
                        });

                        if (progressBar) {
                            progressBar.addEventListener('click', (e) => {
                                const rect = progressBar.getBoundingClientRect();
                                const clickX = e.clientX - rect.left;
                                const pct = clickX / rect.width;
                                audio.currentTime = pct * audio.duration;
                            });
                        }
                    }
                });
            }

            if (recordAudioBtn) {
                recordAudioBtn.addEventListener('click', async function() {
                    if (!isRecording) {
                        try {
                            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                            mediaRecorder = new MediaRecorder(stream);
                            audioChunks = [];

                            mediaRecorder.addEventListener('dataavailable', event => {
                                audioChunks.push(event.data);
                            });

                            mediaRecorder.addEventListener('stop', () => {
                                const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                                const file = new File([audioBlob], `voice-note-${Date.now()}.webm`, { type: 'audio/webm' });
                                
                                const container = new DataTransfer();
                                container.items.add(file);
                                attachmentInput.files = container.files;

                                fileName.innerText = 'Voice Note (Recorded)';
                                fileBadge.classList.remove('hidden');

                                stream.getTracks().forEach(track => track.stop());
                            });

                            mediaRecorder.start();
                            isRecording = true;
                            recordAudioBtn.classList.remove('text-slate-400');
                            recordAudioBtn.classList.add('text-rose-600', 'bg-rose-50');
                            recordingIndicator.classList.remove('hidden');
                            messageInput.placeholder = 'Recording voice note... click mic again to stop';
                            messageInput.disabled = true;

                        } catch (err) {
                            alert('Microphone access denied or not available.');
                            console.error('Mic access error:', err);
                        }
                    } else {
                        if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                            mediaRecorder.stop();
                        }
                        isRecording = false;
                        recordAudioBtn.classList.remove('text-rose-600', 'bg-rose-50');
                        recordAudioBtn.classList.add('text-slate-400');
                        recordingIndicator.classList.add('hidden');
                        messageInput.placeholder = 'Type a message...';
                        messageInput.disabled = false;
                    }
                });
            }

            // Message Actions Event Delegation
            if (chatMessages) {
                chatMessages.addEventListener('click', function(e) {
                    const toggleBtn = e.target.closest('.toggle-msg-menu-btn');
                    if (toggleBtn) {
                        e.stopPropagation();
                        document.querySelectorAll('.msg-options-dropdown').forEach(dropdown => {
                            if (dropdown !== toggleBtn.nextElementSibling) {
                                dropdown.classList.add('hidden');
                            }
                        });
                        toggleBtn.nextElementSibling.classList.toggle('hidden');
                        return;
                    }

                    const cancelBtn = e.target.closest('.cancel-edit-btn');
                    if (cancelBtn) {
                        const form = cancelBtn.closest('.inline-edit-form');
                        const bubble = form.closest('.bubble-content-wrapper');
                        form.classList.add('hidden');
                        bubble.querySelector('.message-text-content').classList.remove('hidden');
                        return;
                    }

                    const editBtn = e.target.closest('.edit-msg-btn');
                    if (editBtn) {
                        const dropdown = editBtn.closest('.msg-options-dropdown');
                        dropdown.classList.add('hidden');
                        
                        const container = editBtn.closest('.message-bubble-container');
                        const bubble = container.querySelector('.bubble-content-wrapper');
                        const textContent = bubble.querySelector('.message-text-content');
                        const editForm = bubble.querySelector('.inline-edit-form');
                        
                        if (textContent && editForm) {
                            textContent.classList.add('hidden');
                            editForm.classList.remove('hidden');
                            editForm.querySelector('textarea').focus();
                        }
                        return;
                    }

                    const deleteBtn = e.target.closest('.delete-msg-btn');
                    if (deleteBtn) {
                        const dropdown = deleteBtn.closest('.msg-options-dropdown');
                        dropdown.classList.add('hidden');
                        
                        const container = deleteBtn.closest('.message-bubble-container');
                        const messageId = container.dataset.messageId;

                        if (confirm('Are you sure you want to delete this message for everyone?')) {
                            fetch(`/chat/message/${messageId}/delete`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json'
                                }
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (data.success) {
                                    container.remove();
                                }
                            })
                            .catch(err => console.error('Error deleting message:', err));
                        }
                        return;
                    }

                    document.querySelectorAll('.msg-options-dropdown').forEach(dropdown => {
                        dropdown.classList.add('hidden');
                    });
                });

                chatMessages.addEventListener('submit', function(e) {
                    const editForm = e.target.closest('.inline-edit-form');
                    if (editForm) {
                        e.preventDefault();
                        const messageId = editForm.dataset.messageId;
                        const textarea = editForm.querySelector('textarea');
                        const newText = textarea.value.trim();
                        if (!newText) return;

                        const saveBtn = editForm.querySelector('.save-edit-btn');
                        saveBtn.disabled = true;
                        saveBtn.classList.add('opacity-50');

                        fetch(`/chat/message/${messageId}/edit`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ message: newText })
                        })
                        .then(res => res.json())
                        .then(data => {
                            saveBtn.disabled = false;
                            saveBtn.classList.remove('opacity-50');
                            if (data.success) {
                                const bubble = editForm.closest('.bubble-content-wrapper');
                                const textContent = bubble.querySelector('.message-text-content');
                                textContent.innerText = newText;
                                
                                let editedIndicator = bubble.querySelector('.edited-indicator');
                                if (!editedIndicator) {
                                    const timeContainer = bubble.querySelector('.flex.items-center.justify-end');
                                    editedIndicator = document.createElement('span');
                                    editedIndicator.className = 'text-[9px] font-medium mr-1 opacity-75 edited-indicator';
                                    editedIndicator.innerText = '(edited)';
                                    timeContainer.insertBefore(editedIndicator, timeContainer.firstChild);
                                }

                                editForm.classList.add('hidden');
                                textContent.classList.remove('hidden');
                            }
                        })
                        .catch(err => {
                            saveBtn.disabled = false;
                            saveBtn.classList.remove('opacity-50');
                            console.error('Error editing message:', err);
                        });
                    }
                });
            }

            document.addEventListener('click', function() {
                document.querySelectorAll('.msg-options-dropdown').forEach(dropdown => {
                    dropdown.classList.add('hidden');
                });
            });

            // Handle offline notifications loaded from database on login/dashboard load
            const unreadDataEl = document.getElementById('unread-messages-data');
            if (unreadDataEl) {
                try {
                    const unreadMessages = JSON.parse(unreadDataEl.textContent);
                    if (unreadMessages.length > 0) {
                        const notifiedIds = JSON.parse(localStorage.getItem('notified_msg_ids') || '[]');
                        const newNotifiedIds = [...notifiedIds];
                        const unnotifiedMessages = unreadMessages.filter(msg => !notifiedIds.includes(msg.id) && !mutedContacts.has(parseInt(msg.sender_id)));

                        if (unnotifiedMessages.length > 0) {
                            if (unnotifiedMessages.length === 1) {
                                const msg = unnotifiedMessages[0];
                                showBrowserNotification(`New message from ${msg.sender_name}`, {
                                    body: msg.message,
                                    data: { senderId: msg.sender_id, isGroup: false }
                                });
                                newNotifiedIds.push(msg.id);
                            } else {
                                const uniqueSenders = [...new Set(unnotifiedMessages.map(m => m.sender_name))].join(', ');
                                showBrowserNotification(`You have unread messages`, {
                                    body: `You received ${unnotifiedMessages.length} new messages from: ${uniqueSenders} while you were offline.`
                                });
                                unnotifiedMessages.forEach(msg => newNotifiedIds.push(msg.id));
                            }
                            
                            // Keep localStorage cache compact
                            if (newNotifiedIds.length > 500) {
                                newNotifiedIds.splice(0, newNotifiedIds.length - 100);
                            }
                            localStorage.setItem('notified_msg_ids', JSON.stringify(newNotifiedIds));
                        }
                    }
                } catch (e) {
                    console.error("Error parsing unread messages", e);
                }
            }

            // Real-time updates handler with Laravel Echo
            if (window.Echo) {
                // Presence Channel for online/offline monitoring
                window.Echo.join('online')
                    .here((users) => {
                        users.forEach(u => {
                            if (u.id !== myId) {
                                onlineUsers.add(u.id);
                                updateStatusIndicator(u.id, true);
                            }
                        });
                    })
                    .joining((user) => {
                        if (user.id !== myId) {
                            onlineUsers.add(user.id);
                            updateStatusIndicator(user.id, true);
                            
                            // Heartbeat status to backend
                            updateBackendStatus(true);
                        }
                    })
                    .leaving((user) => {
                        if (user.id !== myId) {
                            onlineUsers.delete(user.id);
                            updateStatusIndicator(user.id, false);
                        }
                    })
                    .error((error) => {
                        console.error('Presence channel joining error:', error);
                    });

                // Listen on user's private channel
                window.Echo.private(`chat.user.${myId}`)
                    .listen('MessageSent', (e) => {
                        const isMsgGroup = e.group_id ? true : false;
                        const typeKey = isMsgGroup ? 'group' : 'user';
                        const targetChatId = isMsgGroup ? e.group_id : e.sender_id;

                        // Update last message time and preview on sidebar
                        const lastMsgPreview = document.getElementById(`last-msg-${typeKey}-${targetChatId}`);
                        const lastMsgTime = document.getElementById(`last-time-${typeKey}-${targetChatId}`);
                        
                        if (lastMsgPreview) {
                            if (e.attachment) {
                                lastMsgPreview.innerHTML = `<span class="flex items-center text-indigo-500 font-medium"><svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>File Attachment</span>`;
                            } else {
                                lastMsgPreview.innerHTML = isMsgGroup 
                                    ? `<span class="font-semibold text-slate-700">${e.sender_name}:</span> ${e.message}`
                                    : e.message;
                            }
                        }
                        if (lastMsgTime) {
                            lastMsgTime.innerText = 'Just now';
                        }

                        // Reorder contacts list: move this contact/group row to top
                        const contactRow = document.getElementById(`chat-row-${typeKey}-${targetChatId}`);
                        if (contactRow && contactsList) {
                            contactsList.prepend(contactRow);
                        }

                        // Trigger browser notification if user is online but has tab in background OR is chatting with someone else
                        const isCurrentActive = (isActiveGroup === isMsgGroup && activeContactId === targetChatId);
                        const isMuted = !isMsgGroup && (mutedContacts.has(parseInt(targetChatId)) || e.is_muted);
                        if ((document.visibilityState === 'hidden' || !isCurrentActive) && !isMuted) {
                            const notifTitle = isMsgGroup ? `${e.sender_name} in ${e.group_name}` : `New message from ${e.sender_name}`;
                            showBrowserNotification(notifTitle, {
                                body: e.message || 'Sent a file attachment',
                                icon: e.sender_avatar,
                                data: { senderId: targetChatId, isGroup: isMsgGroup }
                            });

                            // Cache message ID in notified storage to prevent duplicate alerts on refresh
                            const notifiedIds = JSON.parse(localStorage.getItem('notified_msg_ids') || '[]');
                            notifiedIds.push(e.id);
                            if (notifiedIds.length > 500) {
                                notifiedIds.splice(0, notifiedIds.length - 100);
                            }
                            localStorage.setItem('notified_msg_ids', JSON.stringify(notifiedIds));
                        }

                        // If user is currently chatting with the sender/group
                        if (isCurrentActive) {
                            // Append message to history
                            const chatInner = document.getElementById('chat-messages-inner');
                            
                            // Remove empty placeholder if present
                            const emptyPlaceholder = document.getElementById('empty-messages-placeholder');
                            if (emptyPlaceholder) {
                                emptyPlaceholder.remove();
                            }

                            // Fetch new message template and append
                            const tempDiv = document.createElement('div');
                            const groupSenderLabel = (isMsgGroup) ? `<div class="text-[11px] font-bold text-indigo-600 mb-1.5 select-none">${e.sender_name}</div>` : '';

                            // Parse attachment type
                            let attachmentHtml = '';
                            if (e.attachment) {
                                const ext = e.attachment.split('.').pop().toLowerCase();
                                const isAudio = ['webm', 'mp3', 'wav', 'ogg', 'm4a', 'mp4'].includes(ext);
                                if (isAudio) {
                                    attachmentHtml = `
                                        <div class="my-1.5 p-2.5 rounded-xl flex items-center space-x-3 bg-slate-50 border border-slate-100 min-w-[240px] md:min-w-[280px]">
                                            <button type="button" class="play-audio-btn w-9 h-9 rounded-full flex items-center justify-center bg-indigo-500 hover:bg-indigo-600 text-white transition-colors focus:outline-none" data-src="${e.attachment_url}">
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
                                                <div class="flex items-center justify-between mt-1 text-[9px] text-slate-500">
                                                    <span class="audio-current-time">0:00</span>
                                                    <span class="audio-duration">0:00</span>
                                                </div>
                                            </div>
                                        </div>
                                        <audio class="hidden-audio-element hidden" src="${e.attachment_url}" preload="metadata"></audio>
                                    `;
                                } else {
                                    attachmentHtml = `
                                        <div class="mb-2 p-2 rounded-lg bg-black/5 flex items-center space-x-2 border border-black/10">
                                            <div class="p-2 rounded bg-indigo-500/10 text-indigo-200">
                                                ${ext === 'pdf' ? `
                                                    <svg class="w-6 h-6 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                                ` : `
                                                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                `}
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-semibold truncate text-gray-900">${e.attachment.split('/').pop()}</p>
                                                <p class="text-[10px] text-gray-500">Click to download</p>
                                            </div>
                                            <a href="${e.attachment_url}" download target="_blank" class="p-1.5 rounded-full hover:bg-black/10 text-current transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                            </a>
                                        </div>
                                    `;
                                }
                            }

                            tempDiv.innerHTML = `
                                <div class="flex justify-start mb-4 message-bubble-container" data-message-id="${e.id}" data-sender-id="${e.sender_id}">
                                    <div class="max-w-[85%] sm:max-w-[70%] md:max-w-[60%] flex flex-col">
                                        <div class="px-4 py-2 rounded-2xl shadow-sm relative bg-white text-gray-800 border border-gray-100 rounded-tl-none">
                                            ${groupSenderLabel}
                                            ${attachmentHtml}
                                            ${e.message ? `<p class="text-sm break-words whitespace-pre-wrap leading-relaxed message-text-content">${e.message}</p>` : ''}
                                            <div class="flex items-center justify-end space-x-1 mt-1 text-[10px] text-gray-400">
                                                <span>${e.formatted_time}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                            chatInner.appendChild(tempDiv.firstElementChild);
                            scrollToBottom();
                            initAudioPlayers();

                            // Mark message as seen
                            const seenUrl = isMsgGroup ? `/chat/group/${e.group_id}/seen` : `/chat/${e.sender_id}/seen`;
                            fetch(seenUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            });
                        } else {
                            // Increment unread count badge
                            const badge = document.getElementById(`unread-count-${typeKey}-${targetChatId}`);
                            if (badge) {
                                let currentCount = parseInt(badge.innerText) || 0;
                                badge.innerText = currentCount + 1;
                                badge.classList.remove('hidden');
                            }

                            // Mark as delivered (for direct messages only)
                            if (!isMsgGroup) {
                                fetch(`/chat/message/${e.id}/delivered`, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                    }
                                });
                            }
                        }
                    })
                    .listen('UserTyping', (e) => {
                        if (!isActiveGroup && activeContactId === e.sender_id) {
                            if (e.is_typing) {
                                typingIndicator.classList.remove('hidden');
                                typingIndicator.firstElementChild.innerText = 'Typing...';
                                scrollToBottom();
                            } else {
                                typingIndicator.classList.add('hidden');
                            }
                        }
                    })
                    .listen('MessageSeen', (e) => {
                        // If we are chatting with this user, update all sent messages checkmarks to blue seen
                        if (!isActiveGroup && activeContactId === e.viewer_id) {
                            document.querySelectorAll('.message-seen-status-container').forEach(container => {
                                container.innerHTML = `
                                    <svg class="w-4 h-4 text-sky-300 fill-current inline-block" viewBox="0 0 24 24">
                                        <path d="M0.75 12L7.25 18.5L21.75 4L20.34 2.59L7.25 15.68L2.16 10.59L0.75 12ZM7.25 15.68L12.5 10.43L11.09 9.02L7.25 12.86L6.5 12.11L5.09 13.52L7.25 15.68ZM14.66 9.02L13.25 10.43L18.5 15.68L23.25 10.93L21.84 9.52L18.5 12.86L14.66 9.02Z"/>
                                    </svg>
                                `;
                            });
                        }
                    })
                    .listen('MessageDelivered', (e) => {
                        if (!isActiveGroup && activeContactId === e.receiver_id) {
                            const container = document.querySelector(`.message-seen-status-container[data-message-id="${e.message_id}"]`);
                            if (container) {
                                container.innerHTML = `
                                    <svg class="w-4 h-4 text-slate-300 fill-current inline-block" viewBox="0 0 24 24">
                                        <path d="M0.75 12L7.25 18.5L21.75 4L20.34 2.59L7.25 15.68L2.16 10.59L0.75 12ZM7.25 15.68L12.5 10.43L11.09 9.02L7.25 12.86L6.5 12.11L5.09 13.52L7.25 15.68ZM14.66 9.02L13.25 10.43L18.5 15.68L23.25 10.93L21.84 9.52L18.5 12.86L14.66 9.02Z"/>
                                    </svg>
                                `;
                            }
                        }
                    })
                    .listen('MessageEdited', (e) => {
                        const container = document.querySelector(`.message-bubble-container[data-message-id="${e.message_id}"]`);
                        if (container) {
                            const textContent = container.querySelector('.message-text-content');
                            if (textContent) {
                                textContent.innerText = e.message;
                            }
                            
                            const bubble = container.querySelector('.bubble-content-wrapper');
                            let editedIndicator = bubble.querySelector('.edited-indicator');
                            if (!editedIndicator) {
                                const timeContainer = bubble.querySelector('.flex.items-center.justify-end');
                                editedIndicator = document.createElement('span');
                                editedIndicator.className = 'text-[9px] font-medium mr-1 opacity-75 edited-indicator';
                                editedIndicator.innerText = '(edited)';
                                timeContainer.insertBefore(editedIndicator, timeContainer.firstChild);
                            }
                        }
                    })
                    .listen('MessageDeleted', (e) => {
                        const container = document.querySelector(`.message-bubble-container[data-message-id="${e.message_id}"]`);
                        if (container) {
                            container.remove();
                        }
                    })
                    .listen('MessageReacted', (e) => {
                        fetch(`/chat/message/${e.message_id}/reactions`)
                            .then(res => res.json())
                            .then(data => {
                                if (data.success) {
                                    updateReactionsUI(e.message_id, data.reactions);
                                }
                            })
                            .catch(err => console.error('Error fetching reactions:', err));
                    });
            }

            // Sync user presence state on database via PresenceController
            function updateBackendStatus(isOnline) {
                fetch('{{ route("presence.status") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ is_online: isOnline })
                }).catch(err => console.error('Error heartbeating presence:', err));
            }

            // Periodically check/send heartbeat status to db
            updateBackendStatus(true);
            setInterval(() => updateBackendStatus(true), 60000); // Heartbeat every 1 minute

            // Update user indicators visually in sidebar
            function updateStatusIndicator(userId, isOnline) {
                const dot = document.getElementById(`status-dot-${userId}`);
                if (dot) {
                    if (isOnline) {
                        dot.classList.remove('bg-gray-400');
                        dot.classList.add('bg-emerald-500');
                    } else {
                        dot.classList.remove('bg-emerald-500');
                        dot.classList.add('bg-gray-400');
                    }
                }
                // If it's the current header contact
                if (activeContactId === userId) {
                    const headerDot = document.getElementById('header-status-dot');
                    const headerText = document.getElementById('header-status-text');
                    if (headerDot) {
                        if (isOnline) {
                            headerDot.classList.remove('bg-gray-400');
                            headerDot.classList.add('bg-emerald-500');
                            if (headerText) headerText.innerText = 'Online';
                        } else {
                            headerDot.classList.remove('bg-emerald-500');
                            headerDot.classList.add('bg-gray-400');
                            if (headerText) headerText.innerText = 'Offline';
                        }
                    }
                }
            }

            // Debounce function for searches
            function debounce(func, wait) {
                let timeout;
                return function(...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), wait);
                };
            }

            // Search user logic
            const performSearch = debounce(function() {
                const val = searchInput.value;
                fetch(`{{ route('dashboard') }}?search=${encodeURIComponent(val)}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.text())
                .then(html => {
                    contactsList.innerHTML = html;
                    // Rebind click events
                    bindContactClicks();
                    // Reapply online indicator highlights from current local presence cache
                    onlineUsers.forEach(userId => {
                        updateStatusIndicator(userId, true);
                    });
                })
                .catch(err => console.error('Error fetching search results:', err));
            }, 300);

            searchInput.addEventListener('input', performSearch);

            // Bind click listeners to contacts list
            function bindContactClicks() {
                document.querySelectorAll('.contact-item').forEach(item => {
                    item.addEventListener('click', function() {
                        const id = this.getAttribute('data-id');
                        const isGroup = this.getAttribute('data-is-group') === 'true';
                        openContactChat(id, isGroup);
                    });
                });
            }

            // Open chat logic
            function openContactChat(id, isGroup = false) {
                activeContactId = parseInt(id);
                isActiveGroup = isGroup;
                const typeKey = isGroup ? 'group' : 'user';
                
                // Highlight active list item
                document.querySelectorAll('.contact-item').forEach(el => {
                    el.classList.remove('bg-indigo-50/70', 'border-l-4', 'border-indigo-600');
                });
                const activeEl = document.getElementById(`chat-row-${typeKey}-${id}`);
                if (activeEl) {
                    activeEl.classList.add('bg-indigo-50/70', 'border-l-4', 'border-indigo-600');
                    
                    // Hide unread badge
                    const badge = activeEl.querySelector('.unread-badge');
                    if (badge) {
                        badge.classList.add('hidden');
                        badge.innerText = '0';
                    }
                }

                // Show active chat panel / hide empty state
                chatEmptyState.classList.add('hidden');
                chatActiveView.classList.remove('hidden');

                // Responsive layout logic: on mobile, hide sidebar panel, show chat panel
                if (window.innerWidth < 1024) {
                    sidebarPanel.classList.add('hidden');
                }
                chatPanel.classList.remove('hidden');

                // Load history via AJAX
                const fetchUrl = isGroup ? `/chat/group/${id}` : `/chat/${id}`;
                fetch(fetchUrl)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            chatHeader.innerHTML = data.header_html;
                            chatMessages.innerHTML = data.messages_html;
                            
                            if (!isGroup) {
                                // Re-check status indicator based on presence set
                                const isOnline = onlineUsers.has(activeContactId);
                                updateStatusIndicator(activeContactId, isOnline);

                                // Check blocking status
                                const messageInput = document.getElementById('message-input');
                                const sendBtn = document.getElementById('send-btn');
                                const attachmentBtn = document.getElementById('attachment-btn');
                                const recordAudioBtn = document.getElementById('record-audio-btn');

                                if (data.contact.is_blocked || data.contact.is_blocked_by) {
                                    messageInput.disabled = true;
                                    sendBtn.disabled = true;
                                    if (attachmentBtn) attachmentBtn.disabled = true;
                                    if (recordAudioBtn) recordAudioBtn.disabled = true;

                                    if (data.contact.is_blocked) {
                                        messageInput.placeholder = "You have blocked this contact. Unblock to message.";
                                    } else {
                                        messageInput.placeholder = "This contact has blocked you. Messages cannot be sent.";
                                    }
                                    
                                    // Add visual disabled styles
                                    messageInput.classList.add('bg-slate-100', 'cursor-not-allowed');
                                    sendBtn.classList.add('opacity-50', 'cursor-not-allowed');
                                    if (attachmentBtn) attachmentBtn.classList.add('opacity-50', 'cursor-not-allowed');
                                    if (recordAudioBtn) recordAudioBtn.classList.add('opacity-50', 'cursor-not-allowed');
                                } else {
                                    messageInput.disabled = false;
                                    sendBtn.disabled = false;
                                    if (attachmentBtn) attachmentBtn.disabled = false;
                                    if (recordAudioBtn) recordAudioBtn.disabled = false;
                                    messageInput.placeholder = "Type a message...";
                                    
                                    // Remove visual disabled styles
                                    messageInput.classList.remove('bg-slate-100', 'cursor-not-allowed');
                                    sendBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                                    if (attachmentBtn) attachmentBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                                    if (recordAudioBtn) recordAudioBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                                }
                            } else {
                                // Group chat: ensure input is enabled
                                const messageInput = document.getElementById('message-input');
                                const sendBtn = document.getElementById('send-btn');
                                const attachmentBtn = document.getElementById('attachment-btn');
                                const recordAudioBtn = document.getElementById('record-audio-btn');
                                
                                if (messageInput) {
                                    messageInput.disabled = false;
                                    messageInput.placeholder = "Type a message...";
                                    messageInput.classList.remove('bg-slate-100', 'cursor-not-allowed');
                                }
                                if (sendBtn) {
                                    sendBtn.disabled = false;
                                    sendBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                                }
                                if (attachmentBtn) {
                                    attachmentBtn.disabled = false;
                                    attachmentBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                                }
                                if (recordAudioBtn) {
                                    recordAudioBtn.disabled = false;
                                    recordAudioBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                                }

                                // Hide typing indicator for group chat
                                typingIndicator.classList.add('hidden');
                            }

                            scrollToBottom();
                            initAudioPlayers();
                            messageInput.focus();

                            // Rebind back-to-list button
                            const backBtn = document.getElementById('back-to-list-btn');
                            if (backBtn) {
                                backBtn.addEventListener('click', function() {
                                    // Responsive mobile reset
                                    if (window.innerWidth < 1024) {
                                        chatPanel.classList.add('hidden');
                                    }
                                    sidebarPanel.classList.remove('hidden');

                                    // Desktop reset: hide active chat and show empty state
                                    chatActiveView.classList.add('hidden');
                                    chatEmptyState.classList.remove('hidden');

                                    // Remove sidebar selection styling highlights
                                    document.querySelectorAll('.contact-item').forEach(el => {
                                        el.classList.remove('bg-indigo-50/70', 'border-l-4', 'border-indigo-600');
                                    });

                                    activeContactId = null;
                                    isActiveGroup = false;
                                });
                            }
                        }
                    })
                    .catch(err => console.error('Error opening chat:', err));
            }

            bindContactClicks();

            // Attachment inputs handling
            attachmentBtn.addEventListener('click', () => attachmentInput.click());

            attachmentInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    const extension = file.name.split('.').pop().toLowerCase();
                    const allowedExtensions = ['jpg', 'png', 'pdf', 'webm', 'mp3', 'wav', 'ogg', 'm4a', 'mp4'];
                    
                    if (!allowedExtensions.includes(extension)) {
                        alert('Only JPG, PNG, PDF, and audio/video files are allowed.');
                        this.value = '';
                        return;
                    }

                    if (file.size > 5 * 1024 * 1024) { // 5MB
                        alert('Maximum file size allowed is 5MB.');
                        this.value = '';
                        return;
                    }

                    // Show badge
                    fileName.innerText = file.name;
                    fileBadge.classList.remove('hidden');
                }
            });

            removeFileBtn.addEventListener('click', function() {
                attachmentInput.value = '';
                fileBadge.classList.add('hidden');
            });

            // Sending Typing state broadcast
            messageInput.addEventListener('input', function() {
                if (!activeContactId || isActiveGroup) return;

                if (!isTypingState) {
                    isTypingState = true;
                    sendTypingBroadcast(true);
                }

                clearTimeout(typingTimeout);
                typingTimeout = setTimeout(() => {
                    isTypingState = false;
                    sendTypingBroadcast(false);
                }, 2000); // Typing disappears after 2 seconds
            });

            // Prevent typing broadcast for group chats to keep traffic minimal
            function sendTypingBroadcast(isTyping) {
                if (isActiveGroup) return;
                fetch(`/chat/${activeContactId}/typing`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ is_typing: isTyping })
                });
            }

            // Submit message form
            chatForm.addEventListener('submit', function(e) {
                e.preventDefault();
                if (!activeContactId) return;

                const textVal = messageInput.value.trim();
                const hasFile = attachmentInput.files.length > 0;

                if (!textVal && !hasFile) return;

                const formData = new FormData(this);

                // Disable submit button temporarily
                const sendBtn = document.getElementById('send-btn');
                sendBtn.disabled = true;
                sendBtn.classList.add('opacity-50');

                const sendUrl = isActiveGroup ? `/chat/group/${activeContactId}/send` : `/chat/${activeContactId}/send`;
                const typeKey = isActiveGroup ? 'group' : 'user';

                fetch(sendUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    sendBtn.disabled = false;
                    sendBtn.classList.remove('opacity-50');

                    if (data.success) {
                        // Append message
                        const chatInner = document.getElementById('chat-messages-inner');
                        
                        const emptyPlaceholder = document.getElementById('empty-messages-placeholder');
                        if (emptyPlaceholder) {
                            emptyPlaceholder.remove();
                        }

                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = data.message_html;
                        chatInner.appendChild(tempDiv.firstElementChild);

                        // Clear inputs
                        messageInput.value = '';
                        attachmentInput.value = '';
                        fileBadge.classList.add('hidden');

                        scrollToBottom();
                        initAudioPlayers();

                        // Cancel typing timer state immediately
                        if (!isActiveGroup) {
                            isTypingState = false;
                            sendTypingBroadcast(false);
                        }
                        
                        // Update sidebar preview
                        const lastMsgPreview = document.getElementById(`last-msg-${typeKey}-${activeContactId}`);
                        const lastMsgTime = document.getElementById(`last-time-${typeKey}-${activeContactId}`);
                        if (lastMsgPreview) {
                            if (data.message.attachment) {
                                lastMsgPreview.innerHTML = `<span class="flex items-center text-indigo-500 font-medium"><svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>File Attachment</span>`;
                            } else {
                                lastMsgPreview.innerHTML = isActiveGroup 
                                    ? `<span class="font-semibold text-slate-700">You:</span> ${data.message.message}`
                                    : data.message.message;
                            }
                        }
                        if (lastMsgTime) {
                            lastMsgTime.innerText = 'Just now';
                        }
                        
                        // Move contact row to top
                        const contactRow = document.getElementById(`chat-row-${typeKey}-${activeContactId}`);
                        if (contactRow && contactsList) {
                            contactsList.prepend(contactRow);
                        }
                    } else {
                        alert('Validation Error: ' + JSON.stringify(data.errors));
                    }
                })
                .catch(err => {
                    sendBtn.disabled = false;
                    sendBtn.classList.remove('opacity-50');
                    console.error('Error sending message:', err);
                });
            });

            // Handle browser unload / visibility change to toggle presence to offline
            window.addEventListener('beforeunload', function() {
                // Heartbeat offline
                navigator.sendBeacon('{{ route("presence.status") }}', JSON.stringify({
                    is_online: false,
                    _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }));
            });
        });
    </script>
    @endpush
</x-app-layout>
