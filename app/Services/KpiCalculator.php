<?php

namespace App\Services;

class KpiCalculator
{
    /*
    |--------------------------------------------------------------------------
    | KPI Score Calculation
    |--------------------------------------------------------------------------
    |
    | Logic Based On Your Requirement:
    |
    | If calculate = yes
    |   If core = core → 100%
    |   If core = not_core → 50%
    | If not calculate → score = 0
    |
    */

    public static function calculate($weightage, $completion, $calculate = 'not_calculate', $core = 'not_core')
    {
        if (strtolower(trim($calculate)) !== 'calculate') {
            return 0;
        }

        $weightage = $weightage ?? 0;
        $completion = $completion ?? 0;

        $multiplier = (strtolower($core) === 'core') ? 1 : 0.5;

        return round(
            ($weightage * $completion / 100) * $multiplier,
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Total Score Aggregation
    |--------------------------------------------------------------------------
    */

    public static function totalScore($activities)
    {
        return round(
            collect($activities)->sum(function ($activity) {
                return $activity->score ?? 0;
            }),
            2
        );
    }
}