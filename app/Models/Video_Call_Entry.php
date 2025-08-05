<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video_Call_Entry extends Model
{
    use HasFactory;
public $table = "vide_call_entry";
    protected $fillable = [
        'calling_email',
        'caller_email',
        'calling_email_profile_image',
        'caller_email_profile_image',
        'channel_id',
        'caller_full_name',
        'calling_full_name',
        'call_type',
        'is_call_accepted',

    ];
}
