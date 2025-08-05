<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatGroup extends Model
{
    use HasFactory;
    public $table = "chat_groups";

    
    protected $fillable = [
        'chat_group_id',
        'owner_email',
        'participant_email',
        'chat_type',
        'is_user_block',
   

    ];
}
