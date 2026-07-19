<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\NewsService;

class SyncNews extends Command
{
    /**
     * Nama command Artisan
     */
    protected $signature = 'sync:news';

    /**
     * Deskripsi command
     */
    protected $description = 'Sinkronisasi berita global dari GNews API';

    /**
     * Execute the console command.
     */
    public function handle(NewsService $service)
    {
        $count = $service->sync();

        $this->info("Berhasil sinkronisasi {$count} berita.");

        return self::SUCCESS;
    }
}