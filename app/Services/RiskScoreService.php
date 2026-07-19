<?php

namespace App\Services;

use App\Models\Country;
use App\Models\EconomicData;
use App\Models\ExchangeRate;
use App\Models\News;
use App\Models\RiskScore;
use App\Models\WeatherData;

class RiskScoreService
{
    public function calculate(Country $country): void
    {
        /*
        |--------------------------------------------------------------------------
        | Ambil Data
        |--------------------------------------------------------------------------
        */

        $weather = WeatherData::where('country_id', $country->id)
            ->latest('weather_date')
            ->first();

        $economic = EconomicData::where('country_id', $country->id)
            ->latest('economic_date')
            ->first();

        $exchange = ExchangeRate::where(
            'currency_id',
            $country->currency_id
        )->latest('exchange_date')->first();

        $news = News::where('country_id', $country->id)->get();

        /*
        |--------------------------------------------------------------------------
        | Weather Score
        |--------------------------------------------------------------------------
        */

        $weatherScore = 0;

        if ($weather) {

            if ($weather->wind_speed >= 20) {
                $weatherScore += 15;
            }

            if ($weather->humidity >= 90) {
                $weatherScore += 10;
            }

            if ($weather->temperature >= 40) {
                $weatherScore += 5;
            }

        }

        /*
        |--------------------------------------------------------------------------
        | Economic Score
        |--------------------------------------------------------------------------
        */

        $economicScore = 0;

        if ($economic) {

            if ($economic->inflation >= 8) {
                $economicScore += 10;
            }

            if ($economic->imports > $economic->exports) {
                $economicScore += 10;
            }

            if ($economic->gdp_per_capita < 10000) {
                $economicScore += 5;
            }

        }

        /*
        |--------------------------------------------------------------------------
        | Exchange Rate Score
        |--------------------------------------------------------------------------
        */

        $exchangeScore = 0;

        if ($exchange) {

            if ($exchange->rate > 1000) {

                $exchangeScore = 5;

            } elseif ($exchange->rate > 100) {

                $exchangeScore = 3;

            } else {

                $exchangeScore = 1;

            }

        }

        /*
        |--------------------------------------------------------------------------
        | News Score
        |--------------------------------------------------------------------------
        */

        $negativeNews = $news
            ->where('sentiment', 'Negative')
            ->count();

        $newsScore = min($negativeNews * 3, 15);

        /*
        |--------------------------------------------------------------------------
        | Sentiment Score
        |--------------------------------------------------------------------------
        */

        $positiveNews = $news
            ->where('sentiment', 'Positive')
            ->count();

        $sentimentScore = 0;

        if ($negativeNews > $positiveNews) {

            $sentimentScore = 10;

        } elseif ($negativeNews == $positiveNews && $negativeNews > 0) {

            $sentimentScore = 5;

        }

        /*
        |--------------------------------------------------------------------------
        | Total Score
        |--------------------------------------------------------------------------
        */

        $totalScore =
            $weatherScore +
            $economicScore +
            $exchangeScore +
            $newsScore +
            $sentimentScore;

        /*
        |--------------------------------------------------------------------------
        | Risk Level
        |--------------------------------------------------------------------------
        */

        if ($totalScore <= 20) {

            $level = 'Low';

        } elseif ($totalScore <= 40) {

            $level = 'Medium';

        } else {

            $level = 'High';

        }

        /*
        |--------------------------------------------------------------------------
        | Simpan ke Database
        |--------------------------------------------------------------------------
        */

        RiskScore::updateOrCreate(

            [
                'country_id' => $country->id,
            ],

            [
                'score' => $totalScore,
                'level' => $level,
                'weather_score' => $weatherScore,
                'economic_score' => $economicScore,
                'exchange_score' => $exchangeScore,
                'news_score' => $newsScore,
                'sentiment_score' => $sentimentScore,
            ]

        );
    }
}