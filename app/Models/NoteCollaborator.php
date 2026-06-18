<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class NoteCollaborator extends Pivot
{
    protected $table = 'note_collaborators';

    protected $fillable = [
        'note_id',
        'user_id',
    ];
}
