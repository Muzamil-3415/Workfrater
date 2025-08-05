<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class profile_images extends Model
{
public $table = "profile_images";
    use HasFactory;

    protected $fillable = [
        'email_id',
        'image_name',

  
    ];
}
