<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class UserStatusChanged implements ShouldBroadcast
{
    use SerializesModels;

    public array $user;
    public string $status;

    public function __construct(User $user, string $status)
    {
        $this->user = [
            'id' => $user->id,
            'name' => $user->name,
        ];
        $this->status = $status;
    }

    public function broadcastOn(): Channel
    {
        return new Channel('user-status');
    }

    public function broadcastAs(): string
    {
        return 'user.status';
    }
}
