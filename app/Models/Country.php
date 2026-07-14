<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Country extends Model
{
    protected $fillable = [
        'currency_id',
        'country_code',
        'name',
        'capital',
        'region',
        'subregion',
        'population',
        'latitude',
        'longitude',
        'flag'
    ];

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function ports(): HasMany
    {
        return $this->hasMany(Port::class);
    }

    public function weatherData(): HasOne
    {
    return $this->hasOne(WeatherData::class);
    }

    public function economicData(): HasMany
    {
        return $this->hasMany(EconomicData::class);
    }

    public function news(): HasMany
    {
        return $this->hasMany(News::class);
    }

    public function riskScores(): HasOne
    {
        return $this->hasOne(RiskScore::class);
    }

    public function watchlists(): HasMany
    {
        return $this->hasMany(Watchlist::class);
    }
}
