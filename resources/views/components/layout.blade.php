<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Attendance Calculator' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background-color: #f8fafc;
            background-image:
                linear-gradient(rgba(148,163,184,.10) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148,163,184,.10) 1px, transparent 1px);
            background-size: 32px 32px;
        }
    </style>
</head>
<body class="min-h-screen antialiased">

{{-- ── Top nav ── --}}
<header class="bg-white/90 backdrop-blur border-b border-slate-200 h-14 flex items-center px-6 sticky top-0 z-20">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 hover:opacity-80 transition-opacity">
        <img src="{{ asset('99isolutions.png') }}" alt="99iSolutions" class="h-7 w-auto">
        <div class="w-px h-5 bg-slate-200"></div>
        <span class="font-semibold text-slate-800 text-base">Attendance Calculator</span>
    </a>

    <nav class="ml-auto flex items-center gap-0.5">
        @if(session('hr_authenticated'))
            @php
                $navItems = [
                    ['route' => 'dashboard',       'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
                    ['route' => 'employees.index', 'icon' => 'users',            'label' => 'Employees'],
                    ['route' => 'shifts.index',    'icon' => 'clock',            'label' => 'Shifts'],
                    ['route' => 'upload.form',     'icon' => 'upload',           'label' => 'Calculate'],
                ];
            @endphp
            @foreach($navItems as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="inline-flex items-center gap-1.5 text-sm px-3 py-1.5 rounded-md transition-colors
                          {{ $active
                             ? 'bg-slate-100 text-slate-900 font-medium'
                             : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                    <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">{{ $item['label'] }}</span>
                </a>
            @endforeach

            {{-- Logout --}}
            <div class="w-px h-5 bg-slate-200 mx-1"></div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-1.5 text-sm px-3 py-1.5 rounded-md text-slate-500 hover:text-red-600 hover:bg-red-50 transition-colors">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Logout</span>
                </button>
            </form>
        @else
            {{-- Public: only Calculate visible --}}
            <a href="{{ route('upload.form') }}"
               class="inline-flex items-center gap-1.5 text-sm px-3 py-1.5 rounded-md transition-colors
                      {{ request()->routeIs('upload.form') ? 'bg-slate-100 text-slate-900 font-medium' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                <i data-lucide="upload" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Calculate</span>
            </a>
            <div class="w-px h-5 bg-slate-200 mx-1"></div>
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-1.5 text-sm px-3 py-1.5 rounded-md text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition-colors">
                <i data-lucide="log-in" class="w-4 h-4"></i>
                <span class="hidden sm:inline">HR Login</span>
            </a>
        @endif
    </nav>
</header>

{{-- ── Page body ── --}}
<main class="max-w-6xl mx-auto px-4 md:px-6 py-8">

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="flex items-center gap-2.5 text-sm text-green-700 bg-green-50 border border-green-200 rounded-lg px-4 py-3 mb-6">
            <i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="flex items-center gap-2.5 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-4 py-3 mb-6">
            <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
            {{ session('error') }}
        </div>
    @endif

    {{ $slot }}
</main>

<footer class="text-center py-6 text-xs text-slate-400">
    <img src="{{ asset('99isolutions.png') }}" alt="" class="h-4 w-auto mx-auto mb-1.5 opacity-40">
    99iSolutions &nbsp;·&nbsp; Attendance Calculator
</footer>

<script>lucide.createIcons();</script>
</body>
</html>
