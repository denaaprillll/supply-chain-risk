<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskScore extends Model
{
    protected $fillable = [
        'country_id',
        'score',
        'level',
        'weather_score',
        'economic_score',
        'exchange_score',
        'news_score',
        'sentiment_score',
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}