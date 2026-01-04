<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destination;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        foreach (Destination::all() as $dest) {
            for ($i = 1; $i <= 3; $i++) {
                Gallery::create([
                    'destination_id' => $dest->id,
                    'image' => "default.jpg"
                ]);
            }
        }
    }
}