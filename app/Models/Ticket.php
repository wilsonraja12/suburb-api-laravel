<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $fillable = [
        'feed_id',
        'user_id',
        'title',
        'code',
        'content',
        'media_1',
        'media_2',
        'media_3',
        'target_institution',
        'target_department',
        'status',
    ];

    public function feed() : BelongsTo
    {
        return $this->belongsTo(Feed::class);
    }

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ticketReplies() : HasMany
    {
        return $this->hasMany(TicketReply::class);
    }
}
