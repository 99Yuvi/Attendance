<?php

namespace App\Http\Controllers;

use App\Domain\Attendance\Services\HolidayService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HolidayController extends Controller
{
    private HolidayService $holidayService;

    public function __construct(HolidayService $holidayService)
    {
        $this->holidayService = $holidayService;
    }

    public function index()
    {
        $holidays = $this->holidayService->getHolidays();
        $workingSaturdays = $this->holidayService->getWorkingSaturdays();
        
        return view('holidays.index', compact('holidays', 'workingSaturdays'));
    }

    public function storeHoliday(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        $this->holidayService->addHoliday(
            Carbon::parse($request->date)->toDateString(),
            $request->description ?? ''
        );

        return redirect()->route('holidays.index')
            ->with('success', 'Holiday added successfully.');
    }

    public function deleteHoliday($date)
    {
        $this->holidayService->removeHoliday($date);
        return redirect()->route('holidays.index')
            ->with('success', 'Holiday removed successfully.');
    }

    public function storeWorkingSaturday(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        $date = Carbon::parse($request->date);
        if (!$date->isSaturday()) {
            return redirect()->route('holidays.index')
                ->with('error', 'Selected date is not a Saturday.');
        }

        $this->holidayService->addWorkingSaturday(
            $date->toDateString(),
            $request->description ?? 'Working Saturday'
        );

        return redirect()->route('holidays.index')
            ->with('success', 'Working Saturday added successfully.');
    }

    public function deleteWorkingSaturday($date)
    {
        $this->holidayService->removeWorkingSaturday($date);
        return redirect()->route('holidays.index')
            ->with('success', 'Working Saturday removed successfully.');
    }
}
