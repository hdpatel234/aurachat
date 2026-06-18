<?php

namespace App\Services;

use App\Models\Message;
use Illuminate\Support\Facades\Log;

class KafkaNotificationService implements NotificationServiceInterface
{
    /**
     * Send notification by publishing the message to an Apache Kafka topic.
     */
    public function send(Message $message): void
    {
        // Verify class exists to prevent crashes if system rdkafka extension or package is missing
        if (class_exists(\Junges\Kafka\Facades\Kafka::class)) {
            try {
                \Junges\Kafka\Facades\Kafka::publishOn('chat-notifications')
                    ->withConfig([
                        'client.id' => 'laravel-chat-producer',
                    ])
                    ->withBodyKey('message_id', $message->id)
                    ->withBodyKey('sender_id', $message->sender_id)
                    ->withBodyKey('sender_name', $message->sender?->name ?? 'User')
                    ->withBodyKey('sender_avatar', $message->sender?->avatar_url)
                    ->withBodyKey('receiver_id', $message->receiver_id)
                    ->withBodyKey('message', $message->message)
                    ->withBodyKey('attachment', $message->attachment)
                    ->send();
            } catch (\Exception $e) {
                Log::error('Failed to publish notification to Kafka topic: ' . $e->getMessage());
            }
        } else {
            Log::warning('Kafka notification driver is active but the junges/laravel-kafka package is not installed.');
        }
    }
}
