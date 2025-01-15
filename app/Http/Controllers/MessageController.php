<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Message;
use App\Repositories\MessageRepository;
use App\Services\MessageService;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    protected $messageService;

    public function __construct(MessageService $messageService)
    {
        $this->messageService = $messageService;
    }


    public function store(Request $request)
    {
        $message =   $this->messageService->sendMessage($request->all());

        return response()->json(['status' => 'Message Sent!', 'message' => $message]);
    }


}
