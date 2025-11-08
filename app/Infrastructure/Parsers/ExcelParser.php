<?php

// app/Infrastructure/Parsers/ExcelParser.php

namespace App\Infrastructure\Parsers;

use App\Domain\Attendance\Models\Attendance;
use App\Domain\Attendance\Models\AttendanceRecord;
use App\Domain\Attendance\Models\Employee;
use App\Domain\Attendance\ValueObjects\DateRange;
use App\Infrastructure\Utilities\TimeConverter;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Domain\Attendance\ValueObjects\WorkHours;

class ExcelParser implements ParserInterface
{
    private TimeConverter $timeConverter;

    public function __construct(TimeConverter $timeConverter)
    {
        $this->timeConverter = $timeConverter;
    }

    public function parse(string $filePath): Attendance
    {
        $data = Excel::toArray([], $filePath);
        $rows = $data[0];

        $dept = $name = $dateRangeString = 'N/A';

        foreach ($rows as $row) {
            foreach ($row as $index => $cell) {
                if (!is_string($cell)) continue;

                $lowerCell = strtolower($cell);

                if (Str::contains($lowerCell, 'dept')) {
                    $dept = $row[$index + 1] ?? 'N/A';
                }
                if (Str::contains($lowerCell, 'name')) {
                    $name = $row[$index + 1] ?? 'N/A';
                }
                if (Str::contains($lowerCell, 'date')) {
                    $next = $row[$index + 1] ?? '';
                    if (preg_match('/\d{4}-\d{2}-\d{2}~\d{4}-\d{2}-\d{2}/', $next)) {
                        $dateRangeString = $next;
                    }
                }
            }
        }

        $dateRange = new DateRange($dateRangeString);
        $employee = new Employee($name, $dept, 'N/A'); // User ID not parsed here, assume from EML if needed

        $records = new Collection();

        foreach ($rows as $i => $row) {
            if ($i < 12 || empty($row[0])) continue;

            $date = $row[0];
            
            // Read columns directly: B=In, C=Out, D=Overtime
            $inDecimal = $row[1] ?? null;
            $outDecimal = $row[2] ?? null;
            $overtimeDecimal = $row[3] ?? null;
            
            // Case 1: STAY day - has overtime but no in/out times
            if (is_numeric($overtimeDecimal) && $overtimeDecimal > 0 && 
                (is_null($inDecimal) || !is_numeric($inDecimal)) && 
                (is_null($outDecimal) || !is_numeric($outDecimal))) {
                
                $records->push(new AttendanceRecord(
                    $date,
                    null,  // No in time
                    null,  // No out time
                    new WorkHours(0),
                    new WorkHours(floatval($overtimeDecimal)), // Overtime hours
                    null,
                    false,
                    ''
                ));
                continue;
            }
            
            // Case 2: Normal day with in/out times
            if (is_numeric($inDecimal) && is_numeric($outDecimal)) {
                $inTimeHours = floatval($inDecimal) * 24;
                $outTimeHours = floatval($outDecimal) * 24;

                $records->push(new AttendanceRecord(
                    $date,
                    $inTimeHours,
                    $outTimeHours,
                    new WorkHours(0), // Placeholder, calculated later
                    new WorkHours(0),
                    null,
                    false,
                    ''
                ));
            }
        }
        return new Attendance($employee, $dateRange, $records);
    }
}