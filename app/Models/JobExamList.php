<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobExamList extends Model
{
    use HasFactory;

    public $table = "jobs_exam_list_table";
    protected $fillable = [
        'job_id',
        'user_email',
        'exam_name',

    ];


}
