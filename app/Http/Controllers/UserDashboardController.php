<?php

namespace App\Http\Controllers;

use App\Models\Watchlist;
use App\Models\News;
use App\Models\WeatherData;
use App\Models\ExchangeRate;
use App\Models\Port;
use App\Models\RiskScore;
use App\Models\Country;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Negara Favorit - Jumlah negara di watchlist milik user
        $watchlistCount = Watchlist::where('user_id', $user->id)->count();

        // 2. High Risk - Jumlah negara di watchlist user dengan risk level High
        $highRiskCount = Watchlist::where('user_id', $user->id)
            ->whereHas('country.riskScores', function($query) {
                $query->where('level', 'High');
            })
            ->count();

        // 3. Berita Baru - Jumlah berita terbaru (7 hari terakhir)
        $newsCount = News::where('published_at', '>=', now()->subDays(7))->count();

        // 4. Update Cuaca - Jumlah negara dengan data cuaca terbaru (hari ini)
        $weatherUpdateCount = WeatherData::whereDate('weather_date', today())
            ->distinct('country_id')
            ->count('country_id');

        // 5. Update Kurs - Jumlah mata uang yang diperbarui (hari ini)
        $exchangeUpdateCount = ExchangeRate::whereDate('exchange_date', today())
            ->distinct('currency_id')
            ->count('currency_id');

        // 6. Pelabuhan - Jumlah total pelabuhan terpantau
        $portIssuesCount = Port::count();

        // 7. Data Cuaca Terbaru - Maksimal 5 negara dengan update terbaru
        $latestWeather = WeatherData::with('country')
            ->latest('updated_at')
            ->take(5)
            ->get()
            ->map(function ($weather) {
                return [
                    'country_name' => $weather->country->name ?? 'Unknown',
                    'temperature' => $weather->temperature,
                    'humidity' => $weather->humidity,
                    'wind_speed' => $weather->wind_speed,
                    'weather_date' => $weather->weather_date,
                    'updated_at' => $weather->updated_at
                ];
            });

        return view('user.dashboard-user', compact(
            'watchlistCount',
            'highRiskCount',
            'newsCount',
            'weatherUpdateCount',
            'exchangeUpdateCount',
            'portIssuesCount',
            'latestWeather'
        ));
    }
}
