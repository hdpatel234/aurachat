<?php

namespace App\Events;

use App\Models\Poll;
use App\Models\Group;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PollUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Poll $poll;

    /**
     * Create a new event instance.
     */
    public function __construct(Poll $poll)
    {
        $this->poll = $poll;
        $this->poll->loadMissing(['options.votes.user']);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        $channels = [];
        $senderId = auth()->id();

        // Broadcast to all other members of the group chat/channel
        $group = Group::find($this->poll->conversation_id);
        if ($group) {
            $members = $group->members()
                ->where('users.id', '!=', $senderId)
                ->pluck('users.id');
            
            foreach ($members as $memberId) {
                $channels[] = new PrivateChannel('chat.user.' . $memberId);
            }
        }

        return $channels;
    }

    /**
     * Get the data to broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        $totalVotes = $this->poll->votes->count();

        $options = $this->poll->options->map(function ($opt) use ($totalVotes) {
            $votesCount = $opt->votes->count();
            $percent = $totalVotes > 0 ? round(($votesCount / $totalVotes) * 100) : 0;
            
            // Build voter info (only if not anonymous)
            $voters = [];
            if (!$this->poll->is_anonymous) {
                $voters = $opt->votes->map(function ($v) {
                    return [
                        'user_id' => $v->user_id,
                        'name' => $v->user?->name ?? 'User',
                        'avatar_url' => $v->user?->avatar_url,
                    ];
                })->toArray();
            }

            return [
                'id' => $opt->id,
                'option_text' => $opt->option_text,
                'votes_count' => $votesCount,
                'percentage' => $percent,
                'voters' => $voters,
            ];
        });

        return [
            'poll' => [
                'id' => $this->poll->id,
                'question' => $this->poll->question,
                'is_anonymous' => $this->poll->is_anonymous,
                'expires_at' => $this->poll->expires_at ? $this->poll->expires_at->toISOString() : null,
                'is_expired' => $this->poll->expires_at ? $this->poll->expires_at->isPast() : false,
                'total_votes' => $totalVotes,
                'options' => $options,
            ]
        ];
    }
}
