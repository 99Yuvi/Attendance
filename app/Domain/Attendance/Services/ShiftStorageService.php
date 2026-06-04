<?php

namespace App\Domain\Attendance\Services;

class ShiftStorageService
{
    private string $storagePath;
    private array $cache = [];

    public function __construct()
    {
        $this->storagePath = storage_path('app/shifts.json');
        $this->loadData();
    }

    private function loadData(): void
    {
        if (file_exists($this->storagePath)) {
            $this->cache = json_decode(file_get_contents($this->storagePath), true) ?? ['shifts' => []];
        } else {
            $this->cache = ['shifts' => $this->defaultShifts()];
            $this->saveData();
        }
    }

    private function saveData(): void
    {
        file_put_contents($this->storagePath, json_encode($this->cache, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    private function defaultShifts(): array
    {
        return [
            'default' => [
                'id'                     => 'default',
                'name'                   => 'Default (8:30 AM – 5:25 PM)',
                'start_time'             => '08:30',
                'end_time'               => '17:25',
                'full_day_hours'         => 8.917,
                'extra_base_hours'       => 9.0,
                'half_day_hours'         => 4.5,
                'half_day_checkin_after' => 12.0,
                'flexible_checkin_from'  => '08:30',
                'flexible_checkin_to'    => '10:05',
            ],
        ];
    }

    public function getAll(): array
    {
        return array_values($this->cache['shifts'] ?? []);
    }

    public function getById(string $id): ?array
    {
        return $this->cache['shifts'][$id] ?? null;
    }

    public function add(array $shift): void
    {
        $this->cache['shifts'][$shift['id']] = $shift;
        $this->saveData();
    }

    public function update(string $id, array $data): void
    {
        if (isset($this->cache['shifts'][$id])) {
            $this->cache['shifts'][$id] = array_merge($this->cache['shifts'][$id], $data);
            $this->saveData();
        }
    }

    public function delete(string $id): void
    {
        // Protect the default shift from deletion
        if ($id === 'default') return;
        unset($this->cache['shifts'][$id]);
        $this->saveData();
    }

    public function exists(string $id): bool
    {
        return isset($this->cache['shifts'][$id]);
    }
}
