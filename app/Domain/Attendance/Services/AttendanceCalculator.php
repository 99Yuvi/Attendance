<?php
// app/Domain/Attendance/Services/AttendanceCalculator.php

namespace App\Domain\Attendance\Services;

use App\Domain\Attendance\Models\Attendance;
use App\Domain\Attendance\Models\AttendanceRecord;
use App\Domain\Attendance\ValueObjects\WorkHours;
use App\Infrastructure\Utilities\TimeConverter;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class AttendanceCalculator
{
    private HolidayService $holidayService;
    private TimeConverter $timeConverter;

    public function __construct(HolidayService $holidayService, TimeConverter $timeConverter)
    {
        $this->holidayService = $holidayService;
        $this->timeConverter = $timeConverter;
    }

    public function calculate(Attendance $attendance): array
    {
        $results = new Collection();
        $monthExtraDecimal = 0;
        $yearMonth = $attendance->dateRange->getYearMonth(); // e.g. 2025-09

        foreach ($attendance->records as $record) {
            // Skip only if completely empty and no extra was provided
            if (!$record->inTimeHours && !$record->outTimeHours && !$record->extraHours) {
                continue;
            }

            $inTimeHours  = $record->inTimeHours;
            $outTimeHours = $record->outTimeHours;

            // Fix overnight (out < in) → add 24h
            if ($outTimeHours < $inTimeHours) {
                $outTimeHours += 24;
            }

            $worked = $outTimeHours - $inTimeHours;

            /**
             * ✅ Combined STAY (multi-day continuous shift)
             */
            if ($record->inTimeHours !== null && $record->outTimeHours !== null && $worked > 24) {

                $days = floor($worked / 9);
                $normal = $days * 9;
                $extra  = $worked - $normal;

                $status = 'Overnight (STAY)';
                $monthExtraDecimal += $extra;

                $results->push(new AttendanceRecord(
                    $record->date,
                    $inTimeHours,
                    $outTimeHours,
                    new WorkHours($worked),
                    new WorkHours($extra),
                    null,
                    false,
                    $status
                ));

                continue;
            }


            // Extract day from "01 Mo"
            [$dayStr] = explode(' ', $record->date);
            $day = str_pad($dayStr, 2, '0', STR_PAD_LEFT);
            $date = "{$yearMonth}-{$day}";

            $isHoliday = $this->holidayService->isHoliday($date);
            $carbonDate = Carbon::parse($date);

            $extra = 0;
            $status = 'Full Day';
            // 2. Holiday / Sunday / 4th Saturday → ALL hours = extra
            $workingSaturdays = $this->holidayService->getWorkingSaturdays();
            $isWorkingSaturday = in_array($date, array_column($workingSaturdays, 'date'));

            // 1. Night Shift - ALL hours are extra
            if (str_contains($record->date, '(Night)')) {
                $extra = $worked;
                $status = 'Night Shift';
            }
            // 2. Holiday / Sunday / 4th Saturday → ALL hours = extra
            else if ($isHoliday || $carbonDate->isSunday() || 
                    ($carbonDate->isSaturday() && $carbonDate->weekOfMonth === 4  && !$isWorkingSaturday)) {
                $extra = $worked;
                if ($carbonDate->isSunday()) {
                    $status = 'Holiday (Sunday)';
                } elseif ($carbonDate->isSaturday() && $carbonDate->weekOfMonth === 4) {
                    $status = $isWorkingSaturday 
                        ? 'Working Saturday' 
                        : 'Holiday (4th Sat)';
                } else {
                    $status = 'Holiday';
                }
            }
            // 2. Normal day
            // In the "Normal day" else block, replace the existing logic with:
            else {
                // Calculate if it's a half day (check-in at or after 2:30 PM)
                $isHalfDay = ($inTimeHours >= 14.5); // 2:30 PM = 14.5 in decimal hours
                if ($isHalfDay) {
                    $requiredHours = 4.5; // Half day
                    if ($worked < 4.5) {
                        $status = 'Half Day (Incomplete)';
                    } else {
                        $status = 'Half Day (Completed)';
                    }
                } else {
                    $requiredHours = 9.0; // Full day
                    if ($inTimeHours > 10.0) {  // If check-in after 10:00 AM
                        if ($worked >= 9.0) {
                            $status = 'Quartor (Completed)';
                        } else {
                            $status = 'Half Day (Late)';
                        }
                    } else {
                        $status = 'Full Day';
                    }
                }
                
                // Calculate extra hours (worked - required, minimum 0)
                $extra = max(0, $worked - $requiredHours);

                // Update status if needed
                if ($worked < 4.5) {
                    $status = 'Too Short';
                }
            }
            $monthExtraDecimal += $extra;

            $results->push(new AttendanceRecord(
                $record->date,
                $inTimeHours,
                $outTimeHours,
                new WorkHours($worked),
                new WorkHours($extra),
                $isHoliday ? new WorkHours($worked) : null,
                $isHoliday,
                $status
            ));
        }

        return [
            'month'             => $attendance->dateRange->getMonthInWords(),
            'dept'              => $attendance->employee->dept,
            'name'              => $attendance->employee->name,
            'results'           => $results,
            'total_extra_hours' => (new WorkHours($monthExtraDecimal))->toHoursMinutes(),
            'sort_date'         => $attendance->dateRange->start,
        ];
    }
}
