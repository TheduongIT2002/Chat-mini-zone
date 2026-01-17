<?php

namespace App\Services;

use App\Repositories\MessageRepository;
use Illuminate\Support\Facades\Log;

class MessageService
{
    protected $messageRepository;
    protected $firebaseService;

    public function __construct(MessageRepository $messageRepository, FirebaseService $firebaseService)
    {
        $this->messageRepository = $messageRepository;
        $this->firebaseService = $firebaseService;
    }

    public function sendMessage($request)
    {
        $senderId = auth()->user()->id;
        $receiverId = $request['receiver_id'];

        $chatId = $senderId < $receiverId
            ? "{$senderId}.{$receiverId}"
            : "{$receiverId}.{$senderId}";


        $data = [
            'sender_id' => auth()->user()->id,
            'receiver_id' =>   $request['receiver_id'],
            'message' => $request['message'] ?? '',
            'chat_id' => $chatId,
            'message_type' => $request['message_type'] ?? 'text',
        ];

        // Xử lý upload ảnh nếu có
        if (isset($request['image']) && $request['image']) {
            $image = $request['image'];
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/chat'), $imageName);
            $data['image'] = 'uploads/chat/' . $imageName;
            $data['message_type'] = 'image';
        }

        $message = $this->messageRepository->create($data);

        // Load sender relationship để có avatar
        $message->load('sender');

        // Đẩy tin nhắn lên Firebase Realtime Database để chat real-time (thay thế Pusher/Echo)
        // Firebase không cho phép dấu chấm (.) trong key, nên chuyển "1.2" thành "1_2"
        $firebaseChatId = str_replace('.', '_', $chatId);
        
        try {
            $this->firebaseService
                ->database()
                ->getReference("chats/{$firebaseChatId}/messages/{$message->id}")
                ->set([
                    'id' => $message->id,
                    'chat_id' => $chatId,
                    'sender_id' => (string) $message->sender_id,
                    'receiver_id' => (string) $message->receiver_id,
                    'message' => $message->message,
                    'message_type' => $message->message_type,
                    'image' => $message->image,
                    'sender_avatar' => $message->sender?->avatar,
                    'created_at' => $message->created_at?->toDateTimeString(),
                    'created_at_ts' => (int) round(microtime(true) * 1000),
                ]);
        } catch (\Throwable $e) {
            Log::error('Firebase: Error pushing chat message', [
                'chat_id' => $chatId,
                'message_id' => $message->id,
                'error' => $e->getMessage(),
            ]);
        }

        // Giữ lại broadcast cũ tạm thời (có thể xóa sau khi xác nhận migration Firebase thành công)
        // broadcast(new MessageSent($message));

        return $message;
    }



}
