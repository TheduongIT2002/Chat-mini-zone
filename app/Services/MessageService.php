<?php

namespace App\Services;

use App\Events\MessageSent;
use App\Repositories\MessageRepository;

class MessageService
{
    protected $messageRepository;
    public function __construct(MessageRepository $messageRepository)
    {
        $this->messageRepository = $messageRepository;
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
            'message' => $request['message'],
            'chat_id' => $chatId,
        ];

        $message = $this->messageRepository->create($data);

        // Load sender relationship để có avatar
        $message->load('sender');

        // Broadcast đến cả người gửi và người nhận
        broadcast(new MessageSent($message));

        return $message;
    }



}
