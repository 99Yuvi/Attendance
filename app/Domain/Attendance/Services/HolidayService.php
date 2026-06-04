<?php
// app/Domain/Attendance/Services/HolidayService.php

namespace App\Domain\Attendance\Services;

use Carbon\Carbon;

class HolidayService
{
    private HolidayStorageService $storage;

    public function __construct(HolidayStorageService $storage)
    {
        $this->storage = $storage;
    }

    public function isHoliday(string $dateString): bool
    {
        $date = Carbon::parse($dateString);

        // 1. Check custom holidays from storage
        if ($this->storage->isHoliday($date->toDateString())) {
            return true;
        }

        // 2. Sunday = full extra, unless it's a working Saturday
        if ($date->isSunday() && !$this->isWorkingSunday($date)) {
            return true;
        }

        // 3. 4th Saturday of the month = full extra, unless it's a working Saturday
        if ($date->isSaturday() && $date->weekOfMonth === 4) {
            if ($this->storage->isWorkingSaturday($date->toDateString())) {
                return false;
            }
            return true;
        }

        return false;
    }

    private function isWorkingSunday(Carbon $date): bool
    {
        // You can add logic here if you have working Sundays in the future
        return false;
    }

    // Methods to manage holidays and working days
    public function addHoliday(string $date, string $description = ''): void
    {
        $this->storage->addHoliday($date, $description);
    }

    public function removeHoliday(string $date): void
    {
        $this->storage->removeHoliday($date);
    }

    public function getHolidays(): array
    {
        return $this->storage->getHolidays();
    }

    public function addWorkingSaturday(string $date, string $description = ''): void
    {
        $this->storage->addWorkingSaturday($date, $description);
    }

    public function removeWorkingSaturday(string $date): void
    {
        $this->storage->removeWorkingSaturday($date);
    }

    public function getWorkingSaturdays(): array
    {
        return $this->storage->getWorkingSaturdays();
    }
}
