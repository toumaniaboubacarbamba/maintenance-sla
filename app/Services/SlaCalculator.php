<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class SlaCalculator
{
    public static function addMinutes(CarbonInterface $start, int $minutes): CarbonImmutable
    {
        $time = CarbonImmutable::instance($start)->startOfMinute();

        while (true) {
            if ($time->isWeekday()) {
                foreach ([['08:30', '12:30'], ['13:30', '17:30']] as [$open, $close]) {
                    $from = $time->setTimeFromTimeString($open);
                    $to = $time->setTimeFromTimeString($close);

                    if ($time >= $to) {
                        continue;
                    }

                    $time = $time->max($from);
                    $available = (int) $time->diffInMinutes($to);

                    if ($minutes <= $available) {
                        return $time->addMinutes($minutes);
                    }

                    $minutes -= $available;
                    $time = $to;
                }
            }

            $time = $time->addDay()->startOfDay();
        }
    }
}
