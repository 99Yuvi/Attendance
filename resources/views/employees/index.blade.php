<x-layout title="Employees — Attendance Calculator">
<x-slot:slot>

@php
$days = [
    ['key'=>'sunday',    'short'=>'Sun', 'label'=>'Sunday'],
    ['key'=>'monday',    'short'=>'Mon', 'label'=>'Monday'],
    ['key'=>'tuesday',   'short'=>'Tue', 'label'=>'Tuesday'],
    ['key'=>'wednesday', 'short'=>'Wed', 'label'=>'Wednesday'],
    ['key'=>'thursday',  'short'=>'Thu', 'label'=>'Thursday'],
    ['key'=>'friday',    'short'=>'Fri', 'label'=>'Friday'],
    ['key'=>'saturday',  'short'=>'Sat', 'label'=>'Saturday'],
];
@endphp

{{-- ── Page header ── --}}
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
        <h1 class="text-xl sm:text-2xl font-semibold text-slate-900">Employees</h1>
        <p class="text-sm text-slate-500 mt-1">Add employees and configure their attendance rules</p>
    </div>
    <button onclick="openAddEmployee()"
            class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors self-start sm:self-auto shrink-0">
        <i data-lucide="user-plus" class="w-4 h-4"></i>
        Add Employee
    </button>
</div>

