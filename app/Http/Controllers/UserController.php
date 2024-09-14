<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Events\UserSessionChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;

class UserController extends Controller
{
    public function profile(){
        return view('websites.pages.users.profile');
    }

    public function messageReceived(Request $req){
            Broadcast(new MessageSent($req->user(), $req->message) );

            return response()->json('message broadcast');
    }
}
