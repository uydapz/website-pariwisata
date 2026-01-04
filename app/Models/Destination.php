<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = ['name', 'slug', 'category_id', 'description', 'location', 'price', 'main_image'];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function galleries() {
        return $this->hasMany(Gallery::class);
    }

    public function reviews() {
        return $this->hasMany(Review::class);
    }

    public function packages() {
        return $this->hasMany(Package::class);
    }
}

