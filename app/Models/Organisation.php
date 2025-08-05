<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organisation extends Model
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
        'company_website',
        'organization_email',
        'civic_adress',
        'city_company',
        'organization_reg_date',
        'org_structure',
        'country_org',
        'personal_email',
        'profile_picture',
        'entriseprise_email',
        'entreprise_name',
        'entreprise_web_url',
        'account_status',
    ];
}
