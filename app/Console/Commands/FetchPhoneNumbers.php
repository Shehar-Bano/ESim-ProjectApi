<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FetchPhoneNumbers extends Command
{
    protected $signature = 'phone-numbers:fetch';

    protected $description = 'Fetch phone numbers using Python and store in DB';

    public function handle(): int
    {
        $python = 'python'; // or full path if needed
        $script = base_path('python/fetch_numbers.py');

        $output = shell_exec("$python $script");

        $data = json_decode($output, true);

        if (! $data || isset($data['error'])) {
            $this->error('Python script failed');

            return Command::FAILURE;
        }

        DB::transaction(function () use ($data) {
            // 🔴 DELETE OLD DATA
            DB::table('phone_numbers')->delete();

            // 🟢 INSERT NEW DATA
            foreach ($data as $row) {
                DB::table('phone_numbers')->insert([
                    'number' => $row['number'],
                    'country' => $row['country'],
                    'flag_url' => $row['flag_url'],
                    'source_url' => $row['source_url'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        $this->info('Phone numbers refreshed successfully');

        return Command::SUCCESS;
    }
}
