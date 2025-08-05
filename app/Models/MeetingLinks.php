<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingLinks extends Model
{
    use HasFactory;
public $table = "meeting_links";
    protected $fillable = [
        'email_id',
        'participant_email',
         'participant_name',
        'meeting_date',
        'meeting_time',
         'participant_profile_pic',
        'generated_link',
        'link_type',
        'caller_profile_pic',
        'caller_name',
        'user_id',
        'join_from_url',
        'class_id',
        'Is_Call_Accepted',
    ];
}
