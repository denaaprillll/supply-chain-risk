<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\EconomicData;
use App\Models\ExchangeRate;
use App\Models\News;
use App\Models\RiskScore;
use App\Models\WeatherData;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCountries = Country::count();

        $highRisk = RiskScore::where('level', 'High')->count();

        $mediumRisk = RiskScore::where('level', 'Medium')->count();

        $lowRisk = RiskScore::where('level', 'Low')->count();

        $latestNews = News::latest('published_at')
            ->take(5)
            ->get();

        $topRiskCountries = RiskScore::with('country')
            ->orderByDesc('score')
            ->take(10)
            ->get();

        $latestExchange = ExchangeRate::latest('exchange_date')
            ->take(10)
            ->get();

        $latestWeather = WeatherData::latest('weather_date')
            ->take(10)
            ->get();

        $latestEconomic = EconomicData::latest('economic_date')
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'totalCountries',
            'highRisk',
            'mediumRisk',
            'lowRisk',
            'latestNews',
            'topRiskCountries',
            'latestExchange',
            'latestWeather',
            'latestEconomic'
        ));
    }
}