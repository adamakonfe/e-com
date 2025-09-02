<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CacheService
{
    public static function products($key, $callback, $minutes = 60)
    {
        return Cache::remember("products.{$key}", $minutes * 60, $callback);
    }

    public static function categories()
    {
        return Cache::remember('categories', 3600, function () {
            return \App\Models\Product::select('category')->distinct()->orderBy('category')->pluck('category');
        });
    }

    public static function priceRange()
    {
        return Cache::remember('price_range', 3600, function () {
            return [
                'min' => \App\Models\Product::min('price'),
                'max' => \App\Models\Product::max('price')
            ];
        });
    }
}