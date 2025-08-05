<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegisteredUser extends Model
{
    public $table = "registered_user";
    use HasFactory;

    public $fillable = [
        'email_id',
        'user_pass',
        'account_type',
    ];
    use HasFactory;
}
