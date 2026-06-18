<?php

namespace App\Services;

use App\Models\Message;

interface NotificationServiceInterface
{
    /**
     * Send message notification to the receiver.
     */
    public function send(Message $message): void;
}
