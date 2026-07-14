<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {

        Country::insert([

            [

                'currency_id'=>1,
                'country_code'=>'IDN',
                'name'=>'Indonesia',
                'capital'=>'Jakarta',
                'region'=>'Asia',
                'subregion'=>'South East Asia',
                'population'=>280000000,
                'latitude'=>-6.2088,
                'longitude'=>106.8456

            ],

            [

                'currency_id'=>2,
                'country_code'=>'USA',
                'name'=>'United States',
                'capital'=>'Washington DC',
                'region'=>'America',
                'subregion'=>'North America',
                'population'=>331000000,
                'latitude'=>38.8977,
                'longitude'=>-77.0365

            ],

            [

                'currency_id'=>3,
                'country_code'=>'DEU',
                'name'=>'Germany',
                'capital'=>'Berlin',
                'region'=>'Europe',
                'subregion'=>'Western Europe',
                'population'=>83000000,
                'latitude'=>52.5200,
                'longitude'=>13.4050

            ],

            [

                'currency_id'=>4,
                'country_code'=>'JPN',
                'name'=>'Japan',
                'capital'=>'Tokyo',
                'region'=>'Asia',
                'subregion'=>'East Asia',
                'population'=>125000000,
                'latitude'=>35.6762,
                'longitude'=>139.6503

            ],

            [

                'currency_id'=>5,
                'country_code'=>'AUS',
                'name'=>'Australia',
                'capital'=>'Canberra',
                'region'=>'Oceania',
                'subregion'=>'Australia',
                'population'=>26000000,
                'latitude'=>-35.2809,
                'longitude'=>149.1300

            ]

        ]);

    }
}