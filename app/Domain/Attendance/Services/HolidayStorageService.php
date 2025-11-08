<?php

namespace App\Domain\Attendance\Services;

use Illuminate\Support\Facades\Storage;

class HolidayStorageService
{
    private string $storagePath;
    private array $cache = [];

    public function __construct()
    {
        $this->storagePath = storage_path('app/holidays.json');
        $this->loadData();
    }

    private function loadData(): void
    {
        if (file_exists($this->storagePath)) {
            $this->cache = json_decode(file_get_contents($this->storagePath), true) ?? [
                'holidays' => [],
                'working_saturdays' => []
            ];
        } else {
            $this->cache = [
                'holidays' => [],
                'working_saturdays' => []
            ];
            $this->saveData();
        }
    }

    private function saveData(): void
    {
        file_put_contents($this->storagePath, json_encode($this->cache, JSON_PRETTY_PRINT));
    }

    public function addHoliday(string $date, string $description = ''): void
    {
        $this->cache['holidays'][$date] = [
            'date' => $date,
            'description' => $description
        ];
        $this->saveData();
    }

    public function removeHoliday(string $date): void
    {
        unset($this->cache['holidays'][$date]);
        $this->saveData();
    }

    public function getHolidays(): array
    {
        return array_values($this->cache['holidays'] ?? []);
    }

    public function isHoliday(string $date): bool
    {
        return isset($this->cache['holidays'][$date]);
    }

    public function addWorkingSaturday(string $date, string $description = ''): void
    {
        $this->cache['working_saturdays'][$date] = [
            'date' => $date,
            'description' => $description
        ];
        $this->saveData();
    }

    public function removeWorkingSaturday(string $date): void
    {
        unset($this->cache['working_saturdays'][$date]);
        $this->saveData();
    }

    public function getWorkingSaturdays(): array
    {
        return array_values($this->cache['working_saturdays'] ?? []);
    }

    public function isWorkingSaturday(string $date): bool
    {
        return isset($this->cache['working_saturdays'][$date]);
    }
}
