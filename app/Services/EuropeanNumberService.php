<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Symfony\Component\Process\Process;

class EuropeanNumberService
{
    const CACHE_KEY = 'european_numbers';

    const CACHE_TTL = 3600;

    public function fetchAndCache()
    {
        $process = new Process([
            'python',
            base_path('python/scrape_numbers.py'),
        ]);

        $process->setTimeout(120);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new \Exception($process->getErrorOutput());
        }

        $data = json_decode($process->getOutput(), true);

        Cache::put(self::CACHE_KEY, [
            'status' => true,
            'data' => $data,
            'cached_at' => now()->toDateTimeString(),
        ], self::CACHE_TTL);
    }

    public function getCached()
    {
        return Cache::get(self::CACHE_KEY);
    }
}
