<?php

namespace App\Models;

use Dom\Comment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Feed extends Model
{
    protected $fillable = [
        'user_id',
        'code',
        'content',
        'media_1',
        'media_2',
        'media_3',
        'media_4',
        'media_5',
        'status',
        'target_institution',
        'target_departement',
    ];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function react() : HasMany
    {
        return $this->hasMany(React::class);
    }

    public function comment(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function ticket() : HasOne
    {
        return $this->hasOne(Ticket::class);
    } 
}
