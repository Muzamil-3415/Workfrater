<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Live_Chat extends Model
{
    use HasFactory;
public $table = "live_chat";
    protected $fillable = [
        'sender_email',
        'receiver_email',
         'sended_text',
        'full_name',
        'profile_img',
         'full_name_sender',
        'profile_img_sender',
        'images_path',
        'chat_group_id',
    ];
}
