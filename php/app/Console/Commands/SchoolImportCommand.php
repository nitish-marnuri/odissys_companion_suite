<?php

namespace App\Console\Commands;

use App\Models\School;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SchoolImportCommand extends Command
{
    protected $signature = 'sonder:import:schools {path}';

    protected $description =
        'Import CSV of files. Expected format: School, Address, Postcode, Finance Email, Safeguarding Email';

    public function handle(): int
    {
        $path = $this->argument('path');

        if (! file_exists($path)) {
            $this->error("CSV file does not exist: {$path}");
        }

        $handle = fopen($path, 'r');

        // Ignore header
        fgetcsv($handle);

        $count = 0;

        while ($data = fgetcsv($handle)) {
            $emails = Str::of($data[4])
                ->explode(',')
                ->map(fn ($email) => trim($email))
                ->implode(',');

            School::query()->create([
                'name' => trim($data[0]),
                'address' => trim($data[1]),
                'postcode' => trim($data[2]),
                'emails' => $emails,
            ]);

            $count++;
        }

        fclose($handle);

        $this->info('Import successful');
        $this->comment("{$count} rows imported");

        return 0;
    }
}
