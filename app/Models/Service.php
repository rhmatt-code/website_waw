<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'thumbnail',
    ];

    public function galleries(): HasMany
    {
        return $this->hasMany(ServiceGallery::class)
            ->orderBy('sort_order');
    }
}
