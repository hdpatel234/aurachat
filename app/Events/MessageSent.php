<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Message $message;
    public ?int $receiverId;
    public bool $isMuted = false;

    /**
     * Create a new event instance.
     */
    public function __construct(Message $message, ?int $receiverId = null)
    {
        $this->message = $message;
        $this->receiverId = $receiverId ?? $message->receiver_id;
        $this->message->loadMissing(['sender', 'group', 'attachmentRelation']);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.user.' . $this->receiverId),
        ];
    }

    /**
     * Get the data to broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'sender_id' => $this->message->sender_id,
            'sender_name' => $this->message->sender?->name ?? 'User',
            'sender_avatar' => $this->message->sender?->avatar_url ?? '/storage/avatar-placeholder.png',
            'receiver_id' => $this->receiverId,
            'group_id' => $this->message->group_id,
            'group_name' => $this->message->group?->name,
            'message' => $this->message->message,
            'attachment' => $this->message->attachment,
            'attachment_url' => $this->message->attachment_url,
            'attachment_relation' => $this->message->attachmentRelation ? [
                'id' => $this->message->attachmentRelation->id,
                'file_name' => $this->message->attachmentRelation->file_name,
                'file_path' => $this->message->attachmentRelation->file_path,
                'file_size' => $this->message->attachmentRelation->file_size,
                'file_type' => $this->message->attachmentRelation->file_type,
                'url' => $this->message->attachmentRelation->url,
            ] : null,
            'is_read' => $this->message->is_read,
            'is_seen' => $this->message->is_seen,
            'status' => $this->message->status,
            'link_metadata' => $this->message->link_metadata,
            'is_muted' => $this->isMuted,
            'created_at' => $this->message->created_at->toISOString(),
            'formatted_time' => $this->message->created_at->format('g:i A'),
        ];
    }
}
