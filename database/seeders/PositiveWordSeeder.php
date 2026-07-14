<?php

namespace Database\Seeders;

use App\Models\PositiveWord;
use Illuminate\Database\Seeder;

class PositiveWordSeeder extends Seeder
{
    public function run(): void
    {
        $words = [

            'growth',
            'increase',
            'recovery',
            'profit',
            'stable',
            'improve',
            'success',
            'strong',
            'efficient',
            'opportunity',
            'development',
            'agreement',
            'investment',
            'innovation',
            'expansion',
            'reliable',
            'optimize',
            'resilient',
            'secure',
            'support'

        ];

        foreach($words as $word){

            PositiveWord::firstOrCreate([
                'word' => $word
            ]);

        }
    }
}