<?php

namespace App\Console\Commands;

use App\Services\PortImportService;
use Illuminate\Console\Command;

class SyncImportPorts extends Command
{
    protected $signature = 'import:ports';

    protected $description = 'Import World Port Index';

    public function handle(PortImportService $service)
    {
        $count = $service->import();

        $this->info("Berhasil import {$count} ports.");

        return self::SUCCESS;
    }
}