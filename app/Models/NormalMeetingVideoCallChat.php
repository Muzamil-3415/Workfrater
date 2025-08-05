<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NormalMeetingVideoCallChat extends Model
{
    use HasFactory;
    public $table = "video_chat_normal_meeting";
    protected $fillable = [
        'id',
        'sender_email',
        'receiver_email',
         'sended_text',
        'full_name_sender',
        'profile_pic_sender',
         'full_name_receiver',
        'profile_pic_receiver',
        'images_path',
        'channel_id',

    ];
}
