<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Events\UserSessionChanged;
use App\Models\Message;
use App\Models\User;
use App\Services\MessageService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;

class UserController extends Controller
{


    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }


    public function profile(){
        $user = auth()->user();
        return view('websites.pages.users.profile', compact('user'));
    }

    public function messageReceived(Request $req){
            Broadcast(new MessageSent($req->user(), $req->message) );

            return response()->json('message broadcast');
    }

    public function chat(){
        $user = auth()->user();
        return view('websites.pages.users.chat',  [
            'followingLists' => $user->following,
        ]);
    }

    public function loadChat($userId){
        $user = User::find($userId);

        $messages = Message::where('sender_id', auth()->id())
            ->where('receiver_id', $userId)
            ->orWhere('sender_id', $userId)
            ->where('receiver_id', auth()->id())
            ->get();

        return view('components.users.chat-content', compact('user', 'messages'));
    }



}
