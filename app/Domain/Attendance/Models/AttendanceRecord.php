<?php

// app/Domain/Attendance/Models/AttendanceRecord.php

namespace App\Domain\Attendance\Models;

use App\Domain\Attendance\ValueObjects\WorkHours;

class AttendanceRecord
{
    public string $date;
    public ?float $inTimeHours;
    public ?float $outTimeHours;
    public WorkHours $workedHours;
    public WorkHours $extraHours;
    public ?WorkHours $holidayHours;
    public bool $isHoliday;
    public string $status;

    public function __construct(
        string $date,
        ?float $inTimeHours,
        ?float $outTimeHours,
        WorkHours $workedHours,
        WorkHours $extraHours,
        ?WorkHours $holidayHours,
        bool $isHoliday,
        string $status
    ) {
        $this->date = $date;
        $this->inTimeHours = $inTimeHours;
        $this->outTimeHours = $outTimeHours;
        $this->workedHours = $workedHours;
        $this->extraHours = $extraHours;
        $this->holidayHours = $holidayHours;
        $this->isHoliday = $isHoliday;
        $this->status = $status;
    }
}