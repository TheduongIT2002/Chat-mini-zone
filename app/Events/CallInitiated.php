<?php

namespace App\Events;

use App\Models\Call;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CallInitiated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $call;

    /**
     * Create a new event instance.
     */
    public function __construct(Call $call)
    {
        $this->call = $call->load(['caller', 'receiver']);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // Broadcast đến receiver
        return [
            new PrivateChannel('call.' . $this->call->receiver_id),
        ];
    }

    /**
     * Data to broadcast
     */
    public function broadcastWith(): array
    {
        return [
            'call_id' => $this->call->id,
            'caller_id' => $this->call->caller_id,
            'caller_name' => $this->call->caller->name,
            'caller_avatar' => $this->call->caller->avatar,
            'type' => $this->call->type, // audio or video
            'status' => $this->call->status,
        ];
    }

    public function broadcastAs(): string
    {
        return 'CallInitiated';
    }
}
