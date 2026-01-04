<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimoniSeeder extends Seeder
{
    public function run()
    {
        Testimonial::insert([
            [
                'nama' => 'Ali Akbar',
                'pekerjaan' => 'Guru',
                'pesan' => 'Perjalanan yang menyenangkan dan penuh pengalaman baru!',
                'gambar' => 'default.jpg',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'nama' => 'Dina Oktaviani',
                'pekerjaan' => 'Mahasiswa',
                'pesan' => 'Suka banget sama pemandangannya, pelayanan juga ramah.',
                'gambar' => 'default.jpg',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'nama' => 'Riko Pratama',
                'pekerjaan' => 'Freelancer',
                'pesan' => 'TravelGank terbaik! Murah tapi kualitas wah.',
                'gambar' => 'default.jpg',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }
}

