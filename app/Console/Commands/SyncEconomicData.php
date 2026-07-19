<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\EconomicService;

class SyncEconomicData extends Command
{
    /**
     * Nama command artisan
     */
    protected $signature = 'sync:economic';

    /**
     * Deskripsi command
     */
    protected $description = 'Sinkronisasi data ekonomi';

    /**
     * Execute the console command.
     */
    public function handle(EconomicService $service)
    {
        $service->sync();

        $this->info('Data ekonomi berhasil diperbarui.');

        return self::SUCCESS;
    }
}