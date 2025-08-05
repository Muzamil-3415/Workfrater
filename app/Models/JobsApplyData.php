<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobsApplyData extends Model
{
    use HasFactory;
public $table = "jobs_apply_data";
    protected $fillable = [
        'post_job_email_address',
        'job_title',
        'job_id',
        'applied_person_email',

    ];
}
?>