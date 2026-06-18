<div class="flex flex-col p-4 md:p-6 min-h-full justify-end" id="chat-messages-inner">
    @forelse($messages as $message)
        @include('chat.partials.single-message', ['message' => $message])
    @empty
        <div class="flex flex-col items-center justify-center py-20 text-gray-400 h-full" id="empty-messages-placeholder">
            <div class="p-4 rounded-full bg-indigo-50/50 mb-4 text-indigo-500/80">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
            </div>
            <p class="text-sm font-semibold text-gray-900">Say hello to {{ $contact->name }}!</p>
            <p class="text-xs text-gray-400 mt-1">Send a message or file to start the conversation.</p>
        </div>
    @endforelse
</div>
