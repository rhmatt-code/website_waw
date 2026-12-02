<?php

namespace Database\Seeders;

use App\Models\RideType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RideTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            'Family',
            'Kids',
            'Adventure',
            'Extreme',
            'Water Ride',
        ];

        foreach ($types as $type) {
            RideType::firstOrCreate(
                ['slug' => Str::slug($type)],
                ['name' => $type]
            );
        }
    }
}