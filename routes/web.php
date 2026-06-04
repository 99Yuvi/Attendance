<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\EmployeeController;

// ── Auth ──────────────────────────────────────────────────────────────────────
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// ── Public: Calculate (employees use this) ────────────────────────────────────
Route::get('/calculate',    [AttendanceController::class, 'uploadMultiple'])->name('upload.form');
Route::post('/m-upload',    [AttendanceController::class, 'uploadMultipleExcel'])->name('upload.m_excel');
Route::get('/download-pdf', [AttendanceController::class, 'downloadPdf'])->name('attendance.download.pdf');

// ── HR Protected routes ───────────────────────────────────────────────────────
Route::middleware('hr')->group(function () {

    // Dashboard
    Route::get('/', [AttendanceController::class, 'dashboard'])->name('dashboard');

    // Holidays
    Route::prefix('holidays')->name('holidays.')->group(function () {
        Route::get('/',         [HolidayController::class, 'index'])->name('index');
        Route::post('/',        [HolidayController::class, 'storeHoliday'])->name('store');
        Route::delete('/{date}',[HolidayController::class, 'deleteHoliday'])->name('destroy');
    });

    Route::prefix('working-saturdays')->name('working-saturdays.')->group(function () {
        Route::post('/',         [HolidayController::class, 'storeWorkingSaturday'])->name('store');
        Route::delete('/{date}', [HolidayController::class, 'deleteWorkingSaturday'])->name('destroy');
    });

    // Shifts
    Route::prefix('shifts')->name('shifts.')->group(function () {
        Route::get('/',        [ShiftController::class, 'index'])->name('index');
        Route::post('/',       [ShiftController::class, 'store'])->name('store');
        Route::put('/{id}',    [ShiftController::class, 'update'])->name('update');
        Route::delete('/{id}', [ShiftController::class, 'destroy'])->name('destroy');
    });

    // Employees
    Route::prefix('employees')->name('employees.')->group(function () {
        Route::get('/',                                 [EmployeeController::class, 'index'])->name('index');
        Route::post('/',                                [EmployeeController::class, 'store'])->name('store');
        Route::delete('/{id}',                          [EmployeeController::class, 'destroy'])->name('destroy');
        Route::post('/{employeeId}/profiles',           [EmployeeController::class, 'storeProfile'])->name('profiles.store');
        Route::delete('/{employeeId}/profiles/{index}', [EmployeeController::class, 'destroyProfile'])->name('profiles.destroy');
    });
});
