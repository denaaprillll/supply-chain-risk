<?php

namespace App\Console\Commands;

use App\Models\Country;
use App\Services\RiskScoreService;
use Illuminate\Console\Command;

class CalculateRiskScore extends Command
{
    /**
     * Nama command Artisan
     */
    protected $signature = 'sync:risk-score';

    /**
     * Deskripsi command
     */
    protected $description = 'Calculate Risk Score for all countries';

    /**
     * Execute the console command.
     */
    public function handle(RiskScoreService $service)
    {
        $this->info('===================================');
        $this->info('Calculating Risk Score...');
        $this->info('===================================');

        $countries = Country::all();

        foreach ($countries as $country) {

            $service->calculate($country);

            $this->info("✔ {$country->name}");

        }

        $this->info('===================================');
        $this->info('Risk Score selesai dihitung.');
        $this->info('===================================');

        return self::SUCCESS;
    }
}