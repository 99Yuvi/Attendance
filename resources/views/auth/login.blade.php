<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Login — Attendance Calculator</title>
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
<body class="min-h-screen flex flex-col items-center justify-center p-4 antialiased">

    <div class="w-full max-w-[380px]">

        {{-- Logo --}}
        <div class="text-center mb-8">
            <img src="{{ asset('99isolutions.png') }}" alt="99iSolutions" class="h-10 w-auto mx-auto mb-3">
            <h1 class="text-xl font-semibold text-slate-900">HR Panel Login</h1>
            <p class="text-sm text-slate-500 mt-1">Attendance Calculator</p>
        </div>

        {{-- Info flash --}}
        @if(session('info'))
            <div class="flex items-center gap-2 text-sm text-blue-700 bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 mb-4">
                <i data-lucide="info" class="w-4 h-4 shrink-0"></i>
                {{ session('info') }}
            </div>
        @endif

        {{-- Error --}}
        @if($errors->has('credentials'))
            <div class="flex items-center gap-2 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-4 py-3 mb-4">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                {{ $errors->first('credentials') }}
            </div>
        @endif

        {{-- Login card --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div class="space-y-1.5">
                    <label for="username" class="text-sm font-medium text-slate-700">Username</label>
                    <div class="relative">
                        <i data-lucide="user" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                        <input type="text" id="username" name="username"
                               value="{{ old('username') }}"
                               placeholder="hr@99isolutions.com"
                               required autofocus
                               class="w-full h-11 pl-9 pr-3 text-sm border border-slate-200 rounded-lg bg-white text-slate-900
                                      placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-400 transition">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="text-sm font-medium text-slate-700">Password</label>
                    <div class="relative">
                        <i data-lucide="lock" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                        <input type="password" id="password" name="password"
                               placeholder="••••••••"
                               required
                               class="w-full h-11 pl-9 pr-10 text-sm border border-slate-200 rounded-lg bg-white text-slate-900
                                      placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-400 transition">
                        <button type="button" onclick="togglePassword()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                            <i data-lucide="eye" class="w-4 h-4" id="eye-icon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full h-11 bg-slate-700 hover:bg-slate-800 active:bg-slate-900 text-white text-sm font-semibold
                               rounded-lg transition-colors flex items-center justify-center gap-2">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    Sign In to HR Panel
                </button>
            </form>
        </div>

        {{-- Calculate link --}}
        <div class="text-center mt-5">
            <p class="text-xs text-slate-400 mb-2">Not HR? Just need to calculate attendance?</p>
            <a href="{{ route('upload.form') }}"
               class="inline-flex items-center gap-1.5 text-sm text-slate-600 hover:text-slate-900 transition-colors">
                <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                Go to Calculator
            </a>
        </div>
    </div>

    <footer class="mt-10 text-xs text-slate-400 text-center">
        99iSolutions &nbsp;·&nbsp; Attendance Calculator
    </footer>

    <script>
        lucide.createIcons();
        function togglePassword() {
            const pw  = document.getElementById('password');
            const ico = document.getElementById('eye-icon');
            if (pw.type === 'password') {
                pw.type = 'text';
                ico.setAttribute('data-lucide', 'eye-off');
            } else {
                pw.type = 'password';
                ico.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }
    </script>
</body>
</html>
