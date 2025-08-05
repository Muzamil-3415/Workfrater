<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lobby_Page_Detail extends Model
{
    use HasFactory;
public $table = "lobby_page_details";
    protected $fillable = [
    'channel_id',
         'meeting_name',
        'lobby_profile_pic',
        'lobby_background_pic',
         'without_accont_join',
        'enter_direct',
        'is_text_ticker',
        'text_ticker_content',
        'is_chat_pannel',
        'can_see_waiting_people',
        'join_using_cellphone',
        'intro_video_name',
        'is_ticker_for_video_page',
        'ticker_text_for_video_page',
    ];
}
