<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RideFacilityGallery extends Model
{
    protected $fillable = [
        'ride_facility_id',
        'image',
        'caption',
        'sort_order',
    ];

    public function rideFacility(): BelongsTo
    {
        return $this->belongsTo(RideFacility::class);
    }
}