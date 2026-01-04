<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'admin')->first();

        for ($i = 1; $i <= 3; $i++) {
            $title = "Tips Wisata $i";
            Article::create([
                'user_id' => $user->id,
                'title' => $title,
                'slug' => Str::slug($title),
                'content' => 'Isi artikel tentang tips wisata.',
                'thumbnail' => 'default.jpg',
            ]);
        }
    }
}
