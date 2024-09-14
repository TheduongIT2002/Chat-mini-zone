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
        $data = [
            'user_id' => auth()->user()->id,
            'chat_id' => $request['chat_id'],
            'message' => $request['message'],
        ];
        $message = $this->messageRepository->create($data);

        broadcast(new MessageSent($message))->toOthers();

        return $message;
    }



}
