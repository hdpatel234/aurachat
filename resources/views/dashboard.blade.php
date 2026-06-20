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

        /* Search highlights */
        @keyframes pulse-highlight {
            0% { box-shadow: 0 0 0 0px rgba(99, 102, 241, 0.6); transform: scale(1); }
            30% { box-shadow: 0 0 0 8px rgba(99, 102, 241, 0.4); transform: scale(1.02); }
            70% { box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2); transform: scale(1.01); }
            100% { box-shadow: 0 0 0 0px rgba(99, 102, 241, 0); transform: scale(1); }
        }
        .message-highlight-flash {
            animation: pulse-highlight 2s ease-in-out;
            border-color: rgb(99, 102, 241) !important;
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
                                   class="w-full pl-9 pr-10 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors" 
                                   placeholder="Search chats...">
                            <button id="open-advanced-search-btn" type="button" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-indigo-600 focus:outline-none transition-colors duration-150" title="Advanced Search (Ctrl+Shift+F)">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                                </svg>
                            </button>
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

                        <!-- Main Chat View + Summary Sidebar Container -->
                        <div class="flex-1 flex overflow-hidden min-h-0 relative">
                            <!-- Left: Messages Frame -->
                            <div class="flex-1 flex flex-col min-h-0 bg-slate-100 border-r border-slate-200/60">
                                <!-- Chat Messages Screen -->
                                <div id="chat-messages" class="flex-1 overflow-y-auto bg-slate-100 min-h-0 relative">
                                    <!-- Populated via AJAX -->
                                </div>

                                <!-- Typing Indicator Banner -->
                                <div id="typing-indicator" class="h-6 px-6 text-xs text-indigo-600 font-semibold bg-slate-100 flex items-center hidden flex-shrink-0 animate-pulse">
                                    <span>Typing...</span>
                                </div>

                                <!-- Upload Progress Area -->
                                <div id="upload-progress-container" class="hidden px-4 py-2 border-t border-slate-200/60 bg-white space-y-1 flex-shrink-0">
                                    <div class="flex items-center justify-between text-xs text-slate-600 font-semibold">
                                        <span class="truncate flex-1 text-slate-500" id="upload-file-name">Uploading...</span>
                                        <span class="ml-2 flex-shrink-0 text-indigo-650 text-indigo-600" id="upload-percentage">0%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                        <div id="upload-progress-bar" class="bg-indigo-500 h-full w-0 transition-all duration-150"></div>
                                    </div>
                                </div>

                                <!-- Form Bottom Section -->
                                <form id="chat-form" class="border-t border-slate-200/60 bg-white px-4 py-3 flex items-center space-x-3 flex-shrink-0 z-10" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="attachment_id" id="attachment-id-input" value="">
                                    <!-- Attachment Trigger -->
                                    <div class="relative">
                                        <input type="file" id="attachment-input" name="attachment" class="hidden" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.zip,.mp4,.webm,.mov,.avi,.mkv">
                                        <button type="button" id="attachment-btn" class="p-2 rounded-xl text-slate-400 hover:text-indigo-600 hover:bg-slate-50 focus:outline-none transition-colors duration-150" title="Attach Files (Max 20MB)">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <!-- Poll Trigger -->
                                    <div class="relative" id="create-poll-btn-container" style="display: none;">
                                        <button type="button" id="create-poll-btn" class="p-2 rounded-xl text-slate-400 hover:text-indigo-600 hover:bg-slate-50 focus:outline-none transition-colors duration-150" title="Create Poll">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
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
                                     <div id="file-badge" class="hidden flex items-center space-x-2 px-3 py-1.5 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-semibold max-w-[200px]">
                                         <div id="file-preview-thumbnail" class="w-6 h-6 rounded overflow-hidden bg-slate-200 hidden flex-shrink-0 flex items-center justify-center"></div>
                                         <span id="file-name" class="truncate flex-1">file.pdf</span>
                                         <button type="button" id="remove-file-btn" class="text-indigo-400 hover:text-indigo-700 focus:outline-none flex-shrink-0">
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

                            <!-- Right: Collapsible Summary Sidebar -->
                            <div id="summary-sidebar" class="w-80 bg-white border-l border-slate-200/60 flex flex-col h-full flex-shrink-0 hidden transition-all duration-300">
                                <!-- Sidebar Header -->
                                <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                                    <h3 class="text-sm font-bold text-slate-800 flex items-center select-none">
                                        <svg class="w-4.5 h-4.5 text-indigo-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        Conversation Summary
                                    </h3>
                                    <button id="close-summary-sidebar-btn" type="button" class="p-1 rounded-lg text-slate-400 hover:bg-slate-150 hover:text-slate-600 transition-colors">
                                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                                <!-- Summary Body -->
                                <div id="summary-sidebar-body" class="flex-1 overflow-y-auto p-4 space-y-4 text-xs text-slate-600">
                                    <!-- Populated via JS -->
                                </div>
                                <!-- Sidebar Actions -->
                                <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex flex-col space-y-2 flex-shrink-0">
                                    <button type="button" id="generate-summary-btn" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-sm transition-all hover:shadow-indigo-100 text-xs flex items-center justify-center space-x-1">
                                        <svg class="w-4.5 h-4.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.283 8H18v3zM4 9h3v3M4 9V6a8.001 8.001 0 0115.356-2H21"></path>
                                        </svg>
                                        <span>Generate Summary</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Right: Collapsible Memory Sidebar -->
                            <div id="memory-sidebar" class="w-80 bg-white border-l border-slate-200/60 flex flex-col h-full flex-shrink-0 hidden transition-all duration-300">
                                <!-- Sidebar Header -->
                                <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50 flex-shrink-0">
                                    <h3 class="text-sm font-bold text-slate-800 flex items-center select-none">
                                        <svg class="w-4.5 h-4.5 text-indigo-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                        </svg>
                                        Conversation Memory
                                    </h3>
                                    <button id="close-memory-sidebar-btn" type="button" class="p-1 rounded-lg text-slate-400 hover:bg-slate-150 hover:text-slate-600 transition-colors">
                                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>

                                <!-- Sidebar Navigation Tabs -->
                                <div class="flex border-b border-slate-100 text-xs font-semibold flex-shrink-0 bg-slate-50/20">
                                    <button type="button" id="memory-tab-list-btn" class="flex-1 py-2.5 text-center border-b-2 border-indigo-600 text-indigo-600 transition-all font-bold">
                                        Stored Knowledge
                                    </button>
                                    <button type="button" id="memory-tab-ask-btn" class="flex-1 py-2.5 text-center border-b-2 border-transparent text-slate-500 hover:text-slate-700 transition-all">
                                        Ask AI
                                    </button>
                                </div>

                                <!-- Tab 1: Stored Knowledge List -->
                                <div id="memory-tab-list-content" class="flex-1 flex flex-col min-h-0 overflow-hidden">
                                    <!-- Search & Category Filters -->
                                    <div class="p-3 border-b border-slate-100 bg-slate-50/30 flex flex-col space-y-2 flex-shrink-0">
                                        <input type="text" id="memory-search-input" class="w-full px-3 py-1.5 text-xs bg-white border border-slate-200 rounded-xl focus:border-indigo-500 focus:outline-none" placeholder="Search memories...">
                                        <select id="memory-category-filter" class="w-full px-2 py-1.5 text-xs bg-white border border-slate-200 rounded-xl focus:border-indigo-500 focus:outline-none">
                                            <option value="all">All Categories</option>
                                            <option value="decision">Decisions</option>
                                            <option value="project">Project Details</option>
                                            <option value="deployment">Deployments</option>
                                            <option value="bug">Bugs & Fixes</option>
                                            <option value="meeting">Meetings</option>
                                            <option value="task">Tasks</option>
                                        </select>
                                    </div>

                                    <!-- Memory List Scroll Area -->
                                    <div id="memory-list-container" class="flex-1 overflow-y-auto p-4 space-y-3">
                                        <!-- Populated via Javascript -->
                                        <div class="text-center py-6 text-slate-400">Loading memories...</div>
                                    </div>
                                </div>

                                <!-- Tab 2: Ask AI Q&A -->
                                <div id="memory-tab-ask-content" class="flex-1 flex flex-col min-h-0 overflow-hidden hidden">
                                    <div class="p-4 flex-1 flex flex-col min-h-0 space-y-4">
                                        <!-- Question Input -->
                                        <div class="flex flex-col space-y-2 flex-shrink-0">
                                            <label for="memory-ask-input" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Ask a question about this chat</label>
                                            <textarea id="memory-ask-input" rows="3" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:outline-none placeholder-slate-400" placeholder="e.g. What did Haresh decide about payment integration?"></textarea>
                                            <button type="button" id="submit-memory-ask-btn" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-sm transition-all hover:shadow-indigo-100 text-xs flex items-center justify-center space-x-1.5">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                </svg>
                                                <span>Ask AI</span>
                                            </button>
                                        </div>

                                        <!-- Answer Viewport -->
                                        <div class="flex-1 flex flex-col min-h-0 border border-slate-100 rounded-xl bg-slate-50/30 overflow-hidden">
                                            <div class="px-3 py-2 border-b border-slate-100 bg-slate-50/50 flex-shrink-0">
                                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">AI Answer</span>
                                            </div>
                                            <div id="memory-ask-answer-body" class="flex-1 overflow-y-auto p-3 text-xs text-slate-600 whitespace-pre-wrap leading-relaxed select-text">
                                                <div class="text-center py-6 text-slate-400">Ask a question above. Nexora will synthesize an answer using stored memories.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Advanced Search Modal -->
    <div id="advanced-search-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden">
        <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl border border-slate-100 overflow-hidden transform transition-all duration-300 scale-95 opacity-0 flex flex-col max-h-[90vh]" id="advanced-search-modal-content">
            <!-- Modal Header -->
            <div class="p-5 border-b border-slate-100 flex items-center justify-between flex-shrink-0">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <h3 class="text-base font-bold text-slate-800">Advanced Search</h3>
                </div>
                <button id="close-advanced-search-modal" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Modal Body (Scrollable) -->
            <div class="flex-1 overflow-y-auto p-6 space-y-5">
                <!-- Search bar & Submit -->
                <form id="advanced-search-form" class="space-y-4">
                    <div class="flex items-center space-x-2">
                        <div class="relative flex-1">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </span>
                            <input type="text" 
                                   id="adv-search-query" 
                                   class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors" 
                                   placeholder="Search for messages, users, or groups..."
                                   autocomplete="off">
                        </div>
                        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white font-semibold rounded-xl text-sm shadow-sm hover:shadow transition-all duration-150 flex items-center space-x-1">
                            <span>Search</span>
                        </button>
                    </div>

                    <!-- Filters Toggle -->
                    <div class="border border-slate-100 rounded-2xl p-4 bg-slate-50/50 space-y-3">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                                </svg>
                                Search Filters
                            </h4>
                            <button type="button" id="clear-search-filters" class="text-[10px] font-semibold text-slate-400 hover:text-indigo-600 transition-colors">Clear Filters</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <!-- Sender Select -->
                            <div>
                                <label for="adv-search-sender" class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Sender</label>
                                <select id="adv-search-sender" class="w-full px-3 py-2 text-xs bg-white border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors focus:outline-none">
                                    <option value="">Any Sender</option>
                                    <option value="{{ auth()->id() }}">Me (You)</option>
                                    @foreach($contacts as $chat)
                                        @if(!($chat->is_group ?? false))
                                            <option value="{{ $chat->id }}">{{ $chat->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <!-- Conversation Select -->
                            <div>
                                <label for="adv-search-conversation" class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Conversation</label>
                                <select id="adv-search-conversation" class="w-full px-3 py-2 text-xs bg-white border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors focus:outline-none">
                                    <option value="">Any Conversation</option>
                                    @foreach($contacts as $chat)
                                        @if($chat->is_group ?? false)
                                            <option value="{{ $chat->id }}" data-type="group">Group: {{ $chat->name }}</option>
                                        @else
                                            <option value="{{ $chat->id }}" data-type="direct">Direct: {{ $chat->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <!-- Date Range -->
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Date Range</label>
                                <div class="flex items-center space-x-1.5">
                                    <input type="date" id="adv-search-start-date" class="w-full px-2 py-1.5 text-xs bg-white border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                    <span class="text-slate-400 text-xs">to</span>
                                    <input type="date" id="adv-search-end-date" class="w-full px-2 py-1.5 text-xs bg-white border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Tabs -->
                <div class="border-b border-slate-100 flex items-center space-x-6 flex-shrink-0" id="adv-search-tabs">
                    <button class="adv-search-tab border-b-2 border-indigo-600 pb-2.5 text-sm font-bold text-indigo-600 flex items-center space-x-1.5 focus:outline-none" data-tab="messages">
                        <span>Messages</span>
                        <span class="px-1.5 py-0.5 text-[10px] bg-indigo-50 text-indigo-600 rounded-full font-bold hidden" id="adv-count-messages">0</span>
                    </button>
                    <button class="adv-search-tab border-b-2 border-transparent pb-2.5 text-sm font-semibold text-slate-500 hover:text-slate-700 flex items-center space-x-1.5 focus:outline-none" data-tab="users">
                        <span>People</span>
                        <span class="px-1.5 py-0.5 text-[10px] bg-slate-100 text-slate-600 rounded-full font-bold hidden" id="adv-count-users">0</span>
                    </button>
                    <button class="adv-search-tab border-b-2 border-transparent pb-2.5 text-sm font-semibold text-slate-500 hover:text-slate-700 flex items-center space-x-1.5 focus:outline-none" data-tab="groups">
                        <span>Groups</span>
                        <span class="px-1.5 py-0.5 text-[10px] bg-slate-100 text-slate-600 rounded-full font-bold hidden" id="adv-count-groups">0</span>
                    </button>
                </div>

                <!-- Results list -->
                <div id="adv-search-results" class="space-y-3 min-h-[150px]">
                    <div class="text-center py-10 text-slate-400 text-sm">Enter a search query above to begin.</div>
                </div>
            </div>

            <!-- Modal Footer (Pagination for Messages) -->
            <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between flex-shrink-0 hidden" id="adv-search-pagination">
                <span class="text-xs text-slate-500" id="adv-pagination-info">Showing page 1 of 1</span>
                <div class="flex items-center space-x-2">
                    <button type="button" id="adv-prev-page-btn" class="px-3 py-1.5 text-xs font-semibold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors" disabled>Previous</button>
                    <button type="button" id="adv-next-page-btn" class="px-3 py-1.5 text-xs font-semibold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors" disabled>Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tasks Modal -->
    <div id="tasks-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden">
        <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl border border-slate-100 overflow-hidden transform transition-all duration-300 scale-95 opacity-0 flex flex-col max-h-[90vh]" id="tasks-modal-content">
            <!-- Modal Header -->
            <div class="p-5 border-b border-slate-100 flex items-center justify-between flex-shrink-0">
                <div class="flex items-center space-x-2">
                    <svg class="w-5.5 h-5.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                    <h3 class="text-base font-bold text-slate-800" id="tasks-modal-title">Tasks</h3>
                </div>
                <button id="close-tasks-modal" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Tasks List View -->
            <div id="tasks-list-view" class="flex-1 flex flex-col overflow-hidden">
                <!-- Toolbar -->
                <div class="p-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between flex-shrink-0">
                    <div class="flex items-center space-x-1.5 sm:space-x-2">
                        <button type="button" class="task-filter-btn px-3 py-1.5 text-xs font-semibold rounded-lg bg-indigo-600 text-white shadow-sm" data-filter="all">All</button>
                        <button type="button" class="task-filter-btn px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50" data-filter="pending">Pending</button>
                        <button type="button" class="task-filter-btn px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50" data-filter="in_progress">In Progress</button>
                        <button type="button" class="task-filter-btn px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50" data-filter="completed">Completed</button>
                    </div>
                    <button type="button" id="task-add-new-btn" class="px-3 py-1.5 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-sm transition-all hover:shadow-indigo-100 flex items-center space-x-1.5 whitespace-nowrap">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Add Task</span>
                    </button>
                </div>

                <!-- Tasks List Scroll Area -->
                <div id="tasks-list-container" class="flex-1 overflow-y-auto p-5 space-y-3.5 bg-slate-50/50">
                    <!-- Tasks items will be rendered here dynamically -->
                </div>
            </div>

            <!-- Task Form View (Hidden by default) -->
            <form id="task-form-view" class="flex-1 flex flex-col overflow-hidden hidden" novalidate>
                <input type="hidden" id="task-form-id">
                <input type="hidden" id="task-form-message-id">
                <div class="flex-1 overflow-y-auto p-5 space-y-4">
                    <!-- Title -->
                    <div class="space-y-1.5">
                        <label for="task-title" class="text-xs font-bold text-slate-700 uppercase tracking-wider">Task Title *</label>
                        <input type="text" id="task-title" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all placeholder-slate-400" placeholder="e.g. Deploy project">
                        <span class="text-[10px] text-red-500 hidden" id="task-title-error">Title is required.</span>
                    </div>

                    <!-- Description -->
                    <div class="space-y-1.5">
                        <label for="task-description" class="text-xs font-bold text-slate-700 uppercase tracking-wider">Description</label>
                        <textarea id="task-description" rows="3" class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all placeholder-slate-400" placeholder="Add description details..."></textarea>
                    </div>

                    <!-- Row: Assignee & Deadline -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="task-assignee" class="text-xs font-bold text-slate-700 uppercase tracking-wider">Assign Member</label>
                            <select id="task-assignee" class="w-full px-3 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 transition-all">
                                <option value="">Unassigned</option>
                                <!-- Populated dynamically -->
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label for="task-deadline" class="text-xs font-bold text-slate-700 uppercase tracking-wider">Deadline</label>
                            <input type="date" id="task-deadline" class="w-full px-3 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 transition-all">
                        </div>
                    </div>

                    <!-- Row: Priority & Status -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="task-priority" class="text-xs font-bold text-slate-700 uppercase tracking-wider">Priority</label>
                            <select id="task-priority" class="w-full px-3 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 transition-all">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label for="task-status" class="text-xs font-bold text-slate-700 uppercase tracking-wider">Status</label>
                            <select id="task-status" class="w-full px-3 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 transition-all">
                                <option value="pending" selected>Pending</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Form Footer -->
                <div class="p-4 border-t border-slate-100 flex items-center justify-between flex-shrink-0 bg-slate-50">
                    <button type="button" id="task-form-delete-btn" class="px-4 py-2 text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 active:scale-95 rounded-xl transition-all hidden">
                        Delete Task
                    </button>
                    <div class="flex items-center space-x-2 ml-auto">
                        <button type="button" id="task-form-cancel-btn" class="px-4 py-2 text-xs font-bold text-slate-500 hover:text-slate-700 bg-white border border-slate-200 rounded-xl active:scale-95 transition-all">
                            Cancel
                        </button>
                        <button type="submit" id="task-form-submit-btn" class="px-4 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl active:scale-95 transition-all shadow-sm">
                            Save Task
                        </button>
                    </div>
                </div>
            </form>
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

    <!-- Create Poll Modal -->
    <div id="create-poll-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl border border-slate-100 overflow-hidden transform transition-all duration-300 scale-95 opacity-0 flex flex-col max-h-[90vh]" id="create-poll-modal-content">
            <!-- Header -->
            <div class="p-6 border-b border-slate-100 flex items-center justify-between flex-shrink-0">
                <div class="flex items-center space-x-2">
                    <svg class="w-5.5 h-5.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <h3 class="text-base font-bold text-slate-800">Create Poll</h3>
                </div>
                <button id="close-create-poll-modal" type="button" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Body -->
            <form id="create-poll-form" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                <div class="flex-1 overflow-y-auto p-6 space-y-4">
                    <!-- Question -->
                    <div class="space-y-1.5">
                        <label for="poll-question-input" class="text-xs font-bold text-slate-700 uppercase tracking-wider block">Question *</label>
                        <input type="text" id="poll-question-input" name="question" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all placeholder-slate-400" placeholder="e.g. Which deployment time is better?">
                    </div>

                    <!-- Options -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-700 uppercase tracking-wider block">Options *</label>
                        <div id="poll-options-container" class="space-y-2">
                            <div class="flex items-center space-x-2 option-input-wrapper">
                                <input type="text" name="options[]" required class="flex-1 px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all placeholder-slate-400" placeholder="Option 1">
                                <div class="w-8 h-8 flex-shrink-0"></div>
                            </div>
                            <div class="flex items-center space-x-2 option-input-wrapper">
                                <input type="text" name="options[]" required class="flex-1 px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all placeholder-slate-400" placeholder="Option 2">
                                <div class="w-8 h-8 flex-shrink-0"></div>
                            </div>
                        </div>
                        <button type="button" id="add-poll-option-btn" class="mt-1.5 px-3 py-1.5 text-xs font-bold text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition-all flex items-center space-x-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span>Add Option</span>
                        </button>
                    </div>

                    <!-- Expiration DateTime -->
                    <div class="space-y-1.5">
                        <label for="poll-expires-at-input" class="text-xs font-bold text-slate-700 uppercase tracking-wider block">Expiration Date & Time (Optional)</label>
                        <input type="datetime-local" id="poll-expires-at-input" name="expires_at" class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-slate-700">
                    </div>

                    <!-- Anonymous Toggle -->
                    <div class="flex items-center space-x-3 py-1">
                        <input type="checkbox" id="poll-is-anonymous-input" name="is_anonymous" value="1" class="w-4.5 h-4.5 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500 transition-colors">
                        <label for="poll-is-anonymous-input" class="text-xs font-bold text-slate-700 uppercase tracking-wider cursor-pointer select-none">Anonymous Voting</label>
                    </div>
                </div>

                <!-- Footer -->
                <div class="p-4 border-t border-slate-100 flex items-center justify-end space-x-2 flex-shrink-0 bg-slate-50">
                    <button type="button" id="cancel-create-poll-btn" class="px-4 py-2 text-xs font-bold text-slate-500 hover:text-slate-700 bg-white border border-slate-200 rounded-xl active:scale-95 transition-all">
                        Cancel
                    </button>
                    <button type="submit" id="submit-create-poll-btn" class="px-4 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl active:scale-95 transition-all shadow-sm">
                        Create Poll
                    </button>
                </div>
            </form>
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

            // Poll Modal elements
            const createPollBtn = document.getElementById('create-poll-btn');
            const createPollModal = document.getElementById('create-poll-modal');
            const createPollModalContent = document.getElementById('create-poll-modal-content');
            const closeCreatePollModalBtn = document.getElementById('close-create-poll-modal');
            const cancelCreatePollBtn = document.getElementById('cancel-create-poll-btn');
            const createPollForm = document.getElementById('create-poll-form');
            const addPollOptionBtn = document.getElementById('add-poll-option-btn');
            const pollOptionsContainer = document.getElementById('poll-options-container');

            // Memory Sidebar DOM elements
            const memorySidebar = document.getElementById('memory-sidebar');
            const closeMemorySidebarBtn = document.getElementById('close-memory-sidebar-btn');
            const memoryTabListBtn = document.getElementById('memory-tab-list-btn');
            const memoryTabAskBtn = document.getElementById('memory-tab-ask-btn');
            const memoryTabListContent = document.getElementById('memory-tab-list-content');
            const memoryTabAskContent = document.getElementById('memory-tab-ask-content');
            const memorySearchInput = document.getElementById('memory-search-input');
            const memoryCategoryFilter = document.getElementById('memory-category-filter');
            const memoryListContainer = document.getElementById('memory-list-container');
            const memoryAskInput = document.getElementById('memory-ask-input');
            const submitMemoryAskBtn = document.getElementById('submit-memory-ask-btn');
            const memoryAskAnswerBody = document.getElementById('memory-ask-answer-body');
            const summarySidebar = document.getElementById('summary-sidebar');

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
                                    
                                    const avatarWrapper = document.createElement('div');
                                    avatarWrapper.className = 'relative';

                                    const avatar = document.createElement('img');
                                    avatar.className = 'w-8 h-8 rounded-full object-cover ring-1 ring-slate-100';
                                    avatar.src = member.avatar_url;
                                    avatarWrapper.appendChild(avatar);

                                    // Add online indicator dot
                                    const isOnline = (member.id === myId || onlineUsers.has(member.id) || member.is_online);
                                    const statusDot = document.createElement('span');
                                    statusDot.id = `group-member-dot-${member.id}`;
                                    statusDot.className = `absolute bottom-0 right-0 block h-2.5 w-2.5 rounded-full ring-2 ring-white ${isOnline ? 'bg-emerald-500' : 'bg-gray-400'}`;
                                    avatarWrapper.appendChild(statusDot);
                                    
                                    const nameSpan = document.createElement('span');
                                    nameSpan.className = 'text-xs font-semibold text-slate-700';
                                    nameSpan.innerText = member.name;

                                    leftDiv.appendChild(avatarWrapper);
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

            function escapeHtml(text) {
                return text
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;");
            }

            function createTempMessageHtml(tempId, messageText, fileName = null) {
                const now = new Date();
                let hours = now.getHours();
                const minutes = now.getMinutes().toString().padStart(2, '0');
                const ampm = hours >= 12 ? 'PM' : 'AM';
                hours = hours % 12;
                hours = hours ? hours : 12;
                const formattedTime = `${hours}:${minutes} ${ampm}`;

                let attachmentHtml = '';
                if (fileName) {
                    attachmentHtml = `
                        <div class="mb-2 p-2 rounded-lg bg-black/5 flex items-center space-x-2 border border-black/10">
                            <div class="p-2 rounded bg-indigo-500/10 text-indigo-200">
                                <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold truncate text-white">${fileName}</p>
                                <p class="text-[10px] text-indigo-200">Uploading...</p>
                            </div>
                        </div>
                    `;
                }

                return `
                    <div class="flex justify-end mb-4 message-bubble-container opacity-70" data-message-id="${tempId}">
                        <div class="max-w-[85%] sm:max-w-[70%] md:max-w-[60%] flex flex-col">
                            <div class="flex flex-row-reverse items-center group">
                                <div class="px-4 py-2 rounded-2xl shadow-sm relative bubble-content-wrapper bg-indigo-600 text-white rounded-tr-none">
                                    ${attachmentHtml}
                                    ${messageText ? `<p class="text-sm break-words whitespace-pre-wrap leading-relaxed message-text-content">${escapeHtml(messageText)}</p>` : ''}
                                    <div class="flex items-center justify-end space-x-1 mt-1 text-[10px] text-indigo-200">
                                        <span>${formattedTime}</span>
                                        <span class="message-seen-status-container inline-flex items-center" data-message-id="${tempId}">
                                            <svg class="w-3.5 h-3.5 text-indigo-300 inline-block animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }

            const myId = {{ auth()->id() }};
            const activeTypers = {};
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

                    const convertTaskBtn = e.target.closest('.convert-to-task-btn');
                    if (convertTaskBtn) {
                        const dropdown = convertTaskBtn.closest('.msg-options-dropdown');
                        dropdown.classList.add('hidden');
                        
                        const container = convertTaskBtn.closest('.message-bubble-container');
                        const messageId = container.dataset.messageId;
                        const textContent = container.querySelector('.message-text-content');
                        const messageText = textContent ? textContent.innerText.trim() : '';
                        
                        convertMessageToTask(messageId, messageText);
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

                // Listen to presence status updates
                window.Echo.private('presence.status')
                    .listen('UserPresenceChanged', (e) => {
                        if (e.is_online) {
                            onlineUsers.add(e.user_id);
                            updateStatusIndicator(e.user_id, true);
                        } else {
                            onlineUsers.delete(e.user_id);
                            updateStatusIndicator(e.user_id, false);
                        }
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
                            if (e.attachment_relation) {
                                const rel = e.attachment_relation;
                                const ext = rel.file_name.split('.').pop().toLowerCase();
                                const isAudio = rel.file_type.includes('audio');
                                const isVideo = rel.file_type.includes('video');
                                const isImage = rel.file_type.includes('image');
                                
                                if (isAudio) {
                                    attachmentHtml = `
                                        <div class="my-1.5 p-2.5 rounded-xl flex items-center space-x-3 bg-slate-50 border border-slate-100 min-w-[240px] md:min-w-[280px]">
                                            <button type="button" class="play-audio-btn w-9 h-9 rounded-full flex items-center justify-center bg-indigo-500 hover:bg-indigo-600 text-white transition-colors focus:outline-none" data-src="${rel.url}">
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
                                        <audio class="hidden-audio-element hidden" src="${rel.url}" preload="metadata"></audio>
                                    `;
                                } else if (isImage) {
                                    attachmentHtml = `
                                        <div class="my-1.5 overflow-hidden rounded-xl border border-black/10 max-w-[200px] sm:max-w-[240px] cursor-zoom-in group-img-preview relative bg-slate-900/5">
                                            <img src="${rel.url}" 
                                                 alt="Image attachment" 
                                                 class="w-full h-auto object-cover max-h-[180px] hover:scale-105 transition-transform duration-200 image-lightbox-trigger"
                                                 data-src="${rel.url}" />
                                            <div class="absolute inset-0 bg-black/0 transition-colors duration-150 flex items-center justify-center pointer-events-none img-preview-overlay">
                                                <svg class="w-8 h-8 text-white opacity-0 transition-opacity duration-150 img-preview-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    `;
                                } else if (isVideo) {
                                    attachmentHtml = `
                                        <div class="my-1.5 overflow-hidden rounded-xl border border-black/10 max-w-[280px] sm:max-w-[320px] relative bg-black/5">
                                            <video src="${rel.url}" controls preload="metadata" class="w-full h-auto max-h-[240px] rounded-xl focus:outline-none"></video>
                                        </div>
                                    `;
                                } else {
                                    let iconSvg = '';
                                    if (ext === 'pdf') {
                                        iconSvg = `<svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>`;
                                    } else if (['doc', 'docx'].includes(ext)) {
                                        iconSvg = `<svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>`;
                                    } else if (['zip', 'rar', '7z'].includes(ext)) {
                                        iconSvg = `<svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>`;
                                    } else {
                                        iconSvg = `<svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>`;
                                    }
                                    const formattedSize = rel.file_size ? (rel.file_size / 1024).toFixed(1) + ' KB' : 'Click to download';
                                    attachmentHtml = `
                                        <div class="mb-2 p-2.5 rounded-xl bg-black/5 flex items-center space-x-3 border border-black/10 min-w-[200px] max-w-[280px]">
                                            <div class="p-2 rounded-lg bg-white/20 text-current flex-shrink-0">
                                                ${iconSvg}
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-semibold truncate text-gray-900" title="${rel.file_name}">${rel.file_name}</p>
                                                <p class="text-[9px] text-gray-500">${formattedSize}</p>
                                            </div>
                                            <a href="${rel.url}" download="${rel.file_name}" target="_blank" class="p-1.5 rounded-full hover:bg-black/10 text-current transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                            </a>
                                        </div>
                                    `;
                                }
                            } else if (e.attachment) {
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
                        const key = e.group_id ? `group-${e.group_id}` : `user-${e.sender_id}`;
                        if (!activeTypers[key]) {
                            activeTypers[key] = new Set();
                        }

                        if (e.is_typing) {
                            activeTypers[key].add(e.sender_name);
                        } else {
                            activeTypers[key].delete(e.sender_name);
                        }

                        // Update UI if it matches active chat
                        const currentKey = isActiveGroup ? `group-${activeContactId}` : `user-${activeContactId}`;
                        if (key === currentKey) {
                            const typers = Array.from(activeTypers[key]);
                            if (typers.length > 0) {
                                typingIndicator.classList.remove('hidden');
                                if (isActiveGroup) {
                                    if (typers.length === 1) {
                                        typingIndicator.firstElementChild.innerText = `${typers[0]} is typing...`;
                                    } else if (typers.length === 2) {
                                        typingIndicator.firstElementChild.innerText = `${typers[0]} and ${typers[1]} are typing...`;
                                    } else {
                                        typingIndicator.firstElementChild.innerText = 'Multiple people are typing...';
                                    }
                                } else {
                                    typingIndicator.firstElementChild.innerText = 'Typing...';
                                }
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
                    })
                    .listen('TaskUpdated', (e) => {
                        handleIncomingTaskUpdate(e);
                    })
                    .listen('PollUpdated', (e) => {
                        updatePollUI(e.poll);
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

                // Group member modal dot
                const memberDot = document.getElementById(`group-member-dot-${userId}`);
                if (memberDot) {
                    if (isOnline) {
                        memberDot.classList.remove('bg-gray-400');
                        memberDot.classList.add('bg-emerald-500');
                    } else {
                        memberDot.classList.remove('bg-emerald-500');
                        memberDot.classList.add('bg-gray-400');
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
                            if (headerText) headerText.innerText = 'Active now';
                        } else {
                            headerDot.classList.remove('bg-emerald-500');
                            headerDot.classList.add('bg-gray-400');
                            if (headerText) headerText.innerText = 'Last seen just now';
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

                // Update typing indicator for the newly opened chat based on activeTypers
                const currentKey = isGroup ? `group-${id}` : `user-${id}`;
                const typers = activeTypers[currentKey] ? Array.from(activeTypers[currentKey]) : [];
                if (typers.length > 0) {
                    typingIndicator.classList.remove('hidden');
                    if (isGroup) {
                        if (typers.length === 1) {
                            typingIndicator.firstElementChild.innerText = `${typers[0]} is typing...`;
                        } else if (typers.length === 2) {
                            typingIndicator.firstElementChild.innerText = `${typers[0]} and ${typers[1]} are typing...`;
                        } else {
                            typingIndicator.firstElementChild.innerText = 'Multiple people are typing...';
                        }
                    } else {
                        typingIndicator.firstElementChild.innerText = 'Typing...';
                    }
                } else {
                    typingIndicator.classList.add('hidden');
                }
                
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

                // Toggle Poll trigger button visibility
                const pollBtnContainer = document.getElementById('create-poll-btn-container');
                if (pollBtnContainer) {
                    pollBtnContainer.style.display = isGroup ? 'block' : 'none';
                }

                // Responsive layout logic: on mobile, hide sidebar panel, show chat panel
                if (window.innerWidth < 1024) {
                    sidebarPanel.classList.add('hidden');
                }
                chatPanel.classList.remove('hidden');

                // Load history via AJAX
                const fetchUrl = isGroup ? `/chat/group/${id}` : `/chat/${id}`;
                return fetch(fetchUrl)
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

                                    const pollBtnContainer = document.getElementById('create-poll-btn-container');
                                    if (pollBtnContainer) {
                                        pollBtnContainer.style.display = 'none';
                                    }
                                });
                            }
                            return data;
                        }
                    })
                    .catch(err => console.error('Error opening chat:', err));
            }

            bindContactClicks();

            // Attachment inputs handling
            attachmentBtn.addEventListener('click', () => {
                const attachmentIdInput = document.getElementById('attachment-id-input');
                if (attachmentIdInput && attachmentIdInput.value !== '') {
                    alert('You can only attach one file per message. Please remove the current file first.');
                    return;
                }
                attachmentInput.click();
            });

            const uploadProgressContainer = document.getElementById('upload-progress-container');
            const uploadFileName = document.getElementById('upload-file-name');
            const uploadPercentage = document.getElementById('upload-percentage');
            const uploadProgressBar = document.getElementById('upload-progress-bar');
            const attachmentIdInput = document.getElementById('attachment-id-input');
            const filePreviewThumbnail = document.getElementById('file-preview-thumbnail');

            attachmentInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    const extension = file.name.split('.').pop().toLowerCase();
                    const allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'zip', 'mp4', 'webm', 'mov', 'avi', 'mkv'];
                    
                    if (!allowedExtensions.includes(extension)) {
                        alert('Allowed file types: Images, PDFs, DOCX, ZIPs, and Videos.');
                        this.value = '';
                        return;
                    }

                    if (file.size > 20 * 1024 * 1024) { // 20MB
                        alert('Maximum file size allowed is 20MB.');
                        this.value = '';
                        return;
                    }

                    // Start AJAX upload
                    const formData = new FormData();
                    formData.append('file', file);

                    // Show progress bar
                    uploadFileName.innerText = `Uploading ${file.name}...`;
                    uploadPercentage.innerText = '0%';
                    uploadProgressBar.style.width = '0%';
                    uploadProgressContainer.classList.remove('hidden');
                    attachmentBtn.disabled = true;

                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', '/chat/attachments/upload', true);
                    xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                    xhr.upload.addEventListener('progress', function(e) {
                        if (e.lengthComputable) {
                            const percent = Math.round((e.loaded / e.total) * 100);
                            uploadPercentage.innerText = `${percent}%`;
                            uploadProgressBar.style.width = `${percent}%`;
                        }
                    });

                    xhr.onreadystatechange = function() {
                        if (xhr.readyState === XMLHttpRequest.DONE) {
                            uploadProgressContainer.classList.add('hidden');
                            attachmentBtn.disabled = false;
                            
                            if (xhr.status === 200) {
                                try {
                                    const response = JSON.parse(xhr.responseText);
                                    if (response.success && response.attachment) {
                                        const attachment = response.attachment;
                                        
                                        // Save attachment ID
                                        attachmentIdInput.value = attachment.id;
                                        
                                        // Display name and badge
                                        fileName.innerText = attachment.file_name;
                                        fileBadge.classList.remove('hidden');

                                        // Render thumbnail/icon preview
                                        filePreviewThumbnail.innerHTML = '';
                                        filePreviewThumbnail.classList.remove('hidden');
                                        if (attachment.file_type.startsWith('image/')) {
                                            const img = document.createElement('img');
                                            img.src = attachment.url;
                                            img.className = 'w-full h-full object-cover';
                                            filePreviewThumbnail.appendChild(img);
                                        } else {
                                            let iconHtml = '';
                                            const ext = attachment.file_name.split('.').pop().toLowerCase();
                                            if (ext === 'pdf') {
                                                iconHtml = `<svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>`;
                                            } else if (['doc', 'docx'].includes(ext)) {
                                                iconHtml = `<svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>`;
                                            } else if (['zip', 'rar', '7z'].includes(ext)) {
                                                iconHtml = `<svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>`;
                                            } else {
                                                iconHtml = `<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>`;
                                            }
                                            filePreviewThumbnail.innerHTML = iconHtml;
                                        }

                                        // Clear file input value to avoid sending double files
                                        attachmentInput.value = '';
                                    } else {
                                        alert('Upload failed. Please try again.');
                                        attachmentInput.value = '';
                                    }
                                } catch (e) {
                                    alert('Failed to parse upload response.');
                                    attachmentInput.value = '';
                                }
                            } else {
                                alert('Upload failed: ' + xhr.statusText);
                                attachmentInput.value = '';
                            }
                        }
                    };

                    xhr.send(formData);
                }
            });

            removeFileBtn.addEventListener('click', function() {
                attachmentInput.value = '';
                attachmentIdInput.value = '';
                fileBadge.classList.add('hidden');
                filePreviewThumbnail.innerHTML = '';
                filePreviewThumbnail.classList.add('hidden');
            });

            // Sending Typing state broadcast
            messageInput.addEventListener('input', function() {
                if (!activeContactId) return;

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

            function sendTypingBroadcast(isTyping) {
                const url = isActiveGroup ? `/chat/group/${activeContactId}/typing` : `/chat/${activeContactId}/typing`;
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ is_typing: isTyping })
                }).catch(err => console.error('Error broadcasting typing:', err));
            }

            // Submit message form
            chatForm.addEventListener('submit', function(e) {
                e.preventDefault();
                if (!activeContactId) return;

                const textVal = messageInput.value.trim();
                const attachmentIdInput = document.getElementById('attachment-id-input');
                const hasFile = attachmentInput.files.length > 0 || (attachmentIdInput && attachmentIdInput.value !== '');

                if (!textVal && !hasFile) return;

                const formData = new FormData(this);

                // Disable submit button temporarily
                const sendBtn = document.getElementById('send-btn');
                sendBtn.disabled = true;
                sendBtn.classList.add('opacity-50');

                const sendUrl = isActiveGroup ? `/chat/group/${activeContactId}/send` : `/chat/${activeContactId}/send`;
                const typeKey = isActiveGroup ? 'group' : 'user';

                // Optimistic UI update: Append temporary message in "sending" state
                const tempId = 'temp-' + Date.now();
                const chatInner = document.getElementById('chat-messages-inner');
                const emptyPlaceholder = document.getElementById('empty-messages-placeholder');
                
                if (emptyPlaceholder) {
                    emptyPlaceholder.remove();
                }

                const fileName = hasFile ? (attachmentInput.files.length > 0 ? attachmentInput.files[0].name : document.getElementById('file-name').innerText) : null;
                const tempHtml = createTempMessageHtml(tempId, textVal, fileName);
                
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = tempHtml;
                chatInner.appendChild(tempDiv.firstElementChild);
                
                scrollToBottom();

                // Clear inputs immediately
                messageInput.value = '';
                attachmentInput.value = '';
                if (attachmentIdInput) attachmentIdInput.value = '';
                fileBadge.classList.add('hidden');
                if (filePreviewThumbnail) {
                    filePreviewThumbnail.innerHTML = '';
                    filePreviewThumbnail.classList.add('hidden');
                }

                // Cancel typing timer state immediately
                if (!isActiveGroup) {
                    isTypingState = false;
                    sendTypingBroadcast(false);
                }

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
                        // Find the temp element and replace it with real HTML
                        const tempEl = document.querySelector(`[data-message-id="${tempId}"]`);
                        if (tempEl) {
                            tempEl.outerHTML = data.message_html;
                        } else {
                            const tempDiv2 = document.createElement('div');
                            tempDiv2.innerHTML = data.message_html;
                            chatInner.appendChild(tempDiv2.firstElementChild);
                        }

                        scrollToBottom();
                        initAudioPlayers();
                        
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
                        // Highlight temp element as failed
                        const tempEl = document.querySelector(`[data-message-id="${tempId}"]`);
                        if (tempEl) {
                            tempEl.classList.remove('opacity-70');
                            const statusContainer = tempEl.querySelector('.message-seen-status-container');
                            if (statusContainer) {
                                statusContainer.innerHTML = `
                                    <svg class="w-3.5 h-3.5 text-rose-500 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24" title="Failed to send">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                `;
                            }
                        }
                        alert('Validation Error: ' + JSON.stringify(data.errors));
                    }
                })
                .catch(err => {
                    sendBtn.disabled = false;
                    sendBtn.classList.remove('opacity-50');
                    console.error('Error sending message:', err);
                    
                    // Highlight temp element as failed
                    const tempEl = document.querySelector(`[data-message-id="${tempId}"]`);
                    if (tempEl) {
                        tempEl.classList.remove('opacity-70');
                        const statusContainer = tempEl.querySelector('.message-seen-status-container');
                        if (statusContainer) {
                            statusContainer.innerHTML = `
                                <svg class="w-3.5 h-3.5 text-rose-500 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24" title="Failed to send (Network Error)">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            `;
                        }
                    }
                });
            });

            // Advanced Search Modal Toggle
            const openAdvSearchBtn = document.getElementById('open-advanced-search-btn');
            const advSearchModal = document.getElementById('advanced-search-modal');
            const advSearchModalContent = document.getElementById('advanced-search-modal-content');
            const closeAdvSearchModal = document.getElementById('close-advanced-search-modal');
            const advSearchForm = document.getElementById('advanced-search-form');
            
            const advSearchQuery = document.getElementById('adv-search-query');
            const advSearchSender = document.getElementById('adv-search-sender');
            const advSearchConversation = document.getElementById('adv-search-conversation');
            const advSearchStartDate = document.getElementById('adv-search-start-date');
            const advSearchEndDate = document.getElementById('adv-search-end-date');
            const clearSearchFilters = document.getElementById('clear-search-filters');
            
            const advSearchTabs = document.querySelectorAll('.adv-search-tab');
            const advSearchResults = document.getElementById('adv-search-results');
            
            const advSearchPagination = document.getElementById('adv-search-pagination');
            const advPaginationInfo = document.getElementById('adv-pagination-info');
            const advPrevPageBtn = document.getElementById('adv-prev-page-btn');
            const advNextPageBtn = document.getElementById('adv-next-page-btn');
            
            const advCountMessages = document.getElementById('adv-count-messages');
            const advCountUsers = document.getElementById('adv-count-users');
            const advCountGroups = document.getElementById('adv-count-groups');

            let searchTab = 'messages';
            let searchPage = 1;
            let searchLastPage = 1;
            let currentSearchData = null;

            const openSearchModal = () => {
                if (!advSearchModal) return;
                advSearchModal.classList.remove('hidden');
                setTimeout(() => {
                    advSearchModalContent.classList.remove('scale-95', 'opacity-0');
                    advSearchModalContent.classList.add('scale-100', 'opacity-100');
                    advSearchQuery.focus();
                }, 50);
            };

            const closeSearchModal = () => {
                if (!advSearchModal) return;
                advSearchModalContent.classList.remove('scale-100', 'opacity-100');
                advSearchModalContent.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    advSearchModal.classList.add('hidden');
                }, 300);
            };

            if (openAdvSearchBtn) {
                openAdvSearchBtn.addEventListener('click', openSearchModal);
            }
            if (closeAdvSearchModal) {
                closeAdvSearchModal.addEventListener('click', closeSearchModal);
            }
            if (advSearchModal) {
                advSearchModal.addEventListener('click', (e) => {
                    if (e.target === advSearchModal) closeSearchModal();
                });
            }

            // Keyboard Shortcut: Ctrl + Shift + F
            document.addEventListener('keydown', (e) => {
                if (e.ctrlKey && e.shiftKey && (e.key === 'F' || e.key === 'f')) {
                    e.preventDefault();
                    openSearchModal();
                }
            });

            // Clear filters listener
            if (clearSearchFilters) {
                clearSearchFilters.addEventListener('click', () => {
                    advSearchSender.value = '';
                    advSearchConversation.value = '';
                    advSearchStartDate.value = '';
                    advSearchEndDate.value = '';
                });
            }

            // Tab Switching
            advSearchTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    advSearchTabs.forEach(t => {
                        t.classList.remove('border-indigo-600', 'text-indigo-600', 'font-bold');
                        t.classList.add('border-transparent', 'text-slate-500', 'font-semibold');
                    });
                    this.classList.remove('border-transparent', 'text-slate-500', 'font-semibold');
                    this.classList.add('border-indigo-600', 'text-indigo-600', 'font-bold');
                    
                    searchTab = this.getAttribute('data-tab');
                    renderSearchResults();
                });
            });

            // Trigger Search
            if (advSearchForm) {
                advSearchForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    searchPage = 1;
                    performAdvancedSearch();
                });
            }

            // Pagination Listeners
            advPrevPageBtn.addEventListener('click', () => {
                if (searchPage > 1) {
                    searchPage--;
                    performAdvancedSearch();
                }
            });
            advNextPageBtn.addEventListener('click', () => {
                if (searchPage < searchLastPage) {
                    searchPage++;
                    performAdvancedSearch();
                }
            });

            function performAdvancedSearch() {
                const queryVal = advSearchQuery.value.trim();
                const senderVal = advSearchSender.value;
                const conversationOption = advSearchConversation.options[advSearchConversation.selectedIndex];
                const conversationVal = conversationOption.value;
                const conversationType = conversationVal ? conversationOption.getAttribute('data-type') : '';
                const startDateVal = advSearchStartDate.value;
                const endDateVal = advSearchEndDate.value;

                advSearchResults.innerHTML = `
                    <div class="flex items-center justify-center py-10">
                        <svg class="animate-spin h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                `;

                let url = `/chat/search?query=${encodeURIComponent(queryVal)}&page=${searchPage}`;
                if (senderVal) url += `&sender_id=${senderVal}`;
                if (conversationVal) url += `&conversation_id=${conversationVal}&conversation_type=${conversationType}`;
                if (startDateVal) url += `&start_date=${startDateVal}`;
                if (endDateVal) url += `&end_date=${endDateVal}`;

                fetch(url)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            currentSearchData = data;
                            searchLastPage = data.messages.last_page;
                            
                            // Update tab counts
                            updateTabCounts(data);

                            // Render selected tab
                            renderSearchResults();
                        } else {
                            advSearchResults.innerHTML = `<div class="text-center py-10 text-rose-500 text-sm">Failed to retrieve search results.</div>`;
                        }
                    })
                    .catch(err => {
                        console.error('Search error:', err);
                        advSearchResults.innerHTML = `<div class="text-center py-10 text-rose-500 text-sm">A network error occurred.</div>`;
                    });
            }

            function updateTabCounts(data) {
                // Messages
                if (data.messages && data.messages.total !== undefined) {
                    advCountMessages.innerText = data.messages.total;
                    advCountMessages.classList.remove('hidden');
                } else {
                    advCountMessages.classList.add('hidden');
                }

                // Users
                if (data.users && data.users.length > 0) {
                    advCountUsers.innerText = data.users.length;
                    advCountUsers.classList.remove('hidden');
                } else {
                    advCountUsers.classList.add('hidden');
                }

                // Groups
                if (data.groups && data.groups.length > 0) {
                    advCountGroups.innerText = data.groups.length;
                    advCountGroups.classList.remove('hidden');
                } else {
                    advCountGroups.classList.add('hidden');
                }
            }

            function renderSearchResults() {
                if (!currentSearchData) return;

                advSearchResults.innerHTML = '';
                advSearchPagination.classList.add('hidden');

                const keyword = advSearchQuery.value.trim();

                if (searchTab === 'messages') {
                    const msgs = currentSearchData.messages.data;
                    if (!msgs || msgs.length === 0) {
                        advSearchResults.innerHTML = `<div class="text-center py-10 text-slate-400 text-sm">No messages matched your query.</div>`;
                        return;
                    }

                    msgs.forEach(msg => {
                        const div = document.createElement('div');
                        div.className = 'p-3.5 border border-slate-100 rounded-2xl hover:border-indigo-200 bg-white shadow-sm flex flex-col space-y-2 transition-all';
                        
                        const isGrp = msg.group_id ? true : false;
                        const convName = isGrp ? `Group: ${msg.group.name}` : `Direct Chat`;
                        const timeStr = new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                        const dateStr = new Date(msg.created_at).toLocaleDateString([], { month: 'short', day: 'numeric' });
                        
                        // Dynamic styling & text highlight
                        const highlightedMsg = highlightKeyword(msg.message, keyword);
                        
                        // Attachment preview if present
                        let attachmentLabel = '';
                        if (msg.attachment_relation) {
                            attachmentLabel = `
                                <div class="inline-flex items-center space-x-1 px-2 py-0.5 rounded bg-slate-100 text-[10px] text-slate-600 font-semibold select-none max-w-full">
                                    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                    <span class="truncate">${msg.attachment_relation.file_name}</span>
                                </div>
                            `;
                        } else if (msg.attachment) {
                            attachmentLabel = `
                                <div class="inline-flex items-center space-x-1 px-2 py-0.5 rounded bg-slate-100 text-[10px] text-slate-600 font-semibold select-none">
                                    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                    <span>File Attachment</span>
                                </div>
                            `;
                        }

                        div.innerHTML = `
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <span class="font-bold text-xs text-slate-800">${escapeHtml(msg.sender.name)}</span>
                                    <span class="text-[10px] text-slate-400 bg-slate-50 border border-slate-100 rounded px-1.5 py-0.5 font-medium">${convName}</span>
                                </div>
                                <span class="text-[10px] text-slate-400 font-medium">${dateStr} at ${timeStr}</span>
                            </div>
                            <p class="text-xs text-slate-600 break-words leading-relaxed">${highlightedMsg || '<span class="text-slate-400 italic">No text content</span>'}</p>
                            <div class="flex items-center justify-between pt-1">
                                ${attachmentLabel}
                                <button type="button" class="jump-to-msg-btn text-[11px] font-bold text-indigo-600 hover:text-indigo-800 focus:outline-none flex items-center space-x-0.5 ml-auto" 
                                        data-msg-id="${msg.id}" 
                                        data-conv-id="${isGrp ? msg.group_id : (msg.sender_id === myId ? msg.receiver_id : msg.sender_id)}" 
                                        data-is-group="${isGrp}">
                                    <span>Jump to message</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </button>
                            </div>
                        `;

                        advSearchResults.appendChild(div);
                    });

                    // Render Pagination Footer
                    if (currentSearchData.messages.last_page > 1) {
                        advPaginationInfo.innerText = `Page ${searchPage} of ${searchLastPage} (${currentSearchData.messages.total} total results)`;
                        advPrevPageBtn.disabled = (searchPage === 1);
                        advNextPageBtn.disabled = (searchPage === searchLastPage);
                        advSearchPagination.classList.remove('hidden');
                    }

                } else if (searchTab === 'users') {
                    const usrs = currentSearchData.users;
                    if (!usrs || usrs.length === 0) {
                        advSearchResults.innerHTML = `<div class="text-center py-10 text-slate-400 text-sm">No people matched your query.</div>`;
                        return;
                    }

                    usrs.forEach(u => {
                        const div = document.createElement('div');
                        div.className = 'p-3 border border-slate-100 rounded-2xl bg-white shadow-sm flex items-center justify-between hover:border-slate-200 transition-all';
                        
                        div.innerHTML = `
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-full bg-indigo-50 border border-indigo-100 flex items-center justify-center font-bold text-indigo-600 text-sm">
                                    ${escapeHtml(u.name.charAt(0).toUpperCase())}
                                </div>
                                <div>
                                    <div class="font-bold text-xs text-slate-800">${escapeHtml(u.name)}</div>
                                    <div class="text-[10px] text-slate-400">${escapeHtml(u.email)}</div>
                                </div>
                            </div>
                            <button type="button" class="jump-to-conv-btn px-3 py-1.5 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 active:scale-95 rounded-xl transition-all" 
                                    data-conv-id="${u.id}" 
                                    data-is-group="false">
                                Chat
                            </button>
                        `;
                        advSearchResults.appendChild(div);
                    });

                } else if (searchTab === 'groups') {
                    const grps = currentSearchData.groups;
                    if (!grps || grps.length === 0) {
                        advSearchResults.innerHTML = `<div class="text-center py-10 text-slate-400 text-sm">No groups matched your query.</div>`;
                        return;
                    }

                    grps.forEach(g => {
                        const div = document.createElement('div');
                        div.className = 'p-3 border border-slate-100 rounded-2xl bg-white shadow-sm flex items-center justify-between hover:border-slate-200 transition-all';
                        
                        div.innerHTML = `
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center font-bold text-emerald-600 text-sm">
                                    ${escapeHtml(g.name.charAt(0).toUpperCase())}
                                </div>
                                <div>
                                    <div class="font-bold text-xs text-slate-800">${escapeHtml(g.name)}</div>
                                    <div class="text-[10px] text-slate-400">Group conversation</div>
                                </div>
                            </div>
                            <button type="button" class="jump-to-conv-btn px-3 py-1.5 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 active:scale-95 rounded-xl transition-all" 
                                    data-conv-id="${g.id}" 
                                    data-is-group="true">
                                Chat
                            </button>
                        `;
                        advSearchResults.appendChild(div);
                    });
                }
            }

            // Results Click Bindings
            document.addEventListener('click', (e) => {
                const jumpMsgBtn = e.target.closest('.jump-to-msg-btn');
                const jumpConvBtn = e.target.closest('.jump-to-conv-btn');

                if (jumpMsgBtn) {
                    const messageId = jumpMsgBtn.getAttribute('data-msg-id');
                    const convId = jumpMsgBtn.getAttribute('data-conv-id');
                    const isGroup = jumpMsgBtn.getAttribute('data-is-group') === 'true';

                    closeSearchModal();

                    openContactChat(convId, isGroup).then(() => {
                        // Wait a tick for the messages view to render
                        setTimeout(() => {
                            const msgEl = document.querySelector(`[data-message-id="${messageId}"]`);
                            if (msgEl) {
                                msgEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                msgEl.classList.add('message-highlight-flash');
                                setTimeout(() => {
                                    msgEl.classList.remove('message-highlight-flash');
                                }, 2500);
                            }
                        }, 150);
                    });
                }

                if (jumpConvBtn) {
                    const convId = jumpConvBtn.getAttribute('data-conv-id');
                    const isGroup = jumpConvBtn.getAttribute('data-is-group') === 'true';

                    closeSearchModal();
                    openContactChat(convId, isGroup);
                }
            });

            // Safe HTML Highlighting Helper
            function highlightKeyword(text, keyword) {
                if (!text) return '';
                const escapedText = escapeHtml(text);
                if (!keyword) return escapedText;

                const escapedKeyword = keyword.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
                const regex = new RegExp(`(${escapedKeyword})`, 'gi');
                return escapedText.replace(regex, '<mark class="bg-yellow-200 text-slate-900 px-0.5 rounded font-semibold">$1</mark>');
            }

            function escapeHtml(str) {
                return str
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;");
            }

            function escapeHtml(str) {
                return str
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;");
            }

            // ==========================================
            // MESSAGE-TO-TASK CONVERSION SYSTEM LOGIC
            // ==========================================
            const myName = '{{ auth()->user()->name }}';
            const tasksModal = document.getElementById('tasks-modal');
            const tasksModalContent = document.getElementById('tasks-modal-content');
            const closeTasksModalBtn = document.getElementById('close-tasks-modal');
            const tasksListView = document.getElementById('tasks-list-view');
            const taskFormView = document.getElementById('task-form-view');
            const tasksListContainer = document.getElementById('tasks-list-container');
            const taskAddNewBtn = document.getElementById('task-add-new-btn');
            
            // Form elements
            const taskFormId = document.getElementById('task-form-id');
            const taskFormMessageId = document.getElementById('task-form-message-id');
            const taskTitle = document.getElementById('task-title');
            const taskTitleError = document.getElementById('task-title-error');
            const taskDescription = document.getElementById('task-description');
            const taskAssignee = document.getElementById('task-assignee');
            const taskDeadline = document.getElementById('task-deadline');
            const taskPriority = document.getElementById('task-priority');
            const taskStatus = document.getElementById('task-status');
            const taskFormCancelBtn = document.getElementById('task-form-cancel-btn');
            const taskFormDeleteBtn = document.getElementById('task-form-delete-btn');

            let currentTasks = [];
            let activeTaskFilter = 'all';

            // Open/Close Tasks Modal
            function openTasksModal() {
                if (tasksModal) {
                    tasksModal.classList.remove('hidden');
                    setTimeout(() => {
                        tasksModalContent.classList.remove('scale-95', 'opacity-0');
                        tasksModalContent.classList.add('scale-100', 'opacity-100');
                    }, 10);
                    showTasksList();
                    fetchAndRenderTasks();
                }
            }

            function closeTasksModal() {
                if (tasksModal) {
                    tasksModalContent.classList.remove('scale-100', 'opacity-100');
                    tasksModalContent.classList.add('scale-95', 'opacity-0');
                    setTimeout(() => {
                        tasksModal.classList.add('hidden');
                    }, 150);
                }
            }

            if (closeTasksModalBtn) {
                closeTasksModalBtn.addEventListener('click', closeTasksModal);
            }
            
            if (tasksModal) {
                tasksModal.addEventListener('click', (e) => {
                    if (e.target === tasksModal) {
                        closeTasksModal();
                    }
                });
            }

            // View Management
            function showTasksList() {
                taskFormView.classList.add('hidden');
                tasksListView.classList.remove('hidden');
                document.getElementById('tasks-modal-title').innerText = isActiveGroup ? 'Group Tasks' : 'Tasks';
            }

            function showTaskForm(isEdit = false) {
                tasksListView.classList.add('hidden');
                taskFormView.classList.remove('hidden');
                taskTitleError.classList.add('hidden');
                document.getElementById('tasks-modal-title').innerText = isEdit ? 'Edit Task' : 'Create Task';
                
                if (isEdit) {
                    taskFormDeleteBtn.classList.remove('hidden');
                } else {
                    taskFormDeleteBtn.classList.add('hidden');
                }

                // Populate Assignees Dropdown
                populateAssigneeDropdown();
            }

            taskAddNewBtn.addEventListener('click', () => {
                resetTaskForm();
                showTaskForm(false);
            });

            taskFormCancelBtn.addEventListener('click', showTasksList);

            function resetTaskForm() {
                taskFormId.value = '';
                taskFormMessageId.value = '';
                taskTitle.value = '';
                taskDescription.value = '';
                taskDeadline.value = '';
                taskPriority.value = 'medium';
                taskStatus.value = 'pending';
            }

            // Populate Assignees Dropdown
            function populateAssigneeDropdown(selectedId = null) {
                // Clear existing options except first
                taskAssignee.innerHTML = '<option value="">Unassigned</option>';

                if (isActiveGroup) {
                    // Group chat: fetch members dynamically
                    fetch(`/chat/group/${activeContactId}/details`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.success && data.members) {
                                data.members.forEach(m => {
                                    const opt = document.createElement('option');
                                    opt.value = m.id;
                                    opt.innerText = m.name;
                                    if (selectedId && parseInt(selectedId) === m.id) {
                                        opt.selected = true;
                                    }
                                    taskAssignee.appendChild(opt);
                                });
                            }
                        })
                        .catch(err => console.error('Error loading group members for tasks:', err));
                } else {
                    // Direct chat: assignees are current user (myId) and active contact
                    const contactName = document.querySelector('#chat-header h3') ? document.querySelector('#chat-header h3').innerText.trim() : 'Contact';
                    
                    const optMe = document.createElement('option');
                    optMe.value = myId;
                    optMe.innerText = myName + ' (Me)';
                    if (selectedId && parseInt(selectedId) === myId) {
                        optMe.selected = true;
                    }
                    taskAssignee.appendChild(optMe);

                    const optContact = document.createElement('option');
                    optContact.value = activeContactId;
                    optContact.innerText = contactName;
                    if (selectedId && parseInt(selectedId) === activeContactId) {
                        optContact.selected = true;
                    }
                    taskAssignee.appendChild(optContact);
                }
            }

            // Fetch and Render Tasks
            function fetchAndRenderTasks() {
                if (!activeContactId) return;

                tasksListContainer.innerHTML = `
                    <div class="flex items-center justify-center py-12 text-slate-400">
                        <svg class="w-6 h-6 animate-spin mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>Loading tasks...</span>
                    </div>
                `;

                const params = isActiveGroup ? `group_id=${activeContactId}` : `direct_user_id=${activeContactId}`;
                
                fetch(`/chat/tasks?${params}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            currentTasks = data.tasks;
                            renderTasks();
                            updateTasksBadgeCountLocally();
                        } else {
                            tasksListContainer.innerHTML = '<div class="text-center py-10 text-rose-500 font-semibold">Failed to load tasks.</div>';
                        }
                    })
                    .catch(err => {
                        console.error('Fetch tasks error:', err);
                        tasksListContainer.innerHTML = '<div class="text-center py-10 text-rose-500 font-semibold">Network error occurred while fetching tasks.</div>';
                    });
            }

            function renderTasks() {
                tasksListContainer.innerHTML = '';
                
                // Filter currentTasks
                const filtered = currentTasks.filter(t => {
                    if (activeTaskFilter === 'all') return true;
                    return t.status === activeTaskFilter;
                });

                if (filtered.length === 0) {
                    tasksListContainer.innerHTML = `
                        <div class="flex flex-col items-center justify-center py-16 text-slate-400 text-center">
                            <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <p class="text-sm font-semibold text-slate-600">No tasks found</p>
                            <p class="text-xs text-slate-400 mt-1">Change filters or create a new task to get started.</p>
                        </div>
                    `;
                    return;
                }

                filtered.forEach(t => {
                    const div = document.createElement('div');
                    
                    // Priority Pill Classes
                    let priorityClass = '';
                    if (t.priority === 'high') {
                        priorityClass = 'bg-rose-50 text-rose-700 border border-rose-100';
                    } else if (t.priority === 'low') {
                        priorityClass = 'bg-blue-50 text-blue-700 border border-blue-100';
                    } else {
                        priorityClass = 'bg-amber-50 text-amber-700 border border-amber-100';
                    }

                    // Status Badge Classes
                    let statusClass = '';
                    if (t.status === 'completed') {
                        statusClass = 'bg-emerald-100 text-emerald-800';
                    } else if (t.status === 'in_progress') {
                        statusClass = 'bg-indigo-100 text-indigo-800';
                    } else {
                        statusClass = 'bg-slate-100 text-slate-800';
                    }

                    // Overdue detection
                    const isOverdue = t.deadline && new Date(t.deadline) < new Date().setHours(0,0,0,0) && t.status !== 'completed';
                    
                    div.innerHTML = `
                        <div class="p-4 rounded-2xl bg-white border border-slate-100 shadow-sm flex items-start space-x-3 transition-all hover:border-slate-200">
                            <!-- Toggle Status Checkbox -->
                            <button type="button" class="toggle-task-complete-btn mt-0.5 p-1 rounded-full border-2 ${t.status === 'completed' ? 'border-emerald-500 bg-emerald-50 text-emerald-600' : 'border-slate-300 text-transparent hover:border-slate-400'} transition-colors" data-task-id="${t.id}" data-status="${t.status}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </button>

                            <!-- Content -->
                            <div class="flex-1 min-w-0 space-y-1">
                                <div class="flex items-start justify-between">
                                    <h4 class="text-sm font-semibold text-slate-800 ${t.status === 'completed' ? 'line-through text-slate-400' : ''}">${escapeHtml(t.title)}</h4>
                                    <div class="flex items-center space-x-1.5 ml-2 flex-shrink-0">
                                        <span class="text-[9px] sm:text-[10px] uppercase tracking-wider font-bold px-2 py-0.5 rounded-full ${priorityClass}">${t.priority}</span>
                                        <span class="text-[9px] sm:text-[10px] uppercase tracking-wider font-bold px-2 py-0.5 rounded-full ${statusClass}">${t.status.replace('_', ' ')}</span>
                                    </div>
                                </div>
                                ${t.description ? `<p class="text-xs text-slate-500 leading-relaxed max-w-full break-words whitespace-pre-wrap">${escapeHtml(t.description)}</p>` : ''}
                                
                                <div class="flex flex-wrap items-center gap-3 pt-2 text-[10px] sm:text-[11px] text-slate-400 font-medium">
                                    <!-- Assignee -->
                                    <span class="flex items-center space-x-1">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        <span>${escapeHtml(t.assignee_name || 'Unassigned')}</span>
                                    </span>
                                    <!-- Deadline -->
                                    <span class="${isOverdue ? 'text-rose-600 font-semibold' : ''} flex items-center space-x-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span>${t.deadline ? `Due ${new Date(t.deadline).toLocaleDateString([], {month: 'short', day: 'numeric', year: 'numeric'})}` : 'No deadline'}</span>
                                    </span>
                                    <!-- Actions -->
                                    <div class="flex items-center space-x-2.5 ml-auto">
                                        ${t.message_id ? `<button type="button" class="jump-to-task-msg-btn text-[10px] sm:text-[11px] font-bold text-slate-400 hover:text-indigo-600 flex items-center space-x-0.5 transition-colors" data-msg-id="${t.message_id}"><span>View message</span></button>` : ''}
                                        <button type="button" class="edit-task-btn text-[10px] sm:text-[11px] font-bold text-slate-400 hover:text-indigo-600 transition-colors" data-task-id="${t.id}">Edit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    tasksListContainer.appendChild(div);
                });
            }

            // Update badge count locally based on currentTasks list
            function updateTasksBadgeCountLocally() {
                const pendingCount = currentTasks.filter(t => t.status !== 'completed').length;
                const badge = document.getElementById('tasks-badge');
                if (badge) {
                    if (pendingCount > 0) {
                        badge.innerText = pendingCount;
                        badge.classList.remove('hidden');
                    } else {
                        badge.innerText = '0';
                        badge.classList.add('hidden');
                    }
                }
            }

            // Convert message to task logic
            function convertMessageToTask(messageId, messageText) {
                resetTaskForm();
                
                // Prefill title with truncated text
                let cleanTitle = messageText.trim();
                if (cleanTitle.length > 60) {
                    cleanTitle = cleanTitle.substring(0, 57) + '...';
                }
                
                taskTitle.value = cleanTitle;
                taskDescription.value = messageText;
                taskFormMessageId.value = messageId;
                
                showTaskForm(false);
                openTasksModal();
            }

            // Handle Filter Clicks
            document.querySelectorAll('.task-filter-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.task-filter-btn').forEach(b => {
                        b.classList.remove('bg-indigo-600', 'text-white', 'shadow-sm');
                        b.classList.add('bg-white', 'border', 'border-slate-200', 'text-slate-600', 'hover:bg-slate-50');
                    });
                    this.classList.remove('bg-white', 'border', 'border-slate-200', 'text-slate-600', 'hover:bg-slate-50');
                    this.classList.add('bg-indigo-600', 'text-white', 'shadow-sm');
                    
                    activeTaskFilter = this.getAttribute('data-filter');
                    renderTasks();
                });
            });

            // Form Submit (Create/Update Task)
            taskFormView.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const titleVal = taskTitle.value.trim();
                if (!titleVal) {
                    taskTitleError.classList.remove('hidden');
                    return;
                }

                const taskId = taskFormId.value;
                const isEdit = taskId ? true : false;
                
                const payload = {
                    title: titleVal,
                    description: taskDescription.value.trim(),
                    assigned_to: taskAssignee.value || null,
                    deadline: taskDeadline.value || null,
                    priority: taskPriority.value,
                    status: taskStatus.value,
                    _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                };

                const url = isEdit ? `/chat/tasks/${taskId}` : '/chat/tasks';
                const method = isEdit ? 'PUT' : 'POST';

                if (!isEdit) {
                    // Include conversation tags
                    payload.message_id = taskFormMessageId.value || null;
                    if (isActiveGroup) {
                        payload.group_id = activeContactId;
                    } else {
                        payload.direct_user_id = activeContactId;
                    }
                }

                const submitBtn = document.getElementById('task-form-submit-btn');
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50');

                fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                })
                .then(res => res.json())
                .then(data => {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50');
                    if (data.success) {
                        showTasksList();
                        fetchAndRenderTasks();
                    } else {
                        alert('Failed to save task.');
                    }
                })
                .catch(err => {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50');
                    console.error('Save task error:', err);
                    alert('Network error occurred.');
                });
            });

            // Task Actions & Click Delegation inside Modal
            document.addEventListener('click', (e) => {
                // Open Tasks Header Click
                const openTasksBtn = e.target.closest('#open-tasks-btn');
                if (openTasksBtn) {
                    openTasksModal();
                    return;
                }

                // Edit Task Click
                const editTaskBtn = e.target.closest('.edit-task-btn');
                if (editTaskBtn) {
                    const taskId = editTaskBtn.getAttribute('data-task-id');
                    const task = currentTasks.find(t => t.id == taskId);
                    if (task) {
                        resetTaskForm();
                        taskFormId.value = task.id;
                        taskFormMessageId.value = task.message_id || '';
                        taskTitle.value = task.title;
                        taskDescription.value = task.description || '';
                        taskDeadline.value = task.deadline ? task.deadline.substring(0, 10) : '';
                        taskPriority.value = task.priority;
                        taskStatus.value = task.status;
                        
                        showTaskForm(true);
                    }
                    return;
                }

                // Toggle complete checkbox click
                const toggleCompleteBtn = e.target.closest('.toggle-task-complete-btn');
                if (toggleCompleteBtn) {
                    const taskId = toggleCompleteBtn.getAttribute('data-task-id');
                    const currentStatus = toggleCompleteBtn.getAttribute('data-status');
                    const newStatus = (currentStatus === 'completed') ? 'pending' : 'completed';
                    
                    fetch(`/chat/tasks/${taskId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ status: newStatus })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            fetchAndRenderTasks();
                        }
                    })
                    .catch(err => console.error('Error toggling task complete status:', err));
                    return;
                }

                // Jump to original message bubble
                const jumpTaskMsgBtn = e.target.closest('.jump-to-task-msg-btn');
                if (jumpTaskMsgBtn) {
                    const msgId = jumpTaskMsgBtn.getAttribute('data-msg-id');
                    closeTasksModal();
                    
                    setTimeout(() => {
                        const msgEl = document.querySelector(`[data-message-id="${msgId}"]`);
                        if (msgEl) {
                            msgEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            msgEl.classList.add('message-highlight-flash');
                            setTimeout(() => {
                                msgEl.classList.remove('message-highlight-flash');
                            }, 2500);
                        } else {
                            alert('Original message could not be found in active viewport.');
                        }
                    }, 200);
                    return;
                }
            });

            // Handle Task Deletion
            taskFormDeleteBtn.addEventListener('click', function() {
                const taskId = taskFormId.value;
                if (!taskId) return;

                if (confirm('Are you sure you want to delete this task?')) {
                    fetch(`/chat/tasks/${taskId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            showTasksList();
                            fetchAndRenderTasks();
                        } else {
                            alert('Failed to delete task.');
                        }
                    })
                    .catch(err => {
                        console.error('Delete task error:', err);
                        alert('Network error occurred.');
                    });
                }
            });

            // Live broadcast updates handler
            function handleIncomingTaskUpdate(e) {
                const task = e.task;
                
                // Determine if this task belongs to the active conversation
                let isTaskForActive = false;
                if (task.group_id) {
                    isTaskForActive = (isActiveGroup && activeContactId === parseInt(task.group_id));
                } else {
                    isTaskForActive = (!isActiveGroup && (
                        (parseInt(task.direct_user_id) === activeContactId && parseInt(task.created_by) === myId) ||
                        (parseInt(task.direct_user_id) === myId && parseInt(task.created_by) === activeContactId)
                    ));
                }

                if (isTaskForActive) {
                    // Update currentTasks collection in-memory if loading
                    if (tasksModal && !tasksModal.classList.contains('hidden') && tasksListView && !tasksListView.classList.contains('hidden')) {
                        fetchAndRenderTasks();
                    } else {
                        // Just update the header tasks badge dynamically
                        updateTasksBadgeLive();
                    }
                }
            }

            function updateTasksBadgeLive() {
                if (!activeContactId) return;
                const params = isActiveGroup ? `group_id=${activeContactId}` : `direct_user_id=${activeContactId}`;
                fetch(`/chat/tasks?${params}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            currentTasks = data.tasks;
                            updateTasksBadgeCountLocally();
                        }
                    });
            }

            // ==========================================
            // POLL SYSTEM LOGIC
            // ==========================================
            function openPollModal() {
                if (createPollModal) {
                    createPollModal.classList.remove('hidden');
                    setTimeout(() => {
                        createPollModalContent.classList.remove('scale-95', 'opacity-0');
                        createPollModalContent.classList.add('scale-100', 'opacity-100');
                    }, 10);
                }
            }

            function closePollModal() {
                if (createPollModal) {
                    createPollModalContent.classList.remove('scale-100', 'opacity-100');
                    createPollModalContent.classList.add('scale-95', 'opacity-0');
                    setTimeout(() => {
                        createPollModal.classList.add('hidden');
                        createPollForm.reset();
                        // Reset options to original 2 inputs
                        pollOptionsContainer.innerHTML = `
                            <div class="flex items-center space-x-2 option-input-wrapper">
                                <input type="text" name="options[]" required class="flex-1 px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all placeholder-slate-400" placeholder="Option 1">
                                <div class="w-8 h-8 flex-shrink-0"></div>
                            </div>
                            <div class="flex items-center space-x-2 option-input-wrapper">
                                <input type="text" name="options[]" required class="flex-1 px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all placeholder-slate-400" placeholder="Option 2">
                                <div class="w-8 h-8 flex-shrink-0"></div>
                            </div>
                        `;
                    }, 150);
                }
            }

            if (createPollBtn) {
                createPollBtn.addEventListener('click', openPollModal);
            }

            if (closeCreatePollModalBtn) {
                closeCreatePollModalBtn.addEventListener('click', closePollModal);
            }

            if (cancelCreatePollBtn) {
                cancelCreatePollBtn.addEventListener('click', closePollModal);
            }

            if (createPollModal) {
                createPollModal.addEventListener('click', (e) => {
                    if (e.target === createPollModal) {
                        closePollModal();
                    }
                });
            }

            // Dynamic Option Rows Adding
            if (addPollOptionBtn) {
                addPollOptionBtn.addEventListener('click', () => {
                    const wrappers = pollOptionsContainer.querySelectorAll('.option-input-wrapper');
                    if (wrappers.length >= 10) {
                        alert('You can add up to 10 options.');
                        return;
                    }
                    
                    const nextNum = wrappers.length + 1;
                    const div = document.createElement('div');
                    div.className = 'flex items-center space-x-2 option-input-wrapper';
                    div.innerHTML = `
                        <input type="text" name="options[]" required class="flex-1 px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all placeholder-slate-400" placeholder="Option ${nextNum}">
                        <button type="button" class="remove-option-btn w-8 h-8 rounded-xl bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 transition-all flex items-center justify-center focus:outline-none flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    `;
                    pollOptionsContainer.appendChild(div);
                    div.querySelector('input').focus();
                });
            }

            // Remove option button delegation
            if (pollOptionsContainer) {
                pollOptionsContainer.addEventListener('click', (e) => {
                    const removeBtn = e.target.closest('.remove-option-btn');
                    if (removeBtn) {
                        const wrapper = removeBtn.closest('.option-input-wrapper');
                        if (wrapper) {
                            wrapper.remove();
                            // Re-label placeholders
                            const wrappers = pollOptionsContainer.querySelectorAll('.option-input-wrapper');
                            wrappers.forEach((w, idx) => {
                                const input = w.querySelector('input');
                                if (input) {
                                    input.placeholder = `Option ${idx + 1}`;
                                }
                            });
                        }
                    }
                });
            }

            // Create Poll Submit Action
            if (createPollForm) {
                createPollForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    
                    const question = document.getElementById('poll-question-input').value.trim();
                    const optionsElements = Array.from(pollOptionsContainer.querySelectorAll('input[name="options[]"]'));
                    const options = optionsElements.map(el => el.value.trim()).filter(val => val !== '');
                    
                    if (options.length < 2) {
                        alert('You must provide at least 2 options.');
                        return;
                    }
                    
                    const expiresAt = document.getElementById('poll-expires-at-input').value;
                    const isAnonymous = document.getElementById('poll-is-anonymous-input').checked ? 1 : 0;
                    
                    const submitBtn = document.getElementById('submit-create-poll-btn');
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50');
                    
                    const payload = {
                        question: question,
                        options: options,
                        expires_at: expiresAt || null,
                        is_anonymous: isAnonymous,
                        group_id: activeContactId,
                        _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    };
                    
                    fetch('/chat/polls', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(res => res.json())
                    .then(data => {
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('opacity-50');
                        
                        if (data.success) {
                            closePollModal();
                            
                            // Append the message to the view
                            const messagesWrapper = document.getElementById('chat-messages');
                            if (messagesWrapper) {
                                const tempDiv = document.createElement('div');
                                tempDiv.innerHTML = data.message;
                                messagesWrapper.appendChild(tempDiv.firstElementChild);
                                scrollToBottom();
                                initAudioPlayers();
                            }
                        } else {
                            alert(data.message || 'Failed to create poll.');
                        }
                    })
                    .catch(err => {
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('opacity-50');
                        console.error('Create poll error:', err);
                        alert('Network error occurred.');
                    });
                });
            }

            // Handle voting change delegation in chat messages area
            document.addEventListener('change', (e) => {
                const radio = e.target.closest('.poll-vote-radio');
                if (radio) {
                    const pollCard = radio.closest('.poll-card');
                    const pollId = pollCard.getAttribute('data-poll-id');
                    const optionId = radio.value;
                    
                    // Check if poll is expired
                    if (pollCard.getAttribute('data-expired') === 'true') {
                        alert('This poll has expired.');
                        return;
                    }
                    
                    fetch(`/chat/polls/${pollId}/vote`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ option_id: optionId })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            updatePollUI(data.poll);
                        } else {
                            alert(data.message || 'Failed to register vote.');
                        }
                    })
                    .catch(err => console.error('Error voting on poll:', err));
                }
            });

            // Handle clear vote click delegation
            document.addEventListener('click', (e) => {
                const clearBtn = e.target.closest('.clear-poll-vote-btn');
                if (clearBtn) {
                    const pollId = clearBtn.getAttribute('data-poll-id');
                    const pollCard = clearBtn.closest('.poll-card');
                    
                    // Check if poll is expired
                    if (pollCard.getAttribute('data-expired') === 'true') {
                        alert('This poll has expired.');
                        return;
                    }
                    
                    fetch(`/chat/polls/${pollId}/vote`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            updatePollUI(data.poll);
                        } else {
                            alert(data.message || 'Failed to clear vote.');
                        }
                    })
                    .catch(err => console.error('Error clearing vote:', err));
                }
            });

            function updatePollUI(poll) {
                const pollCard = document.querySelector(`.poll-card[data-poll-id="${poll.id}"]`);
                if (!pollCard) return;
                
                pollCard.setAttribute('data-expired', poll.is_expired ? 'true' : 'false');
                
                // Locked badge
                const badgesContainer = pollCard.querySelector('.flex.items-center.space-x-1.flex-shrink-0');
                if (badgesContainer) {
                    let lockedBadge = badgesContainer.querySelector('.bg-rose-100');
                    if (poll.is_expired && !lockedBadge) {
                        lockedBadge = document.createElement('span');
                        lockedBadge.className = 'text-[9px] bg-rose-100 text-rose-700 px-1.5 py-0.5 rounded-full font-bold select-none';
                        lockedBadge.innerText = '🔒 Locked';
                        badgesContainer.appendChild(lockedBadge);
                    } else if (!poll.is_expired && lockedBadge) {
                        lockedBadge.remove();
                    }
                }
                
                // Total votes label
                const totalVotesLabel = pollCard.querySelector('.total-votes-label');
                if (totalVotesLabel) {
                    totalVotesLabel.innerText = `${poll.total_votes} total votes`;
                }
                
                // Remove vote button
                let clearBtn = pollCard.querySelector('.clear-poll-vote-btn');
                const footer = pollCard.querySelector('.border-t');
                if (poll.user_vote_option_id && !poll.is_expired) {
                    if (!clearBtn && footer) {
                        clearBtn = document.createElement('button');
                        clearBtn.type = 'button';
                        clearBtn.className = 'clear-poll-vote-btn text-indigo-500 hover:text-indigo-700 font-extrabold focus:outline-none transition-colors';
                        clearBtn.setAttribute('data-poll-id', poll.id);
                        clearBtn.innerText = 'Remove vote';
                        footer.appendChild(clearBtn);
                    }
                } else {
                    if (clearBtn) {
                        clearBtn.remove();
                    }
                }
                
                // Options update
                poll.options.forEach(opt => {
                    const optRow = pollCard.querySelector(`.option-row[data-option-id="${opt.id}"]`);
                    if (optRow) {
                        // Percentage text
                        const percentageText = optRow.querySelector('.percentage-text');
                        if (percentageText) {
                            percentageText.innerHTML = `${opt.percentage}% <span class="text-[10px] font-semibold text-slate-400">(${opt.votes_count})</span>`;
                        }
                        
                        // Fill width
                        const fill = optRow.querySelector('.progress-bar-fill');
                        if (fill) {
                            fill.style.width = `${opt.percentage}%`;
                        }
                        
                        // Radio state
                        const radio = optRow.querySelector('.poll-vote-radio');
                        if (radio) {
                            radio.checked = (poll.user_vote_option_id === opt.id);
                            if (poll.is_expired) {
                                radio.disabled = true;
                                radio.closest('label').classList.remove('cursor-pointer');
                                radio.closest('label').classList.add('cursor-not-allowed');
                            } else {
                                radio.disabled = false;
                                radio.closest('label').classList.remove('cursor-not-allowed');
                                radio.closest('label').classList.add('cursor-pointer');
                            }
                        }
                        
                        // Text style
                        const optionText = optRow.querySelector('.option-text');
                        if (optionText) {
                            if (poll.user_vote_option_id === opt.id) {
                                optionText.classList.add('text-indigo-600', 'font-extrabold');
                                optionText.classList.remove('text-slate-700');
                            } else {
                                optionText.classList.remove('text-indigo-600', 'font-extrabold');
                                optionText.classList.add('text-slate-700');
                            }
                        }
                        
                        // Voters avatars list (public poll)
                        let voterAvatarsContainer = optRow.querySelector('.voter-avatars-list');
                        if (!poll.is_anonymous && opt.voters.length > 0) {
                            if (!voterAvatarsContainer) {
                                voterAvatarsContainer = document.createElement('div');
                                voterAvatarsContainer.className = 'flex -space-x-1.5 overflow-hidden mt-2 mb-0.5 voter-avatars-list';
                                optRow.appendChild(voterAvatarsContainer);
                            }
                            
                            voterAvatarsContainer.innerHTML = opt.voters.map(v => `
                                <img class="inline-block h-5 w-5 rounded-full ring-2 ring-white object-cover select-none" 
                                     src="${v.avatar_url}" 
                                     alt="${escapeHtml(v.name)}" 
                                     title="${escapeHtml(v.name)}">
                            `).join('');
                        } else {
                            if (voterAvatarsContainer) {
                                voterAvatarsContainer.remove();
                            }
                        }
                    }
                });
            }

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
