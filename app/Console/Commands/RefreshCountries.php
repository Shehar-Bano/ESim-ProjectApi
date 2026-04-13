<?php

namespace App\Console\Commands;

use App\Models\Country;
use Illuminate\Console\Command;

class RefreshCountries extends Command
{
    /**
     * The name and signature of the console command.
     *
     * You can run this manually with: php artisan countries:refresh
     */
    protected $signature = 'countries:refresh';

    /**
     * The console command description.
     */
    protected $description = 'Refresh countries from Python script';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting country refresh...');

        // Truncate existing countries
        Country::truncate();

        $pythonExe = 'C:\\Users\\malik Irtiza Ahmad\\AppData\\Local\\Programs\\Python\\Python314\\python.exe';
        $script = base_path('python/fetch_countries.py');

        $output = [];
        $status = 0;

        exec("\"{$pythonExe}\" \"{$script}\"", $output, $status);

        if ($status !== 0) {
            $this->error('Python execution failed');
            $this->line(implode("\n", $output));

            return 1; // Error exit code
        }

        $json = json_decode(implode('', $output), true);

        if (! is_array($json)) {
            $this->error('Invalid JSON returned');
            $this->line(implode("\n", $output));

            return 1;
        }

        foreach ($json as $country) {
            Country::create([
                'country_name' => $country['country_name'],
                'country_flag' => $country['country_flag'],
                'url' => $country['url'],
            ]);
        }

        $this->info('Countries refreshed successfully: '.count($json));

        return 0; // Success exit code
    }
}
// <?php

// namespace App\Console\Commands;

// use Illuminate\Console\Command;
// use App\Models\Country;

// class RefreshCountries extends Command
// {
//    /**
//      * The name and signature of the console command.
//      *
//      * You can run this manually with: php artisan countries:refresh
//      */
//     protected $signature = 'countries:refresh';

//     /**
//      * The console command description.
//      */
//     protected $description = 'Refresh countries from Python script';

//     /**
//      * Execute the console command.
//      */
//     public function handle()
//     {
//         $this->info('Starting country refresh...');

//         // Truncate existing countries
//         Country::truncate();

//         $pythonExe = env('PYTHON_PATH', 'python3');
//         $script = base_path('python/fetch_countries.py');

//         $output = [];
//         $status = 0;
//         exec(escapeshellcmd("\"{$pythonExe}\" \"{$script}\""), $output, $status);

//         // exec("\"{$pythonExe}\" \"{$script}\"", $output, $status);

//         if ($status !== 0) {
//             $this->error('Python execution failed');
//             $this->line(implode("\n", $output));
//             return 1; // Error exit code
//         }

//         $json = json_decode(implode('', $output), true);

//         if (!is_array($json)) {
//             $this->error('Invalid JSON returned');
//             $this->line(implode("\n", $output));
//             return 1;
//         }

//         foreach ($json as $country) {
//             Country::create([
//                 'country_name' => $country['country_name'],
//                 'country_flag' => $country['country_flag'],
//                 'url' => $country['url'],
//             ]);
//         }

//         $this->info('Countries refreshed successfully: ' . count($json));

//         return 0; // Success exit code
//     }
// }
