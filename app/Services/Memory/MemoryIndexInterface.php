<?php

namespace App\Services\Memory;

use App\Models\ConversationMemory;
use Illuminate\Support\Collection;

interface MemoryIndexInterface
{
    /**
     * Index a new memory entry.
     *
     * @param ConversationMemory $memory
     * @return void
     */
    public function index(ConversationMemory $memory): void;

    /**
     * Search for relevant memories in a conversation.
     *
     * @param string $conversationId
     * @param string $query
     * @param int $limit
     * @return Collection
     */
    public function search(string $conversationId, string $query, int $limit = 5): Collection;
}
