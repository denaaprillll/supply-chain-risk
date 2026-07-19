<?php

namespace App\Services;

use App\Models\Country;
use App\Models\WeatherData;
use Illuminate\Support\Facades\Http;

class WeatherService
{
    public function sync(): void
    {
        Country::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->chunk(10, function ($countries) {

                foreach ($countries as $country) {

                    try {

                        $response = Http::timeout(30)
                            ->retry(3, 1000)
                            ->get(
                                'https://api.open-meteo.com/v1/forecast',
                                [
                                    'latitude'  => $country->latitude,
                                    'longitude' => $country->longitude,
                                    'current'   => 'temperature_2m,relative_humidity_2m,wind_speed_10m',
                                    'timezone'  => 'auto',
                                ]
                            );

                        if (!$response->successful()) {

                            $this->saveDefaultWeather($country);

                            echo "Default : {$country->name}\n";

                            continue;
                        }

                        $current = $response->json()['current'] ?? [];

                        WeatherData::updateOrCreate(
                            [
                                'country_id' => $country->id,
                            ],
                            [
                                'temperature' => $current['temperature_2m'] ?? 0,
                                'humidity'    => $current['relative_humidity_2m'] ?? 0,
                                'wind_speed'  => $current['wind_speed_10m'] ?? 0,
                                'weather_date'=> now(),
                            ]
                        );

                        echo "Berhasil : {$country->name}\n";

                    } catch (\Throwable $e) {

                        $this->saveDefaultWeather($country);

                        echo "Error : {$country->name}\n";
                    }

                    // jeda 0.5 detik setiap request
                    usleep(500000);
                }

                // jeda 2 detik setiap 10 negara
                sleep(2);
            });
    }

    private function saveDefaultWeather(Country $country): void
    {
        WeatherData::updateOrCreate(
            [
                'country_id' => $country->id,
            ],
            [
                'temperature' => 0,
                'humidity'    => 0,
                'wind_speed'  => 0,
                'weather_date'=> now(),
            ]
        );
    }
}