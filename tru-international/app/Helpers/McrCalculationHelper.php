<?php

namespace App\Helpers;

use Illuminate\Support\Collection;

class McrCalculationHelper
{
    /**
     * Calculate MCR score
     *
     * @param Collection $reviews
     * @param int $baselineCount
     * @param float $baselineMean
     * @return array
     */
    public static function calculateMCR(
        Collection $reviews,
        int $baselineCount = 20,
        float $baselineMean = 7.5
    ): array {
        // Valid reviews only (rating <= 5)
        $validReviews = $reviews->filter(
            fn ($review) => isset($review->rating) && $review->rating <= 5
        );

        $V = $validReviews->count();

        if ($V === 0) {
            return [
                'mcr_score'     => 0.00,
                'mcr_raw_value' => 0.0000,
                'review_count'  => 0,
            ];
        }

        // Convert 1–5 rating → 0–10 scale
        $convertedScores = $validReviews->map(
            fn ($review) => min($review->rating, 5) / 5 * 10
        );

        $R = $convertedScores->avg();

        $mcrRaw =
            (($baselineCount * $baselineMean) + ($V * $R)) /
            ($baselineCount + $V);

        return [
            'mcr_score'     => round($mcrRaw, 2),
            'mcr_raw_value' => round($mcrRaw, 4),
            'review_count'  => $V,
        ];
    }
}
