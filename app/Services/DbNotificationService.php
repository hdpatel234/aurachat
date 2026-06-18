<?php

namespace App\Services;

use App\Models\Message;
use App\Events\MessageSent;

class DbNotificationService implements NotificationServiceInterface
{
    /**
     * Send notification via default real-time WebSocket broadcasting.
     */
    public function send(Message $message): void
    {
        if ($message->group_id) {
            // Load the group relationship if not already loaded
            $group = $message->group ?? $message->load('group')->group;
            
            if ($group) {
                // Fetch all other group members
                $members = $group->members()
                    ->where('users.id', '!=', $message->sender_id)
                    ->get();

                foreach ($members as $member) {
                    broadcast(new MessageSent($message, $member->id))->toOthers();
                }
            }
        } else {
            // Direct one-to-one message
            $isMuted = \App\Models\UserRelationship::where('user_id', $message->receiver_id)
                ->where('contact_id', $message->sender_id)
                ->where('is_muted', true)
                ->exists();

            $event = new MessageSent($message);
            $event->isMuted = $isMuted;
            broadcast($event)->toOthers();
        }
    }
}
