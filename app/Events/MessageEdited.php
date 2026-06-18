<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageEdited implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $messageId;
    public string $messageText;
    public int $receiverId;
    public ?array $linkMetadata;

    /**
     * Create a new event instance.
     */
    public function __construct(int $messageId, string $messageText, int $receiverId, ?array $linkMetadata = null)
    {
        $this->messageId = $messageId;
        $this->messageText = $messageText;
        $this->receiverId = $receiverId;
        $this->linkMetadata = $linkMetadata;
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
            'message' => $this->messageText,
            'link_metadata' => $this->linkMetadata,
        ];
    }
}
