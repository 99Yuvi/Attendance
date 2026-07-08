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

            // Column layout varies between the internally-generated (EML) spreadsheet and real
            // vendor .xls exports (merged header cells shift the flattened column indices), so
            // detect In/Out/Overtime by position among the numeric cells present in the row
            // rather than trusting fixed column indices.
            $numericCols = [];
            foreach ($row as $index => $cell) {
                if ($index === 0) continue;
                if (is_numeric($cell)) {
                    $numericCols[$index] = $cell;
                }
            }
            ksort($numericCols);
            $values = array_values($numericCols);

            // Case 1: STAY day - only a single pre-computed overtime value, no in/out clock times
            if (count($values) === 1) {
                if ($values[0] > 0) {
                    $records->push(new AttendanceRecord(
                        $date,
                        null,  // No in time
                        null,  // No out time
                        new WorkHours(0),
                        new WorkHours(floatval($values[0])), // Overtime hours
                        null,
                        false,
                        ''
                    ));
                }
                continue;
            }

            // Case 2: Normal day with in/out times — first two numeric columns (left to right)
            // are clock In/Out; any further numeric column (e.g. a source Overtime figure) is
            // ignored here since extra hours are recalculated later from the shift rules.
            if (count($values) >= 2) {
                $inTimeHours = floatval($values[0]) * 24;
                $outTimeHours = floatval($values[1]) * 24;

                // Overnight out-time (e.g. 02:00 the next day) is stored as a raw small
                // clock value with no day marker — same ambiguity EmlParser resolves by
                // treating an out-time between midnight and 6 AM that's earlier than the
                // in-time as "next day", not a worked-duration figure.
                if ($outTimeHours < $inTimeHours && $outTimeHours >= 0 && $outTimeHours <= 6) {
                    $outTimeHours += 24;
                }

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