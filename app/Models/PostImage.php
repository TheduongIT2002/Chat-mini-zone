<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostImage extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = "post_images";
    protected $fillable = [
        'post_id', 'path','media_type'
    ];
}
