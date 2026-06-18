<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the status associated with the user.
     */
    public function status(): HasOne
    {
        return $this->hasOne(UserStatus::class, 'user_id');
    }

    /**
     * Get the messages sent by the user.
     */
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Get the messages received by the user.
     */
    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    /**
     * Get first letter avatar style.
     */
    public function getAvatarUrlAttribute(): string
    {
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&color=7F9CF5&background=EBF4FF&bold=true";
    }

    /**
     * Get the groups this user belongs to.
     */
    public function groups(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_members')
            ->withPivot('role', 'joined_at')
            ->withTimestamps();
    }

    /**
     * Get the relationships this user has defined for contacts.
     */
    public function relationships(): HasMany
    {
        return $this->hasMany(UserRelationship::class, 'user_id');
    }

    /**
     * Check if this user has blocked a specific contact.
     */
    public function hasBlocked($contactId): bool
    {
        return $this->relationships()->where('contact_id', $contactId)->where('is_blocked', true)->exists();
    }

    /**
     * Check if this user is blocked by a specific contact.
     */
    public function isBlockedBy($contactId): bool
    {
        return UserRelationship::where('user_id', $contactId)->where('contact_id', $this->id)->where('is_blocked', true)->exists();
    }

    /**
     * Check if this user has muted a specific contact.
     */
    public function hasMuted($contactId): bool
    {
        return $this->relationships()->where('contact_id', $contactId)->where('is_muted', true)->exists();
    }
}
