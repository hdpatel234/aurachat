<?php

namespace App\Http\Controllers;

use App\Models\ConversationMemory;
use App\Models\Group;
use App\Services\AIMemoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ConversationMemoryController extends Controller
{
    protected AIMemoryService $memoryService;

    /**
     * Create a new controller instance.
     */
    public function __construct(AIMemoryService $memoryService)
    {
        $this->memoryService = $memoryService;
    }

    /**
     * Fetch all memories associated with a conversation.
     *
     * @param string $conversationId
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(string $conversationId)
    {
        $userId = Auth::id();

        if (!$this->authorizeConversation($conversationId, $userId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $category = request()->query('category');
        $query = ConversationMemory::where('conversation_id', $conversationId)->orderBy('created_at', 'desc');

        if ($category && in_array($category, ['project', 'deployment', 'bug', 'decision', 'meeting', 'task'])) {
            $query->where('category', $category);
        }

        $memories = $query->get()->map(function ($memory) {
            return [
                'id' => $memory->id,
                'conversation_id' => $memory->conversation_id,
                'message_id' => $memory->message_id,
                'memory_text' => $memory->memory_text,
                'category' => $memory->category,
                'created_at' => $memory->created_at->diffForHumans(),
            ];
        });

        return response()->json([
            'success' => true,
            'memories' => $memories,
        ]);
    }

    /**
     * Ask a question based on stored memories of a conversation.
     *
     * @param string $conversationId
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function ask(string $conversationId, Request $request)
    {
        $userId = Auth::id();

        if (!$this->authorizeConversation($conversationId, $userId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'question' => 'required|string|min:3|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $question = $request->input('question');
        $answer = $this->memoryService->askQuestion($conversationId, $question);

        return response()->json([
            'success' => true,
            'answer' => $answer,
        ]);
    }

    /**
     * Delete an individual memory.
     *
     * @param ConversationMemory $memory
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(ConversationMemory $memory)
    {
        $userId = Auth::id();

        if (!$this->authorizeConversation($memory->conversation_id, $userId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $memory->delete();

        return response()->json([
            'success' => true,
            'message' => 'Memory deleted successfully.'
        ]);
    }

    /**
     * Helper to validate user has access to this conversation.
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
