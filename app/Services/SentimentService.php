<?php

namespace App\Services;

use App\Models\PositiveWord;
use App\Models\NegativeWord;

class SentimentService
{
    public function analyze(array $article): string
    {
        $text = strtolower(
            ($article['title'] ?? '') . ' ' .
            ($article['description'] ?? '') . ' ' .
            ($article['content'] ?? '')
        );

        $positiveScore = 0;
        $negativeScore = 0;

        $positiveWords = PositiveWord::pluck('word');

        foreach ($positiveWords as $word) {

            if (str_contains($text, strtolower($word))) {
                $positiveScore++;
            }

        }

        $negativeWords = NegativeWord::pluck('word');

        foreach ($negativeWords as $word) {

            if (str_contains($text, strtolower($word))) {
                $negativeScore++;
            }

        }

        if ($positiveScore > $negativeScore) {
            return 'Positive';
        }

        if ($negativeScore > $positiveScore) {
            return 'Negative';
        }

        return 'Neutral';
    }
}