<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostLike extends Model
{
public $table = "post_like";
    use HasFactory;

    protected $fillable = [
        'user_email',
        'liker_email',
        'post_id',
        'like_unlike',
  
    ];
}
