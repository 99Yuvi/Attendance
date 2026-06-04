<?php

namespace App\Domain\Attendance\Services;

use Carbon\Carbon;

class EmployeeStorageService
{
    private string $storagePath;
    private array $cache = [];

    public function __construct()
    {
        $this->storagePath = storage_path('app/employees.json');
        $this->loadData();
    }

    private function loadData(): void
    {
        if (file_exists($this->storagePath)) {
            $this->cache = json_decode(file_get_contents($this->storagePath), true) ?? ['employees' => []];
        } else {
            $this->cache = ['employees' => []];
            $this->saveData();
        }
    }

    private function saveData(): void
    {
        file_put_contents($this->storagePath, json_encode($this->cache, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function getAll(): array
    {
        return array_values($this->cache['employees'] ?? []);
    }

    public function getById(string $id): ?array
    {
        return $this->cache['employees'][$id] ?? null;
    }

    /**
     * Find employee by name (case-insensitive, partial match).
     */
    public function findByName(string $name): ?array
    {
        $needle = strtolower(trim($name));
        foreach ($this->cache['employees'] as $employee) {
            if (strtolower(trim($employee['identifier'])) === $needle) {
                return $employee;
            }
        }
        // Fallback: partial match
        foreach ($this->cache['employees'] as $employee) {
            if (str_contains(strtolower($employee['identifier']), $needle) ||
                str_contains($needle, strtolower($employee['identifier']))) {
                return $employee;
            }
        }
        return null;
    }

    /**
     * Get the active profile for a specific date.
     * Picks the profile where effective_from <= $date and effective_to >= $date (or null).
     */
    public function getActiveProfile(array $employee, string $date): ?array
    {
        $profiles = $employee['profiles'] ?? [];
        if (empty($profiles)) return null;

        $carbonDate = Carbon::parse($date);
        $matched = null;

        foreach ($profiles as $profile) {
            $from = $profile['effective_from'] ? Carbon::parse($profile['effective_from']) : null;
            $to   = $profile['effective_to']   ? Carbon::parse($profile['effective_to'])   : null;

            $afterStart  = $from === null || $carbonDate->gte($from);
            $beforeEnd   = $to   === null || $carbonDate->lte($to);

            if ($afterStart && $beforeEnd) {
                // Prefer the profile with the latest effective_from
                if ($matched === null || ($from && (!isset($matched['_from']) || $from->gt($matched['_from'])))) {
                    $matched = array_merge($profile, ['_from' => $from]);
                }
            }
        }

        if ($matched) unset($matched['_from']);
        return $matched;
    }

    public function add(array $employee): void
    {
        $this->cache['employees'][$employee['id']] = $employee;
        $this->saveData();
    }

    public function update(string $id, array $data): void
    {
        if (isset($this->cache['employees'][$id])) {
            $this->cache['employees'][$id] = array_merge($this->cache['employees'][$id], $data);
            $this->saveData();
        }
    }

    public function addProfile(string $employeeId, array $profile): void
    {
        if (!isset($this->cache['employees'][$employeeId])) return;
        $this->cache['employees'][$employeeId]['profiles'][] = $profile;
        // Sort profiles by effective_from ascending
        usort($this->cache['employees'][$employeeId]['profiles'], function ($a, $b) {
            $aDate = $a['effective_from'] ?? '0000-01-01';
            $bDate = $b['effective_from'] ?? '0000-01-01';
            return strcmp($aDate, $bDate);
        });
        $this->saveData();
    }

    public function deleteProfile(string $employeeId, int $profileIndex): void
    {
        if (!isset($this->cache['employees'][$employeeId])) return;
        array_splice($this->cache['employees'][$employeeId]['profiles'], $profileIndex, 1);
        $this->saveData();
    }

    public function delete(string $id): void
    {
        unset($this->cache['employees'][$id]);
        $this->saveData();
    }

    public function exists(string $id): bool
    {
        return isset($this->cache['employees'][$id]);
    }
}
