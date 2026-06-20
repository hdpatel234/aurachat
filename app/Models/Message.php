<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Message extends Model
{
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'group_id',
        'message',
        'attachment',
        'is_read',
        'is_seen',
        'link_metadata',
        'status',
        'poll_id',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_seen' => 'boolean',
        'link_metadata' => 'array',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($message) {
            if ($message->isDirty('status')) {
                if ($message->status === 'seen') {
                    $message->is_seen = true;
                    $message->is_read = true;
                    $message->is_delivered = true;
                } elseif ($message->status === 'delivered') {
                    $message->is_delivered = true;
                }
            } else {
                if ($message->is_seen || $message->is_read) {
                    $message->status = 'seen';
                    $message->is_delivered = true;
                } elseif ($message->is_delivered) {
                    $message->status = 'delivered';
                } else {
                    $message->status = 'sent';
                }
            }
        });

        static::created(function ($message) {
            \App\Jobs\ProcessMessageForMemoryJob::dispatch($message->id);
        });
    }

    /**
     * Get the sender of the message.
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Get the receiver of the message.
     */
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /**
     * Get the group containing the message.
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    /**
     * Get the reactions for the message.
     */
    public function reactions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(MessageReaction::class);
    }

    /**
     * Get the attachment associated with the message.
     */
    public function attachmentRelation(): HasOne
    {
        return $this->hasOne(Attachment::class);
    }

    /**
     * Get the poll associated with the message.
     */
    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class, 'poll_id');
    }

    /**
     * Get the attachment URL.
     */
    public function getAttachmentUrlAttribute(): ?string
    {
        return $this->attachment ? asset('storage/' . $this->attachment) : null;
    }
}
