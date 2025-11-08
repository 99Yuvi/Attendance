<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\AttendanceController;

Route::get('/download-pdf', [AttendanceController::class, 'downloadPdf'])->name('attendance.download.pdf');

Route::get('/m-upload', [AttendanceController::class, 'uploadMultiple'])->name('upload.form');
Route::post('/m-upload', [AttendanceController::class, 'uploadMultipleExcel'])->name('upload.m_excel');
