<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Institution extends Model
{
    protected $fillable = [
        'code',
        'name',
        'address'
    ];

    public function departement() : HasMany
    {
        return $this->hasMany(Department::class);
    }
}
