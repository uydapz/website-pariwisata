<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{

    public function run(): void
    {
        $data = [
            ['title' => 'Gunung Bromo', 'link' => 'https://test.test'],
            ['title' => 'Gunung Kembar', 'link' => 'https://test.test'],
            ['title' => 'Gunung Budug', 'link' => 'https://test.test'],
            ['title' => 'Gunung Tidur', 'link' => 'https://test.test'],

        ];

        foreach ($data as $d) {
            Banner::create([
                'title' => $d['title'],
                'link' => $d['link'],
                'desc' => 'Isi artikel tentang tips wisata.',
                'images' => 'default.jpg',
            ]);
        }
    }
}
