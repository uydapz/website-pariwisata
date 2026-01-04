<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;
use App\Models\Destination;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Destination::all() as $dest) {
            Package::create([
                'title' => "Paket Hemat " . $dest->name,
                'destination_id' => $dest->id,
                'details' => "Detail perjalanan ke " . $dest->name,
                'price' => $dest->price + 50000,
            ]);
        }
    }
}

