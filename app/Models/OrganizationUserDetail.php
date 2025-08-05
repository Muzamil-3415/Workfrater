<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationUserDetail extends Model
{
    public $table = "organization_user_detail";
    use HasFactory;

    public $fillable = [
        'registered_user_table_id',
        'phone_number',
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

    ];
}
