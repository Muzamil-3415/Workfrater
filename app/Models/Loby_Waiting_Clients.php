<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loby_Waiting_Clients extends Model
{
    use HasFactory;
public $table = "loby_waiting_clients";
    protected $fillable = [
        'user_email',
        'channel_id',
        'is_accepted',
        'Isread',
        'Is_rejected',
    ];
}
