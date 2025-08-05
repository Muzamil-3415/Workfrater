<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Individual extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'second_name',
        'email_id',
        'login_password',
        'birth_date',
        'zip_code',
        'city_name',
        'country_name',
        'reg_date',
        'education',
        'mostrecent',
        'student',
        'profile_picture',
        'cv',
        'interview_video_path',
         'country_of_origin',
         'ethnicity',
         'gender',
         'status',
         'about_us',
         'phone_number',
         'full_address',
         'account_status',

    ];
}
