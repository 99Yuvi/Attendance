<?php

// app/Domain/Attendance/ValueObjects/WorkHours.php

namespace App\Domain\Attendance\ValueObjects;

class WorkHours
{
    public float $hours;

    public function __construct(float $hours)
    {
        $this->hours = $hours;
    }

    public function toHoursMinutes(): string
    {
        $hours = floor($this->hours);
        $minutes = round(($this->hours - $hours) * 60);
        return sprintf('%02d hrs %02d mins', $hours, $minutes);
    }
}