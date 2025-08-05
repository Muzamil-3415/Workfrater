<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video_Chat extends Model
{
    use HasFactory;
public $table = "video_call_chat";
    protected $fillable = [
        'sender_email',
        'receiver_email',
         'sended_text',
        'full_name',
        'profile_img',
         'full_name_sender',
        'profile_img_sender',
        'images_path',
        'channel_id',

    ];
}
