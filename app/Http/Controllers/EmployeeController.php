<?php

namespace App\Http\Controllers;

use App\Domain\Attendance\Services\EmployeeStorageService;
use App\Domain\Attendance\Services\ShiftStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    private EmployeeStorageService $employeeService;
    private ShiftStorageService    $shiftService;

    public function __construct(
        EmployeeStorageService $employeeService,
        ShiftStorageService    $shiftService
    ) {
        $this->employeeService = $employeeService;
        $this->shiftService    = $shiftService;
    }

    public function index()
    {
        $employees = $this->employeeService->getAll();
        $shifts    = $this->shiftService->getAll();
        return view('employees.index', compact('employees', 'shifts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $id = (string) Str::uuid();

        $this->employeeService->add([
            'id'         => $id,
            'name'       => trim($data['name']),
            'identifier' => strtolower(trim($data['name'])),
            'profiles'   => [],
        ]);

        return redirect()->route('employees.index')
            ->with('success', "Employee \"{$data['name']}\" added. Now configure their profile below.");
    }

    public function destroy(string $id)
    {
        $this->employeeService->delete($id);
        return redirect()->route('employees.index')
            ->with('success', 'Employee removed.');
    }

    // ── Profile management ────────────────────────────────────────────────────

    public function storeProfile(Request $request, string $employeeId)
    {
        $data = $request->validate([
            'shift_id'                => 'required|string',
            'effective_from'          => 'nullable|date',
            'effective_to'            => 'nullable|date|after_or_equal:effective_from',
            'weekly_offs'             => 'nullable|array',
            'weekly_offs.*'           => 'string|in:sunday,monday,tuesday,wednesday,thursday,friday,saturday',
            'fourth_week_extra_offs'  => 'nullable|array',
            'fourth_week_extra_offs.*'=> 'string|in:sunday,monday,tuesday,wednesday,thursday,friday,saturday',
            'working_day_overrides'   => 'nullable|array',
            'working_day_overrides.*' => 'string|in:sunday,monday,tuesday,wednesday,thursday,friday,saturday',
        ]);

        $profile = [
            'effective_from'         => $data['effective_from'] ?? null,
            'effective_to'           => $data['effective_to']   ?? null,
            'shift_id'               => $data['shift_id'],
            'weekly_offs'            => $data['weekly_offs']            ?? [],
            'fourth_week_extra_offs' => $data['fourth_week_extra_offs'] ?? [],
            'working_day_overrides'  => $data['working_day_overrides']  ?? [],
        ];

        $this->employeeService->addProfile($employeeId, $profile);

        return redirect()->route('employees.index')
            ->with('success', 'Profile added successfully.');
    }

    public function destroyProfile(string $employeeId, int $profileIndex)
    {
        $this->employeeService->deleteProfile($employeeId, $profileIndex);
        return redirect()->route('employees.index')
            ->with('success', 'Profile removed.');
    }
}
