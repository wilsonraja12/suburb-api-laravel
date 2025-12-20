<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class React extends Model
{
    protected $fillable = [
        'user_id',
        'feed_id',
        'is_liked',
    ];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function feed() : BelongsTo
    {
        return $this->belongsTo(Feed::class);
    }
}
