<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeerToPeerVideoCallChat extends Model
{
    use HasFactory;
    public $table = "video_chat_peer_to_peer";
    protected $fillable = [
        'sender_email',
        'receiver_email',
         'sended_text',
        'full_name_sender',
        'profile_pic_sender',
         'full_name_receiver',
        'profile_pic_receiver',
        'channel_id',
        'images_path',

    ];
}
