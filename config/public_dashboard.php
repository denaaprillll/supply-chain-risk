<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Summary Cards
    |--------------------------------------------------------------------------
    */
    'summary' => [
        ['key' => 'countries',    'label' => 'Negara Dipantau',      'value' => '10 / 250',       'sub' => 'Terbatas untuk pengguna tamu', 'icon' => 'globe'],
        ['key' => 'risk_score',   'label' => 'Skor Risiko Rata-rata', 'value' => '56.8',           'sub' => 'Sedang',                       'icon' => 'shield'],
        ['key' => 'news',         'label' => 'Berita Terbaru',        'value' => '5',              'sub' => 'Dari seluruh dunia',           'icon' => 'newspaper'],
        ['key' => 'updated',      'label' => 'Data Diperbarui',       'value' => '12 Jul 2026',    'sub' => '10:24 WIB',                    'icon' => 'cloud'],
        ['key' => 'sources',      'label' => 'Sumber Data Aktif',     'value' => '6 / 6',          'sub' => 'Semua aktif',                  'icon' => 'database'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Top Risk Countries
    |--------------------------------------------------------------------------
    */
    'top_countries' => [
        ['rank' => 1,  'name' => 'Indonesia',      'code' => 'ID', 'score' => 78.5, 'level' => 'high'],
        ['rank' => 2,  'name' => 'China',           'code' => 'CN', 'score' => 72.3, 'level' => 'high'],
        ['rank' => 3,  'name' => 'Iran',            'code' => 'IR', 'score' => 68.4, 'level' => 'high'],
        ['rank' => 4,  'name' => 'Vietnam',         'code' => 'VN', 'score' => 64.1, 'level' => 'medium'],
        ['rank' => 5,  'name' => 'Rusia',           'code' => 'RU', 'score' => 62.7, 'level' => 'medium'],
        ['rank' => 6,  'name' => 'India',           'code' => 'IN', 'score' => 58.2, 'level' => 'medium'],
        ['rank' => 7,  'name' => 'Brasil',          'code' => 'BR', 'score' => 55.3, 'level' => 'medium'],
        ['rank' => 8,  'name' => 'Turki',           'code' => 'TR', 'score' => 54.0, 'level' => 'medium'],
        ['rank' => 9,  'name' => 'Afrika Selatan',  'code' => 'ZA', 'score' => 48.6, 'level' => 'medium'],
        ['rank' => 10, 'name' => 'Meksiko',         'code' => 'MX', 'score' => 47.2, 'level' => 'medium'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Latest News
    |--------------------------------------------------------------------------
    */
    'news' => [
        [
            'title'    => 'Ketegangan Laut Merah ganggu rute pelayaran global',
            'category' => 'Maritim',
            'cat_color'=> 'blue',
            'time'     => '2 jam lalu',
            'image'    => 'assets/dashboard/news.png',
        ],
        [
            'title'    => 'Inflasi global melambat, namun risiko stagflasi masih ada',
            'category' => 'Ekonomi',
            'cat_color'=> 'yellow',
            'time'     => '4 jam lalu',
            'image'    => 'assets/dashboard/news.png',
        ],
        [
            'title'    => 'Harga minyak dunia berfluktuasi akibat ketidakpastian geopolitik',
            'category' => 'Energi',
            'cat_color'=> 'orange',
            'time'     => '6 jam lalu',
            'image'    => 'assets/dashboard/news.png',
        ],
        [
            'title'    => 'Gangguan produksi di Asia pengaruhi rantai pasok elektronik',
            'category' => 'Industri',
            'cat_color'=> 'red',
            'time'     => '8 jam lalu',
            'image'    => 'assets/dashboard/news.png',
        ],
        [
            'title'    => 'Pemulihan ekonomi China dorong permintaan komoditas',
            'category' => 'Ekonomi',
            'cat_color'=> 'yellow',
            'time'     => '10 jam lalu',
            'image'    => 'assets/dashboard/news.png',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Economic Indicators
    |--------------------------------------------------------------------------
    */
    'economics' => [
        'gdp_growth'  => '3.1%',
        'gdp_year'    => '2026 (Proyeksi)',
        'chart_data'  => [2.1, 2.8, 3.0, 2.7, 3.1, 3.3, 3.1],
    ],

    /*
    |--------------------------------------------------------------------------
    | Exchange Rates (against IDR)
    |--------------------------------------------------------------------------
    */
    'exchange_rates' => [
        ['pair' => 'USD / IDR', 'rate' => '16,245.00', 'change' => '+0.25%', 'up' => true],
        ['pair' => 'EUR / IDR', 'rate' => '17,585.20', 'change' => '-0.12%', 'up' => false],
        ['pair' => 'CNY / IDR', 'rate' => '2,223.10',  'change' => '+0.18%', 'up' => true],
        ['pair' => 'JPY / IDR', 'rate' => '110.45',    'change' => '-0.08%', 'up' => false],
        ['pair' => 'SGD / IDR', 'rate' => '12,348.60', 'change' => '+0.31%', 'up' => true],
    ],

    /*
    |--------------------------------------------------------------------------
    | Global Weather
    |--------------------------------------------------------------------------
    */
    'weather' => [
        'temp'      => '18.6°C',
        'desc'      => 'Suhu Rata-rata Global',
        'humidity'  => '68%',
        'wind'      => '12 km/h',
    ],

    /*
    |--------------------------------------------------------------------------
    | Strategic Ports
    |--------------------------------------------------------------------------
    */
    'ports' => [
        ['name' => 'Singapore',    'code' => 'SGSIN', 'icon' => 'anchor'],
        ['name' => 'Shanghai',     'code' => 'CNSHA', 'icon' => 'anchor'],
        ['name' => 'Rotterdam',    'code' => 'NLRTM', 'icon' => 'anchor'],
        ['name' => 'Hamburg',      'code' => 'DEHAM', 'icon' => 'anchor'],
        ['name' => 'Los Angeles',  'code' => 'USLAX', 'icon' => 'anchor'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Premium Features (CTA card)
    |--------------------------------------------------------------------------
    */
    'premium_features' => [
        'Lihat seluruh 250+ negara',
        'Simpan dan kelola watchlist',
        'Akses data historis lengkap',
        'Bandingkan beberapa negara',
        'Unduh laporan dan data',
    ],

    /*
    |--------------------------------------------------------------------------
    | Bottom Navigation
    |--------------------------------------------------------------------------
    */
    'nav' => [
        ['label' => 'Beranda',          'icon' => 'home',       'href' => '/',    'active' => true],
        ['label' => 'Peta Risiko Global','icon' => 'map',        'href' => '#',   'active' => false],
        ['label' => 'Negara',           'icon' => 'flag',        'href' => '#',   'active' => false],
        ['label' => 'Berita',           'icon' => 'newspaper',   'href' => '#',   'active' => false],
        ['label' => 'Ekonomi Global',   'icon' => 'trending-up', 'href' => '#',   'active' => false],
        ['label' => 'Nilai Tukar',      'icon' => 'dollar-sign', 'href' => '#',   'active' => false],
        ['label' => 'Pelabuhan',        'icon' => 'anchor',      'href' => '#',   'active' => false],
        ['label' => 'Tentang',          'icon' => 'info',        'href' => '#',   'active' => false],
    ],

];
