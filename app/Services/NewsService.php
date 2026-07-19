<?php

namespace App\Services;

use App\Models\Country;
use App\Models\News;
use App\Services\SentimentService;
use Illuminate\Support\Facades\Http;

class NewsService
{
    public function sync(): int
    {
        $priorityCountries = Country::where('is_priority', true)
            ->orderBy('name')
            ->get();

        $articles = [];

        // Ambil berita dari 7 hari terakhir untuk memastikan dapat berita terbaru
        $fromDate = now()->subDays(7)->format('Y-m-d\TH:i:s\Z');

        foreach ($priorityCountries as $country) {

            $response = Http::retry(3, 1000)
                ->timeout(60)
                ->get(
                    'https://gnews.io/api/v4/search',
                    [
                        'apikey' => env('GNEWS_API_KEY'),
                        'q' => "{$country->name} AND (supply chain OR logistics OR shipping OR export OR import)",
                        'lang' => 'en',
                        'max' => 5, // Kurangi dari 10 ke 5 per negara untuk efisiensi
                        'sortby' => 'publishedAt',
                        'from' => $fromDate, // Filter berita 7 hari terakhir
                    ]
                );

            if ($response->successful()) {
                $articles = array_merge(
                    $articles,
                    $response->json()['articles'] ?? []
                );
            }

            // Delay 1 detik antar request untuk menghindari rate limit
            sleep(1);
        }

        $articles = collect($articles)
            ->unique('url')
            ->sortByDesc('publishedAt')
            ->take(50) // Ambil 50 berita terbaru saja
            ->values()
            ->all();

        $count = 0;

        foreach ($articles as $article) {

            $categoryName = $this->detectCategory($article);

            News::updateOrCreate(
                [
                    'url' => $article['url'] ?? null,
                ],
                [
                    'country_id'   => $this->detectCountry($article),
                    'title'        => $article['title'] ?? null,
                    'description'  => $article['description'] ?? null,
                    'content'      => $article['content'] ?? null,
                    'source'       => $article['source']['name'] ?? null,
                    'author'       => $article['author'] ?? 'Unknown',
                    'category'     => $categoryName,
                    'sentiment'     => app(SentimentService::class)
                        ->analyze($article),
                    'url'          => $article['url'] ?? null,
                    'image_url'    => isset($article['image'])
                        ? substr($article['image'], 0, 255)
                        : null,
                    'published_at' => isset($article['publishedAt']) 
                        ? \Carbon\Carbon::parse($article['publishedAt']) 
                        : now(),
                ]
            );

            $count++;
        }

        return $count;
    }

    /**
     * Menentukan kategori berita
     */
    private function detectCategory(array $article): string
    {
        $text = strtolower(
            ($article['title'] ?? '') . ' ' .
            ($article['description'] ?? '') . ' ' .
            ($article['content'] ?? '')
        );

        if (
            str_contains($text, 'economy') ||
            str_contains($text, 'economic') ||
            str_contains($text, 'inflation') ||
            str_contains($text, 'gdp')
        ) {
            return 'Economy';
        }

        if (
            str_contains($text, 'shipping') ||
            str_contains($text, 'cargo') ||
            str_contains($text, 'vessel') ||
            str_contains($text, 'maritime')
        ) {
            return 'Shipping';
        }

        if (
            str_contains($text, 'logistics') ||
            str_contains($text, 'warehouse') ||
            str_contains($text, 'distribution')
        ) {
            return 'Logistics';
        }

        if (
            str_contains($text, 'trade') ||
            str_contains($text, 'export') ||
            str_contains($text, 'import')
        ) {
            return 'Trade';
        }

        if (
            str_contains($text, 'port') ||
            str_contains($text, 'harbor')
        ) {
            return 'Port';
        }

        if (
            str_contains($text, 'chip') ||
            str_contains($text, 'semiconductor') ||
            str_contains($text, 'technology') ||
            str_contains($text, 'ai')
        ) {
            return 'Technology';
        }

        if (
            str_contains($text, 'oil') ||
            str_contains($text, 'gas') ||
            str_contains($text, 'energy')
        ) {
            return 'Energy';
        }

        return 'General';
    }

   


    /**
     * Menentukan negara dari isi berita
     */
    private function detectCountry(array $article): ?int
    {
        $text = strtolower(
            ($article['title'] ?? '') . ' ' .
            ($article['description'] ?? '') . ' ' .
            ($article['content'] ?? '')
        );

        foreach (Country::all() as $country) {

            if (str_contains($text, strtolower($country->name))) {
                return $country->id;
            }

        }

        return null;
    }
}