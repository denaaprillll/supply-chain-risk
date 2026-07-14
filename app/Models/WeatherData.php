<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeatherData extends Model
{
    protected $table = 'weather_data';

    protected $fillable = [
        'country_id',
        'temperature',
        'humidity',
        'wind_speed',
        'weather_date'
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}