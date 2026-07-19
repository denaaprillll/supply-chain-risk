<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ExchangeRateService;

class SyncExchangeRate extends Command
{

    protected $signature = 'sync:exchange-rate';


    protected $description =
        'Sinkronisasi exchange rate';


    public function handle(
        ExchangeRateService $service
    )
    {

        $service->sync();


        $this->info(
            'Exchange rate berhasil diperbarui.'
        );


        return self::SUCCESS;

    }

}