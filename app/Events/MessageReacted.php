<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageReacted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $messageId;
    public int $userId;
    public string $username;
    public string $reaction;
    public string $action; // 'added' or 'removed'
    public int $receiverId;

    /**
     * Create a new event instance.
     */
    public function __construct(int $messageId, int $userId, string $username, string $reaction, string $action, int $receiverId)
    {
        $this->messageId = $messageId;
        $this->userId = $userId;
        $this->username = $username;
        $this->reaction = $reaction;
        $this->action = $action;
        $this->receiverId = $receiverId;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.user.' . $this->receiverId),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'message_id' => $this->messageId,
            'user_id' => $this->userId,
            'username' => $this->username,
            'reaction' => $this->reaction,
            'action' => $this->action,
        ];
    }
}
