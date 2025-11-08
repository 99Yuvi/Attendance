<!--<form action="{{ route('upload.m_excel') }}" method="POST" enctype="multipart/form-data">-->
<!--    @csrf-->
<!--    <input type="file" name="attendance_file[]" multiple>-->
<!--    <button type="submit">Upload</button>-->
<!--</form>-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Attendance Files</title>
    <style>
        body {
            background: #f3f4f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .upload-container {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }

        .upload-container h2 {
            margin-bottom: 20px;
            color: #333333;
            font-size: 22px;
            text-align: center;
        }

        .upload-container input[type="file"] {
            display: block;
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            background-color: #f1f5f9;
            border: 2px dashed #cbd5e1;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .upload-container input[type="file"]:hover {
            background-color: #e2e8f0;
        }

        .upload-container button {
            width: 100%;
            padding: 12px;
            background-color: #3b82f6;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        .upload-container button:hover {
            background-color: #2563eb;
        }

        .upload-container .error {
            color: red;
            font-size: 14px;
            margin-top: -15px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<a href="{{ route('holidays.index') }}" class="btn btn-outline-primary mb-3">
    <i class="bi bi-calendar-event"></i> Manage Holidays & Working Days
</a>
    <form action="{{ route('upload.m_excel') }}" method="POST"  target="_blank" enctype="multipart/form-data" class="upload-container">
        @csrf
        <h2>Upload Attendance Files</h2>
        
        <input type="file" name="attendance_file[]" multiple>
        @error('attendance_file.*')
            <p class="error">{{ $message }}</p>
        @enderror
        
        <button type="submit">Upload</button>
    </form>

</body>
</html>
