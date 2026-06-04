<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Calculator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }

        /* Drop zone drag-over state */
        .drop-active {
            border-color: #334155 !important;
            background-color: #f8fafc !important;
        }
        .drop-active .drop-icon { color: #334155 !important; }

        /* Subtle grid background */
        body {
            background-color: #f8fafc;
            background-image:
                linear-gradient(rgba(148,163,184,0.12) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148,163,184,0.12) 1px, transparent 1px);
            background-size: 32px 32px;
        }
    </style>
</head>
<body class="min-h-screen antialiased">

    {{-- ── Top bar ── --}}
    <header class="bg-white/90 backdrop-blur border-b border-slate-200 h-14 flex items-center px-6 sticky top-0 z-20">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 hover:opacity-80 transition-opacity">
            <img src="{{ asset('99isolutions.png') }}" alt="99iSolutions" class="h-7 w-auto">
            <div class="w-px h-5 bg-slate-200"></div>
            <span class="font-semibold text-slate-800 text-base">Attendance Calculator</span>
        </a>
        <nav class="ml-auto flex items-center gap-0.5">
            @if(session('hr_authenticated'))
                @foreach([
                    ['route' => 'dashboard',       'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
                    ['route' => 'employees.index', 'icon' => 'users',            'label' => 'Employees'],
                    ['route' => 'shifts.index',    'icon' => 'clock',            'label' => 'Shifts'],
                    ['route' => 'upload.form',     'icon' => 'upload',           'label' => 'Calculate'],
                ] as $item)
                    <a href="{{ route($item['route']) }}"
                       class="inline-flex items-center gap-1.5 text-sm px-3 py-1.5 rounded-md transition-colors
                              {{ request()->routeIs($item['route']) ? 'bg-slate-100 text-slate-900 font-medium' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                        <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                        <span class="hidden sm:inline">{{ $item['label'] }}</span>
                    </a>
                @endforeach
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
                <span class="text-sm text-slate-500 px-3 py-1.5">
                    <i data-lucide="upload" class="w-4 h-4 inline mr-1"></i>
                    <span class="hidden sm:inline font-medium text-slate-700">Attendance Calculator</span>
                </span>
                <div class="w-px h-5 bg-slate-200 mx-1"></div>
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-1.5 text-sm px-3 py-1.5 rounded-md text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition-colors">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">HR Login</span>
                </a>
            @endif
        </nav>
    </header>

    {{-- ── Main layout ── --}}
    <main class="flex min-h-[calc(100vh-56px)]">

        {{-- Left spacer (decorative info panel on wide screens) --}}
        <div class="hidden lg:flex flex-col justify-center px-12 xl:px-20 flex-1 max-w-sm xl:max-w-md">
            <div class="space-y-6">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-3">How it works</p>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3.5">
                            <div class="h-7 w-7 rounded-lg bg-slate-800 text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">1</div>
                            <div>
                                <p class="text-sm font-medium text-slate-800">Upload attendance file</p>
                                <p class="text-xs text-slate-500 mt-0.5">Excel (.xlsx, .xls) or email report (.eml) from your HR system</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5">
                            <div class="h-7 w-7 rounded-lg bg-slate-800 text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">2</div>
                            <div>
                                <p class="text-sm font-medium text-slate-800">We calculate automatically</p>
                                <p class="text-xs text-slate-500 mt-0.5">Checks holidays, Sundays, 4th Saturdays, night shifts, STAY days</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5">
                            <div class="h-7 w-7 rounded-lg bg-slate-800 text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">3</div>
                            <div>
                                <p class="text-sm font-medium text-slate-800">Get detailed report</p>
                                <p class="text-xs text-slate-500 mt-0.5">Day-by-day breakdown with total extra hours — download as PDF</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-200 pt-5">
                    <p class="text-xs text-slate-400 mb-3 font-medium">Supported file formats</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <i data-lucide="table-2" class="w-3.5 h-3.5"></i> .xlsx / .xls
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200">
                            <i data-lucide="mail" class="w-3.5 h-3.5"></i> .eml
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1.5 rounded-md bg-slate-100 text-slate-600 border border-slate-200">
                            <i data-lucide="layers" class="w-3.5 h-3.5"></i> Multiple files
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Center upload card ── --}}
        <div class="flex flex-col items-center justify-center flex-1 p-6 lg:p-10">
            <div class="w-full max-w-[480px]">

                {{-- Heading --}}
                <div class="text-center mb-7">
                    <h1 class="text-2xl font-semibold text-slate-900">Upload Attendance Files</h1>
                    <p class="text-sm text-slate-500 mt-1.5">
                        Drop your files below and we'll do the rest
                    </p>
                </div>

                <form action="{{ route('upload.m_excel') }}" method="POST"
                      enctype="multipart/form-data" id="upload-form">
                    @csrf

                    <div class="bg-white border border-slate-200 rounded-2xl shadow-md overflow-hidden">

                        {{-- Drop zone -- bigger, more inviting --}}
                        <div class="p-5 pb-4">
                            <label for="attendance-files" id="drop-zone"
                                   class="flex flex-col items-center justify-center w-full h-36 sm:h-48 border-2 border-dashed border-slate-200 rounded-xl cursor-pointer transition-all hover:border-slate-400 hover:bg-slate-50/80 group">

                                {{-- Icon --}}
                                <div class="h-14 w-14 rounded-2xl bg-slate-100 group-hover:bg-slate-200 flex items-center justify-center mb-3 transition-colors drop-icon">
                                    <i data-lucide="upload-cloud" class="w-7 h-7 text-slate-500 drop-icon"></i>
                                </div>

                                <p id="file-label-primary" class="text-sm font-medium text-slate-700 text-center">
                                    Drop files here or <span class="text-slate-900 underline underline-offset-2 decoration-dotted">browse</span>
                                </p>
                                <p class="text-xs text-slate-400 mt-1.5">Excel or EML · Multiple files allowed</p>

                                <p class="text-xs text-slate-300 mt-3">.xlsx &nbsp;·&nbsp; .xls &nbsp;·&nbsp; .eml</p>
                            </label>
                            <input type="file" name="attendance_file[]" id="attendance-files"
                                   multiple accept=".xlsx,.xls,.eml" class="hidden">
                        </div>

                        {{-- Selected file list --}}
                        <div id="file-list" class="hidden px-5 pb-4 space-y-1.5"></div>

                        {{-- Validation errors --}}
                        @error('attendance_file.*')
                            <div class="mx-5 mb-4 flex items-start gap-2 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-3 py-2.5">
                                <i data-lucide="alert-circle" class="w-4 h-4 mt-0.5 shrink-0"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                        @error('file_error')
                            <div class="mx-5 mb-4 flex items-start gap-2 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-3 py-2.5">
                                <i data-lucide="alert-circle" class="w-4 h-4 mt-0.5 shrink-0"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror

                        <div id="inline-error"
                             class="hidden mx-5 mb-4 items-start gap-2 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-3 py-2.5">
                            <i data-lucide="alert-circle" class="w-4 h-4 mt-0.5 shrink-0"></i>
                            <span>Please select at least one file before submitting.</span>
                        </div>

                        {{-- ── Divider + Submit ── --}}
                        <div class="border-t border-slate-100 px-5 py-4 bg-slate-50/50">
                            <button type="submit"
                                    class="w-full h-11 bg-slate-700 hover:bg-slate-800 active:bg-slate-900 text-white text-sm font-semibold rounded-xl transition-colors flex items-center justify-center gap-2 shadow-sm">
                                <i data-lucide="calculator" class="w-4 h-4"></i>
                                Calculate Extra Hours
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Hints --}}
                <div class="flex items-center justify-center gap-4 mt-4 flex-wrap">
                    <p class="text-xs text-slate-400 flex items-center gap-1">
                        <i data-lucide="layers" class="w-3 h-3"></i>
                        Multiple months supported
                    </p>
                    <span class="text-slate-300">·</span>
                    <p class="text-xs text-slate-400 flex items-center gap-1">
                        <i data-lucide="shield-check" class="w-3 h-3"></i>
                        Employee rules applied automatically
                    </p>
                    <span class="text-slate-300">·</span>
                    <p class="text-xs text-slate-400 flex items-center gap-1">
                        <i data-lucide="file-down" class="w-3 h-3"></i>
                        PDF download available
                    </p>
                </div>

                {{-- Mobile-only: show "how it works" steps --}}
                <div class="lg:hidden mt-8 space-y-3">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest text-center">How it works</p>
                    <div class="grid grid-cols-1 xs:grid-cols-3 sm:grid-cols-3 gap-3">
                        @foreach([
                            ['1', 'Upload file', 'Excel or EML'],
                            ['2', 'Auto calculate', 'Holidays & shifts'],
                            ['3', 'Get report', 'PDF download'],
                        ] as [$n, $title, $sub])
                        <div class="text-center bg-white border border-slate-200 rounded-xl p-3">
                            <div class="h-6 w-6 rounded-md bg-slate-800 text-white flex items-center justify-center text-xs font-bold mx-auto mb-2">{{ $n }}</div>
                            <p class="text-xs font-medium text-slate-700">{{ $title }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $sub }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

        {{-- Right spacer for symmetry on very wide screens --}}
        <div class="hidden xl:block flex-1 max-w-sm xl:max-w-md"></div>

    </main>

    <script>
        lucide.createIcons();

        const fileInput    = document.getElementById('attendance-files');
        const dropZone     = document.getElementById('drop-zone');
        const fileList     = document.getElementById('file-list');
        const labelPrimary = document.getElementById('file-label-primary');
        const inlineError  = document.getElementById('inline-error');
        const form         = document.getElementById('upload-form');

        const EXT_ICONS = { xlsx: 'table-2', xls: 'table-2', eml: 'mail' };

        function formatSize(bytes) {
            if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / 1024 / 1024).toFixed(1) + ' MB';
        }

        function renderFiles(files) {
            inlineError.classList.add('hidden');
            inlineError.classList.remove('flex');

            if (!files || files.length === 0) {
                labelPrimary.innerHTML = 'Drop files here or <span class="text-slate-900 underline underline-offset-2 decoration-dotted">browse</span>';
                fileList.classList.add('hidden');
                fileList.innerHTML = '';
                return;
            }

            const count = files.length;
            labelPrimary.innerHTML =
                `<span class="font-semibold text-slate-900">${count} file${count > 1 ? 's' : ''} selected</span>`;

            fileList.classList.remove('hidden');
            fileList.innerHTML = '';

            Array.from(files).forEach(file => {
                const ext  = file.name.split('.').pop().toLowerCase();
                const icon = EXT_ICONS[ext] || 'file';
                const isEml = ext === 'eml';
                const colorClass = isEml
                    ? 'text-blue-500'
                    : 'text-emerald-500';

                const el = document.createElement('div');
                el.className = 'flex items-center gap-2.5 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg';
                el.innerHTML = `
                    <i data-lucide="${icon}" class="w-4 h-4 ${colorClass} shrink-0"></i>
                    <span class="text-sm text-slate-700 truncate flex-1">${file.name}</span>
                    <span class="text-xs text-slate-400 shrink-0 bg-white border border-slate-200 rounded px-1.5 py-0.5">${formatSize(file.size)}</span>
                `;
                fileList.appendChild(el);
            });

            lucide.createIcons();
        }

        fileInput.addEventListener('change', e => renderFiles(e.target.files));

        // Drag and drop
        dropZone.addEventListener('dragover', e => {
            e.preventDefault();
            dropZone.classList.add('drop-active');
        });
        dropZone.addEventListener('dragleave', e => {
            if (!dropZone.contains(e.relatedTarget)) {
                dropZone.classList.remove('drop-active');
            }
        });
        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.classList.remove('drop-active');
            const dataTransfer = new DataTransfer();
            Array.from(e.dataTransfer.files).forEach(f => dataTransfer.items.add(f));
            fileInput.files = dataTransfer.files;
            renderFiles(e.dataTransfer.files);
        });

        // Form validation
        form.addEventListener('submit', e => {
            if (fileInput.files.length === 0) {
                e.preventDefault();
                inlineError.classList.remove('hidden');
                inlineError.classList.add('flex');
                lucide.createIcons();
                dropZone.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    </script>
</body>
</html>
