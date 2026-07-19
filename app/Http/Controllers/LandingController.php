<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Port;

class LandingController extends Controller
{
    public function index()
    {
        $totalCountries = Country::count();

        $totalPorts = Port::count();

        $totalApis = 5;

        return view('landing.index', compact(
            'totalCountries',
            'totalPorts',
            'totalApis'
        ));
    }
}