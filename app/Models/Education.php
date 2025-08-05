<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;

    protected $fillable = [
        'email_id',
        'login_password',
        'first_name',
        'second_name',
        'birth_date',
        'city_name',
        'country_name',
        'phone_number',
        'institutionlevel',
        'city_org',
        'country_org',
        'institution_phone_num',
        'civic_adress',
        'personal_email',
        'instituation_email',
        'profile_picture',
    ];
}
