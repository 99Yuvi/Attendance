<?php

// app/Http/Controllers/AttendanceController.php

namespace App\Http\Controllers;

use App\Domain\Attendance\Repositories\AttendanceRepositoryInterface;
use App\Domain\Attendance\Services\AttendanceCalculator;
use App\Domain\Attendance\Services\HolidayService;
use App\Infrastructure\Parsers\EmlParser;
use App\Infrastructure\Parsers\ExcelParser;
use App\Infrastructure\Parsers\ParserInterface;
use App\Infrastructure\Utilities\TimeConverter;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    private AttendanceCalculator $calculator;
    private AttendanceRepositoryInterface $repository; // Injected but optional for now

    public function __construct(
        AttendanceCalculator $calculator,
        AttendanceRepositoryInterface $repository
    ) {
        $this->calculator = $calculator;
        $this->repository = $repository;
    }

    public function uploadMultiple()
    {
        return view('attendance.m_upload');
    }

    public function uploadMultipleExcel(Request $request)
    {
        $request->validate([
            'attendance_file.*' => 'required|file|mimes:xlsx,xls,eml',
        ]);

        $timeConverter = new TimeConverter();
        $allResultsByMonth = new Collection();
        $overallExtraDecimal = 0;

        Storage::makeDirectory('temp');

        foreach ($request->file('attendance_file') as $file) {
            $filePath = $file->getRealPath();
            $extension = strtolower($file->getClientOriginalExtension());

            try {
                $parser = $this->getParser($extension, $timeConverter);
                $attendance = $parser->parse($filePath);

                // Optionally save to DB: $this->repository->save($attendance);

                $result = $this->calculator->calculate($attendance);

                $overallExtraDecimal += $this->extractExtraDecimalFromTotal($result['total_extra_hours']);

                $allResultsByMonth->push($result);
            } catch (\Exception $e) {
                Log::error('File Processing Error: ' . $e->getMessage());
                continue;
            }
        }

        $overallTotalExtra = $timeConverter->decimalToHoursMinutes($overallExtraDecimal);
        $allResultsByMonth = $allResultsByMonth->sortByDesc('sort_date')->values();

        session([
            'dataByMonth' => $allResultsByMonth->toArray(),
            'overallTotalExtra' => $overallTotalExtra,
        ]);

        return view('attendance.m_result', [
            'dataByMonth' => $allResultsByMonth,
            'overallTotalExtra' => $overallTotalExtra,
        ]);
    }

    public function downloadPdf(Request $request)
    {
        $dataByMonth = session('dataByMonth');
        $overallTotalExtra = session('overallTotalExtra');
        $pdf_name = $dataByMonth[0]['name'] ?? 'attendance';

        $pdf = Pdf::loadView('attendance.m_result', compact('dataByMonth', 'overallTotalExtra'));
        return $pdf->download($pdf_name . '.pdf');
    }

    private function getParser(string $extension, TimeConverter $timeConverter): ParserInterface
    {
        return match ($extension) {
            'eml' => new EmlParser($timeConverter),
            'xlsx', 'xls' => new ExcelParser($timeConverter),
            default => throw new \Exception('Unsupported file type'),
        };
    }

    private function extractExtraDecimalFromTotal(string $totalString): float
    {
        preg_match('/(\d+) hrs (\d+) mins/', $totalString, $matches);
        $hours = intval($matches[1] ?? 0);
        $minutes = intval($matches[2] ?? 0);
        return $hours + ($minutes / 60);
    }
}