<?php

// app/Domain/Attendance/Models/Attendance.php

namespace App\Domain\Attendance\Models;

use App\Domain\Attendance\ValueObjects\DateRange;
use Illuminate\Support\Collection;

class Attendance
{
    public Employee $employee;
    public DateRange $dateRange;
    public Collection $records; // Collection of AttendanceRecord

    public function __construct(Employee $employee, DateRange $dateRange, Collection $records)
    {
        $this->employee = $employee;
        $this->dateRange = $dateRange;
        $this->records = $records;
    }
}