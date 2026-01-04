<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            DestinationSeeder::class,
            GallerySeeder::class,
            ReviewSeeder::class,
            PackageSeeder::class,
            OrderSeeder::class,
            TicketSeeder::class,
            PaymentSeeder::class,
            DiscountSeeder::class,
            OrderDiscountSeeder::class,
            ItinerarySeeder::class,
            ArticleSeeder::class,
            TestimoniSeeder::class,
            BannerSeeder::class,
        ]);
    }
}
