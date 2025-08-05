<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostJobFilterData extends Model
{
    use HasFactory;
public $table = "post_job_filter_data";
    protected $fillable = [
        'email_id',
        'job_title',
         'job_id',
         'sAge',
         'eAge',
         'Gender',
         'Ethnicity',
         'status',
         'LicenceVscar',

    ];
}
