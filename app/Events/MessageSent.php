<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class MessageSent implements ShouldBroadcast
{
    public $message;

    public function __construct($message)
    {
        $this->message = $message;
        \Log::info("Broadcasting message: ", $message->toArray());
    }

    public function broadcastOn()
    {
        $senderId = $this->message->sender_id;
        $receiverId = $this->message->receiver_id;

        $chatId = $senderId < $receiverId
            ? "chat.{$senderId}.{$receiverId}"
            : "chat.{$receiverId}.{$senderId}";


        return new PrivateChannel($chatId);
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->message->id,
            'sender_id' => $this->message->sender_id,
            'receiver_id' => $this->message->receiver_id,
            'message' => $this->message->message,
            'message_type' => $this->message->message_type,
            'image' => $this->message->image,
            'sender_avatar' => $this->message->sender->avatar,
            'created_at' => $this->message->created_at->toDateTimeString(),
        ];
    }
}

