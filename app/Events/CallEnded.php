<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CallEnded implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $callId;
    public $userId;
    public $reason; // ended, rejected, cancelled, missed

    /**
     * Create a new event instance.
     */
    public function __construct($callId, $userId, $reason = 'ended')
    {
        $this->callId = $callId;
        $this->userId = $userId;
        $this->reason = $reason;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // Broadcast đến user kia
        return [
            new PrivateChannel('call.' . $this->userId),
        ];
    }

    /**
     * Data to broadcast
     */
    public function broadcastWith(): array
    {
        return [
            'call_id' => $this->callId,
            'reason' => $this->reason,
        ];
    }

    public function broadcastAs(): string
    {
        return 'CallEnded';
    }
}
