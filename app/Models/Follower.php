<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Follower extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = "followers";
    protected $fillable = [
        'follower_id', 'followed_id','created_at','updated_at'
    ];


    public static function boot()
    {
           parent::boot();

        static::created(function ($follow) {
            $followerId = $follow->follower_id;
            $followedId = $follow->followed_id;


            $isMutualFollow = self::where('follower_id', $followedId)
                ->where('followed_id', $followerId)
                ->exists();

            if ($isMutualFollow) {
                \App\Models\Friend::firstOrCreate([
                    'user_id' => $followerId,
                    'friend_id' => $followedId,
                ]);

                \App\Models\Friend::firstOrCreate([
                    'user_id' => $followedId,
                    'friend_id' => $followerId,
                ]);
            }
        });

    }
}
