<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CallRecrodingEntry extends Model
{
    use HasFactory;
    public $table = "call_recording_data";
    protected $fillable = [
        'caller_email_id',
        'rec_email_id',
        'folder_name',
        'call_type',

    ];
}