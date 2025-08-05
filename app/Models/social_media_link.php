<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class social_media_link extends Model
{
    public $table = "social_media_link";
    use HasFactory;

    public $fillable = [
        'email_id',
        'url_link',
          'url_type',
    ];  
}
