<?php

// app/Console/Commands/FetchEuropeanNumbers.php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class FetchEuropeanNumbers extends Command
{
    protected $signature = 'numbers:fetch';

    protected $description = 'Fetch European numbers via Python and store in DB';

    public function handle()
    {
        $python = '"C:\Users\malik Irtiza Ahmad\AppData\Local\Programs\Python\Python314\python.exe"';
        $script = base_path('python/scrape_numbers.py');

        $output = shell_exec("$python $script");

        file_put_contents(storage_path('logs/python_debug.log'), "RAW OUTPUT:\n".$output);

        $data = json_decode($output, true);

        if (! is_array($data)) {
            $this->error('Invalid JSON from Python');

            return Command::FAILURE;
        }

        // Delete previous records
        \App\Models\EuropeanNumber::truncate();

        // Insert new records
        foreach ($data as $item) {
            if (empty($item['country']) || empty($item['number'])) {
                continue;
            }

            \App\Models\EuropeanNumber::create([
                'country' => $item['country'],
                'number' => $item['number'],
                'flag' => $item['flag'] ?? null,
            ]);
        }

        $this->info('European numbers stored successfully');

        return Command::SUCCESS;
    }
}
