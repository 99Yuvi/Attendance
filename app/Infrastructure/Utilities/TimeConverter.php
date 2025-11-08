<?php

// app/Infrastructure/Utilities/TimeConverter.php

namespace App\Infrastructure\Utilities;

class TimeConverter
{
    public function timeToDecimal(?string $timeStr): ?float
    {
        if (empty($timeStr) || $timeStr === '00:00') {
            return null;
        }

        $parts = explode(':', $timeStr);
        if (count($parts) !== 2) {
            return null;
        }

        $hours = intval($parts[0]);
        $minutes = intval($parts[1]);

        return ($hours + ($minutes / 60)) / 24;
    }

    public function decimalToTime(?float $decimal): string
    {
        if ($decimal === null) return '-';
        $hours = floor($decimal);
        $minutes = round(($decimal - $hours) * 60);
        return date("h:i A", mktime($hours, $minutes));
    }

    public function decimalToHoursMinutes(float $decimal): string
    {
        $hours = floor($decimal);
        $minutes = round(($decimal - $hours) * 60);
        return sprintf('%02d hrs %02d mins', $hours, $minutes);
    }

    public function durationInDecimal(?string $inTime, ?string $outTime): ?float
{
    if (!$inTime || !$outTime) {
        return null;
    }

    [$inH, $inM] = explode(':', $inTime);
    [$outH, $outM] = explode(':', $outTime);

    $inMinutes = ($inH * 60) + $inM;
    $outMinutes = ($outH * 60) + $outM;

    // Handle overnight (example 22:00 → 02:00)
    if ($outMinutes < $inMinutes) {
        $outMinutes += 24 * 60;
    }

    $totalMinutes = $outMinutes - $inMinutes;
    return round($totalMinutes / 60, 2);  // returns hours like 3.75 etc.
}

}