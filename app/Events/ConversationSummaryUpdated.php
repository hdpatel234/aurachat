<?php

namespace App\Events;

use App\Models\ConversationSummary;
use App\Models\Group;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ConversationSummaryUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * The summary instance.
     *
     * @var \App\Models\ConversationSummary
     */
    public ConversationSummary $summary;

    /**
     * Create a new event instance.
     *
     * @param \App\Models\ConversationSummary $summary
     */
    public function __construct(ConversationSummary $summary)
    {
        $this->summary = $summary;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        $channels = [];
        $conversationId = $this->summary->conversation_id;

        if (str_starts_with($conversationId, 'group_')) {
            $groupId = substr($conversationId, 6);
            $group = Group::find($groupId);
            if ($group) {
                // Broadcast to all group members
                foreach ($group->members as $member) {
                    $channels[] = new PrivateChannel('chat.user.' . $member->id);
                }
            }
        } elseif (str_starts_with($conversationId, 'direct_')) {
            $parts = explode('_', $conversationId);
            $id1 = $parts[1] ?? null;
            $id2 = $parts[2] ?? null;
            
            if ($id1) {
                $channels[] = new PrivateChannel('chat.user.' . $id1);
            }
            if ($id2) {
                $channels[] = new PrivateChannel('chat.user.' . $id2);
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
        return [
            'conversation_id' => $this->summary->conversation_id,
            'summary' => $this->summary->summary,
            'updated_at' => $this->summary->updated_at->diffForHumans(),
        ];
    }
}
