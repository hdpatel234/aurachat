<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poll extends Model
{
    protected $fillable = [
        'created_by',
        'conversation_id',
        'question',
        'expires_at',
        'is_anonymous',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_anonymous' => 'boolean',
    ];

    /**
     * Get the user who created the poll.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the options for this poll.
     */
    public function options(): HasMany
    {
        return $this->hasMany(PollOption::class);
    }

    /**
     * Get the votes for this poll.
     */
    public function votes(): HasMany
    {
        return $this->hasMany(PollVote::class);
    }
}
