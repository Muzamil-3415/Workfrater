<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkingExperience extends Model
{
    use HasFactory;

    protected $fillable = [
        'email_address',
        'job_title',
        'company',
        'from_year',
        'to_year',
        'most_rec',
    ];
}
