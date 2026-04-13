<?php

namespace App\Console\Commands;

use App\Models\Country;
use App\Models\Number;
use Illuminate\Console\Command;
use App\Models\EuropeanNumber;

class RefreshEuropeanNumbers extends Command
{
     protected $signature = 'numbers:refresh';
    protected $description = 'Fetch European numbers for all countries and store in DB';

    public function handle()
    {
        $this->info("Deleting previous numbers...");
        Number::truncate(); // Delete old data

        $countries = Country::all();

        $totalInserted = 0;

        foreach ($countries as $country) {
            $this->info("Fetching numbers for: {$country->country_name}");

            $pythonExe = 'C:\\Users\\malik Irtiza Ahmad\\AppData\\Local\\Programs\\Python\\Python314\\python.exe';
            $script = base_path('python/european_number.py');

            // Pass country URL to Python script
            $output = [];
            $status = 0;

            exec("\"{$pythonExe}\" \"{$script}\" \"{$country->url}\"", $output, $status);

            if ($status !== 0) {
                $this->error("Failed to fetch numbers for {$country->country_name}");
                continue;
            }

            $json = json_decode(implode('', $output), true);

            if (!is_array($json)) {
                $this->error("Invalid JSON from Python for {$country->country_name}");
                continue;
            }

            foreach ($json as $item) {
                Number::create([
                    'country' => $item['country'],
                    'number' => $item['number'],
                    'flag' => $item['flag'],
                ]);
            }

            $totalInserted += count($json);
        }

        $this->info("Finished. Total numbers inserted: $totalInserted");
    }
}
