<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChAttachment extends Model
{
    protected $fillable = [
        'message_id',
        'file',
        'original_name',
        'type'
    ];

    public function message()
    {
        return $this->belongsTo(ChMessage::class, 'message_id');
    }
}
