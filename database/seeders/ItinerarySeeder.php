<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Itinerary;
use App\Models\Package;

class ItinerarySeeder extends Seeder
{
    public function run(): void
    {
        foreach (Package::all() as $pkg) {
            Itinerary::create([
                'package_id' => $pkg->id,
                'day_title' => 'Hari 1',
                'activities' => 'Tiba di lokasi, check-in, jalan-jalan sore.',
            ]);
        }
    }
}
