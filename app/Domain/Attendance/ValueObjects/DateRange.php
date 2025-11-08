<?php

// app/Domain/Attendance/ValueObjects/DateRange.php

namespace App\Domain\Attendance\ValueObjects;

use Carbon\Carbon;

class DateRange
{
    public Carbon $start;
    public Carbon $end;

    public function __construct(string $dateRangeString)
    {
        [$start, $end] = explode('~', trim($dateRangeString));
        $this->start = Carbon::parse(trim($start));
        $this->end = Carbon::parse(trim($end));
    }

    public function getYearMonth(): string
    {
        return $this->start->format('Y-m');
    }

    public function getMonthInWords(): string
    {
        return $this->start->format('F Y');
    }
}