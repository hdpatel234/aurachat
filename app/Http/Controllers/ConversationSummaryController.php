<?php

namespace App\Http\Controllers;

use App\Models\ConversationSummary;
use App\Models\Group;
use App\Models\User;
use App\Jobs\SummarizeConversationJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConversationSummaryController extends Controller
{
    /**
     * Get the active summary for a conversation.
     *
     * @param string $conversationId
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(string $conversationId)
    {
        $userId = Auth::id();
        
        // Authorize access
        if (!$this->authorizeConversation($conversationId, $userId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $summary = ConversationSummary::where('conversation_id', $conversationId)->first();

        return response()->json([
            'success' => true,
            'summary' => $summary ? $summary->summary : null,
            'updated_at' => $summary ? $summary->updated_at->diffForHumans() : null
        ]);
    }

    /**
     * Queue a summarization job manually.
     *
     * @param string $conversationId
     * @return \Illuminate\Http\JsonResponse
     */
    public function trigger(string $conversationId)
    {
        $userId = Auth::id();
        
        // Authorize access
        if (!$this->authorizeConversation($conversationId, $userId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Dispatch job to queue
        SummarizeConversationJob::dispatch($conversationId);

        return response()->json([
            'success' => true,
            'message' => 'Conversation summarization has been queued. Please wait a moment.'
        ]);
    }

    /**
     * Helper to validate user has access to this conversation.
     *
     * @param string $conversationId
     * @param int $userId
     * @return bool
     */
    protected function authorizeConversation(string $conversationId, int $userId): bool
    {
        if (str_starts_with($conversationId, 'group_')) {
            $groupId = substr($conversationId, 6);
            $group = Group::find($groupId);
            return $group && $group->members->contains($userId);
        } elseif (str_starts_with($conversationId, 'direct_')) {
            $parts = explode('_', $conversationId);
            $id1 = isset($parts[1]) ? (int) $parts[1] : 0;
            $id2 = isset($parts[2]) ? (int) $parts[2] : 0;
            
            return ($userId === $id1 || $userId === $id2);
        }
        return false;
    }
}
