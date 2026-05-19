<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use SerializesModels;

    public array $message;

    public function __construct(Message $message)
    {
        $message->load('sender', 'receiver');

        $this->message = [
            'id' => $message->id,
            'sender_id' => $message->sender_id,
            'receiver_id' => $message->receiver_id,
            'group_name' => $message->group_name,
            'message' => $message->message,
            'created_at' => $message->created_at?->format('H:i'),
            'sender' => [
                'id' => $message->sender->id,
                'name' => $message->sender->name,
            ],
            'receiver' => $message->receiver ? [
                'id' => $message->receiver->id,
                'name' => $message->receiver->name,
            ] : null,
        ];
    }

    public function broadcastOn(): Channel
    {
        return new Channel('chat');
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }
}
