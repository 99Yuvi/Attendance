{{-- resources/views/attendance/m_result.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            header { position: static !important; }
            body { background: white !important; }
        }
    </style>
</head>

<body class="min-h-screen bg-slate-50 antialiased">

    {{-- ──────────────────────────────────────────────
         Helper: convert record → simple view-object
    ────────────────────────────────────────────── --}}
    @php
        $viewRecord = function ($rec) {
            $tc = app(\App\Infrastructure\Utilities\TimeConverter::class);
            return (object) [
                'date'         => $rec->date,
                'in_time'      => $tc->decimalToTime($rec->inTimeHours),
                'out_time'     => $tc->decimalToTime($rec->outTimeHours),
                'worked_hours' => $rec->workedHours->toHoursMinutes(),
                'extra_hours'  => $rec->extraHours->toHoursMinutes(),
                'status'       => $rec->status,
                'is_holiday'   => $rec->isHoliday,
            ];
        };

        // Badge classes: [bg, text, border]
        // Fixed: Quarter (Completed) — correct spelling
        // Added: Working Saturday, Weekly Off (dynamic), 4th Week Off (dynamic)
        $statusMap = [
            'Full Day'              => ['bg-slate-50',   'text-slate-600',   'border-slate-200'],
            'Half Day (Completed)'  => ['bg-green-50',   'text-green-700',   'border-green-200'],
            'Half Day (Incomplete)' => ['bg-red-50',     'text-red-700',     'border-red-200'],
            'Half Day (Late)'       => ['bg-amber-50',   'text-amber-700',   'border-amber-200'],
            'Quarter (Completed)'   => ['bg-blue-50',    'text-blue-700',    'border-blue-200'],
            'Too Short'             => ['bg-rose-50',    'text-rose-700',    'border-rose-200'],
            'Holiday'               => ['bg-purple-50',  'text-purple-700',  'border-purple-200'],
            'Holiday (Sunday)'      => ['bg-orange-50',  'text-orange-700',  'border-orange-200'],
            'Holiday (4th Sat)'     => ['bg-violet-50',  'text-violet-700',  'border-violet-200'],
            'Night Shift'           => ['bg-indigo-50',  'text-indigo-700',  'border-indigo-200'],
            'Overnight (STAY)'      => ['bg-teal-50',    'text-teal-700',    'border-teal-200'],
            'Working Saturday'      => ['bg-slate-50',   'text-slate-600',   'border-slate-200'],
            'Leave'                 => ['bg-rose-50',    'text-rose-600',    'border-rose-200'],
        ];
        $defaultStatus = ['bg-slate-50', 'text-slate-500', 'border-slate-200'];

        // For dynamic "Weekly Off (X)" statuses from employee profile rules
        $weeklyOffClass   = ['bg-purple-50',  'text-purple-700',  'border-purple-200'];
        $fourthWeekClass  = ['bg-violet-50',  'text-violet-700',  'border-violet-200'];

        $resolveStatus = function (string $status) use ($statusMap, $defaultStatus, $weeklyOffClass, $fourthWeekClass): array {
            if (isset($statusMap[$status])) return $statusMap[$status];
            if (str_starts_with($status, 'Weekly Off (4th Week'))  return $fourthWeekClass;
            if (str_starts_with($status, 'Weekly Off'))            return $weeklyOffClass;
            return $defaultStatus;
        };

        // Subtle row tints for scannability
        $rowTints = [
            'Half Day (Completed)'  => 'bg-green-50/60',
            'Half Day (Incomplete)' => 'bg-red-50/60',
            'Half Day (Late)'       => 'bg-amber-50/60',
            'Quarter (Completed)'   => 'bg-blue-50/60',
            'Too Short'             => 'bg-rose-50/60',
            'Holiday'               => 'bg-purple-50/60',
            'Holiday (Sunday)'      => 'bg-orange-50/60',
            'Holiday (4th Sat)'     => 'bg-violet-50/60',
            'Night Shift'           => 'bg-indigo-50/60',
            'Overnight (STAY)'      => 'bg-teal-50/60',
            'Leave'                 => 'bg-rose-50/60',
        ];

        $resolveRowTint = function (string $status) use ($rowTints): string {
            if (isset($rowTints[$status])) return $rowTints[$status];
            if (str_starts_with($status, 'Weekly Off (4th Week'))  return 'bg-violet-50/60';
            if (str_starts_with($status, 'Weekly Off'))            return 'bg-purple-50/60';
            return '';
        };

        // Human-friendly status labels
        $statusLabels = [
            'Holiday (Sunday)'    => 'Sunday (Extra)',
            'Holiday (4th Sat)'   => '4th Sat (Extra)',
            'Quarter (Completed)' => 'Quarter Day',
        ];
    @endphp

    {{-- ── Sticky top bar ── --}}
    <header class="sticky top-0 z-20 bg-white border-b border-slate-200 h-14 flex items-center px-3 sm:px-6 gap-2 sm:gap-3 shadow-sm no-print">
        <a href="{{ url()->previous() }}"
           class="inline-flex items-center gap-1.5 text-sm text-slate-600 border border-slate-200 rounded-md px-2.5 sm:px-3 py-1.5 hover:bg-slate-50 transition-colors shrink-0">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span class="hidden sm:inline">Back</span>
        </a>

        <div class="flex items-center gap-2 sm:gap-3 min-w-0 flex-1">
            <img src="{{ asset('99isolutions.png') }}" alt="99iSolutions" class="h-6 sm:h-7 w-auto shrink-0">
            <div class="w-px h-5 bg-slate-200 shrink-0 hidden sm:block"></div>
            <span class="font-semibold text-slate-800 text-sm sm:text-base truncate">Attendance Report</span>
        </div>

        <div class="shrink-0">
            <a href="{{ route('attendance.download.pdf') }}"
               class="inline-flex items-center gap-1.5 text-sm bg-slate-700 hover:bg-slate-800 text-white rounded-md px-2.5 sm:px-3 py-1.5 transition-colors">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Download PDF</span>
            </a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 md:px-6 py-8 space-y-6">

        {{-- Partial file errors --}}
        @if(!empty($partialErrors))
        <div class="bg-amber-50 border border-amber-200 rounded-xl px-5 py-4">
            <div class="flex items-start gap-2.5">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5"></i>
                <div>
                    <p class="text-sm font-semibold text-amber-800">Some files could not be processed</p>
                    <ul class="mt-1 space-y-0.5">
                        @foreach($partialErrors as $err)
                            <li class="text-xs text-amber-700">{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        {{-- ── Summary card ── --}}
        <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wide mb-1">
                        Total Extra Hours — All Files Combined
                    </p>
                    @php
                        preg_match('/(\d+) hrs (\d+) mins/', $overallTotalExtra, $ot);
                        $otH = (int)($ot[1] ?? 0); $otM = (int)($ot[2] ?? 0);
                        $otDisplay = $otH > 0 ? "{$otH}h " . str_pad($otM,2,'0',STR_PAD_LEFT) . "m" : "{$otM}m";
                    @endphp
                    <p class="text-2xl sm:text-3xl font-bold text-green-700">{{ $otDisplay }}</p>
                </div>
                <div class="h-10 w-10 sm:h-12 sm:w-12 rounded-xl bg-green-50 flex items-center justify-center shrink-0">
                    <i data-lucide="trending-up" class="w-5 h-5 sm:w-6 sm:h-6 text-green-600"></i>
                </div>
            </div>

            @if (!empty($dataByMonth) && isset($dataByMonth[0]))
            <div class="flex flex-wrap items-center gap-x-8 gap-y-3 mt-5 pt-5 border-t border-slate-100">
                <div>
                    <p class="text-xs text-slate-400">Employee</p>
                    <p class="text-sm font-medium text-slate-800 mt-0.5">{{ $dataByMonth[0]['name'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Department</p>
                    <p class="text-sm font-medium text-slate-800 mt-0.5">{{ $dataByMonth[0]['dept'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Months Processed</p>
                    <p class="text-sm font-medium text-slate-800 mt-0.5">{{ count($dataByMonth) }}</p>
                </div>
            </div>
            @endif
        </div>

        {{-- ── Applied Rules Card ── --}}
        @php
            // Collect unique rule profiles across all months
            $rulesByPeriod = [];
            $noProfileFound = false;

            foreach ($dataByMonth as $monthData) {
                if (!isset($monthData['applied_rules'])) continue;
                $r = $monthData['applied_rules'];

                if (!$r['profile_found']) { $noProfileFound = true; continue; }

                // Group months that share the same effective_from + effective_to
                $key = ($r['effective_from'] ?? 'always') . '|' . ($r['effective_to'] ?? 'ongoing');
                if (!isset($rulesByPeriod[$key])) {
                    $rulesByPeriod[$key] = array_merge($r, ['months' => []]);
                }
                $rulesByPeriod[$key]['months'][] = $monthData['month'];
            }
        @endphp

        @if(!empty($rulesByPeriod) || $noProfileFound)
        <div class="space-y-3">

            @if($noProfileFound)
            <div class="flex items-start gap-2.5 bg-amber-50 border border-amber-200 rounded-xl px-4 py-3.5">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5"></i>
                <p class="text-sm text-amber-700">
                    No profile configured for <strong>{{ $dataByMonth[0]['name'] ?? '' }}</strong> —
                    global defaults applied for some months (Sunday off, 4th Saturday off, 8h 55m full day).
                    <a href="{{ route('employees.index') }}" class="underline font-medium">Configure profile →</a>
                </p>
            </div>
            @endif

            @foreach($rulesByPeriod as $rules)
            @php
                $fdH = (int)floor($rules['full_day_hours']);
                $fdM = (int)round(($rules['full_day_hours'] - $fdH) * 60);
                $hdH = (int)floor($rules['half_day_hours']);
                $hdM = (int)round(($rules['half_day_hours'] - $hdH) * 60);
            @endphp
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

                {{-- Header --}}
                <div class="px-5 py-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between gap-3 flex-wrap">
                    <div class="flex items-center gap-2">
                        <i data-lucide="shield-check" class="w-4 h-4 text-green-500 shrink-0"></i>
                        <p class="text-xs font-semibold text-slate-700 uppercase tracking-wide">Rules Applied</p>
                        {{-- Months this rule covered --}}
                        <div class="flex flex-wrap gap-1 ml-1">
                            @foreach($rules['months'] as $m)
                                <span class="text-xs bg-slate-200 text-slate-600 rounded-full px-2 py-0.5 font-medium">{{ $m }}</span>
                            @endforeach
                        </div>
                    </div>

                    {{-- Effective period --}}
                    <span class="text-xs font-medium px-2.5 py-1 rounded-full border
                        {{ $rules['profile_active'] ? 'bg-green-50 text-green-700 border-green-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                        @if(!$rules['effective_from'] && !$rules['effective_to'])
                            Always active
                        @elseif(!$rules['effective_from'])
                            Until {{ $rules['effective_to'] }}
                        @elseif(!$rules['effective_to'])
                            From {{ $rules['effective_from'] }} — ongoing
                        @else
                            {{ $rules['effective_from'] }} → {{ $rules['effective_to'] }}
                        @endif
                    </span>
                </div>

                {{-- Rule details --}}
                <div class="px-5 py-4 grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div>
                        <p class="text-xs text-slate-400 mb-1">Shift</p>
                        <p class="text-sm font-medium text-slate-800">{{ $rules['shift_name'] }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 mb-1">Flexible Window</p>
                        <p class="text-sm font-medium text-slate-800">{{ $rules['flexible_window'] }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 mb-1">Full Day / Half Day</p>
                        <p class="text-sm font-medium text-slate-800">
                            {{ $fdH }}h{{ $fdM > 0 ? " {$fdM}m" : '' }} &nbsp;/&nbsp; {{ $hdH }}h{{ $hdM > 0 ? " {$hdM}m" : '' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 mb-1">Weekly Off</p>
                        @if(!empty($rules['weekly_offs']))
                            <div class="flex flex-wrap gap-1">
                                @foreach($rules['weekly_offs'] as $d)
                                    <span class="text-xs bg-red-50 text-red-600 border border-red-200 rounded px-1.5 py-0.5 font-medium">{{ ucfirst($d) }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-slate-400">Sunday only (global)</p>
                        @endif
                    </div>
                </div>

                @if(!empty($rules['fourth_week_extra_offs']) || !empty($rules['working_day_overrides']))
                <div class="px-5 pb-4 pt-1 flex flex-wrap gap-x-8 gap-y-3 border-t border-slate-100">
                    @if(!empty($rules['fourth_week_extra_offs']))
                    <div>
                        <p class="text-xs text-slate-400 mb-1.5">4th Week Extra Off</p>
                        <div class="flex flex-wrap gap-1">
                            @foreach($rules['fourth_week_extra_offs'] as $d)
                                <span class="text-xs bg-orange-50 text-orange-600 border border-orange-200 rounded px-1.5 py-0.5 font-medium">{{ ucfirst($d) }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @if(!empty($rules['working_day_overrides']))
                    <div>
                        <p class="text-xs text-slate-400 mb-1.5">Working Day Override</p>
                        <div class="flex flex-wrap gap-1">
                            @foreach($rules['working_day_overrides'] as $d)
                                <span class="text-xs bg-green-50 text-green-600 border border-green-200 rounded px-1.5 py-0.5 font-medium">{{ ucfirst($d) }} ✓</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                @endif
            </div>
            @endforeach

        </div>
        @endif

        {{-- ── Legend (collapsible) ── --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <button onclick="document.getElementById('legend-body').classList.toggle('hidden'); this.querySelector('[data-lucide]').setAttribute('data-lucide', document.getElementById('legend-body').classList.contains('hidden') ? 'chevron-down' : 'chevron-up'); lucide.createIcons();"
                    class="w-full px-5 py-3.5 flex items-center justify-between text-left hover:bg-slate-50 transition-colors">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Status Legend</p>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i>
            </button>
            <div id="legend-body" class="hidden px-5 pb-4 border-t border-slate-100 pt-3">
                <div class="flex flex-wrap gap-2">
                    @foreach([
                        ['Full Day',                      'bg-slate-50',  'text-slate-600',  'border-slate-200'],
                        ['Half Day (Completed)',           'bg-green-50',  'text-green-700',  'border-green-200'],
                        ['Half Day (Incomplete)',          'bg-red-50',    'text-red-700',    'border-red-200'],
                        ['Quarter Day (late, full hours)', 'bg-blue-50',   'text-blue-700',   'border-blue-200'],
                        ['Holiday / Sunday',               'bg-purple-50', 'text-purple-700', 'border-purple-200'],
                        ['Weekly Off',                     'bg-purple-50', 'text-purple-700', 'border-purple-200'],
                        ['4th Saturday / 4th Week',        'bg-violet-50', 'text-violet-700', 'border-violet-200'],
                        ['Night Shift',                    'bg-indigo-50', 'text-indigo-700', 'border-indigo-200'],
                        ['Overnight (STAY)',               'bg-teal-50',   'text-teal-700',   'border-teal-200'],
                        ['Too Short',                      'bg-rose-50',   'text-rose-700',   'border-rose-200'],
                        ['Leave / Absent',                 'bg-rose-50',   'text-rose-600',   'border-rose-200'],
                    ] as [$label, $bg, $text, $border])
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium border {{ $bg }} {{ $text }} {{ $border }}">
                            {{ $label }}
                        </span>
                    @endforeach
                </div>
                <p class="text-xs text-slate-400 mt-3">
                    Quarter days are for reference only — <span class="font-medium">not</span> included in total extra hours.
                </p>
            </div>
        </div>

        {{-- ── Per-month sections ── --}}
        @foreach ($dataByMonth as $data)
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

            {{-- Month header --}}
            @php
                $leaveCount   = collect($data['results'])->filter(fn($r) => $r->status === 'Leave')->count();
                $workingCount = collect($data['results'])->filter(fn($r) => $r->status !== 'Leave')->count();
            @endphp
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">{{ $data['month'] }}</h2>
                        <p class="text-xs text-slate-400 mt-0.5">
                            {{ $data['name'] }} &nbsp;·&nbsp; {{ $data['dept'] }}
                        </p>
                        <div class="flex items-center gap-3 mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs text-slate-500 bg-slate-100 rounded px-1.5 py-0.5">
                                <i data-lucide="calendar-check" class="w-3 h-3"></i>
                                {{ $workingCount }} present
                            </span>
                            @if($leaveCount > 0)
                            <span class="inline-flex items-center gap-1 text-xs text-rose-600 bg-rose-50 border border-rose-200 rounded px-1.5 py-0.5">
                                <i data-lucide="calendar-x" class="w-3 h-3"></i>
                                {{ $leaveCount }} absent
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="text-right shrink-0">
                    <p class="text-xs text-slate-400">Extra Hours</p>
                    @php
                        preg_match('/(\d+) hrs (\d+) mins/', $data['total_extra_hours'], $mex);
                        $mxH = (int)($mex[1] ?? 0); $mxM = (int)($mex[2] ?? 0);
                        $mxDisplay = $mxH > 0
                            ? "{$mxH}h " . str_pad($mxM, 2, '0', STR_PAD_LEFT) . "m"
                            : "{$mxM}m";
                    @endphp
                    <p class="text-lg font-semibold text-green-700 mt-0.5">{{ $mxDisplay }}</p>
                </div>
            </div>

            {{-- Attendance table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="text-left text-xs font-medium text-slate-500 px-3 sm:px-4 py-3">Date</th>
                            <th class="text-left text-xs font-medium text-slate-500 px-3 sm:px-4 py-3 hidden sm:table-cell">Check In</th>
                            <th class="text-left text-xs font-medium text-slate-500 px-3 sm:px-4 py-3 hidden sm:table-cell">Check Out</th>
                            <th class="text-left text-xs font-medium text-slate-500 px-3 sm:px-4 py-3 hidden md:table-cell">Worked</th>
                            <th class="text-left text-xs font-medium text-slate-500 px-3 sm:px-4 py-3">Extra</th>
                            <th class="text-left text-xs font-medium text-slate-500 px-3 sm:px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($data['results'] as $rec)
                        @php
                            $row      = $viewRecord($rec);
                            $sClasses = $resolveStatus($row->status);
                            $rowTint  = $resolveRowTint($row->status);
                            $label    = $statusLabels[$row->status] ?? $row->status;
                            $isLeave  = $row->status === 'Leave';

                            // Parse extra hours
                            preg_match('/(\d+) hrs (\d+) mins/', $row->extra_hours, $em);
                            $extraH   = (int)($em[1] ?? 0);
                            $extraM   = (int)($em[2] ?? 0);
                            $hasExtra = $extraH > 0 || $extraM > 0;
                            $extraDisplay = $extraH > 0
                                ? "{$extraH}h " . str_pad($extraM, 2, '0', STR_PAD_LEFT) . "m"
                                : "{$extraM}m";

                            // Compact worked hours: "09 hrs 02 mins" → "9h 02m"
                            $workedCompact = '';
                            if (!$isLeave) {
                                preg_match('/(\d+) hrs (\d+) mins/', $row->worked_hours, $wm);
                                $wH = (int)($wm[1] ?? 0);
                                $wM = (int)($wm[2] ?? 0);
                                $workedCompact = $wH > 0
                                    ? "{$wH}h " . str_pad($wM, 2, '0', STR_PAD_LEFT) . "m"
                                    : "{$wM}m";
                            }
                        @endphp
                        <tr class="{{ $rowTint }} hover:brightness-95 transition-all">
                            <td class="px-3 sm:px-4 py-3 font-medium text-slate-800 text-xs sm:text-sm whitespace-nowrap">{{ $row->date }}</td>
                            <td class="px-3 sm:px-4 py-3 text-slate-500 text-xs sm:text-sm whitespace-nowrap hidden sm:table-cell">
                                {{ $isLeave ? '—' : $row->in_time }}
                            </td>
                            <td class="px-3 sm:px-4 py-3 text-slate-500 text-xs sm:text-sm whitespace-nowrap hidden sm:table-cell">
                                {{ $isLeave ? '—' : $row->out_time }}
                            </td>
                            <td class="px-3 sm:px-4 py-3 text-slate-600 text-xs sm:text-sm whitespace-nowrap hidden md:table-cell">
                                {{ $isLeave ? '—' : $workedCompact }}
                            </td>
                            <td class="px-3 sm:px-4 py-3 whitespace-nowrap">
                                @if($isLeave)
                                    <span class="text-slate-300 text-xs sm:text-sm">—</span>
                                @elseif($hasExtra)
                                    <span class="text-xs sm:text-sm font-semibold text-green-700">+{{ $extraDisplay }}</span>
                                @else
                                    <span class="text-slate-300 text-xs sm:text-sm">—</span>
                                @endif
                            </td>
                            <td class="px-3 sm:px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-1.5 sm:px-2 py-0.5 rounded-md text-xs font-medium border
                                    {{ $sClasses[0] }} {{ $sClasses[1] }} {{ $sClasses[2] }}">
                                    {{ $label }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endforeach

    </main>

    <footer class="text-center py-8 text-xs text-slate-400 no-print">
        <img src="{{ asset('99isolutions.png') }}" alt="99iSolutions" class="h-5 w-auto mx-auto mb-2 opacity-50">
        99iSolutions &nbsp;·&nbsp; Attendance Calculator
    </footer>

    <script>lucide.createIcons();</script>
</body>
</html>