{{-- ── Employee list ── --}}
<div class="space-y-3" id="employee-list">
    @forelse($employees as $employee)
    @php
        $colors = ['bg-blue-50 text-blue-700','bg-purple-50 text-purple-700','bg-green-50 text-green-700','bg-amber-50 text-amber-700','bg-rose-50 text-rose-700','bg-teal-50 text-teal-700'];
        $col = $colors[ord($employee['name'][0]) % count($colors)];
        $initials = implode('', array_map(fn($w)=>strtoupper($w[0]), array_filter(explode(' ', $employee['name']))));
    @endphp
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

        {{-- Employee row --}}
        <div class="px-4 sm:px-5 py-4 flex items-center gap-3 sm:gap-4">
            <div class="h-9 w-9 sm:h-10 sm:w-10 rounded-full {{ $col }} flex items-center justify-center text-sm font-semibold shrink-0">
                {{ substr($initials,0,2) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-slate-900 truncate">{{ $employee['name'] }}</p>
                <p class="text-xs text-slate-400 mt-0.5">
                    @if(count($employee['profiles']) === 0)
                        <span class="text-amber-600">No rules — global defaults apply</span>
                    @else
                        {{ count($employee['profiles']) }} rule profile{{ count($employee['profiles'])!==1?'s':'' }} configured
                    @endif
                </p>
            </div>
            {{-- Actions: icon-only on mobile, text on sm+ --}}
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <button onclick="openWizard('{{ $employee['id'] }}', '{{ addslashes($employee['name']) }}')"
                        class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-700 border border-slate-200 bg-white hover:bg-slate-50 rounded-lg px-2.5 sm:px-3 py-1.5 transition-colors">
                    <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                    <span class="hidden sm:inline">Add Rule</span>
                </button>
                <button onclick="toggleProfiles('{{ $employee['id'] }}')"
                        class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 border border-slate-200 bg-white hover:bg-slate-50 rounded-lg px-2.5 sm:px-3 py-1.5 transition-colors">
                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                    <span class="hidden sm:inline">View Rules</span>
                </button>
                <form action="{{ route('employees.destroy', $employee['id']) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Remove {{ addslashes($employee['name']) }}?')"
                            class="inline-flex items-center gap-1.5 text-xs text-red-600 border border-red-200 bg-red-50 hover:bg-red-100 rounded-lg px-2.5 sm:px-3 py-1.5 transition-colors">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    </button>
                </form>
            </div>
        </div>

        {{-- Profiles list (hidden by default) --}}
        <div id="profiles-{{ $employee['id'] }}" class="hidden border-t border-slate-100">
            @forelse($employee['profiles'] as $pIdx => $profile)
            @php $sh = collect($shifts)->firstWhere('id', $profile['shift_id']); @endphp
            <div class="px-5 py-4 bg-slate-50 border-b border-slate-100 last:border-b-0">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex-1 min-w-0">

                        {{-- Date range --}}
                        <div class="flex items-center gap-2 mb-3">
                            <i data-lucide="calendar-range" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
                            <span class="text-xs font-medium text-slate-600">
                                @if(!$profile['effective_from'] && !$profile['effective_to'])
                                    Always active
                                @elseif(!$profile['effective_from'])
                                    Until {{ \Carbon\Carbon::parse($profile['effective_to'])->format('d M Y') }}
                                @elseif(!$profile['effective_to'])
                                    From {{ \Carbon\Carbon::parse($profile['effective_from'])->format('d M Y') }} — ongoing
                                @else
                                    {{ \Carbon\Carbon::parse($profile['effective_from'])->format('d M Y') }} → {{ \Carbon\Carbon::parse($profile['effective_to'])->format('d M Y') }}
                                @endif
                            </span>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            {{-- Shift --}}
                            <div class="inline-flex items-center gap-1.5 text-xs bg-purple-50 text-purple-700 border border-purple-200 rounded-lg px-2.5 py-1.5">
                                <i data-lucide="clock" class="w-3 h-3"></i>
                                {{ $sh['name'] ?? $profile['shift_id'] }}
                            </div>

                            {{-- Weekly offs --}}
                            @foreach($profile['weekly_offs'] ?? [] as $d)
                            <div class="inline-flex items-center gap-1 text-xs bg-red-50 text-red-600 border border-red-200 rounded-lg px-2.5 py-1.5">
                                <i data-lucide="x-circle" class="w-3 h-3"></i>
                                OFF: {{ ucfirst($d) }}
                            </div>
                            @endforeach

                            {{-- 4th week extra --}}
                            @foreach($profile['fourth_week_extra_offs'] ?? [] as $d)
                            <div class="inline-flex items-center gap-1 text-xs bg-orange-50 text-orange-600 border border-orange-200 rounded-lg px-2.5 py-1.5">
                                <i data-lucide="calendar-x" class="w-3 h-3"></i>
                                4th Wk OFF: {{ ucfirst($d) }}
                            </div>
                            @endforeach

                            {{-- Working overrides --}}
                            @foreach($profile['working_day_overrides'] ?? [] as $d)
                            <div class="inline-flex items-center gap-1 text-xs bg-green-50 text-green-600 border border-green-200 rounded-lg px-2.5 py-1.5">
                                <i data-lucide="check-circle" class="w-3 h-3"></i>
                                WORKING: {{ ucfirst($d) }}
                            </div>
                            @endforeach

                            @if(empty($profile['weekly_offs']) && empty($profile['fourth_week_extra_offs']) && empty($profile['working_day_overrides']))
                                <span class="text-xs text-slate-400">No day overrides — global defaults apply</span>
                            @endif
                        </div>
                    </div>
                    <form action="{{ route('employees.profiles.destroy', [$employee['id'], $pIdx]) }}" method="POST" class="shrink-0">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Remove this rule?')"
                                class="text-xs text-red-500 hover:text-red-700 border border-red-200 bg-white hover:bg-red-50 rounded-md px-2 py-1 transition-colors">
                            Remove
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="px-5 py-4 text-center">
                <p class="text-xs text-slate-400">No rules yet — click "Add Rule" to configure</p>
            </div>
            @endforelse
        </div>
    </div>
    @empty
    <div class="flex flex-col items-center justify-center py-16 text-center bg-white border border-slate-200 rounded-xl">
        <div class="h-14 w-14 rounded-full bg-blue-50 flex items-center justify-center mb-4">
            <i data-lucide="users" class="w-7 h-7 text-blue-400"></i>
        </div>
        <p class="text-base font-semibold text-slate-700">No employees yet</p>
        <p class="text-sm text-slate-400 mt-1 mb-5">Add an employee to start configuring attendance rules</p>
        <button onclick="openAddEmployee()"
                class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            Add First Employee
        </button>
    </div>
    @endforelse
</div>

{{-- ════════════════════════════════════════════
     ADD EMPLOYEE MODAL
════════════════════════════════════════════ --}}
<div id="add-employee-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" style="background:rgba(0,0,0,0.4);">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-base font-semibold text-slate-900">Add Employee</h2>
            <button onclick="closeAddEmployee()" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <form action="{{ route('employees.store') }}" method="POST">
            @csrf
            <div class="space-y-1.5 mb-5">
                <label class="text-sm font-medium text-slate-700">Employee Name</label>
                <input type="text" name="name" required autofocus
                       placeholder="e.g. Kailash Sahu"
                       class="w-full h-10 px-3 text-sm border border-slate-200 rounded-lg bg-white text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-400">
                <div class="flex items-start gap-2 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                    <i data-lucide="alert-triangle" class="w-3.5 h-3.5 text-amber-500 shrink-0 mt-0.5"></i>
                    <p class="text-xs text-amber-700 font-medium">Must match the name in Excel/EML file exactly (case-insensitive)</p>
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 h-10 bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium rounded-lg transition-colors">
                    Add Employee
                </button>
                <button type="button" onclick="closeAddEmployee()"
                        class="h-10 px-4 text-sm text-slate-600 border border-slate-200 hover:bg-slate-50 rounded-lg transition-colors">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ════════════════════════════════════════════
     RULE WIZARD OVERLAY
════════════════════════════════════════════ --}}
<div id="wizard-overlay" class="fixed inset-0 z-50 hidden items-center justify-center p-4" style="background:rgba(0,0,0,0.5);">
<div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl max-h-[90vh] overflow-y-auto">

    {{-- Wizard header --}}
    <div class="px-6 pt-6 pb-4 border-b border-slate-100">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-xs text-slate-400 mb-0.5">Configuring rules for</p>
                <h2 class="text-base font-semibold text-slate-900" id="wizard-employee-name">—</h2>
            </div>
            <button onclick="closeWizard()" class="text-slate-400 hover:text-slate-600 mt-0.5 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        {{-- Step indicators --}}
        <div class="flex items-center gap-0 mt-4">
            @foreach([['1','Date Range'],['2','Shift'],['3','Off Days'],['4','Review']] as $i => [$n, $label])
            <div class="flex items-center {{ $i < 3 ? 'flex-1' : '' }}">
                <div class="flex flex-col items-center">
                    <div id="step-dot-{{ $n }}"
                         class="h-7 w-7 rounded-full flex items-center justify-center text-xs font-semibold transition-all
                                {{ $n==='1' ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-400' }}">
                        {{ $n }}
                    </div>
                    <span id="step-label-{{ $n }}" class="text-xs mt-1 whitespace-nowrap
                          {{ $n==='1' ? 'text-slate-700 font-medium' : 'text-slate-400' }}">
                        {{ $label }}
                    </span>
                </div>
                @if($i < 3)
                <div id="step-line-{{ $n }}" class="flex-1 h-0.5 mb-4 mx-1 transition-all
                     {{ 'bg-slate-200' }}"></div>
                @endif
            </div>
            @endforeach
        </div>
    </div>

    <form id="wizard-form" method="POST" action="">
        @csrf

        {{-- ── STEP 1: Date Range ── --}}
        <div id="wizard-step-1" class="px-6 py-6">
            <div class="mb-5">
                <h3 class="text-sm font-semibold text-slate-900 mb-1">When does this rule apply?</h3>
                <p class="text-xs text-slate-500">Most employees have the same rule always. Only set a date range if the rule changed at some point.</p>
            </div>

            {{-- Always apply — DEFAULT ON --}}
            <label for="always-apply"
                   class="flex items-center gap-3 p-4 border-2 border-slate-800 bg-slate-50 rounded-xl cursor-pointer mb-4">
                <input type="checkbox" id="always-apply" onchange="toggleDateRange(this)"
                       checked
                       class="w-4 h-4 rounded border-slate-300 accent-slate-800 focus:ring-slate-400">
                <div>
                    <p class="text-sm font-semibold text-slate-900">Always apply <span class="text-xs font-normal text-slate-500 ml-1">(recommended for most employees)</span></p>
                    <p class="text-xs text-slate-500 mt-0.5">This rule will apply to all months — past, present and future</p>
                </div>
            </label>

            {{-- Date range — hidden by default --}}
            <div id="date-range-fields" class="opacity-40 pointer-events-none">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-3">Or set a specific date range</p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-slate-700">From Date</label>
                        <input type="date" name="effective_from" id="field-from"
                               class="w-full h-9 px-3 text-sm border border-slate-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                        <p class="text-xs text-slate-400">Rule starts from this date</p>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-slate-700">To Date</label>
                        <input type="date" name="effective_to" id="field-to"
                               class="w-full h-9 px-3 text-sm border border-slate-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                        <p class="text-xs text-slate-400">Leave blank = ongoing from start date</p>
                    </div>
                </div>
            </div>

            {{-- Warning: shown when date range is selected --}}
            <div id="date-warning" class="hidden mt-4 flex items-start gap-2 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2.5">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5"></i>
                <p class="text-xs text-amber-700">
                    <strong>Important:</strong> Rule will only apply to dates within this range.
                    Months outside this range will use global defaults (Sunday off, 4th Saturday off).
                </p>
            </div>

            <div class="mt-4 bg-blue-50 border border-blue-200 rounded-lg p-3">
                <p class="text-xs text-blue-700">
                    <strong>Use date range only when:</strong> Employee's shift or off-day rules changed at a specific date.
                    Example: Kailash moved to 11 AM shift from 1 Mar 2026 — add two profiles, one before and one from that date.
                </p>
            </div>
        </div>

        {{-- ── STEP 2: Shift ── --}}
        <div id="wizard-step-2" class="px-6 py-6 hidden">
            <div class="mb-5">
                <h3 class="text-sm font-semibold text-slate-900 mb-1">Which shift does this employee work?</h3>
                <p class="text-xs text-slate-500">Select the timing that applies during this period.</p>
            </div>

            <div class="space-y-3">
                @foreach($shifts as $i => $sh)
                <label class="flex items-start gap-3 p-4 border-2 rounded-xl cursor-pointer transition-all
                              {{ $i===0 ? 'border-slate-800 bg-slate-50' : 'border-slate-200 hover:border-slate-300' }}"
                       id="shift-card-{{ $sh['id'] }}"
                       onclick="selectShift('{{ $sh['id'] }}')">
                    <input type="radio" name="shift_id" value="{{ $sh['id'] }}"
                           {{ $i===0 ? 'checked' : '' }} class="mt-0.5 shrink-0 accent-slate-800">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-900">{{ $sh['name'] }}</p>
                        <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1.5">
                            <span class="text-xs text-slate-500">
                                <i data-lucide="log-in" class="w-3 h-3 inline mr-0.5"></i>
                                {{ $sh['start_time'] }} – {{ $sh['end_time'] }}
                            </span>
                            <span class="text-xs text-slate-500">
                                <i data-lucide="sun" class="w-3 h-3 inline mr-0.5"></i>
                                Full day: <strong>{{ $sh['full_day_hours'] }}h</strong>
                            </span>
                            <span class="text-xs text-slate-500">
                                <i data-lucide="sun-dim" class="w-3 h-3 inline mr-0.5"></i>
                                Half day: <strong>{{ $sh['half_day_hours'] }}h</strong>
                            </span>
                        </div>
                    </div>
                </label>
                @endforeach
            </div>

            @if(count($shifts) === 0)
            <div class="text-center py-8">
                <p class="text-sm text-slate-500 mb-3">No shifts defined yet</p>
                <a href="{{ route('shifts.index') }}" class="text-sm text-slate-700 underline">Go to Shifts page to add one →</a>
            </div>
            @endif
        </div>

        {{-- ── STEP 3: Off Days ── --}}
        <div id="wizard-step-3" class="px-6 py-6 hidden">
            <div class="mb-5">
                <h3 class="text-sm font-semibold text-slate-900 mb-1">Configure day-off rules</h3>
                <p class="text-xs text-slate-500">Click each day to set its status for this employee.</p>
            </div>

            {{-- Day state selector --}}
            <div class="space-y-5">

                {{-- Weekly Off --}}
                <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                    <div class="flex items-center gap-2 mb-1">
                        <i data-lucide="x-circle" class="w-4 h-4 text-red-500"></i>
                        <p class="text-sm font-semibold text-red-700">Weekly Off Days</p>
                    </div>
                    <p class="text-xs text-red-600 mb-3">Employee does NOT come on these days. If they do, all hours count as extra.</p>
                    <div class="grid grid-cols-7 gap-1.5">
                        @foreach($days as $d)
                        <label class="flex flex-col items-center gap-1 cursor-pointer">
                            <input type="checkbox" name="weekly_offs[]" value="{{ $d['key'] }}"
                                   class="peer hidden">
                            <span class="w-full text-center py-2 rounded-lg text-xs font-medium border-2 transition-all cursor-pointer
                                         border-red-200 text-red-400 bg-white
                                         peer-checked:bg-red-500 peer-checked:text-white peer-checked:border-red-500">
                                {{ $d['short'] }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- 4th Week Extra Off --}}
                <div class="bg-orange-50 border border-orange-200 rounded-xl p-4">
                    <div class="flex items-center gap-2 mb-1">
                        <i data-lucide="calendar-x" class="w-4 h-4 text-orange-500"></i>
                        <p class="text-sm font-semibold text-orange-700">4th Week Extra Off</p>
                    </div>
                    <p class="text-xs text-orange-600 mb-3">These days are ALSO off in the 4th week (e.g. Friday off for Vanshika in 4th week).</p>
                    <div class="grid grid-cols-7 gap-1.5">
                        @foreach($days as $d)
                        <label class="flex flex-col items-center gap-1 cursor-pointer">
                            <input type="checkbox" name="fourth_week_extra_offs[]" value="{{ $d['key'] }}"
                                   class="peer hidden">
                            <span class="w-full text-center py-2 rounded-lg text-xs font-medium border-2 transition-all cursor-pointer
                                         border-orange-200 text-orange-400 bg-white
                                         peer-checked:bg-orange-500 peer-checked:text-white peer-checked:border-orange-500">
                                {{ $d['short'] }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Working Override --}}
                <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                    <div class="flex items-center gap-2 mb-1">
                        <i data-lucide="check-circle" class="w-4 h-4 text-green-600"></i>
                        <p class="text-sm font-semibold text-green-700">Working Day Override</p>
                    </div>
                    <p class="text-xs text-green-700 mb-3">These days ARE working days for this employee, even if globally off (e.g. Sunday is working for Vanshika).</p>
                    <div class="grid grid-cols-7 gap-1.5">
                        @foreach($days as $d)
                        <label class="flex flex-col items-center gap-1 cursor-pointer">
                            <input type="checkbox" name="working_day_overrides[]" value="{{ $d['key'] }}"
                                   class="peer hidden">
                            <span class="w-full text-center py-2 rounded-lg text-xs font-medium border-2 transition-all cursor-pointer
                                         border-green-200 text-green-500 bg-white
                                         peer-checked:bg-green-500 peer-checked:text-white peer-checked:border-green-500">
                                {{ $d['short'] }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- ── STEP 4: Review ── --}}
        <div id="wizard-step-4" class="px-6 py-6 hidden">
            <div class="mb-5">
                <h3 class="text-sm font-semibold text-slate-900 mb-1">Review & Save</h3>
                <p class="text-xs text-slate-500">Confirm the rule configuration before saving.</p>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-xl divide-y divide-slate-200">
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-xs text-slate-500">Employee</span>
                    <span class="text-sm font-medium text-slate-800" id="review-name">—</span>
                </div>
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-xs text-slate-500">Effective Period</span>
                    <span class="text-sm font-medium text-slate-800" id="review-period">—</span>
                </div>
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-xs text-slate-500">Shift</span>
                    <span class="text-sm font-medium text-slate-800" id="review-shift">—</span>
                </div>
                <div class="px-4 py-3">
                    <span class="text-xs text-slate-500 block mb-2">Weekly Off Days</span>
                    <div id="review-offs" class="flex flex-wrap gap-1.5">
                        <span class="text-xs text-slate-400">None</span>
                    </div>
                </div>
                <div class="px-4 py-3">
                    <span class="text-xs text-slate-500 block mb-2">4th Week Extra Off</span>
                    <div id="review-4th" class="flex flex-wrap gap-1.5">
                        <span class="text-xs text-slate-400">None</span>
                    </div>
                </div>
                <div class="px-4 py-3">
                    <span class="text-xs text-slate-500 block mb-2">Working Day Overrides</span>
                    <div id="review-working" class="flex flex-wrap gap-1.5">
                        <span class="text-xs text-slate-400">None</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Wizard Footer ── --}}
        <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between gap-3">
            <button type="button" id="btn-back" onclick="wizardBack()"
                    class="hidden text-sm text-slate-500 hover:text-slate-700 px-4 py-2 rounded-lg hover:bg-slate-100 transition-colors">
                ← Back
            </button>
            <div class="flex-1"></div>
            <button type="button" id="btn-cancel" onclick="closeWizard()"
                    class="text-sm text-slate-500 hover:text-slate-700 px-4 py-2 rounded-lg hover:bg-slate-100 transition-colors">
                Cancel
            </button>
            <button type="button" id="btn-next" onclick="wizardNext()"
                    class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium px-5 py-2 rounded-lg transition-colors">
                Next <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
            <button type="submit" id="btn-save" class="hidden inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition-colors">
                <i data-lucide="save" class="w-4 h-4"></i>
                Save Rule
            </button>
        </div>
    </form>
