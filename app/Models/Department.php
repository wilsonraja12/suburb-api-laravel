<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $fillable = [
        'institution_id',
        'name',
    ];

    public function institution ()
    {
        return $this->belongsTo(Institution::class);
    }

    public function positions() : HasMany
    {
        return $this->hasMany(Position::class);
    }
}
