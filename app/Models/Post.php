<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "posts";
    
    protected $fillable = [
        'user_id',
        'group_id',
        'title',
        'content',
        'post_type',
        'visibility',
        'like_count',
        'comments_count',
        'shares_count'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['is_liked_by_user', 'time_ago'];

    /**
     * Relationships
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function images()
    {
        return $this->hasMany(PostImage::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->whereNull('parent_id')->orderBy('created_at', 'desc');
    }

    public function allComments()
    {
        return $this->hasMany(Comment::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    /**
     * Scopes for visibility filtering
     */
    public function scopePublic($query)
    {
        return $query->where('visibility', 'public');
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where(function ($q) use ($userId) {
            // Public posts
            $q->where('visibility', 'public')
                // Or user's own posts
                ->orWhere('user_id', $userId)
                // Or posts from followed users with 'followers' visibility
                ->orWhere(function ($subQ) use ($userId) {
                    $subQ->where('visibility', 'followers')
                        ->whereIn('user_id', function ($followQuery) use ($userId) {
                            $followQuery->select('followed_id')
                                ->from('followers')
                                ->where('follower_id', $userId)
                                ->whereNull('deleted_at');
                        });
                });
        });
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Check if post is liked by specific user
     */
    public function isLikedBy($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }

    public function getIsLikedByUserAttribute()
    {
        if (auth()->check()) {
            return $this->isLikedBy(auth()->id());
        }
        return false;
    }

    /**
     * Get human readable time ago
     */
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Increment counters
     */
    public function incrementLikeCount()
    {
        $this->increment('like_count');
    }

    public function decrementLikeCount()
    {
        $this->decrement('like_count');
    }

    public function incrementCommentCount()
    {
        $this->increment('comments_count');
    }

    public function decrementCommentCount()
    {
        $this->decrement('comments_count');
    }

    public function incrementShareCount()
    {
        $this->increment('shares_count');
    }
}
