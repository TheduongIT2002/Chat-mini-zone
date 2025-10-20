<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sender_id',
        'type',
        'message',
        'link',
        'data',
        'is_read',
        'read_at'
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['time_ago'];

    /**
     * Người nhận thông báo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Người gửi thông báo
     */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Scope: Chỉ lấy thông báo chưa đọc
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope: Chỉ lấy thông báo đã đọc
     */
    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    /**
     * Đánh dấu là đã đọc
     */
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now()
        ]);
    }

    /**
     * Get human readable time ago
     */
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Get icon based on notification type
     */
    public function getIconAttribute()
    {
        $icons = [
            'message' => 'fa-envelope',
            'comment' => 'fa-comment',
            'like' => 'fa-heart',
            'follow' => 'fa-user-plus',
            'share' => 'fa-share',
        ];

        return $icons[$this->type] ?? 'fa-bell';
    }

    /**
     * Get color based on notification type
     */
    public function getColorAttribute()
    {
        $colors = [
            'message' => 'primary',
            'comment' => 'info',
            'like' => 'danger',
            'follow' => 'success',
            'share' => 'warning',
        ];

        return $colors[$this->type] ?? 'secondary';
    }
}

