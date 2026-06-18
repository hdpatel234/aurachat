<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserRelationship extends Model
{
    protected $fillable = [
        'user_id',
        'contact_id',
        'is_blocked',
        'is_muted',
    ];

    protected $casts = [
        'is_blocked' => 'boolean',
        'is_muted' => 'boolean',
    ];

    /**
     * Get the user who owns the relationship.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the contact in the relationship.
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(User::class, 'contact_id');
    }
}
