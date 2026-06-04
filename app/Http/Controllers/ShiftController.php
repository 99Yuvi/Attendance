<?php

namespace App\Http\Controllers;

use App\Domain\Attendance\Services\ShiftStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShiftController extends Controller
{
    private ShiftStorageService $shiftService;

    public function __construct(ShiftStorageService $shiftService)
    {
        $this->shiftService = $shiftService;
    }

    public function index()
    {
        $shifts = $this->shiftService->getAll();
        return view('shifts.index', compact('shifts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                   => 'required|string|max:100',
            'start_time'             => 'required|date_format:H:i',
            'end_time'               => 'required|date_format:H:i',
            'full_day_hours'         => 'required|numeric|min:0.5|max:24',
            'half_day_hours'         => 'required|numeric|min:0.5|max:12',
            'half_day_checkin_after' => 'nullable|numeric|min:0|max:24',
            'flexible_checkin_from'  => 'required|date_format:H:i',
            'flexible_checkin_to'    => 'required|date_format:H:i',
        ]);

        $id = Str::slug($data['name']) ?: Str::uuid();

        if ($this->shiftService->exists($id)) {
            $id = $id . '-' . time();
        }

        $this->shiftService->add([
            'id'                     => $id,
            'name'                   => $data['name'],
            'start_time'             => $data['start_time'],
            'end_time'               => $data['end_time'],
            'full_day_hours'         => (float) $data['full_day_hours'],
            'half_day_hours'         => (float) $data['half_day_hours'],
            'half_day_checkin_after' => (float) $data['half_day_checkin_after'],
            'flexible_checkin_from'  => $data['flexible_checkin_from'],
            'flexible_checkin_to'    => $data['flexible_checkin_to'],
        ]);

        return redirect()->route('shifts.index')
            ->with('success', "Shift \"{$data['name']}\" added successfully.");
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'name'                   => 'required|string|max:100',
            'start_time'             => 'required|date_format:H:i',
            'end_time'               => 'required|date_format:H:i',
            'full_day_hours'         => 'required|numeric|min:0.5|max:24',
            'half_day_hours'         => 'required|numeric|min:0.5|max:12',
            'half_day_checkin_after' => 'nullable|numeric|min:0|max:24',
            'flexible_checkin_from'  => 'required|date_format:H:i',
            'flexible_checkin_to'    => 'required|date_format:H:i',
        ]);

        $this->shiftService->update($id, [
            'name'                   => $data['name'],
            'start_time'             => $data['start_time'],
            'end_time'               => $data['end_time'],
            'full_day_hours'         => (float) $data['full_day_hours'],
            'half_day_hours'         => (float) $data['half_day_hours'],
            'half_day_checkin_after' => (float) ($data['half_day_checkin_after'] ?? 12.0),
            'flexible_checkin_from'  => $data['flexible_checkin_from'],
            'flexible_checkin_to'    => $data['flexible_checkin_to'],
        ]);

        return redirect()->route('shifts.index')
            ->with('success', "Shift updated successfully.");
    }

    public function destroy(string $id)
    {
        if ($id === 'default') {
            return redirect()->route('shifts.index')
                ->with('error', 'The default shift cannot be deleted.');
        }
        $this->shiftService->delete($id);
        return redirect()->route('shifts.index')
            ->with('success', 'Shift deleted.');
    }
}
