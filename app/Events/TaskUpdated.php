<?php

namespace App\Events;

use App\Models\Task;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TaskUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Task $task;
    public string $action; // 'created', 'updated', 'deleted'

    /**
     * Create a new event instance.
     */
    public function __construct(Task $task, string $action = 'updated')
    {
        $this->task = $task;
        $this->action = $action;
        $this->task->loadMissing(['creator', 'assignee', 'group', 'directUser']);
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

        if ($this->task->group_id) {
            // Group chat: Broadcast to all other members of the group
            if ($this->task->group) {
                $members = $this->task->group->members()
                    ->where('users.id', '!=', $senderId)
                    ->pluck('users.id');
                
                foreach ($members as $memberId) {
                    $channels[] = new PrivateChannel('chat.user.' . $memberId);
                }
            }
        } else {
            // Direct chat: Broadcast to the other user
            $otherUserId = ($this->task->created_by === $senderId) 
                ? $this->task->direct_user_id 
                : $this->task->created_by;

            if ($otherUserId) {
                $channels[] = new PrivateChannel('chat.user.' . $otherUserId);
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
            'action' => $this->action,
            'task' => [
                'id' => $this->task->id,
                'title' => $this->task->title,
                'description' => $this->task->description,
                'message_id' => $this->task->message_id,
                'group_id' => $this->task->group_id,
                'direct_user_id' => $this->task->direct_user_id,
                'created_by' => $this->task->created_by,
                'assigned_to' => $this->task->assigned_to,
                'deadline' => $this->task->deadline ? $this->task->deadline->toDateString() : null,
                'priority' => $this->task->priority,
                'status' => $this->task->status,
                'creator_name' => $this->task->creator?->name ?? 'User',
                'assignee_name' => $this->task->assignee?->name ?? 'Unassigned',
                'assignee_avatar' => $this->task->assignee?->avatar_url ?? null,
                'created_at' => $this->task->created_at ? $this->task->created_at->toISOString() : null,
                'updated_at' => $this->task->updated_at ? $this->task->updated_at->toISOString() : null,
            ]
        ];
    }
}
