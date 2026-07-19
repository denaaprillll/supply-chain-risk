<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\WeatherService;

class SyncWeatherData extends Command
{
    protected $signature = 'sync:weather';

    protected $description = 'Sinkronisasi data cuaca';

    public function handle(WeatherService $service)
    {
        $service->sync();

        $this->info('Data cuaca berhasil diperbarui.');

        return self::SUCCESS;
    }
}