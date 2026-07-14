<?php

namespace Database\Seeders;

use App\Models\NegativeWord;
use Illuminate\Database\Seeder;

class NegativeWordSeeder extends Seeder
{
    public function run(): void
    {

        $words = [

            'war',
            'conflict',
            'crisis',
            'inflation',
            'recession',
            'delay',
            'disaster',
            'earthquake',
            'storm',
            'strike',
            'shortage',
            'sanction',
            'bankruptcy',
            'congestion',
            'disruption',
            'accident',
            'explosion',
            'flood',
            'drought',
            'collapse',
            'decline',
            'decrease',
            'loss',
            'damage',
            'risk'

];

        foreach($words as $word){

            NegativeWord::firstOrCreate([
                'word' => $word
            ]);

        }

    }
}