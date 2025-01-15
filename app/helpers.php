<?php

use App\Models\Friend;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

if (!function_exists('areFriends')) {
    /**
     *
     * @param int $userId1
     * @param int $userId2
     * @return bool
     */
    function areFriends($userId1, $userId2)
    {
        return Friend::where('user_id', $userId1)
            ->where('friend_id', $userId2)
            ->exists();
    }

}


