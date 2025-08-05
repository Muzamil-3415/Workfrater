<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cover_Images extends Model
{
public $table = "cover_images";
    use HasFactory;

    protected $fillable = [
        'email_id',
        'image_name',

  
    ];
}
