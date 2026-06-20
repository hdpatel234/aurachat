<?php

namespace App\Services;

use App\Models\Message;
use App\Models\ConversationMemory;
use App\Services\Memory\MemoryIndexInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIMemoryService
{
    /**
     * The OpenAI API key.
     */
    protected string $apiKey;

    /**
     * The memory indexer.
     */
    protected MemoryIndexInterface $memoryIndex;

    /**
     * Create a new service instance.
     */
    public function __construct(MemoryIndexInterface $memoryIndex)
    {
        $this->memoryIndex = $memoryIndex;
        $this->apiKey = config('services.openai.key') ?? '';
    }

    /**
     * Process a message for potential memory extraction.
     *
     * @param Message $message
     * @return ConversationMemory|null
     */
    public function processMessage(Message $message): ?ConversationMemory
    {
        if (empty($message->message)) {
            return null;
        }

        $conversationId = $message->group_id 
            ? 'group_' . $message->group_id 
            : 'direct_' . min($message->sender_id, $message->receiver_id) . '_' . max($message->sender_id, $message->receiver_id);

        $extraction = $this->extractMemoryFromText($message->message, $message->sender?->name ?? 'User');

        if ($extraction && $extraction['is_important']) {
            $memory = ConversationMemory::create([
                'conversation_id' => $conversationId,
                'message_id' => $message->id,
                'memory_text' => $extraction['memory_text'],
                'category' => $extraction['category'],
            ]);

            // Index the memory
            $this->memoryIndex->index($memory);

            return $memory;
        }

        return null;
    }

    /**
     * Extract memory text and category using OpenAI or fallback logic.
     *
     * @param string $text
     * @param string $senderName
     * @return array|null
     */
    protected function extractMemoryFromText(string $text, string $senderName): ?array
    {
        if (empty($this->apiKey)) {
            return $this->fallbackExtract($text, $senderName);
        }

        try {
            $prompt = "You are a specialized AI system that analyzes chat messages for long-term memory. "
                . "Analyze the incoming message and determine if it contains key information that should be stored permanently.\n\n"
                . "Key categories:\n"
                . "- decision: e.g., 'We decided to use Stripe for payments', 'Haresh agreed to release on Friday'\n"
                . "- project: e.g., 'Our database schema uses UUIDs', 'Nexora is a team communication platform'\n"
                . "- deployment: e.g., 'Deployment is scheduled for Friday evening'\n"
                . "- bug: e.g., 'We resolved the memory leak in the socket server', 'Fix the auth endpoint 404 error'\n"
                . "- meeting: e.g., 'Agreed to sync tomorrow at 10 AM', 'Meeting notes: marketing plan approved'\n"
                . "- task: e.g., 'Haresh needs to write the API docs', 'Assigned testing to Rahul'\n\n"
                . "Message: \"{$text}\"\n"
                . "Sender: {$senderName}\n\n"
                . "If the message contains important information belonging to one of these categories, respond ONLY with a JSON object format (no markdown code blocks, no formatting):\n"
                . "{\n"
                . "  \"is_important\": true,\n"
                . "  \"category\": \"decision|project|deployment|bug|meeting|task\",\n"
                . "  \"memory_text\": \"A concise, clear statement of the fact/decision (e.g. 'Haresh decided to use Stripe for payment integration next week.')\"\n"
                . "}\n"
                . "If it is NOT important, respond with:\n"
                . "{\n"
                . "  \"is_important\": false\n"
                . "}";

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.2,
            ]);

            if ($response->successful()) {
                $rawContent = trim($response->json('choices.0.message.content'));
                // Remove potential markdown code wrappers if model included them
                $rawContent = preg_replace('/^```(?:json)?\s*/i', '', $rawContent);
                $rawContent = preg_replace('/\s*```$/', '', $rawContent);
                $data = json_decode($rawContent, true);

                if (json_last_error() === JSON_ERROR_NONE && isset($data['is_important'])) {
                    return $data;
                }
            }

            Log::error('OpenAI Memory extraction failed: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Exception during OpenAI Memory extraction: ' . $e->getMessage());
        }

        // Graceful fallback to regex logic if HTTP call fails
        return $this->fallbackExtract($text, $senderName);
    }

    /**
     * Fallback regex keyword parser.
     *
     * @param string $text
     * @param string $senderName
     * @return array
     */
    protected function fallbackExtract(string $text, string $senderName): array
    {
        $category = null;
        $memoryText = null;

        if (preg_match('/(decide|decided|decision|agreed|agreement|we will use|we\'ll use|chose|settled on)/i', $text)) {
            $category = 'decision';
            $memoryText = "{$senderName} decided or agreed: \"{$text}\"";
        } elseif (preg_match('/(deploy|deployment|release|production|staging|live)/i', $text)) {
            $category = 'deployment';
            $memoryText = "Deployment discussion: \"{$text}\" (by {$senderName})";
        } elseif (preg_match('/(bug|fix|resolved|error|broken|issue|crash|fault)/i', $text)) {
            $category = 'bug';
            $memoryText = "Bug/fix status: \"{$text}\" (by {$senderName})";
        } elseif (preg_match('/(meeting|sync|discuss|call|meet)/i', $text)) {
            $category = 'meeting';
            $memoryText = "Meeting details: \"{$text}\" (by {$senderName})";
        } elseif (preg_match('/(task|todo|assign|assigned|needs to|must do)/i', $text)) {
            $category = 'task';
            $memoryText = "Task action item: \"{$text}\" (by {$senderName})";
        } elseif (preg_match('/(project|architecture|database|db schema|repository)/i', $text)) {
            $category = 'project';
            $memoryText = "Project details: \"{$text}\" (by {$senderName})";
        }

        return [
            'is_important' => !is_null($category),
            'category' => $category,
            'memory_text' => $memoryText,
        ];
    }

    /**
     * Synthesize an answer to a question using the conversation's memories.
     *
     * @param string $conversationId
     * @param string $question
     * @return string
     */
    public function askQuestion(string $conversationId, string $question): string
    {
        // 1. Retrieve matching memories from indexer
        $memories = $this->memoryIndex->search($conversationId, $question, 8);

        if ($memories->isEmpty()) {
            return "I couldn't find any relevant decisions, discussions, or meeting outcomes in my memory.";
        }

        if (empty($this->apiKey)) {
            return $this->fallbackSynthesize($question, $memories);
        }

        try {
            $memoryList = $memories->map(function ($m) {
                return "- [" . ucfirst($m->category) . "] " . $m->memory_text . " (Recorded: " . $m->created_at->toDateTimeString() . ")";
            })->implode("\n");

            $prompt = "You are a helpful team AI assistant. Answer the user's question based ONLY on the following extracted conversation memories. "
                . "Synthesize a concise, clear, and direct answer. Cite dates if mentioned. "
                . "If the memories do not contain the answer, say 'I couldn't find an answer to that in my memory.'\n\n"
                . "Question: \"{$question}\"\n\n"
                . "Memories:\n{$memoryList}";

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.3,
            ]);

            if ($response->successful()) {
                return trim($response->json('choices.0.message.content'));
            }

            Log::error('OpenAI Answer synthesis failed: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Exception during OpenAI Answer synthesis: ' . $e->getMessage());
        }

        return $this->fallbackSynthesize($question, $memories);
    }

    /**
     * Fallback response synthesizer when OpenAI is unavailable.
     *
     * @param string $question
     * @param \Illuminate\Support\Collection $memories
     * @return string
     */
    protected function fallbackSynthesize(string $question, $memories): string
    {
        $intro = "Based on the stored memories, here is what I found:\n\n";
        $memoryLines = $memories->map(function ($m) {
            return "- **[" . ucfirst($m->category) . "]** " . $m->memory_text . " _(" . $m->created_at->diffForHumans() . ")_";
        })->implode("\n");

        return $intro . $memoryLines;
    }
}
