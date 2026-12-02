<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Exception extends Model
{
    protected $table = 'exceptions';

    protected $fillable = [
        'exception_class',
        'message',
        'file',
        'line',
        'url',
        'user_id',
        'trace',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}