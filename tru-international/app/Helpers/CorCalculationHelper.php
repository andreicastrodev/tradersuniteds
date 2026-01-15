<?php

namespace App\Helpers;

use App\Models\rating_board_criteria;
use App\Models\rating_board_sub_factor;

class CorCalculationHelper
{
    /**
     * Check if a criteria represents "Not Applicable" (NA)
     */
    public static function isNA($criteria)
    {
           if (!$criteria) {
        return false;
    }

   $score = $criteria->rating_board_criteria_score ?? null;
    $name = strtolower($criteria->rating_board_criteria_name ?? '');

    // ⭐ N/A selected (score = 6)
    if ($score === 6 || $score === '6') {
        return true;
    }

    // Legacy NA support (optional, pwede mo nang alisin kung gusto)
    if ($score === -1 || $score === '-1') {
        return true;
    }

    if (
        strpos($name, 'not applicable') !== false ||
        strpos($name, 'n/a') !== false ||
        $name === 'na'
    ) {
        return true;
    }

    return false;
    }

    /**
     * Apply scoring rules
     */
    public static function applyScoringRules(
        $criteriaScore,
        $subFactor,
        $hasRedFlags = false,
        $missingEvidence = false,
        $isSafetyLegal = false
    ) {
        $score = (float) $criteriaScore;

        if ($hasRedFlags) {
            return min($score, 1);
        }

        if ($isSafetyLegal) {
            return min($score, 2);
        }

        if ($missingEvidence) {
            $factor = $subFactor->factor ?? null;
            $factorName = $factor ? strtolower($factor->rating_factor_name ?? '') : '';

            $isCritical =
                strpos($factorName, 'security') !== false ||
                strpos($factorName, 'legal') !== false ||
                strpos($factorName, 'compliance') !== false;

            return $isCritical ? min($score, 2) : min($score, 3);
        }

        return $score;
    }

    /**
     * Calculate factor score with NA weight redistribution
     */
    public static function calculateFactorScoreWithNA($scores, $factor, $allSubFactors)
    {
        if (!($scores instanceof \Illuminate\Support\Collection)) {
            $scores = collect($scores);
        }

        $factorSubFactors = $allSubFactors
            ->where('rating_factor_id', $factor->id)
            ->where('delete_flg', 0);

        $totalWeight = $factorSubFactors->sum('rating_sub_factor_weight');

        $naSubFactors = collect();
        $ratedSubFactors = collect();

        foreach ($factorSubFactors as $subFactor) {
            $scoreRow = $scores->firstWhere(
                'rating_board_sub_factor_id',
                $subFactor->id
            );

            if ($scoreRow) {
                $criteria = rating_board_criteria::find(
                    $scoreRow->rating_board_criteria_id
                );

                if (self::isNA($criteria)) {
                    $naSubFactors->push($subFactor);
                } else {
                    $ratedSubFactors->push($subFactor);
                }
            } else {
                $ratedSubFactors->push($subFactor);
            }
        }

        $naWeight = $naSubFactors->sum('rating_sub_factor_weight');
        $ratedWeight = $ratedSubFactors->sum('rating_sub_factor_weight');

        if ($ratedWeight == 0) {
            return [
                'factorScore' => null,
                'effectiveFactorWeight' => 0, 
                'naCount' => $naSubFactors->count()
            ];
        }

        $redistributionFactor = 1 + ($naWeight / $ratedWeight);

        $normalizedFactorScore = 0;

        foreach ($ratedSubFactors as $subFactor) {
            $scoreRow = $scores->firstWhere(
                'rating_board_sub_factor_id',
                $subFactor->id
            );

            if (!$scoreRow) {
                continue;
            }

            $criteria = rating_board_criteria::find(
                $scoreRow->rating_board_criteria_id
            );

            if (!$criteria || self::isNA($criteria)) {
                continue;
            }

            $criteriaScore = self::applyScoringRules(
                (float) $criteria->rating_board_criteria_score,
                $subFactor
            );

            $effectiveWeight =
                $subFactor->rating_sub_factor_weight * $redistributionFactor;

            $normalizedSubWeight = $effectiveWeight / $totalWeight;

            $normalizedFactorScore +=
                ($criteriaScore / 5) * $normalizedSubWeight;
        }

        return [
            'factorScore' => round($normalizedFactorScore, 4), // 0–1
            'effectiveFactorWeight' => $totalWeight,
            'naCount' => $naSubFactors->count()
        ];
    }

    /**
     * Calculate COR with NA redistribution (Excel-accurate)
     */
    public static function calculateCOR($scores, $allFactors = null, $allSubFactors = null)
    {
        if (!($scores instanceof \Illuminate\Support\Collection)) {
            $scores = collect($scores);
        }

        if (!$allFactors || !$allSubFactors) {
            return [
                'cor' => 0,
                'raw' => 0
            ];
        }

        $total = 0.0;

        $total = 0.0;
        $totalActiveWeight = 0.0;

        foreach ($allFactors as $factor) {
            $result = self::calculateFactorScoreWithNA(
                $scores,
                $factor,
                $allSubFactors
            );

            if ($result['factorScore'] === null) {
                continue;
            }

            $factorScore = $result['factorScore'];
            $factorWeight =
                (float) ($factor->rating_factor_weight ?? 0) / 100;

            $total += $factorScore * $factorWeight;
            $totalActiveWeight += $factorWeight;
        }


        $finalCOR = $totalActiveWeight > 0
        ? ($total / $totalActiveWeight) * 10
        : 0;

        \Log::info('COR Calculation with NA Redistribution', [
            'raw_total' => $total,
            'final_cor' => $finalCOR
        ]);

        return [
            'cor' => round($finalCOR, 2),
            'raw' => round($total, 4)
        ];
    }
}
