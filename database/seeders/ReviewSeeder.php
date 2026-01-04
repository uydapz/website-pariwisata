<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\User;
use App\Models\Destination;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Destination::all() as $dest) {
            for ($i = 1; $i <= 3; $i++) {
                Review::create([
                    'user_id' => User::inRandomOrder()->first()->id,
                    'destination_id' => $dest->id,
                    'rating' => rand(3, 5),
                    'comment' => "Komentar ke-$i untuk " . $dest->name,
                ]);
            }
        }
    }
}
