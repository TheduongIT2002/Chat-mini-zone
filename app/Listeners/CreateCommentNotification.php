<?php

namespace App\Listeners;

use App\Events\CommentAdded;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class CreateCommentNotification implements ShouldQueue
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
     * @param  \App\Events\CommentAdded  $event
     * @return void
     */
    public function handle(CommentAdded $event)
    {
        try {
            $comment = $event->comment;
            $post = $event->post;
            
            // Tạo notification cho chủ bài viết
            // Không tạo nếu người comment chính là chủ bài viết
            if ($comment->user_id != $post->user_id) {
                $this->notificationService->createCommentNotification($comment, $post);
                Log::info('Comment notification created for user: ' . $post->user_id);
            }
        } catch (\Exception $e) {
            Log::error('Error creating comment notification: ' . $e->getMessage());
        }
    }
}