</div>
</div>

{{-- Shifts data for JS --}}
<script>
const SHIFTS = @json($shifts);
const DAYS   = @json($days);

let currentStep     = 1;
let wizardEmployeeId = '';
let wizardEmployeeName = '';

// ── Modal: Add Employee ────────────────────────────────────────────────
function openAddEmployee() {
    const el = document.getElementById('add-employee-modal');
    el.classList.remove('hidden');
    el.classList.add('flex');
    setTimeout(() => el.querySelector('input[name=name]').focus(), 100);
}
function closeAddEmployee() {
    const el = document.getElementById('add-employee-modal');
    el.classList.add('hidden');
    el.classList.remove('flex');
}

// ── View profiles toggle ───────────────────────────────────────────────
function toggleProfiles(id) {
    document.getElementById('profiles-' + id).classList.toggle('hidden');
}

// ── Wizard ─────────────────────────────────────────────────────────────
function openWizard(empId, empName) {
    wizardEmployeeId   = empId;
    wizardEmployeeName = empName;
    currentStep        = 1;

    document.getElementById('wizard-employee-name').textContent = empName;
    document.getElementById('wizard-form').action =
        '{{ route('employees.profiles.store', ['employeeId' => '__EMP_ID__']) }}'.replace('__EMP_ID__', empId);

    // Reset form — default to "Always apply" checked
    document.getElementById('wizard-form').reset();
    const alwaysCb = document.getElementById('always-apply');
    alwaysCb.checked = true;
    document.getElementById('date-range-fields').classList.add('opacity-40', 'pointer-events-none');
    document.getElementById('date-warning').classList.add('hidden');
    document.getElementById('date-warning').classList.remove('flex');
    document.getElementById('field-from').value = '';
    document.getElementById('field-to').value   = '';

    // Show step 1, hide others
    goToStep(1);

    const overlay = document.getElementById('wizard-overlay');
    overlay.classList.remove('hidden');
    overlay.classList.add('flex');
    lucide.createIcons();
}

