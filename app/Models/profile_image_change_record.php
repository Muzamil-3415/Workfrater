<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class profile_image_change_record extends Model
{
    public $table = "profile_image_change_record";
    use HasFactory;

    protected $fillable = [
        'email_address',

    ];
}


?>