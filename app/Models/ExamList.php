<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamList extends Model
{
    use HasFactory;
public $table = "exam_list";
    protected $fillable = [
        'exam_name',
        'exam_logo_name',

    ];
}