function closeWizard() {
    const overlay = document.getElementById('wizard-overlay');
    overlay.classList.add('hidden');
    overlay.classList.remove('flex');
    currentStep = 1;
}

function goToStep(n) {
    [1,2,3,4].forEach(i => {
        const step  = document.getElementById('wizard-step-' + i);
        const dot   = document.getElementById('step-dot-' + i);
        const label = document.getElementById('step-label-' + i);
        const line  = document.getElementById('step-line-' + i);

        step.classList.add('hidden');

        if (i < n) {
            // Completed
            dot.className   = 'h-7 w-7 rounded-full flex items-center justify-center text-xs font-semibold transition-all bg-green-500 text-white';
            dot.textContent = '✓';
            label.className = 'text-xs mt-1 whitespace-nowrap text-green-600 font-medium';
            if (line) line.className = 'flex-1 h-0.5 mb-4 mx-1 transition-all bg-green-400';
        } else if (i === n) {
            // Active
            dot.className   = 'h-7 w-7 rounded-full flex items-center justify-center text-xs font-semibold transition-all bg-slate-800 text-white';
            dot.textContent = i;
            label.className = 'text-xs mt-1 whitespace-nowrap text-slate-700 font-medium';
            if (line) line.className = 'flex-1 h-0.5 mb-4 mx-1 transition-all bg-slate-200';
        } else {
            // Future
            dot.className   = 'h-7 w-7 rounded-full flex items-center justify-center text-xs font-semibold transition-all bg-slate-100 text-slate-400';
            dot.textContent = i;
            label.className = 'text-xs mt-1 whitespace-nowrap text-slate-400';
            if (line) line.className = 'flex-1 h-0.5 mb-4 mx-1 transition-all bg-slate-200';
        }
    });

    document.getElementById('wizard-step-' + n).classList.remove('hidden');

    // Footer buttons
    document.getElementById('btn-back').classList.toggle('hidden', n === 1);
    document.getElementById('btn-next').classList.toggle('hidden', n === 4);
    document.getElementById('btn-save').classList.toggle('hidden', n !== 4);

    currentStep = n;
    lucide.createIcons();
}

