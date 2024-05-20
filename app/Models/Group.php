<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Group extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = "groups";
    protected $fillable = [
        'name', 'avatar', 'description','deleted' ,'created_at','updated_at','auto_approve'
    ];
}
