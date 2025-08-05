<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionInformation extends Model
{
    use HasFactory;
public $table = "question_information";
    protected $fillable = [
        'email_address',
        'question_option',
        'question_text',
        'job_title',

    ];
}
