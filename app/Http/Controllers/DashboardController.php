<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ChatService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected ChatService $chatService;

    public function __construct(ChatService $chatService)
    {
        $this->chatService = $chatService;
    }

    /**
     * Show the application dashboard.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $search = $request->query('search');

        $contactsList = $this->chatService->getContactList($userId, $search);
        $groupsList = $this->chatService->getGroupList($userId, $search);

        // Combine contacts and groups, and sort by latest message time
        $chats = $contactsList->concat($groupsList)->sortByDesc(function ($chat) {
            if ($chat->last_message) {
                return $chat->last_message->created_at->timestamp;
            }
            return 0;
        })->values();

        if ($request->ajax()) {
            return view('chat.partials.contacts', ['contacts' => $chats])->render();
        }

        // Fetch and mark undelivered messages as delivered
        $undeliveredMessages = \App\Models\Message::where('receiver_id', $userId)
            ->where('is_delivered', false)
            ->where('is_read', false)
            ->where('is_seen', false)
            ->get();

        foreach ($undeliveredMessages as $msg) {
            $msg->update(['is_delivered' => true]);
            broadcast(new \App\Events\MessageDelivered($userId, $msg->sender_id, $msg->id))->toOthers();
        }

        // Fetch unread messages that arrived while offline or not logged in
        $unreadMessages = \App\Models\Message::where('receiver_id', $userId)
            ->where('is_read', false)
            ->with('sender')
            ->latest()
            ->get()
            ->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'sender_id' => $msg->sender_id,
                    'sender_name' => $msg->sender?->name ?? 'User',
                    'message' => $msg->message ? \Illuminate\Support\Str::limit($msg->message, 50) : 'Sent a file attachment',
                    'created_at' => $msg->created_at->diffForHumans()
                ];
            });

        $mutedUserIds = \App\Models\UserRelationship::where('user_id', $userId)
            ->where('is_muted', true)
            ->pluck('contact_id')
            ->toArray();

        $blockedUserIds = \App\Models\UserRelationship::where('user_id', $userId)
            ->where('is_blocked', true)
            ->pluck('contact_id')
            ->toArray();

        $blockedByUserIds = \App\Models\UserRelationship::where('contact_id', $userId)
            ->where('is_blocked', true)
            ->pluck('user_id')
            ->toArray();

        return view('dashboard', [
            'contacts' => $chats, 
            'unreadMessages' => $unreadMessages,
            'mutedUserIds' => $mutedUserIds,
            'blockedUserIds' => $blockedUserIds,
            'blockedByUserIds' => $blockedByUserIds,
        ]);
    }
}
