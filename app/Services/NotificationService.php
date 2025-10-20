<?php

namespace App\Services;

use App\Models\Notification;
use App\Events\NotificationSent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Tạo notification mới
     */
    public function createNotification(array $data)
    {
        try {
            // Không tự thông báo cho chính mình
            if (isset($data['user_id']) && isset($data['sender_id']) 
                && $data['user_id'] == $data['sender_id']) {
                return null;
            }

            $notification = Notification::create([
                'user_id' => $data['user_id'],
                'sender_id' => $data['sender_id'] ?? null,
                'type' => $data['type'],
                'message' => $data['message'],
                'link' => $data['link'] ?? null,
                'data' => $data['data'] ?? null,
            ]);

            // Load relationships
            $notification->load(['sender', 'user']);

            // Broadcast notification qua Pusher
            event(new NotificationSent($notification));

            return $notification;
        } catch (\Exception $e) {
            Log::error('Error creating notification: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Tạo notification khi có tin nhắn mới
     */
    public function createMessageNotification($message, $receiverId)
    {
        $sender = $message->sender;
        
        return $this->createNotification([
            'user_id' => $receiverId,
            'sender_id' => $message->sender_id,
            'type' => 'message',
            'message' => $sender->name . ' đã gửi tin nhắn cho bạn',
            'link' => route('users.load-chat', $message->sender_id),
            'data' => [
                'message_id' => $message->id,
                'message_preview' => mb_substr($message->message, 0, 50),
                'chat_id' => $message->chat_id,
            ]
        ]);
    }

    /**
     * Tạo notification khi có comment mới
     */
    public function createCommentNotification($comment, $post)
    {
        $commenter = $comment->user;
        
        return $this->createNotification([
            'user_id' => $post->user_id,
            'sender_id' => $comment->user_id,
            'type' => 'comment',
            'message' => $commenter->name . ' đã bình luận về bài viết của bạn',
            'link' => route('posts.show', $post->id),
            'data' => [
                'post_id' => $post->id,
                'comment_id' => $comment->id,
                'comment_preview' => mb_substr($comment->message, 0, 50),
            ]
        ]);
    }

    /**
     * Tạo notification khi có like mới
     */
    public function createLikeNotification($like, $post)
    {
        $liker = $like->user;
        
        return $this->createNotification([
            'user_id' => $post->user_id,
            'sender_id' => $like->user_id,
            'type' => 'like',
            'message' => $liker->name . ' đã thích bài viết của bạn',
            'link' => route('posts.show', $post->id),
            'data' => [
                'post_id' => $post->id,
                'like_id' => $like->id,
            ]
        ]);
    }

    /**
     * Lấy danh sách notifications của user
     */
    public function getUserNotifications($userId, $perPage = 20)
    {
        return Notification::where('user_id', $userId)
            ->with(['sender'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Lấy số lượng notifications chưa đọc
     */
    public function getUnreadCount($userId)
    {
        return Notification::where('user_id', $userId)
            ->unread()
            ->count();
    }

    /**
     * Đánh dấu một notification đã đọc
     */
    public function markAsRead($notificationId, $userId)
    {
        $notification = Notification::where('id', $notificationId)
            ->where('user_id', $userId)
            ->first();

        if ($notification) {
            $notification->markAsRead();
            return $notification;
        }

        return null;
    }

    /**
     * Đánh dấu tất cả notifications đã đọc
     */
    public function markAllAsRead($userId)
    {
        return Notification::where('user_id', $userId)
            ->unread()
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);
    }

    /**
     * Xóa notification
     */
    public function deleteNotification($notificationId, $userId)
    {
        return Notification::where('id', $notificationId)
            ->where('user_id', $userId)
            ->delete();
    }

    /**
     * Xóa tất cả notifications của user
     */
    public function deleteAllNotifications($userId)
    {
        return Notification::where('user_id', $userId)->delete();
    }

    /**
     * Xóa notifications cũ (hơn 30 ngày)
     */
    public function deleteOldNotifications($days = 30)
    {
        return Notification::where('created_at', '<', now()->subDays($days))
            ->delete();
    }
}

