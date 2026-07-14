<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EconomicData extends Model
{
    protected $table = 'economic_data';

    protected $fillable = [
        'country_id',
        'gdp',
        'inflation',
        'population',
        'exports',
        'imports',
        'gdp_per_capita',
        'economic_date',
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}