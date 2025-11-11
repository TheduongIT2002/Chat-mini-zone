<?php

namespace App\Http\Controllers;

use App\Events\UserOnlineStatusChanged;
use App\Models\Message;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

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
        $followingLists = $user->following;
        
        // Tính số tin nhắn chưa đọc và thời gian hoạt động gần nhất cho mỗi user
        $chatUsers = $followingLists->map(function($followingUser) use ($user) {
            // Đếm số tin nhắn chưa đọc (tin nhắn từ user khác gửi đến mình mà chưa đọc)
            $unreadCount = Message::where('sender_id', $followingUser->id)
                ->where('receiver_id', $user->id)
                ->where('is_read', false)
                ->count();
            
            // Lấy tin nhắn cuối cùng giữa 2 người để lấy thời gian
            $lastMessage = Message::where(function($query) use ($followingUser, $user) {
                    $query->where('sender_id', $user->id)
                          ->where('receiver_id', $followingUser->id);
                })
                ->orWhere(function($query) use ($followingUser, $user) {
                    $query->where('sender_id', $followingUser->id)
                          ->where('receiver_id', $user->id);
                })
                ->orderBy('created_at', 'desc')
                ->first();
            
            // Thời gian hoạt động gần nhất: ưu tiên last_active_at, nếu không có thì dùng thời gian tin nhắn cuối
            $lastActiveTime = $followingUser->last_active_at 
                ? $followingUser->last_active_at 
                : ($lastMessage ? $lastMessage->created_at : null);
            
            $followingUser->unread_count = $unreadCount;
            $followingUser->last_active_time = $lastActiveTime;
            $followingUser->last_message_time = $lastMessage ? $lastMessage->created_at : null;
            
            return $followingUser;
        });
        
        return view('websites.pages.users.chat',  [
            'followingLists' => $user->following,
            'followingLists' => $chatUsers,
        ]);
    }

    public function loadChat($userId){
        $user = User::find($userId);

        // Đánh dấu tất cả tin nhắn từ user này gửi đến mình là đã đọc
        Message::where('sender_id', $userId)
            ->where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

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

    /**
     * Update user activity (heartbeat) - gọi từ JavaScript mỗi 30 giây
     */
    public function updateActivity(Request $request)
    {
        $user = auth()->user();
        
        if (!$user) {
            return response()->json(['success' => false], 401);
        }
        
       
        $cacheKey = 'user_last_activity_' . $user->id;
        $lastUpdate = Cache::get($cacheKey);
        
        if (!$lastUpdate || now()->diffInSeconds($lastUpdate) >= 30) {
           
            User::where('id', $user->id)->update([
                'last_active_at' => now(),
                'is_online' => true
            ]);
            
          
            $user = User::find($user->id);
            
          
            broadcast(new UserOnlineStatusChanged($user));
            
            
            Cache::put($cacheKey, now(), now()->addMinutes(2));
        } else {
          
            $user = User::find($user->id);
        }
        
        return response()->json([
            'success' => true,
            'last_active_at' => $user->last_active_at
        ]);
    }


}
