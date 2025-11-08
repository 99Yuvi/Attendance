<?php
// app/Domain/Attendance/Services/HolidayService.php

namespace App\Domain\Attendance\Services;

use Carbon\Carbon;

class HolidayService
{
    private array $customHolidays = [
        // keep your list – it’s fine
        '2024-10-06',
        '2024-10-13',
        '2024-10-20',
        '2024-10-27',
        '2024-10-26',
        '2024-10-02',
        '2024-10-30',
        '2024-10-31',
        '2024-11-03',
        '2024-11-10',
        '2024-11-17',
        '2024-11-24',
        '2024-11-23',
        '2024-11-01',
        '2024-11-02',
        '2024-12-01',
        '2024-12-08',
        '2024-12-15',
        '2024-12-22',
        '2024-12-29',
        '2024-12-30',
        '2024-12-31',
        '2025-01-05',
        '2025-01-12',
        '2025-01-19',
        '2025-01-26',
        '2025-01-25',
        '2025-01-01',
        '2025-01-14',
        '2025-02-02',
        '2025-02-09',
        '2025-02-16',
        '2025-02-23',
        '2025-02-22',
        '2025-03-02',
        '2025-03-09',
        '2025-03-16',
        '2025-03-23',
        '2025-03-30',
        '2025-03-13',
        '2025-03-14',
        '2025-03-15',

        '2025-8-09',
        '2025-8-15',
        '2025-10-18',
        '2025-10-20',
        '2025-10-21',
        '2025-10-22',
        '2025-10-23',
    ];

    public function isHoliday(string $dateString): bool
    {
        $date = Carbon::parse($dateString);

        // 1. Custom holidays
        if (in_array($date->toDateString(), $this->customHolidays, true)) {
            return true;
        }

        // 2. Sunday = full extra
        if ($date->isSunday()) {
            return true;
        }

        // 3. 4th Saturday = full extra, except in October and August
        if ($date->isSaturday() && $date->weekOfMonth === 4) {
            // Check if it's October or August
            if ($date->month === 10 || $date->month === 8) {
                return false;
            }
            return true;
        }

        return false;
    }
}
