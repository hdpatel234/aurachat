<x-app-layout>
    <!-- Quill Rich Text Editor CSS -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
    
    <style>
        /* Premium custom scrollbars */
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Quill premium customization */
        .ql-toolbar.ql-snow {
            border: none !important;
            border-bottom: 1px solid #e2e8f0 !important;
            background-color: #f8fafc;
            padding: 8px 16px !important;
        }
        .ql-container.ql-snow {
            border: none !important;
            font-family: 'Figtree', sans-serif !important;
            font-size: 15px !important;
        }
        .ql-editor {
            padding: 24px 32px !important;
            color: #334155;
            min-height: 100%;
        }
        .ql-editor.ql-blank::before {
            left: 32px !important;
            font-style: normal;
            color: #94a3b8;
        }

        /* Responsive height configurations */
        .editor-height {
            height: calc(100vh - 260px);
        }
    </style>

    <div class="py-0 sm:py-6 h-[calc(100vh-64px)] overflow-hidden bg-slate-50">
        <div class="max-w-7xl mx-auto h-full px-0 sm:px-6 lg:px-8">
            <div class="bg-white rounded-none sm:rounded-2xl shadow-none sm:shadow-sm border-0 sm:border border-slate-100 h-full flex overflow-hidden relative">
                
                <!-- 1. LEFT SIDEBAR: Notes List & Search -->
                <div id="notes-sidebar" class="w-full lg:w-80 flex flex-col border-r border-slate-100 bg-white h-full flex-shrink-0 transition-all duration-300">
                    <!-- Sidebar Header with Actions -->
                    <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                        <div>
                            <h2 class="text-base font-bold text-slate-800">Workspace Notes</h2>
                            <p class="text-xs text-slate-400">Share & collaborate on docs</p>
                        </div>
                        <button id="create-note-btn" class="p-2 rounded-xl text-indigo-600 bg-indigo-50 hover:bg-indigo-100 transition-colors shadow-sm" title="Create New Note">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Search Box -->
                    <div class="p-4 border-b border-slate-100">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </span>
                            <input type="text" 
                                   id="notes-search-input" 
                                   class="w-full pl-9 pr-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors" 
                                   placeholder="Search notes globally...">
                        </div>
                    </div>

                    <!-- Sidebar Category Tabs Navigation -->
                    <div class="flex border-b border-slate-100 text-xs font-bold text-slate-500" id="sidebar-tabs">
                        <button class="flex-1 py-3 text-center border-b-2 border-indigo-600 text-indigo-600 focus:outline-none" data-tab="my-notes">
                            My Notes
                        </button>
                        <button class="flex-1 py-3 text-center border-b-2 border-transparent hover:text-slate-700 focus:outline-none" data-tab="shared-notes">
                            Shared
                        </button>
                        <button class="flex-1 py-3 text-center border-b-2 border-transparent hover:text-slate-700 focus:outline-none" data-tab="team-notes">
                            Team Wiki
                        </button>
                    </div>

                    <!-- Notes Lists Container -->
                    <div class="flex-1 overflow-y-auto custom-scrollbar divide-y divide-slate-50 p-2 space-y-1">
                        <!-- My Notes List -->
                        <div id="list-my-notes" class="space-y-1">
                            @forelse($myNotes as $note)
                                <button class="w-full text-left p-3 rounded-xl hover:bg-slate-50 transition-colors flex flex-col note-item-btn" data-note-id="{{ $note->id }}">
                                    <div class="flex items-center justify-between w-full">
                                        <span class="text-sm font-semibold text-slate-800 truncate pr-2 note-title-display">{{ $note->title }}</span>
                                        <span class="text-[10px] uppercase font-bold text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded">{{ $note->visibility }}</span>
                                    </div>
                                    <span class="text-[10px] text-slate-400 mt-1">Updated {{ $note->updated_at->diffForHumans() }}</span>
                                </button>
                            @empty
                                <div class="text-center py-8 text-slate-400 text-xs no-notes-alert">No notes created yet.</div>
                            @endforelse
                        </div>

                        <!-- Shared Notes List -->
                        <div id="list-shared-notes" class="space-y-1 hidden">
                            @forelse($sharedNotes as $note)
                                <button class="w-full text-left p-3 rounded-xl hover:bg-slate-50 transition-colors flex flex-col note-item-btn" data-note-id="{{ $note->id }}">
                                    <div class="flex items-center justify-between w-full">
                                        <span class="text-sm font-semibold text-slate-800 truncate pr-2 note-title-display">{{ $note->title }}</span>
                                        <span class="text-[10px] uppercase font-bold text-indigo-500 bg-indigo-50 px-1.5 py-0.5 rounded">Shared</span>
                                    </div>
                                    <div class="flex items-center justify-between w-full mt-1.5">
                                        <span class="text-[10px] text-slate-400">By {{ $note->creator?->name }}</span>
                                        <span class="text-[9px] text-slate-400">Updated {{ $note->updated_at->diffForHumans() }}</span>
                                    </div>
                                </button>
                            @empty
                                <div class="text-center py-8 text-slate-400 text-xs no-notes-alert">No shared notes found.</div>
                            @endforelse
                        </div>

                        <!-- Team Notes List -->
                        <div id="list-team-notes" class="space-y-1 hidden">
                            @forelse($teamNotes as $note)
                                <button class="w-full text-left p-3 rounded-xl hover:bg-slate-50 transition-colors flex flex-col note-item-btn" data-note-id="{{ $note->id }}">
                                    <div class="flex items-center justify-between w-full">
                                        <span class="text-sm font-semibold text-slate-800 truncate pr-2 note-title-display">{{ $note->title }}</span>
                                        <span class="text-[10px] uppercase font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">{{ $note->visibility }}</span>
                                    </div>
                                    <div class="flex items-center justify-between w-full mt-1.5">
                                        <span class="text-[10px] text-slate-400">By {{ $note->creator?->name }}</span>
                                        <span class="text-[9px] text-slate-400">Updated {{ $note->updated_at->diffForHumans() }}</span>
                                    </div>
                                </button>
                            @empty
                                <div class="text-center py-8 text-slate-400 text-xs no-notes-alert">No team notes found.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- 2. MAIN CONTENT AREA: Empty Placeholder or Active Rich Text Editor -->
                <div id="notes-editor-panel" class="flex-1 flex flex-col bg-white h-full relative hidden lg:flex">
                    
                    <!-- EMPTY STATE -->
                    <div id="note-empty-state" class="flex-1 flex flex-col items-center justify-center p-8 text-center bg-slate-50 h-full">
                        <div class="max-w-md flex flex-col items-center">
                            <div class="w-20 h-20 rounded-3xl bg-indigo-50/80 flex items-center justify-center text-indigo-600 mb-6 shadow-sm border border-indigo-100/50">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <h2 class="text-lg font-bold text-slate-800 mb-2">Create & Collaborate</h2>
                            <p class="text-sm text-slate-500 mb-6 leading-relaxed">Select an existing note from the sidebar, or click the add button to start a new document. You can set visibility scope, assign collaborators, and track draft versions.</p>
                            <button id="create-note-empty-btn" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm hover:shadow-indigo-100 flex items-center space-x-2 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                <span>Create Your First Note</span>
                            </button>
                        </div>
                    </div>

                    <!-- ACTIVE NOTE VIEW (Hidden by default) -->
                    <div id="note-active-view" class="hidden flex flex-col h-full min-h-0 bg-white">
                        <!-- Top Toolbar Header -->
                        <div class="h-16 border-b border-slate-100 px-6 py-3 flex-shrink-0 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <!-- Back button (Mobile only) -->
                                <button id="mobile-back-btn" class="lg:hidden p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition-colors" title="Back to Notes List">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                    </svg>
                                </button>
                                <div>
                                    <span id="note-meta-creator" class="text-[10px] text-slate-400 block font-semibold">Creator: Loading...</span>
                                    <div class="flex items-center space-x-2">
                                        <select id="note-visibility-selector" class="text-xs bg-slate-50 border border-slate-200 rounded-lg py-1 px-2.5 font-bold text-slate-600 focus:outline-none focus:border-indigo-500 transition-colors">
                                            <option value="private">Private</option>
                                            <option value="team">Team Wiki</option>
                                            <option value="public">Public</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Header Actions -->
                            <div class="flex items-center space-x-2">
                                <!-- Save indicator & Save Button -->
                                <div class="flex items-center mr-2">
                                    <span id="save-status-indicator" class="text-xs text-slate-400 mr-2 italic hidden">All changes saved</span>
                                    <button id="save-note-btn" class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-sm transition-all flex items-center space-x-1.5" title="Save Note (Ctrl+S)">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                                        </svg>
                                        <span>Save</span>
                                    </button>
                                </div>

                                <!-- Share button -->
                                <button id="share-note-btn" class="p-2 rounded-xl text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 border border-slate-200 transition-all flex items-center space-x-1" title="Share with Collaborators">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                    </svg>
                                    <span class="text-xs font-semibold px-0.5">Share</span>
                                </button>

                                <!-- Version history button -->
                                <button id="toggle-history-btn" class="p-2 rounded-xl text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 border border-slate-200 transition-all flex items-center space-x-1" title="Version History">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="text-xs font-semibold px-0.5">History</span>
                                </button>

                                <!-- Delete button (disabled by default) -->
                                <button id="delete-note-btn" class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-slate-100 hover:border-rose-100 transition-colors" title="Delete Note">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Main Title Input -->
                        <div class="px-8 pt-6 pb-2 border-b border-slate-100">
                            <input type="text" 
                                   id="note-title-input" 
                                   class="w-full text-2xl font-extrabold text-slate-800 border-0 border-transparent focus:ring-0 focus:outline-none placeholder-slate-300 p-0" 
                                   placeholder="Untitled Note">
                        </div>

                        <!-- Editor Wrapper -->
                        <div class="flex-1 overflow-hidden relative">
                            <!-- Quill Rich Text Editor Container -->
                            <div class="editor-height overflow-y-auto custom-scrollbar" id="quill-editor-container">
                                <div id="quill-editor"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. VERSION HISTORY PANEL (Slide-out drawer) -->
                <div id="history-drawer" class="w-80 border-l border-slate-100 bg-white h-full flex flex-col hidden flex-shrink-0 z-20">
                    <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">Version History</h3>
                            <p class="text-[10px] text-slate-400">Revert changes and restore snapshots</p>
                        </div>
                        <button id="close-history-btn" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Version list -->
                    <div id="versions-timeline-container" class="flex-1 overflow-y-auto custom-scrollbar p-4 space-y-4">
                        <!-- Populated dynamically via JS -->
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- SHARE / COLLABORATORS MODAL -->
    <div id="share-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl border border-slate-100 overflow-hidden transform transition-all duration-300 scale-95 opacity-0" id="share-modal-content">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Share Note</h3>
                    <p class="text-xs text-slate-400">Manage private note access & collaborators</p>
                </div>
                <button id="close-share-modal" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form id="share-form" class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Select Collaborators</label>
                    <div class="max-h-60 overflow-y-auto border border-slate-150 rounded-xl divide-y divide-slate-100 px-3 bg-slate-50/50 custom-scrollbar">
                        @foreach($users as $user)
                            <label class="flex items-center space-x-3 py-3 cursor-pointer hover:bg-white rounded-lg px-2 transition-colors select-none">
                                <input type="checkbox" 
                                       name="collaborator_ids[]" 
                                       value="{{ $user->id }}" 
                                       class="collaborator-checkbox w-4.5 h-4.5 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500 transition-colors">
                                <img class="w-8 h-8 rounded-full object-cover ring-1 ring-slate-100" src="{{ $user->avatar_url }}" alt="{{ $user->name }}">
                                <span class="text-sm font-semibold text-slate-700">{{ $user->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                    <button type="button" 
                            id="cancel-share" 
                            class="px-4 py-2.5 text-xs font-semibold text-slate-500 hover:text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                        Cancel
                    </button>
                    <button type="submit" 
                            id="submit-share" 
                            class="px-4 py-2.5 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-sm transition-all">
                        Update Access
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- VERSION PREVIEW & RESTORE MODAL -->
    <div id="version-preview-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden">
        <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl border border-slate-100 overflow-hidden transform transition-all duration-300 scale-95 opacity-0 flex flex-col max-h-[85vh]" id="version-preview-modal-content">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between flex-shrink-0 bg-slate-50/50">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Version Preview</h3>
                    <p class="text-xs text-slate-400" id="version-preview-meta">Snapshot details</p>
                </div>
                <button id="close-version-preview-modal" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Snapshot content view -->
            <div class="flex-1 overflow-y-auto p-6 space-y-4 custom-scrollbar">
                <h2 id="version-preview-title" class="text-xl font-bold text-slate-800 border-b border-slate-100 pb-2"></h2>
                <div id="version-preview-body" class="prose max-w-none text-slate-600 leading-relaxed min-h-[150px] p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <!-- Loaded dynamically -->
                </div>
            </div>

            <!-- Action buttons -->
            <div class="p-4 border-t border-slate-100 bg-slate-50 flex items-center justify-end space-x-3 flex-shrink-0">
                <button type="button" 
                        id="cancel-version-restore" 
                        class="px-4 py-2 text-xs font-semibold text-slate-500 hover:text-slate-700 bg-white border border-slate-200 rounded-xl transition-all">
                    Close Preview
                </button>
                <button type="button" 
                        id="confirm-version-restore" 
                        class="px-4 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition-all flex items-center space-x-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89H18v3z"></path>
                    </svg>
                    <span>Restore This Version</span>
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
    <!-- Quill Rich Text Editor Script Library -->
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // State variables
            const currentUserId = {{ Auth::id() }};
            let activeNote = null;
            let quillEditor = null;
            let activeTab = 'my-notes';
            let autoSaveTimer = null;
            let hasChanges = false;
            let currentPreviewVersionId = null;

            // DOM elements
            const notesSidebar = document.getElementById('notes-sidebar');
            const notesEditorPanel = document.getElementById('notes-editor-panel');
            const noteEmptyState = document.getElementById('note-empty-state');
            const noteActiveView = document.getElementById('note-active-view');
            const noteTitleInput = document.getElementById('note-title-input');
            const noteVisibilitySelector = document.getElementById('note-visibility-selector');
            const noteMetaCreator = document.getElementById('note-meta-creator');
            const deleteNoteBtn = document.getElementById('delete-note-btn');
            const saveNoteBtn = document.getElementById('save-note-btn');
            const saveStatusIndicator = document.getElementById('save-status-indicator');
            const shareNoteBtn = document.getElementById('share-note-btn');
            const toggleHistoryBtn = document.getElementById('toggle-history-btn');
            
            // Sidebar tab buttons
            const tabButtons = document.querySelectorAll('#sidebar-tabs button');
            const listMyNotes = document.getElementById('list-my-notes');
            const listSharedNotes = document.getElementById('list-shared-notes');
            const listTeamNotes = document.getElementById('list-team-notes');
            
            // Search Input
            const notesSearchInput = document.getElementById('notes-search-input');
            
            // Drawer & Modals
            const historyDrawer = document.getElementById('history-drawer');
            const closeHistoryBtn = document.getElementById('close-history-btn');
            const versionsTimelineContainer = document.getElementById('versions-timeline-container');
            
            const shareModal = document.getElementById('share-modal');
            const shareModalContent = document.getElementById('share-modal-content');
            const closeShareModal = document.getElementById('close-share-modal');
            const shareForm = document.getElementById('share-form');
            const cancelShare = document.getElementById('cancel-share');
            
            const versionPreviewModal = document.getElementById('version-preview-modal');
            const versionPreviewModalContent = document.getElementById('version-preview-modal-content');
            const closeVersionPreviewModal = document.getElementById('close-version-preview-modal');
            const cancelVersionRestore = document.getElementById('cancel-version-restore');
            const confirmVersionRestore = document.getElementById('confirm-version-restore');
            const versionPreviewTitle = document.getElementById('version-preview-title');
            const versionPreviewBody = document.getElementById('version-preview-body');
            const versionPreviewMeta = document.getElementById('version-preview-meta');

            const mobileBackBtn = document.getElementById('mobile-back-btn');

            // 1. INITIALIZE RICH TEXT EDITOR
            function initQuill() {
                if (quillEditor) return;
                
                quillEditor = new Quill('#quill-editor', {
                    theme: 'snow',
                    placeholder: 'Type your documentation content here...',
                    modules: {
                        toolbar: [
                            [{ 'header': [1, 2, 3, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                            [{ 'color': [] }, { 'background': [] }],
                            ['code-block', 'blockquote'],
                            ['clean']
                        ]
                    }
                });

                // Listen for editor typing changes to set dirty status
                quillEditor.on('text-change', function() {
                    hasChanges = true;
                    showUnsavedStatus();
                });
            }

            // 2. SIDEBAR TAB BINDINGS
            tabButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    tabButtons.forEach(b => {
                        b.classList.remove('border-indigo-600', 'text-indigo-600');
                        b.classList.add('border-transparent', 'hover:text-slate-700');
                    });
                    this.classList.remove('border-transparent', 'hover:text-slate-700');
                    this.classList.add('border-indigo-600', 'text-indigo-600');
                    
                    activeTab = this.getAttribute('data-tab');
                    
                    listMyNotes.classList.add('hidden');
                    listSharedNotes.classList.add('hidden');
                    listTeamNotes.classList.add('hidden');
                    
                    if (activeTab === 'my-notes') {
                        listMyNotes.classList.remove('hidden');
                    } else if (activeTab === 'shared-notes') {
                        listSharedNotes.classList.remove('hidden');
                    } else if (activeTab === 'team-notes') {
                        listTeamNotes.classList.remove('hidden');
                    }
                });
            });

            // 3. SEARCH FILTER BINDINGS
            notesSearchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                
                document.querySelectorAll('.note-item-btn').forEach(btn => {
                    const titleText = btn.querySelector('.note-title-display').innerText.toLowerCase();
                    if (titleText.includes(query)) {
                        btn.style.display = 'flex';
                    } else {
                        btn.style.display = 'none';
                    }
                });

                // Handle empty search feedback per active section
                ['my-notes', 'shared-notes', 'team-notes'].forEach(tab => {
                    const listContainer = document.getElementById(`list-${tab}`);
                    const buttons = listContainer.querySelectorAll('.note-item-btn');
                    let visibleCount = 0;
                    buttons.forEach(b => {
                        if (b.style.display !== 'none') visibleCount++;
                    });

                    let alertDiv = listContainer.querySelector('.search-empty-feedback');
                    if (visibleCount === 0 && buttons.length > 0) {
                        if (!alertDiv) {
                            alertDiv = document.createElement('div');
                            alertDiv.className = 'text-center py-6 text-slate-400 text-xs search-empty-feedback';
                            alertDiv.innerText = 'No matching notes found.';
                            listContainer.appendChild(alertDiv);
                        }
                    } else if (alertDiv) {
                        alertDiv.remove();
                    }
                });
            });

            // 4. ACTION BUTTONS: CREATE NOTE
            const createBtns = [
                document.getElementById('create-note-btn'),
                document.getElementById('create-note-empty-btn')
            ];

            createBtns.forEach(btn => {
                if (btn) {
                    btn.addEventListener('click', function() {
                        const payload = {
                            title: 'Untitled Note',
                            content: '',
                            visibility: 'private',
                            _token: '{{ csrf_token() }}'
                        };

                        fetch('/notes', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify(payload)
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                // Add to UI notes list dynamically
                                appendNoteToSidebarList(data.note);
                                selectNote(data.note.id);
                            } else {
                                alert('Error creating note.');
                            }
                        })
                        .catch(err => {
                            console.error('Error creating note:', err);
                            alert('Network error. Check connection.');
                        });
                    });
                }
            });

            // 5. VIEWING A NOTE (LOAD DETAILS)
            function selectNote(noteId) {
                // Clear any existing autosave timers
                if (autoSaveTimer) clearInterval(autoSaveTimer);

                // Fetch details
                fetch(`/notes/${noteId}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            activeNote = data.note;
                            renderActiveNote();
                            
                            // Initialize editor and fill content
                            initQuill();
                            quillEditor.root.innerHTML = activeNote.content || '';
                            
                            // Highlight in sidebar list
                            highlightActiveNoteInSidebar(noteId);
                            
                            // Show editor panel, hide empty state
                            noteEmptyState.classList.add('hidden');
                            noteActiveView.classList.remove('hidden');

                            // Mobile responsive view toggle
                            if (window.innerWidth < 1024) {
                                notesSidebar.classList.add('hidden');
                                notesEditorPanel.classList.remove('hidden');
                            }

                            // Start a periodic backup auto-save loop (15 seconds)
                            autoSaveTimer = setInterval(autoSaveIfDirty, 15000);
                            hasChanges = false;
                            showSavedStatus();
                        } else {
                            alert('Error opening note.');
                        }
                    })
                    .catch(err => {
                        console.error('Fetch note details error:', err);
                        alert('Unable to load note details.');
                    });
            }

            // Render details (header values, permissions)
            function renderActiveNote() {
                noteTitleInput.value = activeNote.title || 'Untitled Note';
                noteVisibilitySelector.value = activeNote.visibility;
                noteMetaCreator.innerText = `Creator: ${activeNote.creator ? activeNote.creator.name : 'Unknown'}`;
                
                // Permission restrictions
                const isCreator = activeNote.created_by === currentUserId;
                
                if (isCreator) {
                    deleteNoteBtn.classList.remove('hidden');
                    noteVisibilitySelector.disabled = false;
                    shareNoteBtn.classList.remove('hidden');
                } else {
                    deleteNoteBtn.classList.add('hidden');
                    
                    // Collaborator can update notes, but cannot change visibility or edit sharing
                    noteVisibilitySelector.disabled = true;
                    shareNoteBtn.classList.add('hidden');
                }

                // If history panel is open, refresh version log
                if (!historyDrawer.classList.contains('hidden')) {
                    fetchAndRenderVersions();
                }
            }

            // Click listener for note items
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.note-item-btn');
                if (btn) {
                    const noteId = btn.getAttribute('data-note-id');
                    selectNote(noteId);
                }
            });

            // Mobile view back navigation
            mobileBackBtn.addEventListener('click', function() {
                notesSidebar.classList.remove('hidden');
                notesEditorPanel.classList.add('hidden');
            });

            // Highlight chosen item in list
            function highlightActiveNoteInSidebar(noteId) {
                document.querySelectorAll('.note-item-btn').forEach(btn => {
                    if (btn.getAttribute('data-note-id') == noteId) {
                        btn.classList.add('bg-indigo-50/70', 'ring-1', 'ring-indigo-100');
                    } else {
                        btn.classList.remove('bg-indigo-50/70', 'ring-1', 'ring-indigo-100');
                    }
                });
            }

            // Save status indicators
            function showUnsavedStatus() {
                saveStatusIndicator.innerText = 'Unsaved changes';
                saveStatusIndicator.classList.remove('hidden');
                saveStatusIndicator.classList.add('text-amber-500');
                saveStatusIndicator.classList.remove('text-slate-400');
            }

            function showSavingStatus() {
                saveStatusIndicator.innerText = 'Saving...';
                saveStatusIndicator.classList.remove('hidden');
                saveStatusIndicator.classList.remove('text-amber-500');
                saveStatusIndicator.classList.add('text-slate-400');
            }

            function showSavedStatus() {
                saveStatusIndicator.innerText = 'All changes saved';
                saveStatusIndicator.classList.remove('hidden');
                saveStatusIndicator.classList.remove('text-amber-500');
                saveStatusIndicator.classList.add('text-slate-400');
                setTimeout(() => {
                    if (!hasChanges && saveStatusIndicator.innerText === 'All changes saved') {
                        saveStatusIndicator.classList.add('hidden');
                    }
                }, 3000);
            }

            // Add new created note to DOM sidebar list
            function appendNoteToSidebarList(note) {
                const list = document.getElementById('list-my-notes');
                const existingAlert = list.querySelector('.no-notes-alert');
                if (existingAlert) existingAlert.remove();

                const btn = document.createElement('button');
                btn.className = 'w-full text-left p-3 rounded-xl hover:bg-slate-50 transition-colors flex flex-col note-item-btn';
                btn.setAttribute('data-note-id', note.id);
                btn.innerHTML = `
                    <div class="flex items-center justify-between w-full">
                        <span class="text-sm font-semibold text-slate-800 truncate pr-2 note-title-display">${note.title}</span>
                        <span class="text-[10px] uppercase font-bold text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded">${note.visibility}</span>
                    </div>
                    <span class="text-[10px] text-slate-400 mt-1">Updated Just now</span>
                `;
                list.insertBefore(btn, list.firstChild);
            }

            // Update details in sidebar row after saving changes
            function updateSidebarNoteRow(note) {
                const btn = document.querySelector(`.note-item-btn[data-note-id="${note.id}"]`);
                if (btn) {
                    btn.querySelector('.note-title-display').innerText = note.title;
                    const visibilityBadge = btn.querySelector('.note-title-display').nextElementSibling;
                    if (visibilityBadge) {
                        visibilityBadge.innerText = note.visibility;
                    }
                }
            }

            // 6. SAVE ACTIONS (MANUAL & AUTOSAVE)
            function saveNote() {
                if (!activeNote) return;

                showSavingStatus();

                const payload = {
                    title: noteTitleInput.value.trim() || 'Untitled Note',
                    content: quillEditor.root.innerHTML,
                    visibility: noteVisibilitySelector.value,
                    _token: '{{ csrf_token() }}'
                };

                fetch(`/notes/${activeNote.id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(payload)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        activeNote = data.note;
                        hasChanges = false;
                        showSavedStatus();
                        
                        // Sync values
                        updateSidebarNoteRow(data.note);
                        
                        // Update version list dynamically if history sidebar is visible
                        if (!historyDrawer.classList.contains('hidden')) {
                            fetchAndRenderVersions();
                        }
                    } else {
                        saveStatusIndicator.innerText = 'Failed to save';
                        saveStatusIndicator.classList.add('text-rose-500');
                    }
                })
                .catch(err => {
                    console.error('Update note error:', err);
                    saveStatusIndicator.innerText = 'Connection error';
                    saveStatusIndicator.classList.add('text-rose-500');
                });
            }

            function autoSaveIfDirty() {
                if (hasChanges && activeNote) {
                    saveNote();
                }
            }

            // Trigger saving on button click
            saveNoteBtn.addEventListener('click', saveNote);

            // Listen for key combinations (Ctrl + S)
            window.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                    if (activeNote) {
                        e.preventDefault();
                        saveNote();
                    }
                }
            });

            // Set dirty state when title is changed
            noteTitleInput.addEventListener('input', function() {
                hasChanges = true;
                showUnsavedStatus();
            });

            // Set dirty state when visibility selector changes, and auto-save it immediately
            noteVisibilitySelector.addEventListener('change', function() {
                hasChanges = true;
                saveNote();
            });

            // 7. SHARE & COLLABORATORS DIALOG ACTIONS
            shareNoteBtn.addEventListener('click', function() {
                if (!activeNote) return;

                // Load existing checkboxes
                const collaboratorIds = activeNote.collaborators.map(c => c.id);
                document.querySelectorAll('.collaborator-checkbox').forEach(cb => {
                    cb.checked = collaboratorIds.includes(parseInt(cb.value));
                });

                // Display modal
                shareModal.classList.remove('hidden');
                setTimeout(() => {
                    shareModalContent.classList.remove('scale-95', 'opacity-0');
                    shareModalContent.classList.add('scale-100', 'opacity-100');
                }, 50);
            });

            function closeShare() {
                shareModalContent.classList.remove('scale-100', 'opacity-100');
                shareModalContent.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    shareModal.classList.add('hidden');
                }, 200);
            }

            closeShareModal.addEventListener('click', closeShare);
            cancelShare.addEventListener('click', closeShare);

            shareForm.addEventListener('submit', function(e) {
                e.preventDefault();
                if (!activeNote) return;

                const selectedIds = [];
                document.querySelectorAll('.collaborator-checkbox:checked').forEach(cb => {
                    selectedIds.push(parseInt(cb.value));
                });

                fetch(`/notes/${activeNote.id}/collaborators`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ collaborator_ids: selectedIds })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        activeNote.collaborators = data.collaborators;
                        closeShare();
                    } else {
                        alert('Failed to update collaborators.');
                    }
                })
                .catch(err => {
                    console.error('Update collaborators error:', err);
                    alert('Network error. Check connection.');
                });
            });

            // 8. NOTE DELETION
            deleteNoteBtn.addEventListener('click', function() {
                if (!activeNote) return;

                if (confirm('Are you sure you want to permanently delete this note? This action cannot be undone.')) {
                    fetch(`/notes/${activeNote.id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            // Remove from sidebar list
                            const row = document.querySelector(`.note-item-btn[data-note-id="${activeNote.id}"]`);
                            if (row) row.remove();
                            
                            // Reset state
                            activeNote = null;
                            noteActiveView.classList.add('hidden');
                            noteEmptyState.classList.remove('hidden');
                            historyDrawer.classList.add('hidden');
                            
                            if (autoSaveTimer) clearInterval(autoSaveTimer);
                            
                            // Responsive view reset
                            if (window.innerWidth < 1024) {
                                notesSidebar.classList.remove('hidden');
                                notesEditorPanel.classList.add('hidden');
                            }
                        } else {
                            alert('Error deleting note: ' + data.message);
                        }
                    })
                    .catch(err => {
                        console.error('Delete note error:', err);
                        alert('Network error occurred.');
                    });
                }
            });

            // 9. VERSION HISTORY TIMELINE DRAWER
            toggleHistoryBtn.addEventListener('click', function() {
                if (!activeNote) return;

                if (historyDrawer.classList.contains('hidden')) {
                    historyDrawer.classList.remove('hidden');
                    fetchAndRenderVersions();
                } else {
                    historyDrawer.classList.add('hidden');
                }
            });

            closeHistoryBtn.addEventListener('click', function() {
                historyDrawer.classList.add('hidden');
            });

            function fetchAndRenderVersions() {
                if (!activeNote) return;

                versionsTimelineContainer.innerHTML = `
                    <div class="flex items-center justify-center py-12 text-slate-400">
                        <svg class="w-5 h-5 animate-spin mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span class="text-xs">Loading versions...</span>
                    </div>
                `;

                // Reload note object to get latest versions list
                fetch(`/notes/${activeNote.id}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            activeNote = data.note;
                            renderVersionsList(data.note.versions);
                        }
                    })
                    .catch(err => {
                        console.error('Reload versions error:', err);
                        versionsTimelineContainer.innerHTML = '<span class="text-rose-500 font-semibold text-xs text-center py-6">Failed to load history</span>';
                    });
            }

            function renderVersionsList(versions) {
                versionsTimelineContainer.innerHTML = '';
                
                if (!versions || versions.length === 0) {
                    versionsTimelineContainer.innerHTML = '<div class="text-center py-10 text-slate-400 text-xs">No version checkpoints found.</div>';
                    return;
                }

                versions.forEach((v, index) => {
                    const date = new Date(v.created_at);
                    const formattedDate = date.toLocaleDateString(undefined, {month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit'});
                    
                    const div = document.createElement('div');
                    div.className = 'relative pl-6 border-l border-slate-200 pb-4 last:pb-0';
                    
                    // Bullet decoration
                    div.innerHTML = `
                        <span class="absolute left-[-5px] top-1.5 h-2.5 w-2.5 rounded-full border-2 border-indigo-500 bg-white"></span>
                        <div class="space-y-1">
                            <span class="text-[11px] font-bold text-slate-700 block">${formattedDate}</span>
                            <span class="text-[10px] text-slate-400 block">Edited by ${v.user ? v.user.name : 'Unknown'}</span>
                            <button type="button" class="text-[10px] font-bold text-indigo-600 hover:text-indigo-800 transition-colors flex items-center space-x-0.5 pt-1 preview-version-btn" data-version-id="${v.id}">
                                <span>Preview & Restore</span>
                            </button>
                        </div>
                    `;
                    versionsTimelineContainer.appendChild(div);
                });
            }

            // Click delegator for preview buttons
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.preview-version-btn');
                if (btn) {
                    const versionId = btn.getAttribute('data-version-id');
                    const versionObj = activeNote.versions.find(v => v.id == versionId);
                    if (versionObj) {
                        currentPreviewVersionId = versionId;
                        
                        // Fill preview modal fields
                        const dateObj = new Date(versionObj.created_at);
                        const formatted = dateObj.toLocaleDateString(undefined, {month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit'});
                        versionPreviewMeta.innerText = `Checkpoint from ${formatted} by ${versionObj.user ? versionObj.user.name : 'Unknown'}`;
                        versionPreviewTitle.innerText = versionObj.title || 'Untitled Note';
                        
                        // Clean content preview (safely handles HTML generated by Quill)
                        versionPreviewBody.innerHTML = versionObj.content || '<em class="text-slate-400">Empty draft content</em>';
                        
                        // Open modal
                        versionPreviewModal.classList.remove('hidden');
                        setTimeout(() => {
                            versionPreviewModalContent.classList.remove('scale-95', 'opacity-0');
                            versionPreviewModalContent.classList.add('scale-100', 'opacity-100');
                        }, 50);
                    }
                }
            });

            function closeVersionPreview() {
                versionPreviewModalContent.classList.remove('scale-100', 'opacity-100');
                versionPreviewModalContent.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    versionPreviewModal.classList.add('hidden');
                }, 200);
            }

            closeVersionPreviewModal.addEventListener('click', closeVersionPreview);
            cancelVersionRestore.addEventListener('click', closeVersionPreview);

            // Execute restore
            confirmVersionRestore.addEventListener('click', function() {
                if (!activeNote || !currentPreviewVersionId) return;

                fetch(`/notes/${activeNote.id}/versions/${currentPreviewVersionId}/restore`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        activeNote = data.note;
                        
                        // Reload editor
                        quillEditor.root.innerHTML = data.note.content || '';
                        noteTitleInput.value = data.note.title || 'Untitled Note';
                        
                        // Update lists
                        updateSidebarNoteRow(data.note);
                        
                        closeVersionPreview();
                        
                        // Refresh version list
                        fetchAndRenderVersions();
                    } else {
                        alert('Failed to restore version.');
                    }
                })
                .catch(err => {
                    console.error('Error restoring note version:', err);
                    alert('Network error occurred during restore.');
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
