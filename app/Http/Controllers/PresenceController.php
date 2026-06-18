<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ChatService;
use Illuminate\Support\Facades\Auth;

class PresenceController extends Controller
{
    protected ChatService $chatService;

    public function __construct(ChatService $chatService)
    {
        $this->chatService = $chatService;
    }

    /**
     * Update the authenticated user's presence status in the database.
     */
    public function updateStatus(Request $request)
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $isOnline = (bool) $request->input('is_online', false);
        $this->chatService->updateUserStatus($userId, $isOnline);

        broadcast(new \App\Events\UserPresenceChanged($userId, $isOnline, now()))->toOthers();

        if ($isOnline) {
            $this->chatService->markMessagesAsDeliveredForUser($userId);
        }

        return response()->json([
            'success' => true,
            'is_online' => $isOnline,
            'last_seen' => now()->toISOString()
        ]);
    }
}
