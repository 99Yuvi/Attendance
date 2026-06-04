<x-layout title="Shifts — Attendance Calculator">
<x-slot:slot>

@php
function hoursToLabel(float $h): string {
    $hrs  = (int) floor($h);
    $mins = (int) round(($h - $hrs) * 60);
    return $mins > 0 ? "{$hrs}h {$mins}m" : "{$hrs}h";
}
function decimalToAmPm(float $h): string {
    $totalMins = (int) round($h * 60);
    $hrs  = intdiv($totalMins, 60) % 24;
    $mins = $totalMins % 60;
    $period = $hrs >= 12 ? 'PM' : 'AM';
    $h12    = $hrs > 12 ? $hrs - 12 : ($hrs === 0 ? 12 : $hrs);
    return sprintf('%d:%02d %s', $h12, $mins, $period);
}
function decimalToTimeInput(float $h): string {
    $totalMins = (int) round($h * 60);
    return sprintf('%02d:%02d', intdiv($totalMins, 60) % 24, $totalMins % 60);
}
@endphp

{{-- ── Header ── --}}
<div class="mb-6 flex items-start justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900">Shifts</h1>
        <p class="text-sm text-slate-500 mt-1">Define work timings and daily hour requirements for your team</p>
    </div>
    <button onclick="toggleAddForm()"
            class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-800 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition-colors shrink-0">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add Shift
    </button>
</div>

{{-- ── Add Form ── --}}
<div id="add-shift-form" class="hidden mb-5">
    <div class="bg-white border-2 border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-lg bg-purple-100 flex items-center justify-center shrink-0">
                    <i data-lucide="plus-circle" class="w-4 h-4 text-purple-600"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-900">New Shift</p>
                    <p class="text-xs text-slate-500 mt-0.5">Fill timing and hour requirements below</p>
                </div>
            </div>
            <button onclick="toggleAddForm()" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('shifts.store') }}" method="POST" class="p-6" id="add-shift-form-el">
            @csrf

            {{-- Name --}}
            <div class="space-y-1.5 mb-5">
                <label class="text-sm font-medium text-slate-700">Shift Name</label>
                <input type="text" name="name" required
                       placeholder="e.g. Morning (11 AM – 8 PM)"
                       class="w-full h-10 px-3 text-sm border border-slate-200 rounded-lg bg-white text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-400">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                {{-- Col 1: Shift timing --}}
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Shift Timing</p>
                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-slate-600">Start Time</label>
                        <input type="time" name="start_time" required value="08:30"
                               class="w-full h-9 px-3 text-sm border border-slate-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-slate-600">End Time</label>
                        <input type="time" name="end_time" required value="17:25"
                               class="w-full h-9 px-3 text-sm border border-slate-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                    </div>
                </div>

                {{-- Col 2: Flexible window --}}
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 space-y-3">
                    <div>
                        <p class="text-xs font-semibold text-blue-700 uppercase tracking-wide">Flexible Check-in</p>
                        <p class="text-xs text-blue-600 mt-0.5">Employee can arrive anytime within this window — all treated as on-time</p>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-blue-700">Earliest (= shift start)</label>
                        <input type="time" name="flexible_checkin_from" id="add-flex-from" required value="08:30"
                               class="w-full h-9 px-3 text-sm border border-blue-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <p class="text-xs text-blue-500">Auto-syncs with shift start time</p>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-blue-700">Latest on-time check-in</label>
                        <input type="time" name="flexible_checkin_to" required value="10:05"
                               class="w-full h-9 px-3 text-sm border border-blue-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <p class="text-xs text-blue-500">After this → Quarter Day (if 9h done)</p>
                    </div>
                </div>

                {{-- Col 3: Hour rules --}}
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Hour Requirements</p>

                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-slate-600">Full Day (h + m)</label>
                        <div class="flex gap-2">
                            <div class="relative flex-1">
                                <input type="number" name="full_day_hours_hh" min="0" max="23" required value="8"
                                       oninput="previewDuration('add')"
                                       class="w-full h-9 px-3 pr-7 text-sm border border-slate-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                                <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-slate-400">h</span>
                            </div>
                            <div class="relative flex-1">
                                <input type="number" name="full_day_hours_mm" min="0" max="59" required value="55"
                                       oninput="previewDuration('add')"
                                       class="w-full h-9 px-3 pr-7 text-sm border border-slate-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                                <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-slate-400">m</span>
                            </div>
                        </div>
                        <input type="hidden" name="full_day_hours" id="add-full-day-decimal" value="8.917">
                        <p class="text-xs text-slate-400" id="add-full-preview">= 8h 55m for a full day</p>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-slate-600">Half Day (h + m)</label>
                        <div class="flex gap-2">
                            <div class="relative flex-1">
                                <input type="number" name="half_day_hours_hh" min="0" max="23" required value="4"
                                       oninput="previewDuration('add')"
                                       class="w-full h-9 px-3 pr-7 text-sm border border-slate-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                                <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-slate-400">h</span>
                            </div>
                            <div class="relative flex-1">
                                <input type="number" name="half_day_hours_mm" min="0" max="59" required value="30"
                                       oninput="previewDuration('add')"
                                       class="w-full h-9 px-3 pr-7 text-sm border border-slate-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                                <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-slate-400">m</span>
                            </div>
                        </div>
                        <input type="hidden" name="half_day_hours" id="add-half-day-decimal" value="4.5">
                        <p class="text-xs text-slate-400" id="add-half-preview">= 4h 30m for a half day</p>
                    </div>

                    {{-- Hidden: kept for storage compatibility --}}
                    <input type="hidden" name="half_day_checkin_after" value="12.0">
                </div>
            </div>

            <div class="flex items-center gap-3 mt-5 pt-4 border-t border-slate-100">
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium px-5 py-2 rounded-lg transition-colors">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Save Shift
                </button>
                <button type="button" onclick="toggleAddForm()"
                        class="text-sm text-slate-500 hover:text-slate-700 px-3 py-2 rounded-lg hover:bg-slate-100 transition-colors">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── Shift Cards ── --}}
