<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;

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

    public function chat(){
        $user = auth()->user();
        return view('websites.pages.users.chat',  [
            'followingLists' => $user->following,
        ]);
    }

    public function loadChat($userId){
        $user = User::find($userId);

        // Lấy tin nhắn giữa 2 người dùng và sắp xếp theo thời gian
        $messages = Message::where(function($query) use ($userId) {
                $query->where('sender_id', auth()->id())
                      ->where('receiver_id', $userId);
            })
            ->orWhere(function($query) use ($userId) {
                $query->where('sender_id', $userId)
                      ->where('receiver_id', auth()->id());
            })
            ->orderBy('created_at', 'asc')
            ->get();

        return view('components.users.chat-content', compact('user', 'messages'));
    }

    public function updateProfile(Request $req){
        try {
            $result = $this->userService->updateProfile($req);
            
            return response()->json($result);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 400,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $e->errors()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    public function changePassword(Request $req){
        try {
            $result = $this->userService->changePassword($req);
            
            return response()->json($result);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 400,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $e->errors()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateBanner(Request $req){
        try {
            $result = $this->userService->updateBanner($req);
            
            return response()->json($result);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 400,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $e->errors()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function notifications(){
        $user = auth()->user();
        return view('websites.pages.notifications.index', compact('user'));
    }


}
