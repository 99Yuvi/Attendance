<?php

// app/Domain/Attendance/Repositories/AttendanceRepositoryInterface.php

namespace App\Domain\Attendance\Repositories;

use App\Domain\Attendance\Models\Attendance;

interface AttendanceRepositoryInterface
{
    public function save(Attendance $attendance): void;
    // Add more methods as needed, e.g., findByEmployee, etc.
}