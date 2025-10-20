<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable

{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     *
     */
    protected $fillable = [
        'id','name','birthday', 'email', 'password','phone','avatar','cover','banner','address','href',
        'province','district','deleted','ward','is_online', 'last_active_at', 'user_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            $slug = Str::slug($user->name);

            // Kiểm tra xem slug có trùng không
            $count = static::where('href', $slug)->count();

            // Nếu trùng, thêm kí tự để tránh trùng
            while ($count > 0) {
                $slug = Str::slug($user->name) . '-' . Str::random(3);
                $count = static::where('href', $slug)->count();
            }

            /* Tạo user id tự động */
       $baseId = '@chatzone' . Str::slug($user->name, '');
        $randomNumber = rand(10000, 99999);


            $user->href = $slug;
            $user->user_id = $baseId . $randomNumber;


        });

    }


    public function getAvatarAttribute($value)
    {
        return $value ?:  'uploads/image/avatar_default.png';
    }

    // Danh sách những người mà user này đã follow
    public function following()
    {
        return $this->belongsToMany(User::class, 'followers', 'follower_id', 'followed_id');
    }

    // Danh sách những người đã follow user này
    public function followers()
    {
        return $this->belongsToMany(User::class, 'followers', 'followed_id', 'follower_id');
    }

    public function message()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function sentNotifications()
    {
        return $this->hasMany(Notification::class, 'sender_id');
    }

}
