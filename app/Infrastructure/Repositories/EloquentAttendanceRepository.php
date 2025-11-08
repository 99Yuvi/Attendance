<?php

// app/Infrastructure/Repositories/EloquentAttendanceRepository.php

namespace App\Infrastructure\Repositories;

use App\Domain\Attendance\Models\Attendance;
use App\Domain\Attendance\Repositories\AttendanceRepositoryInterface;
// Add Eloquent models if DB is added, e.g., AttendanceEloquentModel

class EloquentAttendanceRepository implements AttendanceRepositoryInterface
{
    public function save(Attendance $attendance): void
    {
        // Implement saving to DB when needed
        // For example:
        // AttendanceEloquentModel::create([...]);
        // Currently no-op or throw if not implemented
        throw new \Exception('Database saving not implemented yet.');
    }
}