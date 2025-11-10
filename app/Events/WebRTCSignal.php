<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WebRTCSignal implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $callId;
    public $userId; // User nhận signal
    public $signalType; // offer, answer, ice-candidate
    public $signalData;

    /**
     * Create a new event instance.
     */
    public function __construct($callId, $userId, $signalType, $signalData)
    {
        $this->callId = $callId;
        $this->userId = $userId;
        $this->signalType = $signalType;
        $this->signalData = $signalData;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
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
            'signal_type' => $this->signalType,
            'signal_data' => $this->signalData,
        ];
    }

    public function broadcastAs(): string
    {
        return 'WebRTCSignal';
    }
}
