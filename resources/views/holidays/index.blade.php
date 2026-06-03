<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Holidays — Attendance Calculator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>* { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-slate-50 antialiased">

    {{-- ── Top bar ── --}}
    <header class="bg-white border-b border-slate-200 h-14 flex items-center px-6">
        <a href="{{ route('upload.form') }}"
           class="flex items-center gap-3 hover:opacity-75 transition-opacity group">
            <i data-lucide="arrow-left" class="w-4 h-4 text-slate-500"></i>
            <img src="/99isolutions.png" alt="99iSolutions" class="h-7 w-auto">
            <div class="w-px h-5 bg-slate-200"></div>
            <span class="font-semibold text-slate-800 text-base">Attendance Calculator</span>
        </a>
        <div class="ml-auto">
            <span class="text-sm text-slate-400">Holiday Management</span>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 md:px-6 py-8 space-y-6">

        {{-- ── Page header ── --}}
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Manage Calendar Events</h1>
            <p class="text-sm text-slate-500 mt-1">
                Add or remove company holidays and designate working Saturdays for accurate extra-hours calculation
            </p>
        </div>

        {{-- ── Flash messages ── --}}
        @if(session('success'))
            <div class="flex items-center gap-2.5 text-sm text-green-700 bg-green-50 border border-green-200 rounded-lg px-4 py-3">
                <i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="flex items-center gap-2.5 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-4 py-3">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- ── Add forms row ── --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Add Holiday --}}
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 rounded-lg bg-rose-50 flex items-center justify-center shrink-0">
                            <i data-lucide="calendar-x" class="w-4 h-4 text-rose-500"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">Add Holiday</h2>
                            <p class="text-xs text-slate-400 mt-0.5">All hours on this day count as extra</p>
                        </div>
                    </div>
                </div>
                <form action="{{ route('holidays.store') }}" method="POST" class="p-5 space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="holidayDate" class="text-sm font-medium text-slate-700">Date</label>
                        <input type="date" id="holidayDate" name="date" required
                               class="w-full h-9 px-3 text-sm border border-slate-200 rounded-md bg-white text-slate-900
                                      focus:outline-none focus:ring-2 focus:ring-slate-400 focus:border-transparent transition">
                    </div>
                    <div class="space-y-1.5">
                        <label for="holidayDescription" class="text-sm font-medium text-slate-700">
                            Description
                            <span class="text-slate-400 font-normal">(optional)</span>
                        </label>
                        <input type="text" id="holidayDescription" name="description"
                               placeholder="e.g. Diwali, Republic Day"
                               class="w-full h-9 px-3 text-sm border border-slate-200 rounded-md bg-white text-slate-900
                                      placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-400
                                      focus:border-transparent transition">
                    </div>
                    <button type="submit"
                            class="w-full h-9 bg-slate-700 hover:bg-slate-800 active:bg-slate-900 text-white text-sm
                                   font-medium rounded-md transition-colors flex items-center justify-center gap-2">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        Add Holiday
                    </button>
                </form>
            </div>

            {{-- Designate Working Saturday --}}
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 rounded-lg bg-green-50 flex items-center justify-center shrink-0">
                            <i data-lucide="briefcase" class="w-4 h-4 text-green-600"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">Designate Working Saturday</h2>
                            <p class="text-xs text-slate-400 mt-0.5">4th Saturday treated as a normal working day</p>
                        </div>
                    </div>
                </div>
                <form action="{{ route('working-saturdays.store') }}" method="POST" class="p-5 space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="saturdayDate" class="text-sm font-medium text-slate-700">Saturday Date</label>
                        <input type="date" id="saturdayDate" name="date" required
                               class="w-full h-9 px-3 text-sm border border-slate-200 rounded-md bg-white text-slate-900
                                      focus:outline-none focus:ring-2 focus:ring-slate-400 focus:border-transparent transition">
                    </div>
                    <div class="space-y-1.5">
                        <label for="saturdayDescription" class="text-sm font-medium text-slate-700">
                            Description
                            <span class="text-slate-400 font-normal">(optional)</span>
                        </label>
                        <input type="text" id="saturdayDescription" name="description"
                               placeholder="e.g. Quarterly Review Day"
                               class="w-full h-9 px-3 text-sm border border-slate-200 rounded-md bg-white text-slate-900
                                      placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-400
                                      focus:border-transparent transition">
                    </div>
                    <button type="submit"
                            class="w-full h-9 bg-slate-700 hover:bg-slate-800 active:bg-slate-900 text-white text-sm
                                   font-medium rounded-md transition-colors flex items-center justify-center gap-2">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        Add Working Saturday
                    </button>
                </form>
            </div>
        </div>

        {{-- ── Lists row ── --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Holidays list --}}
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Holidays</h3>
                    <span class="text-xs text-slate-500 bg-slate-100 rounded-md px-2 py-0.5 font-medium">
                        {{ count($holidays) }}
                    </span>
                </div>

                @if(count($holidays) > 0)
                    <div class="divide-y divide-slate-100">
                        @foreach($holidays as $holiday)
                            <div class="flex items-center justify-between px-5 py-3.5 hover:bg-slate-50 transition-colors">
                                <div class="min-w-0 flex-1 mr-3">
                                    <p class="text-sm font-medium text-slate-800">
                                        {{ \Carbon\Carbon::parse($holiday['date'])->format('D, d M Y') }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-0.5 truncate">
                                        {{ $holiday['description'] ?? 'No description' }}
                                    </p>
                                </div>
                                <form action="{{ route('holidays.destroy', $holiday['date']) }}" method="POST" class="shrink-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Remove this holiday?')"
                                            class="inline-flex items-center gap-1.5 text-xs text-red-600 border border-red-200 bg-red-50 hover:bg-red-100 rounded-md px-2.5 py-1.5 transition-colors">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        Remove
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-12 text-center">
                        <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center mb-3">
                            <i data-lucide="calendar" class="w-5 h-5 text-slate-400"></i>
                        </div>
                        <p class="text-sm font-medium text-slate-600">No holidays added yet</p>
                        <p class="text-xs text-slate-400 mt-1">Use the form above to add one</p>
                    </div>
                @endif
            </div>

            {{-- Working Saturdays list --}}
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Working Saturdays</h3>
                    <span class="text-xs text-slate-500 bg-slate-100 rounded-md px-2 py-0.5 font-medium">
                        {{ count($workingSaturdays) }}
                    </span>
                </div>

                @if(count($workingSaturdays) > 0)
                    <div class="divide-y divide-slate-100">
                        @foreach($workingSaturdays as $saturday)
                            <div class="flex items-center justify-between px-5 py-3.5 hover:bg-slate-50 transition-colors">
                                <div class="min-w-0 flex-1 mr-3">
                                    <p class="text-sm font-medium text-slate-800">
                                        {{ \Carbon\Carbon::parse($saturday['date'])->format('D, d M Y') }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-0.5 truncate">
                                        {{ $saturday['description'] ?? 'Working Saturday' }}
                                    </p>
                                </div>
                                <form action="{{ route('working-saturdays.destroy', $saturday['date']) }}" method="POST" class="shrink-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Remove this working Saturday?')"
                                            class="inline-flex items-center gap-1.5 text-xs text-red-600 border border-red-200 bg-red-50 hover:bg-red-100 rounded-md px-2.5 py-1.5 transition-colors">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        Remove
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-12 text-center">
                        <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center mb-3">
                            <i data-lucide="briefcase" class="w-5 h-5 text-slate-400"></i>
                        </div>
                        <p class="text-sm font-medium text-slate-600">No working Saturdays added yet</p>
                        <p class="text-xs text-slate-400 mt-1">Mark a Saturday as working using the form above</p>
                    </div>
                @endif
            </div>
        </div>

    </main>

    <footer class="text-center py-8 text-xs text-slate-400">
        <img src="/99isolutions.png" alt="99iSolutions" class="h-5 w-auto mx-auto mb-2 opacity-50">
        99iSolutions &nbsp;·&nbsp; Attendance Calculator
    </footer>

    <script>
        lucide.createIcons();

        document.addEventListener('DOMContentLoaded', function () {
            // Default holiday date to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('holidayDate').value = today;

            // Default Saturday date to next Saturday
            const d = new Date();
            const daysUntilSat = (6 - d.getDay() + 7) % 7 || 7;
            d.setDate(d.getDate() + daysUntilSat);
            document.getElementById('saturdayDate').value = d.toISOString().split('T')[0];
        });
    </script>
</body>
</html>
