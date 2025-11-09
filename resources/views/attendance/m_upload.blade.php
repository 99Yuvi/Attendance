<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance File Upload</title>
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Load Lucide Icons for the calendar icon -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Custom styles for appearance */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc; /* Light gray background */
        }
        /* Custom file input appearance (for better control over look) */
        .file-input-container input[type="file"] {
            opacity: 0; /* Hide default input */
            position: absolute;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-blue': '#1e40af',
                        'primary-hover': '#1d4ed8',
                    }
                }
            }
        }

        // Script to dynamically update file count in the drop zone
        document.addEventListener('DOMContentLoaded', () => {
            const fileInput = document.getElementById('attendance-files');
            const fileLabel = document.getElementById('file-label-text');

            fileInput.addEventListener('change', (event) => {
                const files = event.target.files;
                if (files.length === 1) {
                    fileLabel.innerHTML = `<span class="font-medium text-gray-700">${files[0].name}</span>`;
                } else if (files.length > 1) {
                    fileLabel.innerHTML = `<span class="font-medium text-gray-700">${files.length} files selected</span>`;
                } else {
                    fileLabel.innerHTML = 'Drag and drop files here, or <span class="font-medium text-primary-blue">browse</span> (Multiple allowed)';
                }
            });
        });
    </script>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-lg">

        <!-- Header/Management Link Card -->
        <div class="mb-6">
            <!-- Retain Laravel Blade syntax for routing -->
            <a href="{{ route('holidays.index') }}" 
               class="flex items-center justify-center p-3 text-sm font-semibold text-primary-blue 
                      bg-white hover:bg-indigo-50 border border-primary-blue rounded-xl 
                      transition duration-300 shadow-md">
                <i data-lucide="calendar-check" class="w-5 h-5 mr-2"></i>
                Manage Holidays & Working Days
            </a>
        </div>
        
        <!-- Main Upload Card -->
        <!-- Retain Laravel Blade syntax for form action -->
        <form action="{{ route('upload.m_excel') }}" method="POST" target="_blank" enctype="multipart/form-data"
              class="bg-white p-8 rounded-2xl shadow-2xl border border-gray-100">
            
            <!-- Retain Laravel Blade syntax for CSRF token -->
            @csrf
            
            <h2 class="text-3xl font-extrabold text-gray-900 mb-6 text-center">
                Attendance File Upload
            </h2>
            <p class="text-center text-gray-500 mb-8">
                Select one or multiple Excel files containing attendance data.
            </p>

            <!-- File Input / Drop Zone -->
            <div class="file-input-container relative mb-6">
                <label for="attendance-files" 
                       class="flex flex-col items-center justify-center w-full h-32 
                              border-2 border-dashed border-indigo-400 bg-indigo-50 
                              rounded-xl p-4 transition duration-300 hover:border-indigo-600 
                              hover:bg-indigo-100 cursor-pointer text-center text-gray-500">
                    
                    <i data-lucide="upload-cloud" class="w-8 h-8 text-primary-blue mb-2"></i>
                    
                    <span id="file-label-text" class="text-sm">
                        Drag and drop files here, or <span class="font-medium text-primary-blue">browse</span> (Multiple allowed)
                    </span>
                    
                </label>
                <!-- Retain Laravel Blade syntax for input name -->
                <input type="file" name="attendance_file[]" id="attendance-files" multiple>
            </div>
            
            <!-- Error Display (Retain Laravel Blade syntax for error handling) -->
            @error('attendance_file.*')
                <p class="text-red-600 text-sm mb-4 mt-2 -translate-y-2">
                    <i data-lucide="alert-triangle" class="w-4 h-4 inline-block align-text-bottom mr-1"></i>
                    {{ $message }}
                </p>
            @enderror

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full py-3 bg-primary-blue text-white font-bold text-lg 
                           rounded-xl hover:bg-primary-hover transition duration-300 
                           shadow-lg shadow-indigo-200/50 transform hover:scale-[1.01] 
                           focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                Process and Upload Files
            </button>
        </form>
    </div>
    <script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form');
    const fileInput = document.getElementById('attendance-files');

    form.addEventListener('submit', (e) => {
        if (fileInput.files.length === 0) {
            e.preventDefault(); // Stop form submit
            alert('Please select at least one file before submitting.');
        }
    });
});
</script>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>