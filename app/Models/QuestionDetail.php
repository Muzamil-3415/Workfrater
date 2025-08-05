<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionDetail extends Model
{
    use HasFactory;
public $table = "question_detail";
    protected $fillable = [
        'question_text',
        'question_type',
        'email_address',
        'job_id',
        'opt_one',
        'opt_two',
        'opt_three',
        'opt_four'

    ];
}
