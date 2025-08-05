<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeerToPeerVideoCall extends Model
{
    use HasFactory;

    public $table = "peertopeervideocallentry";
    protected $fillable = [
        'Caller_Email',
        'Receiver_Email',
         'Caller_Full_Name',
        'Receiver_Full_Name',
        'Caller_Profile_Pic',
         'Receiver_Profile_Pic',
        'Channel_Id',
        'Is_Call_Accepted',
        'user_id',
        'is_call_read',

    ];
}
