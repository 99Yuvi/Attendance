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
        $statusMap = [
            'Full Day'              => ['bg-slate-50',   'text-slate-600',   'border-slate-200'],
            'Half Day (Completed)'  => ['bg-green-50',   'text-green-700',   'border-green-200'],
            'Half Day (Incomplete)' => ['bg-red-50',     'text-red-700',     'border-red-200'],
            'Half Day (Late)'       => ['bg-amber-50',   'text-amber-700',   'border-amber-200'],
            'Quartor (Completed)'   => ['bg-blue-50',    'text-blue-700',    'border-blue-200'],
            'Too Short'             => ['bg-rose-50',    'text-rose-700',    'border-rose-200'],
            'Holiday'               => ['bg-purple-50',  'text-purple-700',  'border-purple-200'],
            'Holiday (Sunday)'      => ['bg-orange-50',  'text-orange-700',  'border-orange-200'],
            'Holiday (4th Sat)'     => ['bg-violet-50',  'text-violet-700',  'border-violet-200'],
            'Night Shift'           => ['bg-indigo-50',  'text-indigo-700',  'border-indigo-200'],
            'Overnight (STAY)'      => ['bg-teal-50',    'text-teal-700',    'border-teal-200'],
        ];
        $defaultStatus = ['bg-slate-50', 'text-slate-500', 'border-slate-200'];

        // Subtle row tints for scannability
        $rowTints = [
            'Half Day (Completed)'  => 'bg-green-50',
            'Half Day (Incomplete)' => 'bg-red-50',
            'Half Day (Late)'       => 'bg-amber-50',
            'Quartor (Completed)'   => 'bg-blue-50',
            'Too Short'             => 'bg-rose-50',
            'Holiday'               => 'bg-purple-50',
            'Holiday (Sunday)'      => 'bg-orange-50',
            'Holiday (4th Sat)'     => 'bg-violet-50',
            'Night Shift'           => 'bg-indigo-50',
            'Overnight (STAY)'      => 'bg-teal-50',
        ];

        // Human-friendly status labels
        $statusLabels = [
            'Holiday (Sunday)' => 'Sunday (Extra)',
            'Holiday (4th Sat)' => '4th Sat (Extra)',
            'Quartor (Completed)' => 'Quarter Day',
        ];
    @endphp

    {{-- ── Sticky top bar ── --}}
    <header class="sticky top-0 z-20 bg-white border-b border-slate-200 h-14 flex items-center px-6 gap-3 shadow-sm no-print">
        <a href="{{ url()->previous() }}"
           class="inline-flex items-center gap-1.5 text-sm text-slate-600 border border-slate-200 rounded-md px-3 py-1.5 hover:bg-slate-50 transition-colors shrink-0">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back
        </a>

        <div class="flex items-center gap-3 min-w-0">
            <img src="/99isolutions.png" alt="99iSolutions" class="h-7 w-auto shrink-0">
            <div class="w-px h-5 bg-slate-200 shrink-0"></div>
            <span class="font-semibold text-slate-800 text-base truncate">Attendance Report</span>
        </div>

        <div class="ml-auto shrink-0">
            <a href="{{ route('attendance.download.pdf') }}"
               class="inline-flex items-center gap-1.5 text-sm bg-slate-700 hover:bg-slate-800 text-white rounded-md px-3 py-1.5 transition-colors">
                <i data-lucide="download" class="w-4 h-4"></i>
                Download PDF
            </a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 md:px-6 py-8 space-y-6">

        {{-- ── Summary card ── --}}
        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wide mb-1">
                        Total Extra Hours — All Files Combined
                    </p>
                    <p class="text-3xl font-semibold text-slate-900">{{ $overallTotalExtra }}</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-green-50 flex items-center justify-center shrink-0">
                    <i data-lucide="trending-up" class="w-6 h-6 text-green-600"></i>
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

        {{-- ── Legend ── --}}
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-400 uppercase tracking-wide mb-3">Status Legend</p>
            <div class="flex flex-wrap gap-2">
                @foreach([
                    ['Half Day (Completed)',  'bg-green-50',  'text-green-700',  'border-green-200'],
                    ['Half Day (Incomplete)', 'bg-red-50',    'text-red-700',    'border-red-200'],
                    ['Half Day (Late)',        'bg-amber-50',  'text-amber-700',  'border-amber-200'],
                    ['Quarter Day',           'bg-blue-50',   'text-blue-700',   'border-blue-200'],
                    ['Holiday / Sunday',      'bg-purple-50', 'text-purple-700', 'border-purple-200'],
                    ['4th Saturday',          'bg-violet-50', 'text-violet-700', 'border-violet-200'],
                    ['Night Shift',           'bg-indigo-50', 'text-indigo-700', 'border-indigo-200'],
                    ['Overnight (STAY)',      'bg-teal-50',   'text-teal-700',   'border-teal-200'],
                    ['Too Short',             'bg-rose-50',   'text-rose-700',   'border-rose-200'],
                ] as [$label, $bg, $text, $border])
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium border {{ $bg }} {{ $text }} {{ $border }}">
                        {{ $label }}
                    </span>
                @endforeach
            </div>
            <p class="text-xs text-slate-400 mt-3">
                Quarter days are shown for reference only and are <span class="font-medium">not</span> included in the total extra hours.
            </p>
        </div>

        {{-- ── Per-month sections ── --}}
        @foreach ($dataByMonth as $data)
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

            {{-- Month header --}}
            <div class="px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs text-slate-400">Month</p>
                    <h2 class="text-base font-semibold text-slate-900 mt-0.5">{{ $data['month'] }}</h2>
                    <p class="text-sm text-slate-500 mt-0.5">{{ $data['name'] }} &nbsp;·&nbsp; {{ $data['dept'] }}</p>
                </div>
                <div class="text-right shrink-0">
                    <p class="text-xs text-slate-400">Extra Hours</p>
                    <p class="text-lg font-semibold text-slate-900 mt-0.5">{{ $data['total_extra_hours'] }}</p>
                </div>
            </div>

            {{-- Attendance table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="text-left text-xs font-medium text-slate-500 px-4 py-3 whitespace-nowrap">Date</th>
                            <th class="text-left text-xs font-medium text-slate-500 px-4 py-3 whitespace-nowrap">Check In</th>
                            <th class="text-left text-xs font-medium text-slate-500 px-4 py-3 whitespace-nowrap">Check Out</th>
                            <th class="text-left text-xs font-medium text-slate-500 px-4 py-3 whitespace-nowrap">Worked</th>
                            <th class="text-left text-xs font-medium text-slate-500 px-4 py-3 whitespace-nowrap">Extra</th>
                            <th class="text-left text-xs font-medium text-slate-500 px-4 py-3 whitespace-nowrap">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($data['results'] as $rec)
                        @php
                            $row       = $viewRecord($rec);
                            $sClasses  = $statusMap[$row->status] ?? $defaultStatus;
                            $rowTint   = $rowTints[$row->status] ?? '';
                            $label     = $statusLabels[$row->status] ?? $row->status;

                            // Detect non-zero extra hours
                            $extraStripped = preg_replace('/[^0-9]/', '', $row->extra_hours);
                            $hasExtra      = (int)$extraStripped > 0;
                        @endphp
                        <tr class="{{ $rowTint }} hover:brightness-95 transition-all">
                            <td class="px-4 py-3 font-medium text-slate-800 whitespace-nowrap">{{ $row->date }}</td>
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">
                                {{ $row->in_time }}
                                @if(str_starts_with($row->in_time, '02:30 PM'))
                                    <span class="text-xs text-slate-400">(default)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $row->out_time }}</td>
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $row->worked_hours }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($hasExtra)
                                    <span class="font-semibold text-green-700">{{ $row->extra_hours }}</span>
                                @else
                                    <span class="text-slate-300">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium border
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
        <img src="/99isolutions.png" alt="99iSolutions" class="h-5 w-auto mx-auto mb-2 opacity-50">
        99iSolutions &nbsp;·&nbsp; Attendance Calculator
    </footer>

    <script>lucide.createIcons();</script>
</body>
</html>
