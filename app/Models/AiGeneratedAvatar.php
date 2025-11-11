<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiGeneratedAvatar extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'prompt',
        'style',
        'image_path',
        'model_used',
        'is_current_avatar',
        'generation_time',
    ];

    protected $casts = [
        'is_current_avatar' => 'boolean',
        'generation_time' => 'integer',
    ];

    /**
     * Get the user that owns the AI generated avatar.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the full URL of the generated avatar image.
     */
    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }

    /**
     * Scope to get only current avatars.
     */
    public function scopeCurrentAvatars($query)
    {
        return $query->where('is_current_avatar', true);
    }

    /**
     * Scope to get avatars by style.
     */
    public function scopeByStyle($query, $style)
    {
        return $query->where('style', $style);
    }
}
