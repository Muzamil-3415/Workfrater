<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentClassInfo extends Model
{
    use HasFactory;
public $table = "student_class_info";
    protected $fillable = [
        'class_name',
        'student_email',
        'owner_email',

    ];
}
