<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailReply extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'message_id',
        'subject',
        'admin_reply',
        'sent_at'
    ];

    public function message()
    {
        return $this->belongsTo(Message::class);
    }
}
