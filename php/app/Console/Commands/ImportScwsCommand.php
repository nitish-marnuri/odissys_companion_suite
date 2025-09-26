<?php

namespace App\Console\Commands;

use App\Support\Data\ScwsImporter;
use Illuminate\Console\Command;

class ImportScwsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sonder:import:scws {path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import historical SCWBS data from file';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(ScwsImporter $importer)
    {
        $path = $this->argument('path');

        if (! file_exists($path)) {
            $this->error("File does not exist: {$path}");

            return self::INVALID;
        }

        $import = $importer->import($path);

        $this->info("File imported (#{$import->id})");

        return self::SUCCESS;
    }
}
