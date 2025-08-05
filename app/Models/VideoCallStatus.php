<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoCallStatus extends Model
{
    use HasFactory;
public $table = "video_call_progress_status";
    protected $fillable = [
        'email_id',
        'updated_at',
    ];
}
