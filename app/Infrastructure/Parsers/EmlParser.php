<?php
// app/Infrastructure/Parsers/EmlParser.php

namespace App\Infrastructure\Parsers;

use App\Domain\Attendance\Models\Attendance;
use App\Domain\Attendance\Models\Employee;
use App\Domain\Attendance\ValueObjects\DateRange;
use App\Infrastructure\Utilities\TimeConverter;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Exception;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class EmlParser implements ParserInterface
{
    private const DEFAULT_IN_TIME = '14:30'; // 2:30 PM
    private TimeConverter $timeConverter;
    private array $pendingStay = [];

    public function __construct(TimeConverter $timeConverter)
    {
        $this->timeConverter = $timeConverter;
    }

    public function parse(string $filePath): Attendance
    {
        try {
            $emlContent = file_get_contents($filePath);
            $textContent = $this->extractTextContent($emlContent);
            if (!$textContent) throw new Exception('No text content');

            $data = $this->parseAttendanceText($textContent);
            $excelPath = $this->createExcelFromData($data);

            $excelParser = new ExcelParser($this->timeConverter);
            $attendance = $excelParser->parse($excelPath);

            @unlink($excelPath);
            return $attendance;
        } catch (Exception $e) {
            Log::error('EML Parse Error: ' . $e->getMessage());
            throw $e;
        }
    }

    private function extractTextContent(string $emlContent): ?string
    {
        if (preg_match('/Content-Type: text\/plain.*?(\r?\n){2}(.*?)(?=--\d+|$)/s', $emlContent, $m)) {
            return $m[2];
        }

        $lines = explode("\n", $emlContent);
        $out = [];
        $capture = false;
        foreach ($lines as $line) {
            if (stripos($line, 'Dept.') !== false || stripos($line, 'IT Department') !== false) $capture = true;
            if ($capture) $out[] = $line;
            if (stripos($line, 'Content-Type: text/html') !== false) break;
        }
        return implode("\n", $out) ?: null;
    }


    private function parseAttendanceText(string $textContent): array
    {
        $lines = explode("\n", $textContent);
        $data = [
            'dept'       => 'N/A',
            'name'       => 'N/A',
            'date_range' => 'N/A',
            'user_id'    => 'N/A',
            'attendance' => []
        ];

        $dateRange = null;               // will hold a DateRange object
        $defaultIn = '14:30';            // 2:30 PM – **CHANGE HERE** if you ever need another time

        foreach ($lines as $line) {
            $line = trim($line);

            // ---------- METADATA ----------
            if (preg_match('/Dept\.\s+(\w+)/i', $line, $m)) $data['dept'] = $m[1];
            if (preg_match('/Name\s+([\w\s]+?)(?:\s+User|$)/i', $line, $m)) $data['name'] = trim($m[1]);
            if (preg_match('/Date\s+([\d-]+~[\d-]+)/i', $line, $m)) {
                $data['date_range'] = $m[1];
                $dateRange = new \App\Domain\Attendance\ValueObjects\DateRange($m[1]);
            }
            if (preg_match('/User ID\s+(\d+)/i', $line, $m)) $data['user_id'] = $m[1];

            // ---------- TIME ROW ----------
            if (preg_match('/^(\d{2})\s+(\w{2})\s+([\d:]+)?\s*([\d:]+)?\s*([\d:]+)?/i', $line, $m)) {
                $day      = $m[1];
                $weekday  = $m[2];
                $rawIn    = $this->cleanTime($m[3] ?? '');
                $rawOut   = $this->cleanTime($m[4] ?? '');
                $overtime = $this->cleanTime($m[5] ?? '');

                $inTime  = $rawIn;
                $outTime = $rawOut;

                // ---- OVERNIGHT OUT ----
                if ($outTime && $this->isOvernight($outTime)) {
                    $outTime = $this->add24Hours($outTime);
                }

// ---- 4TH SATURDAY – MISSING IN ----
// ---- 4TH SATURDAY → OFFICIAL OFF ----
if ($dateRange) {
    $fullDate = $dateRange->getYearMonth() . '-' . str_pad($day, 2, '0', STR_PAD_LEFT);
    $carbon   = \Carbon\Carbon::parse($fullDate);

    if ($carbon->isSaturday() && $carbon->weekOfMonth === 4) {
        // For 4th Saturday, we want to record the entry even if in/out times are empty
        // as it's a holiday and any work done should be considered overtime
        $overtime = 0;
        
        // Only calculate overtime if both in and out times are present
        if ($inTime && $outTime) {
            $overtime = $this->timeConverter->durationInDecimal($inTime, $outTime);
        }

        $data['attendance'][] = [
            'day'      => $day,
            'weekday'  => $weekday,
            'in_time'  => $inTime,    // Keep original in time if exists
            'out_time' => $outTime,   // Keep original out time if exists
            'overtime' => $overtime   // Overtime if worked, 0 otherwise
        ];

        continue;
    }
}

                // ----- Handle STAY Start (example 24th) -----
                if (strpos($line, 'STAY') !== false) {
                    $this->startStay($day, $weekday, $inTime);
                    continue; // do not log this day yet
                }

                // ----- Handle STAY End (example 25th) -----
                if ($this->resolveStay($day, $weekday, $outTime, $data)) {
                    continue;
                }

                // Normal Case
                if ($inTime || $outTime) {
                    $data['attendance'][] = [
                        'day'      => $day,
                        'weekday'  => $weekday,
                        'in_time'  => $inTime,
                        'out_time' => $outTime,
                        'overtime' => null
                    ];
                }
            }
        }

        return $data;
    }

    private function cleanTime(string $t): ?string
    {
        $t = trim($t);
        if ($t === '' || preg_match('/^(#VALUE!|LATE NIGHT|STAY|########|EXTRA|\+.*)$/i', $t)) return null;
        // Hour may be a single digit without a leading zero (e.g. "9:43")
        if (preg_match('/^(\d{1,2}):(\d{2})$/', $t, $m)) {
            return sprintf('%02d:%02d', (int) $m[1], (int) $m[2]);
        }
        return null;
    }

    private function isOvernight(string $time): bool
    {
        $h = (int)explode(':', $time)[0];
        return $h >= 0 && $h <= 6;
    }

    private function add24Hours(string $time): string
    {
        [$h, $m] = explode(':', $time);
        return ((int)$h + 24) . ':' . $m;
    }

    private function createExcelFromData(array $data): string
    {
        $ss = new Spreadsheet();
        $sheet = $ss->getActiveSheet();

        $sheet->setCellValue('A1', 'NAME')->setCellValue('A2', $data['name']);
        $sheet->setCellValue('A4', 'Dept.')->setCellValue('B4', $data['dept']);
        $sheet->setCellValue('I4', 'Name')->setCellValue('J4', $data['name']);
        $sheet->setCellValue('A5', 'Date')->setCellValue('B5', $data['date_range']);
        $sheet->setCellValue('I5', 'User ID')->setCellValue('J5', $data['user_id']);

        $row = 12;
        $sheet->setCellValue("A{$row}", 'Date/Weekday');
        $sheet->setCellValue("B{$row}", 'In');
        $sheet->setCellValue("C{$row}", 'Out');
        $sheet->setCellValue("D{$row}", 'Overtime');

        $row = 13;
        foreach ($data['attendance'] as $r) {
            $sheet->setCellValue("A{$row}", $r['day'] . ' ' . $r['weekday']);
            if ($r['in_time']) $sheet->setCellValue("B{$row}", $this->timeConverter->timeToDecimal($r['in_time']));
            if ($r['out_time']) $sheet->setCellValue("C{$row}", $this->timeConverter->timeToDecimal($r['out_time']));
            if (isset($r['overtime']) && $r['overtime'] !== null) {
                $sheet->setCellValue("D{$row}", $r['overtime']);
            }
            $row++;
        }

        $path = storage_path('app/temp/' . uniqid('eml_') . '.xlsx');
        if (!file_exists(dirname($path))) mkdir(dirname($path), 0755, true);
        (new Xlsx($ss))->save($path);
        return $path;
    }


    private function startStay(string $day, string $weekday, ?string $inTime): void
    {
        if (!$inTime) return;
        $this->pendingStay = [
            'day'     => $day,
            'weekday' => $weekday,
            'in_time' => $inTime
        ];
    }

    private function resolveStay(string $day, string $weekday, ?string $outTime, array &$data): bool
    {
        if (empty($this->pendingStay) || !$outTime) return false;
    
        $startDay     = $this->pendingStay['day'];
        $startWeekday = $this->pendingStay['weekday'];
        $startIn      = $this->pendingStay['in_time'];
    
        // Calculate end of first day (9 hours after start)
        [$inH, $inM] = explode(':', $startIn);
        $inMinutes = ($inH * 60) + $inM;
        $endDay1Minutes = $inMinutes + (9 * 60); // Add 9 hours
        $endDay1H = floor($endDay1Minutes / 60);
        $endDay1M = $endDay1Minutes % 60;
        $endDay1Time = sprintf('%02d:%02d', $endDay1H, $endDay1M);
        
        // Calculate night shift duration
        $nightStart = $this->timeConverter->timeToDecimal($endDay1Time);
        $nightEnd = 10.0; // 10:00 AM next day
        $nightDuration = (24.0 - $nightStart) + $nightEnd; // Hours from 7:20 PM to 10:00 AM
        
        // Entry 1: First day work (24th) - Start time to 9 hours later
        $data['attendance'][] = [
            'day'      => $startDay,
            'weekday'  => $startWeekday,
            'in_time'  => $startIn,
            'out_time' => $endDay1Time,
            'overtime' => null
        ];
    
        // Entry 2: Night shift (24th-25th) - Show times but mark all as overtime
        $data['attendance'][] = [
            'day'      => $startDay . ' (Night)',
            'weekday'  => $startWeekday,
            'in_time'  => $endDay1Time,  // Show actual start time
            'out_time' => '10:00',       // Show actual end time
            'overtime' => $nightDuration  // All hours are extra
        ];
    
        // Entry 3: Second day work (25th) - 10:00 AM to actual out time
        $data['attendance'][] = [
            'day'      => $day,
            'weekday'  => $weekday,
            'in_time'  => '10:00',  // 10:00 AM
            'out_time' => $outTime,
            'overtime' => null
        ];
    
        $this->pendingStay = [];
        return true;
    }
    
    
}
