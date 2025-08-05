<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobAppStatus extends Model
{
    use HasFactory;
public $table = "job_app_status";
    protected $fillable = [
        'email_address',
        'job_title',
        'job_id',
        'page_visit',
        'apply_count',

    ];
}
