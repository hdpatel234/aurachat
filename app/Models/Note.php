<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Note extends Model
{
    protected $fillable = [
        'organization_id',
        'created_by',
        'title',
        'content',
        'visibility',
    ];

    /**
     * Get the user who created the note.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the explicit collaborators for this note.
     */
    public function collaborators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'note_collaborators')
            ->withTimestamps();
    }

    /**
     * Get the version history of the note.
     */
    public function versions(): HasMany
    {
        return $this->hasMany(NoteVersion::class)->orderBy('created_at', 'desc');
    }
}
