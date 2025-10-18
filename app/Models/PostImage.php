<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostImage extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = "post_images";
    
    protected $fillable = [
        'post_id',
        'path',
        'media_type'
    ];

    /**
     * Relationships
     */
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * Get full URL for media
     */
    public function getUrlAttribute()
    {
        return asset($this->path);
    }
}
