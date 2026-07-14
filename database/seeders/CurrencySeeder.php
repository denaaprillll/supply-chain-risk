<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        Currency::insert([

            [
                'code'=>'IDR',
                'name'=>'Indonesian Rupiah',
                'symbol'=>'Rp'
            ],

            [
                'code'=>'USD',
                'name'=>'US Dollar',
                'symbol'=>'$'
            ],

            [
                'code'=>'EUR',
                'name'=>'Euro',
                'symbol'=>'€'
            ],

            [
                'code'=>'JPY',
                'name'=>'Japanese Yen',
                'symbol'=>'¥'
            ],

            [
                'code'=>'AUD',
                'name'=>'Australian Dollar',
                'symbol'=>'A$'
            ]

        ]);
    }
}