<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class OnlineStatus
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // Sử dụng cache để tránh update database quá nhiều lần
            // Chỉ update mỗi 2 phút
            $cacheKey = 'user_last_activity_' . $user->id;
            $lastUpdate = Cache::get($cacheKey);
            
            if (!$lastUpdate || now()->diffInMinutes($lastUpdate) >= 2) {
                // Update last_active_at trong database
                $user->update([
                    'last_active_at' => now(),
                    'is_online' => true
                ]);
                
                // Lưu vào cache với thời gian expire 5 phút
                Cache::put($cacheKey, now(), now()->addMinutes(5));
            }
        }

        return $next($request);
    }
}
