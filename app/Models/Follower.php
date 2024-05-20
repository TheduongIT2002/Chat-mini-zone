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
}
