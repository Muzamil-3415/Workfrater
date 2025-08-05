<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLiveStatus extends Model
{
    use HasFactory;
public $table = "user_live_status";
    protected $fillable = [
       'user_email',
       'updated_at',
    ];
}
