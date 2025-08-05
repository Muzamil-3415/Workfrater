<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostJob extends Model
{
    use HasFactory;
public $table = "posted_jobs";
    protected $fillable = [
        'email_address',
        'job_title',
        'job_addres',
        'job_description',
        'job_requirement',
        'job_task',
        'job_schedule',
        'job_salary',
        'job_mode',
        'job_duration',
        'driver_licens',
        'job_car',
        'startAge',
        'endAge',
        'gender',
        'ethnicity',
        'job_img_name',
         'created_at',
         'country_name',
         'city_name',
         'job_id',
         'category_id',
    ];
}
