<?php

namespace App\Events;

use App\Models\ConversationMemory;
use App\Models\Group;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ConversationMemoryUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * The memory instance.
     */
    public ConversationMemory $memory;

    /**
     * Create a new event instance.
     *
     * @param ConversationMemory $memory
     */
    public function __construct(ConversationMemory $memory)
    {
        $this->memory = $memory;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        $channels = [];
        $conversationId = $this->memory->conversation_id;

        if (str_starts_with($conversationId, 'group_')) {
            $groupId = substr($conversationId, 6);
            $group = Group::find($groupId);
            if ($group) {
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
            'id' => $this->memory->id,
            'conversation_id' => $this->memory->conversation_id,
            'message_id' => $this->memory->message_id,
            'memory_text' => $this->memory->memory_text,
            'category' => $this->memory->category,
            'created_at' => $this->memory->created_at->diffForHumans(),
        ];
    }
}
