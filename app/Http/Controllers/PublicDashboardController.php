<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Port;
use App\Models\RiskScore;
use App\Models\News;
use App\Models\WeatherData;
use App\Models\ExchangeRate;
use App\Models\EconomicData;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicDashboardController extends Controller
{
    public function index()
    {
        // ── SUMMARY CARDS ──────────────────────────────────────────
        $totalCountries  = Country::count();
        $totalPorts      = Port::count();
        $totalApis       = 5;
        $highRiskCount   = RiskScore::where('level', 'high')->count();
        $todayNewsCount  = News::whereDate('published_at', today())->count();

        // ── GLOBAL AVERAGE RISK ─────────────────────────────────────
        $globalAvgRisk = RiskScore::avg('score') ?? 0;

        // ── TOP 10 RISK COUNTRIES ───────────────────────────────────
        $topRiskCountries = RiskScore::with('country')
            ->orderByDesc('score')
            ->take(10)
            ->get()
            ->map(function ($rs, $index) {
                return [
                    'rank'      => $index + 1,
                    'name'      => $rs->country->name ?? 'Unknown',
                    'code'      => strtolower($rs->country->country_code ?? 'xx'),
                    'score'     => number_format($rs->score, 1),
                    'level'     => strtolower($rs->level ?? 'medium'),
                    'latitude'  => $rs->country->latitude ?? 0,
                    'longitude' => $rs->country->longitude ?? 0,
                ];
            });

        // ── ALL RISK SCORES FOR MAP ──────────────────────────────────
        $allRiskScores = RiskScore::with('country')
            ->whereHas('country', fn($q) => $q->whereNotNull('latitude')->whereNotNull('longitude'))
            ->get()
            ->map(fn($rs) => [
                'name'  => $rs->country->name ?? 'Unknown',
                'lat'   => (float) ($rs->country->latitude ?? 0),
                'lng'   => (float) ($rs->country->longitude ?? 0),
                'score' => round((float) $rs->score, 1),
                'level' => strtolower($rs->level ?? 'medium'),
            ])
            ->filter(fn($r) => $r['lat'] != 0 || $r['lng'] != 0)
            ->values();

        // ── LATEST 6 NEWS ───────────────────────────────────────────
        $latestNews = News::orderByDesc('published_at')
            ->take(6)
            ->get()
            ->map(function ($news) {
                return [
                    'title'     => $news->title,
                    'category'  => $news->category ?? 'General',
                    'time'      => $news->published_at ? $news->published_at->diffForHumans() : 'Baru saja',
                    'image'     => $news->image_url ?? null,
                    'cat_color' => $this->getCategoryColor($news->category),
                    'url'       => $news->url ?? null,
                    'source'    => $news->source ?? null,
                ];
            });

        // ── WEATHER GLOBAL AVERAGE ───────────────────────────────────
        $weatherAverage = WeatherData::select(
            DB::raw('AVG(temperature) as avg_temp'),
            DB::raw('AVG(humidity)    as avg_humidity'),
            DB::raw('AVG(wind_speed)  as avg_wind')
        )
        ->whereNotNull('temperature')
        ->where('temperature', '>', 0)
        ->first();

        $weatherData = [
            'temp'     => $weatherAverage && $weatherAverage->avg_temp
                ? round($weatherAverage->avg_temp, 1) . '°C'
                : '—',
            'desc'     => 'Rata-rata Suhu Global',
            'humidity' => $weatherAverage && $weatherAverage->avg_humidity
                ? round($weatherAverage->avg_humidity) . '%'
                : '—',
            'wind'     => $weatherAverage && $weatherAverage->avg_wind
                ? round($weatherAverage->avg_wind, 1) . ' km/h'
                : '—',
        ];

        // ── EXCHANGE RATES (Real, top 5 currencies) ─────────────────
        $exchangeRates = ExchangeRate::with('currency')
            ->where('base_currency', 'USD')
            ->whereHas('currency', fn($q) => $q->whereIn('code', ['EUR', 'GBP', 'JPY', 'IDR', 'CNY']))
            ->latest('exchange_date')
            ->get()
            ->unique('currency_id')
            ->take(5)
            ->map(function ($rate) {
                $previous = ExchangeRate::where('currency_id', $rate->currency_id)
                    ->where('base_currency', 'USD')
                    ->where('exchange_date', '<', $rate->exchange_date)
                    ->latest('exchange_date')
                    ->first();

                $change = 0;
                $up     = true;
                if ($previous && $previous->rate > 0) {
                    $change = (($rate->rate - $previous->rate) / $previous->rate) * 100;
                    $up     = $change >= 0;
                }

                return [
                    'pair'   => 'USD / ' . ($rate->currency->code ?? '—'),
                    'rate'   => number_format($rate->rate, 2),
                    'change' => ($up ? '+' : '') . number_format($change, 2) . '%',
                    'up'     => $up,
                ];
            });

        // ── ECONOMIC INDICATORS (Real from DB) ──────────────────────
        $econAgg = EconomicData::select(
            DB::raw('AVG(gdp)            as avg_gdp'),
            DB::raw('AVG(inflation)      as avg_inflation'),
            DB::raw('AVG(gdp_per_capita) as avg_gdp_per_capita'),
            DB::raw('SUM(exports)        as total_exports'),
            DB::raw('SUM(imports)        as total_imports'),
            DB::raw('COUNT(*)            as country_count')
        )
        ->whereNotNull('gdp')
        ->first();

        $economicData = [
            'avg_gdp'         => $econAgg && $econAgg->avg_gdp
                ? '$' . number_format($econAgg->avg_gdp / 1e9, 1) . 'B'
                : '—',
            'avg_inflation'   => $econAgg && $econAgg->avg_inflation
                ? number_format($econAgg->avg_inflation, 1) . '%'
                : '—',
            'avg_gdp_per_cap' => $econAgg && $econAgg->avg_gdp_per_capita
                ? '$' . number_format($econAgg->avg_gdp_per_capita, 0)
                : '—',
            'country_count'   => $econAgg->country_count ?? 0,
        ];

        // ── STRATEGIC PORTS ─────────────────────────────────────────
        $strategicPorts = Port::with('country')
            ->take(8)
            ->get()
            ->map(fn($port) => [
                'name'         => $port->name,
                'city'         => $port->city ?? null,
                'country'      => $port->country->name ?? 'Unknown',
                'country_code' => strtolower($port->country->country_code ?? 'xx'),
                'type'         => $port->type ?? 'General',
            ]);

        // ── LAST UPDATED TIMESTAMPS ──────────────────────────────────
        $tsNews     = News::max('published_at');
        $tsWeather  = WeatherData::max('updated_at');
        $tsExchange = ExchangeRate::max('updated_at');
        $tsEconomic = EconomicData::max('updated_at');
        $tsPorts    = Port::max('updated_at');
        $tsRisk     = RiskScore::max('updated_at');

        $lastUpdated = [
            'news'     => $this->formatWIB($tsNews),
            'weather'  => $this->formatWIB($tsWeather),
            'exchange' => $this->formatWIB($tsExchange),
            'economic' => $this->formatWIB($tsEconomic),
            'ports'    => $this->formatWIB($tsPorts),
            'risk'     => $this->formatWIB($tsRisk),
        ];

        // Global last updated = most recent of all
        $allTs  = array_filter([$tsNews, $tsWeather, $tsExchange, $tsEconomic, $tsPorts, $tsRisk]);
        $latest = !empty($allTs) ? max($allTs) : null;
        $lastUpdatedGlobal = $this->formatWIB($latest);

        return view('public.dashboard-public', compact(
            'totalCountries',
            'totalPorts',
            'totalApis',
            'highRiskCount',
            'todayNewsCount',
            'globalAvgRisk',
            'topRiskCountries',
            'allRiskScores',
            'latestNews',
            'weatherData',
            'exchangeRates',
            'economicData',
            'strategicPorts',
            'lastUpdated',
            'lastUpdatedGlobal'
        ));
    }

    /**
     * Format timestamp ke format WIB yang mudah dibaca.
     * Contoh: 15 Jul 2026 • 08:00 WIB
     */
    private function formatWIB(?string $timestamp): string
    {
        if (!$timestamp) {
            return 'Belum ada data';
        }

        try {
            $dt = Carbon::parse($timestamp)->setTimezone('Asia/Jakarta');
        } catch (\Throwable $e) {
            return 'Belum ada data';
        }

        $months = [
            1  => 'Jan', 2  => 'Feb', 3  => 'Mar', 4  => 'Apr',
            5  => 'Mei', 6  => 'Jun', 7  => 'Jul', 8  => 'Agu',
            9  => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $day   = $dt->day;
        $month = $months[$dt->month];
        $year  = $dt->year;
        $time  = $dt->format('H:i');

        return "{$day} {$month} {$year} • {$time} WIB";
    }

    /**
     * Get color class based on news category
     */
    private function getCategoryColor(?string $category): string
    {
        return match ($category) {
            'Economy', 'Ekonomi'     => 'blue',
            'Trade', 'Perdagangan'   => 'green',
            'Energy', 'Energi'       => 'orange',
            'Shipping', 'Maritim'    => 'cyan',
            'Logistics'              => 'purple',
            'Technology'             => 'indigo',
            'Port'                   => 'teal',
            'Politik', 'Security'    => 'red',
            default                  => 'gray',
        };
    }
}
