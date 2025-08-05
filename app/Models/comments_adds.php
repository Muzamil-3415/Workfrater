<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class comments_adds extends Model
{
public $table = "comments_adds";
    use HasFactory;

    protected $fillable = [
        'user_email',
        'liker_email',
        'comments_txt',
    'post_id',
  
    ];
}
