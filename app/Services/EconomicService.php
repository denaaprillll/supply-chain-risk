<?php

namespace App\Services;

use App\Models\Country;
use App\Models\EconomicData;
use Illuminate\Support\Facades\Http;
use League\ISO3166\ISO3166;

class EconomicService
{
    public function sync(): void
    {
        $countries = Country::all();


        foreach ($countries as $country) {

            try {

                $code = $this->convertCountryCode(
                    $country->country_code
                );


                if (!$code) {

                    echo "Skip : {$country->name}\n";
                    continue;

                }


                $economic = $this->getEconomicData($code);



                $gdp = $economic['gdp'];

                $inflation = $economic['inflation'];

                $population = $economic['population'];

                $exports = $economic['exports'];

                $imports = $economic['imports'];



                $gdpPerCapita = null;


                if ($gdp && $population) {

                    $gdpPerCapita = $gdp / $population;

                }



                EconomicData::updateOrCreate(

                    [
                        'country_id' => $country->id
                    ],


                    [

                        'gdp' => $gdp,

                        'inflation' => $inflation,

                        'population' => $population,

                        'exports' => $exports,

                        'imports' => $imports,

                        'gdp_per_capita' => $gdpPerCapita,

                        'economic_date' => now()->toDateString()

                    ]

                );



                if ($population) {

                    $country->update([

                        'population' => (int) $population

                    ]);

                }



                echo "Berhasil : {$country->name}\n";


            } catch (\Throwable $e) {


                echo "Error {$country->name} : {$e->getMessage()}\n";


            }

        }

    }





    private function getEconomicData(string $code): array
    {

        $result = [

            'gdp' => null,

            'inflation' => null,

            'population' => null,

            'exports' => null,

            'imports' => null

        ];



        // GDP

        $result['gdp'] = $this->fetchIndicator(

            $code,

            'NY.GDP.MKTP.CD'

        );



        // Inflation

        $result['inflation'] = $this->fetchIndicator(

            $code,

            'FP.CPI.TOTL.ZG'

        );



        // fallback inflation

        if (is_null($result['inflation'])) {


            $result['inflation'] = $this->fetchIndicator(

                $code,

                'NY.GDP.DEFL.KD.ZG'

            );

        }



        // Population

        $result['population'] = $this->fetchIndicator(

            $code,

            'SP.POP.TOTL'

        );



        // Export barang

        $result['exports'] = $this->fetchIndicator(

            $code,

            'TX.VAL.MRCH.CD.WT'

        );



        // Import barang

        $result['imports'] = $this->fetchIndicator(

            $code,

            'TM.VAL.MRCH.CD.WT'

        );



        return $result;

    }





    private function fetchIndicator(
        string $code,
        string $indicator
    ): ?float {


        try {


            $response = Http::retry(2, 1000)

                ->timeout(20)

                ->get(

                    "https://api.worldbank.org/v2/country/{$code}/indicator/{$indicator}",

                    [

                        'format' => 'json',

                        'date' => '2020:2025',

                        'per_page' => 10

                    ]

                );



            if (!$response->successful()) {

                return null;

            }



            $json = $response->json();



            if (!isset($json[1])) {

                return null;

            }



            foreach ($json[1] as $row) {


                if (!is_null($row['value'])) {


                    return (float) $row['value'];

                }

            }


        } catch (\Throwable $e) {


            return null;

        }


        return null;

    }





    private function convertCountryCode(string $code): ?string
    {

        try {


            $country = (new ISO3166())

                ->alpha3($code);



            return $country['alpha2'];



        } catch (\Throwable $e) {


            return null;

        }

    }

}