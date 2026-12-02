<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LetterRequestHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'letter_request_id',
        'user_id',
        'from_status',
        'to_status',
        'note',
    ];

    public function letterRequest()
    {
        return $this->belongsTo(LetterRequest::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