function wizardNext() {
    if (currentStep >= 4) return;

    // ── Step validation before proceeding ──────────────────────────────
    if (currentStep === 1) {
        const alwaysApply = document.getElementById('always-apply').checked;
        if (!alwaysApply) {
            const from = document.getElementById('field-from').value;
            if (!from) {
                showStepError(1, 'Please enter a "From Date" or check "Always apply".');
                return;
            }
        }
        clearStepError(1);
    }

    if (currentStep === 2) {
        const shiftSelected = document.querySelector('[name="shift_id"]:checked');
        if (!shiftSelected) {
            showStepError(2, 'Please select a shift before continuing.');
            return;
        }
        clearStepError(2);
    }

    if (currentStep === 3) buildReview();
    goToStep(currentStep + 1);
    if (currentStep === 4) buildReview();
}

function showStepError(step, message) {
    const errId = 'step-error-' + step;
    let el = document.getElementById(errId);
    if (!el) {
        el = document.createElement('div');
        el.id = errId;
        el.className = 'flex items-center gap-2 mt-4 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-3 py-2.5';
        // Insert at bottom of current step div
        document.getElementById('wizard-step-' + step).appendChild(el);
    }
    el.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg><span>${message}</span>`;
    el.classList.remove('hidden');
    // Shake the Next button
    const btn = document.getElementById('btn-next');
    btn.classList.add('opacity-60');
    setTimeout(() => btn.classList.remove('opacity-60'), 400);
}

function clearStepError(step) {
    const el = document.getElementById('step-error-' + step);
    if (el) el.classList.add('hidden');
}

function wizardBack() {
    if (currentStep > 1) goToStep(currentStep - 1);
}

// Step 1 helper — "Always apply" is checked by default
function toggleDateRange(cb) {
    const fields  = document.getElementById('date-range-fields');
    const warning = document.getElementById('date-warning');
    if (cb.checked) {
        // Always apply: disable date fields, clear values
        fields.classList.add('opacity-40', 'pointer-events-none');
        document.getElementById('field-from').value = '';
        document.getElementById('field-to').value   = '';
        warning.classList.add('hidden');
        warning.classList.remove('flex');
    } else {
        // Date range: enable fields, show warning
        fields.classList.remove('opacity-40', 'pointer-events-none');
        warning.classList.remove('hidden');
        warning.classList.add('flex');
        lucide.createIcons();
    }
}

// Step 2 helper
function selectShift(id) {
    Object.values(SHIFTS).forEach(sh => {
        const card = document.getElementById('shift-card-' + sh.id);
        if (!card) return;
        if (sh.id === id) {
            card.classList.replace('border-slate-200', 'border-slate-800');
            card.classList.add('bg-slate-50');
            card.querySelector('input[type=radio]').checked = true;
        } else {
            card.classList.replace('border-slate-800', 'border-slate-200');
            card.classList.remove('bg-slate-50');
        }
    });
}

// Step 4: Build review
function buildReview() {
    const form  = document.getElementById('wizard-form');
    const from  = form.querySelector('[name=effective_from]')?.value;
    const to    = form.querySelector('[name=effective_to]')?.value;
    const shiftId = form.querySelector('[name=shift_id]:checked')?.value;

    // Period
    let period = 'Always';
    if (from && to)  period = from + ' → ' + to;
    else if (from)   period = 'From ' + from + ' (ongoing)';
    else if (to)     period = 'Until ' + to;
    document.getElementById('review-name').textContent   = wizardEmployeeName;
    document.getElementById('review-period').textContent = period;
    document.getElementById('review-shift').textContent  =
        SHIFTS[shiftId]?.name ?? shiftId ?? '—';

    function renderBadges(containerId, inputs, color) {
        const el  = document.getElementById(containerId);
        const checked = Array.from(inputs).filter(i => i.checked).map(i => i.value);
        if (checked.length === 0) {
            el.innerHTML = '<span class="text-xs text-slate-400">None</span>';
        } else {
            el.innerHTML = checked.map(d =>
                `<span class="inline-flex items-center text-xs font-medium px-2 py-0.5 rounded-full border ${color}">${d.charAt(0).toUpperCase()+d.slice(1)}</span>`
            ).join('');
        }
    }

    renderBadges('review-offs',    form.querySelectorAll('[name="weekly_offs[]"]'),            'bg-red-50 text-red-600 border-red-200');
    renderBadges('review-4th',     form.querySelectorAll('[name="fourth_week_extra_offs[]"]'), 'bg-orange-50 text-orange-600 border-orange-200');
    renderBadges('review-working', form.querySelectorAll('[name="working_day_overrides[]"]'),  'bg-green-50 text-green-600 border-green-200');
}

// Close overlay on backdrop click
document.getElementById('wizard-overlay').addEventListener('click', function(e) {
    if (e.target === this) closeWizard();
});
document.getElementById('add-employee-modal').addEventListener('click', function(e) {
    if (e.target === this) closeAddEmployee();
});
</script>

</x-slot:slot>
</x-layout>
