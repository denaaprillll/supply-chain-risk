<?php

namespace App\Services;

use App\Models\Currency;
use App\Models\ExchangeRate;
use Illuminate\Support\Facades\Http;

class ExchangeRateService
{
    public function sync(): void
    {
        $apiKey = env('EXCHANGE_RATE_API_KEY');

        $response = Http::timeout(30)
            ->get("https://v6.exchangerate-api.com/v6/{$apiKey}/latest/USD");

        if (!$response->successful()) {
            throw new \Exception('Gagal terhubung ke ExchangeRate API.');
        }

        $data = $response->json();

        if (($data['result'] ?? null) !== 'success') {
            throw new \Exception(
                $data['error-type'] ?? 'Response ExchangeRate API tidak valid.'
            );
        }

        $rates = $data['conversion_rates'] ?? [];

        $currencies = Currency::all();

        foreach ($currencies as $currency) {

            try {

                if (!array_key_exists($currency->code, $rates)) {

                    $this->log("Tidak ada : {$currency->code}");

                    continue;
                }

                ExchangeRate::updateOrCreate(

                    [
                        'currency_id' => $currency->id,
                        'base_currency' => 'USD'
                    ],

                    [
                        'rate' => $rates[$currency->code],
                        'exchange_date' => now()->toDateString(),
                    ]

                );

                $this->log("Berhasil : {$currency->code}");

            } catch (\Throwable $e) {

                $this->log(
                    "Error {$currency->code} : {$e->getMessage()}"
                );

            }

        }
    }

    private function log(string $message): void
    {
        echo $message . PHP_EOL;
    }
}