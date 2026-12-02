<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RideType extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    public function rideFacilities(): HasMany
    {
        return $this->hasMany(RideFacility::class);
    }
}