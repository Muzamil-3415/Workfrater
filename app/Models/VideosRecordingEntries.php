<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideosRecordingEntries extends Model
{
    use HasFactory;
    public $table = "video_recording_entries";

    protected $fillable = [
        'email_add',
        'folder_name',
    ];
}
