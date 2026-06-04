<?php

namespace App\Domain\Attendance\Services;

use App\Domain\Attendance\Models\Attendance;
use App\Domain\Attendance\Models\AttendanceRecord;
use App\Domain\Attendance\ValueObjects\WorkHours;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class AttendanceCalculator
{
    private HolidayService         $holidayService;
    private EmployeeStorageService $employeeStorageService;
    private ShiftStorageService    $shiftStorageService;

    public function __construct(
        HolidayService         $holidayService,
        EmployeeStorageService $employeeStorageService,
        ShiftStorageService    $shiftStorageService
    ) {
        $this->holidayService         = $holidayService;
        $this->employeeStorageService = $employeeStorageService;
        $this->shiftStorageService    = $shiftStorageService;
    }

    public function calculate(Attendance $attendance): array
    {
        $results           = new Collection();
        $monthExtraDecimal = 0;
        $yearMonth         = $attendance->dateRange->getYearMonth(); // e.g. "2025-09"

        // Resolve employee profile once (we look it up by name from file)
        $employeeRecord = $this->employeeStorageService->findByName($attendance->employee->name);

        // Build a map of dates that exist in the file
        $presentDates = [];
        foreach ($attendance->records as $record) {
            if (!$record->inTimeHours && !$record->outTimeHours && !$record->extraHours) {
                continue;
            }
            [$dayStr] = explode(' ', $record->date);
            $presentDates[str_pad($dayStr, 2, '0', STR_PAD_LEFT)] = true;
        }

        foreach ($attendance->records as $record) {
            // Skip completely empty records
            if (!$record->inTimeHours && !$record->outTimeHours && !$record->extraHours) {
                continue;
            }

            $inTimeHours  = $record->inTimeHours;
            $outTimeHours = $record->outTimeHours;

            // ── Detect "duration-as-time" encoding ───────────────────────────
            // Some EML/Excel files store worked duration (e.g. "09:00" = 9 hrs)
            // in the out-time column instead of an actual clock time.
            // Signs: outTime looks like morning (< 11h) AND inTime is also morning.
            // In this case treat outTimeHours directly as worked hours (duration),
            // not as a clock time. Cap at full day, no extra — as per HR rule.
            $isDurationEncoded = false;
            if (
                $outTimeHours !== null &&
                $inTimeHours  !== null &&
                $outTimeHours < 11.0 &&     // looks like a morning time (or ≤10h duration)
                $inTimeHours  >= 7.0 &&     // inTime is a real morning check-in
                $outTimeHours < $inTimeHours // would trigger overnight fix
            ) {
                $isDurationEncoded = true;
            }

            if ($isDurationEncoded) {
                // outTimeHours IS the worked duration — use directly, no overnight add
                $worked = $outTimeHours;
            } else {
                // Fix overnight (out < in) → add 24 h
                if ($outTimeHours !== null && $inTimeHours !== null && $outTimeHours < $inTimeHours) {
                    $outTimeHours += 24;
                }
                $worked = ($outTimeHours ?? 0) - ($inTimeHours ?? 0);
            }

            // ── STAY: multi-day continuous shift (worked > 24 h) ──────────────
            if ($inTimeHours !== null && $outTimeHours !== null && $worked > 24) {
                [$dayStr]  = explode(' ', $record->date);
                $day       = str_pad($dayStr, 2, '0', STR_PAD_LEFT);
                $date      = "{$yearMonth}-{$day}";
                $profile   = $employeeRecord
                    ? $this->employeeStorageService->getActiveProfile($employeeRecord, $date)
                    : null;
                $shift     = $this->resolveShift($profile);

                $fullDayHours = $shift['full_day_hours'];
                $days   = floor($worked / $fullDayHours);
                $normal = $days * $fullDayHours;
                $extra  = $worked - $normal;

                $monthExtraDecimal += $extra;
                $results->push(new AttendanceRecord(
                    $record->date, $inTimeHours, $outTimeHours,
                    new WorkHours($worked), new WorkHours($extra),
                    null, false, 'Overnight (STAY)'
                ));
                continue;
            }

            // ── Build calendar date ───────────────────────────────────────────
            [$dayStr] = explode(' ', $record->date);
            $day      = str_pad($dayStr, 2, '0', STR_PAD_LEFT);
            $date     = "{$yearMonth}-{$day}";

            $carbonDate = Carbon::parse($date);

            // ── Resolve shift & profile for this specific date ────────────────
            $profile = $employeeRecord
                ? $this->employeeStorageService->getActiveProfile($employeeRecord, $date)
                : null;
            $shift   = $this->resolveShift($profile);

            $fullDayHours        = $shift['full_day_hours'];
            // extra_base_hours = the actual hours from which extra is counted (e.g. 9.0h)
            // full_day_hours   = threshold to qualify as full day (e.g. 8.917h = 8h55m)
            // These are different: work 8h55m → Full Day status, but extra counts from 9h
            $extraBaseHours = $shift['extra_base_hours'] ?? $shift['full_day_hours'];
            $halfDayHours   = $shift['half_day_hours'];

            // Flexible check-in window end: "10:05" → decimal hours
            $flexTo = $this->timeToDecimal($shift['flexible_checkin_to'] ?? '10:05');

            // ── Determine if this calendar day is a "day off" ─────────────────
            $isDayOff = $this->isDayOff($date, $carbonDate, $profile);

            $extra  = 0;
            $status = 'Full Day';

            // 1. Night Shift — ALL hours extra
            if (str_contains($record->date, '(Night)')) {
                $extra  = $worked;
                $status = 'Night Shift';
            }

            // 2. Day-off (holiday / weekly-off / 4th-week-off) → ALL hours extra
            elseif ($isDayOff) {
                $extra  = $worked;
                $status = $this->dayOffStatus($date, $carbonDate, $profile);
            }

            // 3. Normal working day
            // Half Day is purely about WORKED hours — check-in time only determines Full Day vs Quarter
            else {
                if ($inTimeHours === null) {
                    $status = 'Too Short';
                    $extra  = 0;

                } elseif ($inTimeHours <= $flexTo) {
                    // ── On-time: 8:30 – 10:05 ────────────────────────────────────
                    if ($worked >= $fullDayHours) {
                        // Full Day — extra counts from 9h (buffer: 8h55m–9h = 0 extra)
                        $status = 'Full Day';
                        $extra  = max(0, $worked - $extraBaseHours);
                    } elseif ($worked >= $halfDayHours) {
                        // Half Day — worked 4h30m to 8h54m
                        $status = 'Half Day (Completed)';
                        $extra  = max(0, $worked - $halfDayHours);
                    } else {
                        $status = 'Too Short';
                        $extra  = 0;
                    }

                } else {
                    // ── Late: after 10:05 ────────────────────────────────────────
                    if ($worked >= $fullDayHours) {
                        // Completed full hours despite late — Quarter, extra from 9h
                        $status = 'Quarter (Completed)';
                        $extra  = max(0, $worked - $extraBaseHours);
                    } elseif ($worked >= $halfDayHours) {
                        // Half Day — worked 4h30m to 8h54m
                        $status = 'Half Day (Completed)';
                        $extra  = max(0, $worked - $halfDayHours);
                    } else {
                        $status = 'Too Short';
                        $extra  = 0;
                    }
                }
            }

            $monthExtraDecimal += $extra;

            $results->push(new AttendanceRecord(
                $record->date,
                $inTimeHours,
                $outTimeHours,
                new WorkHours($worked),
                new WorkHours($extra),
                $isDayOff ? new WorkHours($worked) : null,
                $isDayOff,
                $status
            ));
        }

        // ── Inject missing working days as "Leave" ───────────────────────────
        $current = $attendance->dateRange->start->copy();
        $end     = $attendance->dateRange->end->copy();

        while ($current->lte($end)) {
            $day     = $current->format('d');
            $dateStr = $current->format('Y-m-d');

            if (!isset($presentDates[$day])) {
                // Check profile for this date
                $profile = $employeeRecord
                    ? $this->employeeStorageService->getActiveProfile($employeeRecord, $dateStr)
                    : null;

                $isDayOff = $this->isDayOff($dateStr, $current, $profile);

                if (!$isDayOff) {
                    // Working day — employee was absent → Leave
                    $dayLabel = $day . ' ' . $current->format('D'); // "04 Sa"
                    $results->push(new AttendanceRecord(
                        $dayLabel,
                        null, null,
                        new WorkHours(0),
                        new WorkHours(0),
                        null, false,
                        'Leave'
                    ));
                }
                // Day off (Sunday/4th Sat/weekly off) → skip silently
            }

            $current->addDay();
        }

        // Sort results by day number
        $results = $results->sortBy(function ($rec) {
            return (int) explode(' ', $rec->date)[0];
        })->values();

        // Build applied_rules summary for display in result view
        $sampleDate   = $attendance->dateRange->getYearMonth() . '-01';
        $activeProfile = $employeeRecord
            ? $this->employeeStorageService->getActiveProfile($employeeRecord, $sampleDate)
            : null;
        $activeShift   = $this->resolveShift($activeProfile);

        // Format a date for display (null = "Always")
        $fmtDate = fn(?string $d) => $d ? \Carbon\Carbon::parse($d)->format('d M Y') : null;

        $appliedRules = [
            'profile_found'         => $employeeRecord !== null,
            'profile_active'        => $activeProfile !== null,
            'shift_name'            => $activeShift['name'] ?? 'Default',
            'weekly_offs'           => $activeProfile['weekly_offs']            ?? [],
            'fourth_week_extra_offs'=> $activeProfile['fourth_week_extra_offs'] ?? [],
            'working_day_overrides' => $activeProfile['working_day_overrides']  ?? [],
            'flexible_window'       => ($activeShift['flexible_checkin_from'] ?? '08:30')
                                       . ' – ' .
                                       ($activeShift['flexible_checkin_to']   ?? '10:05'),
            'full_day_hours'        => $activeShift['full_day_hours']   ?? 8.917,
            'half_day_hours'        => $activeShift['half_day_hours']   ?? 4.5,
            // Profile date range for display
            'effective_from'        => $fmtDate($activeProfile['effective_from'] ?? null),
            'effective_to'          => $fmtDate($activeProfile['effective_to']   ?? null),
            // Month this rule applies to
            'applies_to_month'      => $attendance->dateRange->getMonthInWords(),
        ];

        return [
            'month'             => $attendance->dateRange->getMonthInWords(),
            'dept'              => $attendance->employee->dept,
            'name'              => $attendance->employee->name,
            'results'           => $results,
            'total_extra_hours' => (new WorkHours($monthExtraDecimal))->toHoursMinutes(),
            'sort_date'         => $attendance->dateRange->start,
            'applied_rules'     => $appliedRules,
        ];
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Resolve shift config: use employee profile's shift, else fall back to default.
     */
    private function resolveShift(?array $profile): array
    {
        $shiftId = $profile['shift_id'] ?? 'default';
        $shift   = $this->shiftStorageService->getById($shiftId);
        return $shift ?? $this->shiftStorageService->getById('default') ?? [
            'full_day_hours'         => 8.917,
            'half_day_hours'         => 4.5,
            'half_day_checkin_after' => 14.5,
        ];
    }

    /**
     * Determine if this date is a "day off" for this employee.
     *
     * Priority:
     *   1. Public holiday (holidays.json)                         → off
     *   2. Employee's weekly_offs                                 → off
     *   3. Employee's fourth_week_extra_offs (if 4th/5th week)   → off
     *   4. Employee's working_day_overrides                       → FORCE ON
     *   5. Global Sunday rule                                     → off
     *   6. Global 4th-Saturday rule (unless working Saturday)     → off
     */
    private function isDayOff(string $date, Carbon $carbonDate, ?array $profile): bool
    {
        // 1. Public holiday
        if ($this->holidayService->isHoliday($date)) {
            return true;
        }

        $dayName    = strtolower($carbonDate->englishDayOfWeek); // e.g. "saturday"
        $weekOfMonth = $carbonDate->weekOfMonth;

        if ($profile) {
            $weeklyOffs      = array_map('strtolower', $profile['weekly_offs']            ?? []);
            $fourthWeekExtra = array_map('strtolower', $profile['fourth_week_extra_offs'] ?? []);
            $workingOverride = array_map('strtolower', $profile['working_day_overrides']  ?? []);

            // 4. Working-day override wins — if this day is listed as working, never treat as off
            if (in_array($dayName, $workingOverride)) {
                return false;
            }

            // 2. Employee weekly off
            if (in_array($dayName, $weeklyOffs)) {
                return true;
            }

            // 3. 4th-week extra off (and 5th week if it exists — same rule)
            if ($weekOfMonth >= 4 && in_array($dayName, $fourthWeekExtra)) {
                return true;
            }

            // Employee has a profile → don't apply global Sunday/Saturday rules
            return false;
        }

        // ── No profile: apply global defaults ────────────────────────────────
        // Global Sunday rule
        if ($carbonDate->isSunday()) {
            return true;
        }

        // Global 4th-Saturday rule
        $workingSaturdays  = $this->holidayService->getWorkingSaturdays();
        $isWorkingSaturday = in_array($date, array_column($workingSaturdays, 'date'));

        if ($carbonDate->isSaturday() && $weekOfMonth === 4 && !$isWorkingSaturday) {
            return true;
        }

        return false;
    }

    /**
     * Convert "HH:MM" string to decimal hours (e.g. "10:05" → 10.0833).
     */
    private function timeToDecimal(string $time): float
    {
        [$h, $m] = array_map('intval', explode(':', $time));
        return $h + $m / 60;
    }

    /**
     * Return a human-readable status label for a day-off record.
     */
    private function dayOffStatus(string $date, Carbon $carbonDate, ?array $profile): string
    {
        if ($this->holidayService->isHoliday($date)) {
            return 'Holiday';
        }

        if ($profile) {
            $dayName         = strtolower($carbonDate->englishDayOfWeek);
            $weeklyOffs      = array_map('strtolower', $profile['weekly_offs']            ?? []);
            $fourthWeekExtra = array_map('strtolower', $profile['fourth_week_extra_offs'] ?? []);

            if ($carbonDate->weekOfMonth >= 4 && in_array($dayName, $fourthWeekExtra)) {
                return 'Weekly Off (4th Week – ' . ucfirst($dayName) . ')';
            }
            if (in_array($dayName, $weeklyOffs)) {
                return 'Weekly Off (' . ucfirst($dayName) . ')';
            }
        }

        if ($carbonDate->isSunday())  return 'Holiday (Sunday)';
        if ($carbonDate->isSaturday()) return 'Holiday (4th Sat)';

        return 'Holiday';
    }
}
