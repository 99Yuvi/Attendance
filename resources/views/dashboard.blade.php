<x-layout title="Dashboard — Attendance Calculator">
<x-slot:slot>

{{-- Page heading --}}
<div class="mb-8">
    <h1 class="text-2xl font-semibold text-slate-900">Dashboard</h1>
    <p class="text-sm text-slate-500 mt-1">Manage your HR configuration, then calculate attendance</p>
</div>

{{-- Stats row --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
    <a href="{{ route('employees.index') }}"
       class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm hover:shadow-md transition-shadow flex items-center gap-4 group">
        <div class="h-11 w-11 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
            <i data-lucide="users" class="w-5 h-5 text-blue-500"></i>
        </div>
        <div>
            <p class="text-2xl font-semibold text-slate-900">{{ $employeeCount }}</p>
            <p class="text-sm text-slate-500">Employees configured</p>
        </div>
        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-300 ml-auto group-hover:text-slate-500 transition-colors"></i>
    </a>

    <a href="{{ route('shifts.index') }}"
       class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm hover:shadow-md transition-shadow flex items-center gap-4 group">
        <div class="h-11 w-11 rounded-xl bg-purple-50 flex items-center justify-center shrink-0">
            <i data-lucide="clock" class="w-5 h-5 text-purple-500"></i>
        </div>
        <div>
            <p class="text-2xl font-semibold text-slate-900">{{ $shiftCount }}</p>
            <p class="text-sm text-slate-500">Shifts defined</p>
        </div>
        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-300 ml-auto group-hover:text-slate-500 transition-colors"></i>
    </a>
</div>

{{-- Setup checklist + Calculate --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

    {{-- Setup steps --}}
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-sm font-semibold text-slate-900">Setup Checklist</h2>
            <p class="text-xs text-slate-400 mt-0.5">Complete these steps before calculating</p>
        </div>
        <div class="divide-y divide-slate-100">
            @php
                $steps = [
                    [
                        'done'  => $shiftCount > 0,
                        'label' => 'Define work shifts',
                        'sub'   => 'Set timing and required hours per shift',
                        'route' => 'shifts.index',
                    ],
                    [
                        'done'  => $employeeCount > 0,
                        'label' => 'Add employees & configure rules',
                        'sub'   => 'Assign shifts, weekly offs, and special rules',
                        'route' => 'employees.index',
                    ],
                ];
            @endphp
            @foreach($steps as $i => $step)
            <a href="{{ route($step['route']) }}"
               class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50 transition-colors">
                <div class="h-8 w-8 rounded-full flex items-center justify-center shrink-0
                    {{ $step['done'] ? 'bg-green-100' : 'bg-slate-100' }}">
                    @if($step['done'])
                        <i data-lucide="check" class="w-4 h-4 text-green-600"></i>
                    @else
                        <span class="text-xs font-semibold text-slate-500">{{ $i + 1 }}</span>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-800">{{ $step['label'] }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $step['sub'] }}</p>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-300 shrink-0"></i>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Calculate card --}}
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-sm font-semibold text-slate-900">Calculate Attendance</h2>
            <p class="text-xs text-slate-400 mt-0.5">Upload Excel or EML files to get extra hours</p>
        </div>
        <div class="flex-1 flex flex-col items-center justify-center p-8 text-center">
            <div class="h-14 w-14 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                <i data-lucide="file-spreadsheet" class="w-7 h-7 text-slate-500"></i>
            </div>
            <p class="text-sm text-slate-600 mb-1">Employee rules are applied automatically</p>
            <p class="text-xs text-slate-400 mb-6">Supports .xlsx, .xls, .eml — multiple months per session</p>
            <a href="{{ route('upload.form') }}"
               class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium px-5 py-2.5 rounded-xl transition-colors">
                <i data-lucide="upload" class="w-4 h-4"></i>
                Go to Calculator
            </a>
        </div>
    </div>
</div>

{{-- How it works --}}
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
    <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-5">How It Works</p>
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        @foreach([
            ['icon' => 'settings',   'color' => 'bg-slate-100 text-slate-600',   'title' => 'Configure',      'sub' => 'Set shifts and employee rules'],
            ['icon' => 'upload',     'color' => 'bg-blue-50 text-blue-500',      'title' => 'Upload File',    'sub' => 'Excel or EML from your HR system'],
            ['icon' => 'cpu',        'color' => 'bg-purple-50 text-purple-500',  'title' => 'Auto Calculate', 'sub' => 'Rules applied per employee per date'],
            ['icon' => 'file-down',  'color' => 'bg-green-50 text-green-500',    'title' => 'Download PDF',   'sub' => 'Day-wise report with total extra hours'],
        ] as $step)
        <div class="flex items-start gap-3">
            <div class="h-9 w-9 rounded-lg {{ $step['color'] }} flex items-center justify-center shrink-0">
                <i data-lucide="{{ $step['icon'] }}" class="w-4 h-4"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-800">{{ $step['title'] }}</p>
                <p class="text-xs text-slate-400 mt-0.5">{{ $step['sub'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>

</x-slot:slot>
</x-layout>
