<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RideFacility extends Model
{
    protected $fillable = [
        'ride_type_id',
        'title',
        'slug',
        'description',
        'regulations',
    ];

    public function rideType(): BelongsTo
    {
        return $this->belongsTo(RideType::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(RideFacilityGallery::class)
            ->orderBy('sort_order');
    }

    public function getCoverUrlAttribute(): string
    {
        $path = $this->galleries->first()?->image;
        return $path ? asset('storage/' . $path) : asset('images/rides/default.jpg');
    }
}