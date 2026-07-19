<?php

namespace App\Services;

use App\Models\Country;
use App\Models\Currency;
use Illuminate\Support\Facades\Http;

class CountryService
{
    protected string $url =
        'https://raw.githubusercontent.com/mledoze/countries/master/countries.json';

    public function sync()
    {
        $response = Http::get($this->url);

        if (!$response->successful()) {
            throw new \Exception('Gagal mengambil data negara.');
        }

        $countries = $response->json();

        foreach ($countries as $country) {

            $currencyId = null;

            if (!empty($country['currencies']) && is_array($country['currencies'])) {

                $currencyCode = array_key_first($country['currencies']);
                if ($currencyCode) {
                $currency = Currency::firstOrCreate(

                    [
                        'code' => $currencyCode
                    ],

                    [
                        'name' => $country['currencies'][$currencyCode]['name'] ?? '',
                        'symbol' => $country['currencies'][$currencyCode]['symbol'] ?? ''
                    ]

                );

                $currencyId = $currency->id;
            }
            }
            Country::updateOrCreate(
                [
                 'country_code' => $country['cca3']
                ],

                [
                    'currency_id' => $currencyId,
                    'name' => $country['name']['common'],
                    'capital' => $country['capital'][0] ?? null,
                    'region' => $country['region'],
                    'subregion' => $country['subregion'] ?? null,
                    'population' => null,
                    'latitude' => data_get($country,'latlng.0'),
                    'longitude' => data_get($country,'latlng.1'),
                    'flag' => $country['flags'][1] ?? $country['flags'][0] ?? null,
                ]

            );
        }

        return true;
    }
}