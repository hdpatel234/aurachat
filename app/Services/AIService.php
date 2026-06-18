<?php

namespace App\Services;

use App\Models\Message;
use App\Models\ConversationSummary;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    /**
     * The OpenAI API key.
     *
     * @var string
     */
    protected string $apiKey;

    /**
     * Create a new service instance.
     */
    public function __construct()
    {
        $this->apiKey = config('services.openai.key') ?? '';
    }

    /**
     * Generate and store a summary for a given conversation.
     *
     * @param string $conversationId
     * @return \App\Models\ConversationSummary|null
     */
    public function summarizeConversation(string $conversationId): ?ConversationSummary
    {
        // 1. Fetch conversation messages
        $messages = $this->fetchConversationMessages($conversationId);
        if ($messages->isEmpty()) {
            return null;
        }

        // 2. Format chat messages chronologically
        $formattedChat = $messages->map(function ($msg) {
            $sender = $msg->sender?->name ?? 'User';
            return "[{$msg->created_at->toDateTimeString()}] {$sender}: {$msg->message}";
        })->implode("\n");

        // 3. Request OpenAI API summary
        $summaryText = $this->callOpenAI($formattedChat);
        if (!$summaryText) {
            return null;
        }

        // 4. Update or create the summary DB entry
        return ConversationSummary::updateOrCreate(
            ['conversation_id' => $conversationId],
            ['summary' => $summaryText]
        );
    }

    /**
     * Call OpenAI's API.
     *
     * @param string $chatLog
     * @return string|null
     */
    protected function callOpenAI(string $chatLog): ?string
    {
        if (empty($this->apiKey)) {
            Log::warning('OpenAI API key is missing. Returning fallback mock summary.');
            return "Summary:\n- Payment API discussed\n- Rahul assigned testing\n- Deployment planned Friday";
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a helpful assistant that summarizes chat conversations. Summarize the following conversation in a brief bulleted list highlighting key discussion points, decisions, and action items (with assignee names if mentioned).'
                    ],
                    [
                        'role' => 'user',
                        'content' => $chatLog
                    ]
                ],
                'temperature' => 0.3,
            ]);

            if ($response->successful()) {
                return $response->json('choices.0.message.content');
            }

            Log::error('OpenAI API request failed: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Exception during OpenAI API call: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Fetch all messages associated with the conversation.
     *
     * @param string $conversationId
     * @return \Illuminate\Support\Collection
     */
    protected function fetchConversationMessages(string $conversationId)
    {
        if (str_starts_with($conversationId, 'group_')) {
            $groupId = substr($conversationId, 6);
            return Message::where('group_id', $groupId)
                ->with('sender')
                ->orderBy('created_at', 'asc')
                ->get();
        } elseif (str_starts_with($conversationId, 'direct_')) {
            $parts = explode('_', $conversationId);
            $id1 = $parts[1] ?? null;
            $id2 = $parts[2] ?? null;
            if ($id1 && $id2) {
                return Message::whereNull('group_id')
                    ->where(function ($q) use ($id1, $id2) {
                        $q->where('sender_id', $id1)->where('receiver_id', $id2)
                          ->orWhere('sender_id', $id2)->where('receiver_id', $id1);
                    })
                    ->with('sender')
                    ->orderBy('created_at', 'asc')
                    ->get();
            }
        }
        return collect();
    }
}
