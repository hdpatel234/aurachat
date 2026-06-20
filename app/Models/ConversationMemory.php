<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConversationMemory extends Model
{
    protected $fillable = [
        'conversation_id',
        'message_id',
        'memory_text',
        'category',
    ];

    /**
     * Get the message that this memory was extracted from.
     */
    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }
}
