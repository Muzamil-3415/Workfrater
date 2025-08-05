<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserModel extends Model
{
    use HasFactory;
    public $table = "users";
    protected $fillable = [
        'name',
        'first_name',
        'second_name',
        'email_id',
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
        'ethnicity',
        'gender',
         'status',
         'about_us',
         'phone_number',
         'full_address',
         'account_status',
         'account_status_date',
         'ban_reason',
         'ban_type',
         'interview_video_path',
         'company_website',
         'organization_email',
         'civic_adress',
         'city_company',
         'organization_reg_date',
         'org_structure',
         'country_org',
         'personal_email',
         'entriseprise_email',
         'entreprise_name',
         'entreprise_web_url',
         'role',
         'email_verified_at',
         'password',
         'avatar',
         'remember_token',

    ];
}
