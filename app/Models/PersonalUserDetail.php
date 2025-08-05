<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalUserDetail extends Model
{

    public $table = "personal_user_detail";
    use HasFactory;

    public $fillable = [
        'registered_user_table_id',
        'birth_date',
        'zip_code',
        'reg_date',
        'education',
        'full_address',
        'mostrecent',
        'is_student',
        'cv',
        'country_of_origin',
        'ethnicity',
        'gender',
        'status',
        'about_us',
    ];
}
