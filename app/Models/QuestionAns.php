<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionAns extends Model
{
    use HasFactory;
public $table = "question_answer";
    protected $fillable = [
        'job_posted_email',
        'job_title',
        'job_id',
        'question_txt',
        'question_ans',
    ];
}
