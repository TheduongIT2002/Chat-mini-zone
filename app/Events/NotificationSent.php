<?php

namespace App\Events;

use App\Models\Notification;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $notification;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Notification $notification)
    {
        $this->notification = $notification;
        \Log::info("Broadcasting notification: ", $notification->toArray());
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        // Broadcast to private channel của user nhận notification
        return new PrivateChannel('notifications.' . $this->notification->user_id);
    }

    /**
     * Get the data to broadcast.
     *
     * @return array
     */
    public function broadcastWith()
    {
        return [
            'id' => $this->notification->id,
            'type' => $this->notification->type,
            'message' => $this->notification->message,
            'link' => $this->notification->link,
            'is_read' => $this->notification->is_read,
            'sender' => [
                'id' => $this->notification->sender->id ?? null,
                'name' => $this->notification->sender->name ?? null,
                'avatar' => $this->notification->sender->avatar ?? null,
            ],
            'icon' => $this->notification->icon,
            'color' => $this->notification->color,
            'time_ago' => $this->notification->time_ago,
            'created_at' => $this->notification->created_at->toDateTimeString(),
        ];
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs()
    {
        return 'notification.new';
    }
}

