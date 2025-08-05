<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class diploma_education extends Model
{
    public $table = "diploma_education";
    use HasFactory;

    protected $fillable = [
        'email_address',
        'Institution_name',
        'diploma_name',
        'from_year',
        'to_year',
        'most_rec',
    ];
}
