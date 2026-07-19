<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Country;
use App\Models\Port;
use App\Models\News;
use App\Models\WeatherData;
use App\Models\EconomicData;
use App\Models\ExchangeRate;
use App\Models\RiskScore;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard',[

            'users'=>User::count(),

            'countries'=>Country::count(),

            'ports'=>Port::count(),

            'news'=>News::count(),

            'weather'=>WeatherData::count(),

            'economic'=>EconomicData::count(),

            'exchange'=>ExchangeRate::count(),

            'risk'=>RiskScore::count(),

        ]);
    }
}