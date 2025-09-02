<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ClearProductCache extends Command
{
    protected $signature = 'cache:clear-products';
    protected $description = 'Clear product-related cache';

    public function handle()
    {
        Cache::forget('categories');
        Cache::forget('price_range');
        
        $keys = Cache::getRedis()->keys('*products.*');
        foreach ($keys as $key) {
            Cache::forget(str_replace(config('cache.prefix'), '', $key));
        }

        $this->info('Product cache cleared successfully!');
    }
}