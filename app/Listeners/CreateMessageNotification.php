<?php

namespace App\Listeners;

use App\Events\MessageSent;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class CreateMessageNotification implements ShouldQueue
{
    use InteractsWithQueue;

    protected $notificationService;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\MessageSent  $event
     * @return void
     */
    public function handle(MessageSent $event)
    {
        try {
            $message = $event->message;
            
            // Tạo notification cho người nhận tin nhắn
            $this->notificationService->createMessageNotification(
                $message,
                $message->receiver_id
            );

            Log::info('Message notification created for user: ' . $message->receiver_id);
        } catch (\Exception $e) {
            Log::error('Error creating message notification: ' . $e->getMessage());
        }
    }
}

