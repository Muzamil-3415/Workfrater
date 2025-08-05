<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video_Call_Entry_Scheduling extends Model
{
    use HasFactory;
public $table = "video_call_entry_scheduling";
    protected $fillable = [
        'calling_email',
        'caller_email',
        'calling_email_profile_image',
        'caller_email_profile_image',
        'channel_id',
        'caller_full_name',
        'calling_full_name',
        'call_type',

    ];
}
