<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatifyGroup extends Model
{
    use HasFactory;
    
    protected $fillable = ['name','created_by'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'chatify_group_user');
    }

    public function messages()
    {
        return $this->hasMany(ChatifyGroupMessage::class, 'chatify_group_id');
    }
}
