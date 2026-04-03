<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'image',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($gallery) {

            // base slug
            $slug = Str::slug($gallery->title);

            // check duplicate
            $count = self::where('slug', 'LIKE', "{$slug}%")->count();

            // final slug
            $gallery->slug = $count ? "{$slug}-{$count}" : $slug;
        });
    }
}