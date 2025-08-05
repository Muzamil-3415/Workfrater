<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoCallJoinUrl extends Model
{
    use HasFactory;
public $table = "join_videcall_by_url";
    protected $fillable = [
        'user_email',
        'user_name',
         'Channel_ID',
         'profile_pic',
    ];
}
