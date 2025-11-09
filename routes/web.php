<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\AttendanceController;

// Main routes
// Route::get('/', function () {
//     return view('welcome');
// });

// Attendance routes
Route::get('/download-pdf', [AttendanceController::class, 'downloadPdf'])->name('attendance.download.pdf');
Route::get('/', [AttendanceController::class, 'uploadMultiple'])->name('upload.form');
Route::post('/m-upload', [AttendanceController::class, 'uploadMultipleExcel'])->name('upload.m_excel');

// Holiday management routes
Route::prefix('holidays')->name('holidays.')->group(function () {
    Route::get('/', [HolidayController::class, 'index'])->name('index');
    Route::post('/', [HolidayController::class, 'storeHoliday'])->name('store');
    Route::delete('/{date}', [HolidayController::class, 'deleteHoliday'])->name('destroy');
});

// Working Saturdays routes
Route::prefix('working-saturdays')->name('working-saturdays.')->group(function () {
    Route::post('/', [HolidayController::class, 'storeWorkingSaturday'])->name('store');
    Route::delete('/{date}', [HolidayController::class, 'deleteWorkingSaturday'])->name('destroy');
});
