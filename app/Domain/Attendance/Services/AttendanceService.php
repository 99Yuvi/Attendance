<?php

namespace App\Domain\Attendance\Services;

use App\Domain\Attendance\Models\Attendance;
use App\Domain\Attendance\Models\AttendanceRecord;
use App\Domain\Attendance\Models\Employee;
use App\Domain\Attendance\ValueObjects\DateRange;
use App\Infrastructure\Parsers\ParserFactory;
use App\Infrastructure\Utilities\TimeConverter;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AttendanceService
{
    private ParserFactory $parserFactory;
    private AttendanceCalculator $calculator;
    private HolidayService $holidayService;

    public function __construct(
        ParserFactory $parserFactory,
        AttendanceCalculator $calculator,
        HolidayService $holidayService
    ) {
        $this->parserFactory = $parserFactory;
        $this->calculator = $calculator;
        $this->holidayService = $holidayService;
    }

    /**
     * Process multiple attendance files and return structured data
     */
    public function processFiles(array $files): array
    {
        $allResultsByMonth = [];
        $overallExtraDecimal = 0;

        foreach ($files as $file) {
            try {
                $filePath = $file->getRealPath();
                $parser = $this->parserFactory->getParser($filePath);
                $parsedData = $parser->parse($filePath);

                $monthData = $this->processAttendanceData($parsedData);
                
                $allResultsByMonth[] = $monthData;
                $overallExtraDecimal += $monthData['total_extra_hours_decimal'];

            } catch (Exception $e) {
                Log::error('File Processing Error: ' . $e->getMessage(), [
                    'file' => $file->getClientOriginalName()
                ]);
                continue;
            }
        }

        // Sort by date descending
        usort($allResultsByMonth, function ($a, $b) {
            return $b['sort_date']->timestamp <=> $a['sort_date']->timestamp;
        });

        return [
            'dataByMonth' => $allResultsByMonth,
            'overallTotalExtra' => TimeConverter::decimalToHoursMinutes($overallExtraDecimal),
        ];
    }

    /**
     * Process parsed attendance data and calculate hours
     */
    private function processAttendanceData(array $parsedData): array
    {
        $dateRange = DateRange::fromString($parsedData['date_range']);
        $records = [];
        $monthExtraDecimal = 0;

        foreach ($parsedData['attendance'] as $record) {
            try {
                $date = $this->buildDate($dateRange, $record['day']);
                
                $inTimeHours = TimeConverter::excelDecimalToHours($record['in_decimal']);
                $outTimeHours = TimeConverter::excelDecimalToHours($record['out_decimal']);

                $calculated = $this->calculator->calculateDailyAttendance(
                    $date,
                    $inTimeHours,
                    $outTimeHours
                );

                $monthExtraDecimal += $calculated['extra_hours'];

                $records[] = [
                    'date' => $record['date'] ?? $record['day'] . ' ' . $record['weekday'],
                    'in_time' => TimeConverter::decimalToTimeString($inTimeHours),
                    'out_time' => TimeConverter::decimalToTimeString($outTimeHours),
                    'worked_hours' => TimeConverter::decimalToHoursMinutes($calculated['worked_hours']),
                    'extra_hours' => TimeConverter::decimalToHoursMinutes($calculated['extra_hours']),
                    'holiday_hours' => $calculated['is_holiday'] 
                        ? TimeConverter::decimalToHoursMinutes($calculated['holiday_hours']) 
                        : null,
                    'is_holiday' => $calculated['is_holiday'],
                    'status' => $calculated['status'],
                ];

            } catch (Exception $e) {
                Log::error('Record processing error: ' . $e->getMessage());
                continue;
            }
        }

        return [
            'month' => $dateRange->getMonthName(),
            'dept' => $parsedData['dept'],
            'name' => $parsedData['name'],
            'results' => $records,
            'total_extra_hours' => TimeConverter::decimalToHoursMinutes($monthExtraDecimal),
            'total_extra_hours_decimal' => $monthExtraDecimal,
            'sort_date' => $dateRange->getStartDate(),
        ];
    }

    /**
     * Save attendance data to database
     */
    public function saveToDatabase(array $processedData): void
    {
        DB::transaction(function () use ($processedData) {
            foreach ($processedData['dataByMonth'] as $monthData) {
                // Find or create employee
                $employee = Employee::firstOrCreate(
                    ['name' => $monthData['name']],
                    ['department' => $monthData['dept']]
                );

                $dateRange = DateRange::fromString($monthData['month']);

                // Create attendance record
                $attendance = Attendance::create([
                    'employee_id' => $employee->id,
                    'department' => $monthData['dept'],
                    'month' => $dateRange->getMonth(),
                    'year' => $dateRange->getYear(),
                    'date_range_start' => $dateRange->getStartDate(),
                    'date_range_end' => $dateRange->getEndDate(),
                    'total_extra_hours' => $monthData['total_extra_hours_decimal'],
                ]);

                // Create daily records
                foreach ($monthData['results'] as $record) {
                    AttendanceRecord::create([
                        'attendance_id' => $attendance->id,
                        'date' => Carbon::parse($record['date']),
                        'weekday' => $record['weekday'] ?? null,
                        'in_time' => $record['in_time'],
                        'out_time' => $record['out_time'],
                        'worked_hours' => $this->extractDecimalFromFormatted($record['worked_hours']),
                        'extra_hours' => $this->extractDecimalFromFormatted($record['extra_hours']),
                        'holiday_hours' => $record['holiday_hours'] 
                            ? $this->extractDecimalFromFormatted($record['holiday_hours']) 
                            : null,
                        'is_holiday' => $record['is_holiday'],
                        'status' => $record['status'],
                    ]);
                }
            }
        });
    }

    /**
     * Build full date from date range and day number
     */
    private function buildDate(DateRange $dateRange, int $day): Carbon
    {
        return Carbon::create(
            $dateRange->getYear(),
            $dateRange->getMonth(),
            $day
        );
    }

    /**
     * Extract decimal hours from formatted string "XX hrs YY mins"
     */
    private function extractDecimalFromFormatted(string $formatted): float
    {
        preg_match('/(\d+) hrs (\d+) mins/', $formatted, $matches);
        $hours = (int) ($matches[1] ?? 0);
        $minutes = (int) ($matches[2] ?? 0);
        return $hours + ($minutes / 60);
    }
}
