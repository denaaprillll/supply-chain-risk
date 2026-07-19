<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CountryService;

class SyncCountries extends Command
{
    protected $signature = 'countries:sync';

    protected $description = 'Sinkronisasi data negara';

    public function handle(CountryService $service)
    {
        $service->sync();

        $this->info('Country berhasil disinkronkan.');

        return self::SUCCESS;
    }
}