<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destination;
use Illuminate\Support\Str;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name' => 'Gunung Bromo', 'category_id' => 1],
            ['name' => 'Gunung Semeru', 'category_id' => 1],
            ['name' => 'Pantai Kuta', 'category_id' => 2],
            ['name' => 'Pantai Warna Warni', 'category_id' => 2],
            ['name' => 'Candi Borobudur', 'category_id' => 3],
            ['name' => 'Candi Prambanan', 'category_id' => 3],
            
        ];

        foreach ($data as $d) {
            Destination::create([
                'name' => $d['name'],
                'slug' => Str::slug($d['name']),
                'category_id' => $d['category_id'],
                'description' => 'Deskripsi ' . $d['name'],
                'location' => 'Indonesia',
                'price' => rand(200000, 800000),
                'main_image' => 'default.jpg',
            ]);
        }
    }
}