<div class="space-y-4">
    @forelse($shifts as $shift)
    @php
        $fullLabel = hoursToLabel($shift['full_day_hours']);
        $halfLabel = hoursToLabel($shift['half_day_hours']);
        $flexFrom  = $shift['flexible_checkin_from'] ?? $shift['start_time'];
        $flexTo    = $shift['flexible_checkin_to']   ?? '10:05';

        $fdTotalMins = (int) round($shift['full_day_hours'] * 60);
        $fdHH = intdiv($fdTotalMins, 60); $fdMM = $fdTotalMins % 60;

        $hdTotalMins = (int) round($shift['half_day_hours'] * 60);
        $hdHH = intdiv($hdTotalMins, 60); $hdMM = $hdTotalMins % 60;
    @endphp

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        {{-- Card top: name + actions --}}
        <div class="px-5 py-4 flex items-center gap-4 border-b border-slate-100">
            <div class="h-10 w-10 rounded-xl bg-purple-50 flex items-center justify-center shrink-0">
                <i data-lucide="clock" class="w-5 h-5 text-purple-500"></i>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <p class="text-base font-semibold text-slate-900">{{ $shift['name'] }}</p>
                    @if($shift['id'] === 'default')
                        <span class="text-xs bg-slate-100 text-slate-500 border border-slate-200 rounded-full px-2 py-0.5 font-medium">Default</span>
                    @endif
                </div>
                <p class="text-xs text-slate-400 mt-0.5">
                    Shift hours: {{ $shift['start_time'] }} – {{ $shift['end_time'] }}
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button onclick="toggleEditForm('edit-{{ $shift['id'] }}')"
                        class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 border border-slate-200 bg-white hover:bg-slate-50 rounded-lg px-3 py-1.5 transition-colors">
                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                    Edit
                </button>
                @if($shift['id'] !== 'default')
                <form action="{{ route('shifts.destroy', $shift['id']) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Delete this shift? Employees using it will fall back to default.')"
                            class="inline-flex items-center gap-1.5 text-xs font-medium text-red-600 border border-red-200 bg-red-50 hover:bg-red-100 rounded-lg px-3 py-1.5 transition-colors">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        Delete
                    </button>
                </form>
                @endif
            </div>
        </div>

        {{-- Card body: 2 info sections --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">

            {{-- Flexible window --}}
            <div class="px-5 py-4 flex items-start gap-3">
                <div class="h-8 w-8 rounded-lg bg-blue-50 flex items-center justify-center shrink-0 mt-0.5">
                    <i data-lucide="timer" class="w-4 h-4 text-blue-500"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Flexible Check-in Window</p>
                    <p class="text-sm font-semibold text-slate-800">{{ $flexFrom }} – {{ $flexTo }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">Arrive anytime within this window = on-time &nbsp;·&nbsp; After = Quarter Day</p>
                </div>
            </div>

            {{-- Daily hours --}}
            <div class="px-5 py-4 flex items-start gap-3">
                <div class="h-8 w-8 rounded-lg bg-amber-50 flex items-center justify-center shrink-0 mt-0.5">
                    <i data-lucide="hourglass" class="w-4 h-4 text-amber-500"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Hours Required</p>
                    <div class="flex items-center gap-4 mt-1">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $fullLabel }}</p>
                            <p class="text-xs text-slate-400">Full day · extra from 9h</p>
                        </div>
                        <div class="w-px h-8 bg-slate-200"></div>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $halfLabel }}</p>
                            <p class="text-xs text-slate-400">Half day minimum</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Inline edit form --}}
        <div id="edit-{{ $shift['id'] }}" class="hidden border-t border-slate-200 bg-slate-50/60">
            <form action="{{ route('shifts.update', $shift['id']) }}" method="POST"
                  class="p-5" id="edit-form-{{ $shift['id'] }}">
                @csrf @method('PUT')

                <div class="space-y-1.5 mb-5">
                    <label class="text-sm font-medium text-slate-700">Shift Name</label>
                    <input type="text" name="name" required value="{{ $shift['name'] }}"
                           class="w-full h-10 px-3 text-sm border border-slate-200 rounded-lg bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-400">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    <div class="bg-white border border-slate-200 rounded-xl p-4 space-y-3">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Shift Timing</p>
                        <div class="space-y-1.5">
                            <label class="text-xs font-medium text-slate-600">Start Time</label>
                            <input type="time" name="start_time" required value="{{ $shift['start_time'] }}"
                                   class="w-full h-9 px-3 text-sm border border-slate-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-medium text-slate-600">End Time</label>
                            <input type="time" name="end_time" required value="{{ $shift['end_time'] }}"
                                   class="w-full h-9 px-3 text-sm border border-slate-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 space-y-3">
                        <div>
                            <p class="text-xs font-semibold text-blue-700 uppercase tracking-wide">Flexible Check-in</p>
                            <p class="text-xs text-blue-600 mt-0.5">Arrive anytime in window = on-time</p>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-medium text-blue-700">Earliest</label>
                            <input type="time" name="flexible_checkin_from" required value="{{ $flexFrom }}"
                                   class="w-full h-9 px-3 text-sm border border-blue-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-medium text-blue-700">Latest on-time</label>
                            <input type="time" name="flexible_checkin_to" required value="{{ $flexTo }}"
                                   class="w-full h-9 px-3 text-sm border border-blue-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-xl p-4 space-y-3">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Hour Requirements</p>
                        <div class="space-y-1.5">
                            <label class="text-xs font-medium text-slate-600">Full Day (h + m)</label>
                            <div class="flex gap-2">
                                <div class="relative flex-1">
                                    <input type="number" name="full_day_hours_hh" min="0" max="23" required value="{{ $fdHH }}"
                                           oninput="previewDuration('edit-{{ $shift['id'] }}')"
                                           class="w-full h-9 px-3 pr-7 text-sm border border-slate-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                                    <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-slate-400">h</span>
                                </div>
                                <div class="relative flex-1">
                                    <input type="number" name="full_day_hours_mm" min="0" max="59" required value="{{ $fdMM }}"
                                           oninput="previewDuration('edit-{{ $shift['id'] }}')"
                                           class="w-full h-9 px-3 pr-7 text-sm border border-slate-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                                    <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-slate-400">m</span>
                                </div>
                            </div>
                            <input type="hidden" name="full_day_hours" id="edit-{{ $shift['id'] }}-full-day-decimal" value="{{ $shift['full_day_hours'] }}">
                            <p class="text-xs text-slate-400" id="edit-{{ $shift['id'] }}-full-preview">= {{ $fullLabel }} for full day</p>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-medium text-slate-600">Half Day (h + m)</label>
                            <div class="flex gap-2">
                                <div class="relative flex-1">
                                    <input type="number" name="half_day_hours_hh" min="0" max="23" required value="{{ $hdHH }}"
                                           oninput="previewDuration('edit-{{ $shift['id'] }}')"
                                           class="w-full h-9 px-3 pr-7 text-sm border border-slate-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                                    <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-slate-400">h</span>
                                </div>
                                <div class="relative flex-1">
                                    <input type="number" name="half_day_hours_mm" min="0" max="59" required value="{{ $hdMM }}"
                                           oninput="previewDuration('edit-{{ $shift['id'] }}')"
                                           class="w-full h-9 px-3 pr-7 text-sm border border-slate-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                                    <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-slate-400">m</span>
                                </div>
                            </div>
                            <input type="hidden" name="half_day_hours" id="edit-{{ $shift['id'] }}-half-day-decimal" value="{{ $shift['half_day_hours'] }}">
                            <p class="text-xs text-slate-400" id="edit-{{ $shift['id'] }}-half-preview">= {{ $halfLabel }} for half day</p>
                        </div>
                        {{-- Hidden: kept for storage compatibility --}}
                        <input type="hidden" name="half_day_checkin_after" value="{{ $shift['half_day_checkin_after'] ?? 12.0 }}">
                    </div>
                </div>

                <div class="flex items-center gap-3 mt-5 pt-4 border-t border-slate-200">
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium px-5 py-2 rounded-lg transition-colors">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        Update Shift
                    </button>
                    <button type="button" onclick="toggleEditForm('edit-{{ $shift['id'] }}')"
                            class="text-sm text-slate-500 hover:text-slate-700 px-3 py-2 rounded-lg hover:bg-slate-100 transition-colors">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
    @empty
    <div class="flex flex-col items-center justify-center py-16 text-center bg-white border border-slate-200 rounded-2xl">
        <div class="h-14 w-14 rounded-full bg-purple-50 flex items-center justify-center mb-4">
            <i data-lucide="clock" class="w-7 h-7 text-purple-400"></i>
        </div>
        <p class="text-base font-semibold text-slate-700">No shifts defined yet</p>
        <p class="text-xs text-slate-400 mt-1 mb-5 max-w-xs">Create your first shift to assign to employees</p>
        <button onclick="toggleAddForm()"
                class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add First Shift
        </button>
    </div>
    @endforelse
