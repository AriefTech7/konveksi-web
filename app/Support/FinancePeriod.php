<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Throwable;

class FinancePeriod
{
    /**
     * @param  array<string, mixed>  $filters
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    public static function range(array $filters): array
    {
        $defaultEnd = CarbonImmutable::today();
        $defaultStart = $defaultEnd->startOfMonth();

        try {
            $start = is_string($filters['startDate'] ?? null)
                ? CarbonImmutable::parse($filters['startDate'])->startOfDay()
                : $defaultStart;
        } catch (Throwable) {
            $start = $defaultStart;
        }

        try {
            $end = is_string($filters['endDate'] ?? null)
                ? CarbonImmutable::parse($filters['endDate'])->endOfDay()
                : $defaultEnd->endOfDay();
        } catch (Throwable) {
            $end = $defaultEnd->endOfDay();
        }

        if ($start->greaterThan($end)) {
            $end = $start->endOfDay();
        }

        return [$start, $end];
    }
}
