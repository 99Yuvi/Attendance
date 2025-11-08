<?php

// app/Domain/Attendance/ValueObjects/TimeRange.php (Optional, if needed for more complex time handling)

namespace App\Domain\Attendance\ValueObjects;

class TimeRange
{
    public float $startHours;
    public float $endHours;

    public function __construct(float $startHours, float $endHours)
    {
        $this->startHours = $startHours;
        $this->endHours = $endHours;
    }

    public function duration(): float
    {
        return $this->endHours - $this->startHours;
    }
}