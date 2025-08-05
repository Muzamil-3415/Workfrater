<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegisteredUserDetail extends Model
{
    public $table = "registered_user_detail";
    use HasFactory;

    public $fillable = [
        'registered_user_table_id',
        'first_name',
        'second_name',
        'city_name',
        'country_name',
        'profile_pic',
    ];
}
