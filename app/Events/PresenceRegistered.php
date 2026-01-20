<?php

namespace App\Events;

use App\Models\Presence;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PresenceRegistered
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $presence;
    /**
     * Create a new event instance.
     */
    public function __construct(Presence $presence)
    {
        $this->presence = $presence->load('user');
    }

    public function broadcastWith()
    {
        return [
            'presence' => $this->presence,
            'user' => $this->presence->user,
        ];
    }
    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return ['admin-channel'];
    }
}
