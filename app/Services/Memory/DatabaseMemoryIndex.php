<?php

namespace App\Services\Memory;

use App\Models\ConversationMemory;
use Illuminate\Support\Collection;

class DatabaseMemoryIndex implements MemoryIndexInterface
{
    /**
     * Index a new memory entry.
     *
     * @param ConversationMemory $memory
     * @return void
     */
    public function index(ConversationMemory $memory): void
    {
        // For a simple database index, the record is already saved in MySQL/SQLite.
        // Future vector DB integrations would override this to generate and save embeddings.
    }

    /**
     * Search for relevant memories in a conversation.
     *
     * @param string $conversationId
     * @param string $query
     * @param int $limit
     * @return Collection
     */
    public function search(string $conversationId, string $query, int $limit = 5): Collection
    {
        $cleanQuery = trim($query);
        if (empty($cleanQuery)) {
            return collect();
        }

        $words = array_filter(explode(' ', $cleanQuery), function ($word) {
            return strlen($word) >= 3;
        });

        $dbQuery = ConversationMemory::where('conversation_id', $conversationId);

        if (!empty($words)) {
            $dbQuery->where(function ($q) use ($words) {
                foreach ($words as $word) {
                    $q->orWhere('memory_text', 'like', '%' . $word . '%');
                }
            });
        } else {
            // Fallback if search term is very short
            $dbQuery->where('memory_text', 'like', '%' . $cleanQuery . '%');
        }

        return $dbQuery->limit($limit)->get();
    }
}
