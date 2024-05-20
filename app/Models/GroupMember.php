<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GroupMember extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = "group_members";
    protected $fillable = [
        'group_id', 'user_id', 'is_admin','deleted', 'created_at','updated_at','approval_required'
    ];
}
