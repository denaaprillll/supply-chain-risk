<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ═══════════════════════════════════════════════════════════
// SCHEDULER UNTUK SINKRONISASI DATA API → DATABASE
// ═══════════════════════════════════════════════════════════

// CUACA: Setiap 2 jam
Schedule::command('sync:weather')
    ->everyTwoHours()
    ->withoutOverlapping();

// NILAI TUKAR: Setiap 1 jam
Schedule::command('sync:exchange-rate')
    ->hourly()
    ->withoutOverlapping();

// BERITA: Setiap 1 jam
Schedule::command('sync:news')
    ->hourly()
    ->withoutOverlapping();

// EKONOMI: Setiap 24 jam (pukul 01:00)
Schedule::command('sync:economic')
    ->daily()
    ->at('01:00')
    ->withoutOverlapping();

// RISK SCORE: Setiap 1 jam
Schedule::command('risk:calculate')
    ->hourly()
    ->withoutOverlapping();

// PELABUHAN: Sekali setiap hari (pukul 02:00)
Schedule::command('sync:ports')
    ->dailyAt('02:00')
    ->withoutOverlapping();

// NEGARA: Sekali setiap hari (pukul 03:00)
Schedule::command('sync:countries')
    ->dailyAt('03:00')
    ->withoutOverlapping();