</div>

{{-- Info note — directly below cards, close proximity --}}
<div class="mt-4 flex items-start gap-3 rounded-xl bg-blue-50 border border-blue-200 p-4">
    <i data-lucide="info" class="w-4 h-4 text-blue-500 shrink-0 mt-0.5"></i>
    <div class="text-sm text-blue-700 space-y-1">
        <p><strong>Default shift</strong> applies to employees without a custom shift assigned.</p>
        <p class="text-xs text-blue-600">Flexible window = employee can arrive anytime within the range and it counts as on-time. Outside window = Late / Quarter Day.</p>
    </div>
</div>

<script>
function toggleAddForm() {
    const el = document.getElementById('add-shift-form');
    el.classList.toggle('hidden');
    if (!el.classList.contains('hidden')) {
        setTimeout(() => el.scrollIntoView({ behavior: 'smooth', block: 'start' }), 50);
    }
    lucide.createIcons();
}
function toggleEditForm(id) {
    document.getElementById(id).classList.toggle('hidden');
    lucide.createIcons();
}

function previewDuration(prefix) {
    const isAdd = prefix === 'add';
    function get(name) {
        const scope = isAdd
            ? document.getElementById('add-shift-form-el')
            : document.getElementById('edit-form-' + prefix.replace('edit-', ''));
        return scope ? parseInt(scope.querySelector(`[name="${name}"]`)?.value) || 0 : 0;
    }
    const fdHH = get('full_day_hours_hh'), fdMM = get('full_day_hours_mm');
    const hdHH = get('half_day_hours_hh'), hdMM = get('half_day_hours_mm');
    const fdDec = fdHH + fdMM / 60, hdDec = hdHH + hdMM / 60;
    const fdLbl = fdMM > 0 ? `${fdHH}h ${fdMM}m` : `${fdHH}h`;
    const hdLbl = hdMM > 0 ? `${hdHH}h ${hdMM}m` : `${hdHH}h`;

    if (isAdd) {
        document.getElementById('add-full-day-decimal').value = fdDec.toFixed(4);
        document.getElementById('add-half-day-decimal').value = hdDec.toFixed(4);
        document.getElementById('add-full-preview').textContent = `= ${fdLbl} for a full day`;
        document.getElementById('add-half-preview').textContent = `= ${hdLbl} for a half day`;
    } else {
        const id = prefix;
        document.getElementById(`${id}-full-day-decimal`).value = fdDec.toFixed(4);
        document.getElementById(`${id}-half-day-decimal`).value = hdDec.toFixed(4);
        document.getElementById(`${id}-full-preview`).textContent = `= ${fdLbl} for full day`;
        document.getElementById(`${id}-half-preview`).textContent = `= ${hdLbl} for half day`;
    }
}


// Auto-sync start_time → flexible_checkin_from in Add form
document.getElementById('add-shift-form-el')?.addEventListener('input', function(e) {
    if (e.target.name === 'start_time') {
        const flexFrom = document.getElementById('add-flex-from');
        if (flexFrom) flexFrom.value = e.target.value;
    }
});

// Sync hidden decimals before submit
document.getElementById('add-shift-form-el')?.addEventListener('submit', () => {
    previewDuration('add');
});
@foreach($shifts as $shift)
document.getElementById('edit-form-{{ $shift['id'] }}')?.addEventListener('submit', function() {
    previewDuration('edit-{{ $shift['id'] }}');
});
@endforeach
</script>

</x-slot:slot>
</x-layout>
