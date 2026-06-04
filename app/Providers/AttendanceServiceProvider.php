<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domain\Attendance\Services\AttendanceService;
use App\Domain\Attendance\Services\AttendanceCalculator;
use App\Domain\Attendance\Services\HolidayService;
use App\Domain\Attendance\Services\ShiftStorageService;
use App\Domain\Attendance\Services\EmployeeStorageService;
use App\Infrastructure\Parsers\ParserFactory;

class AttendanceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(HolidayService::class);
        $this->app->singleton(ShiftStorageService::class);
        $this->app->singleton(EmployeeStorageService::class);
        $this->app->singleton(ParserFactory::class);

        $this->app->singleton(AttendanceCalculator::class, function ($app) {
            return new AttendanceCalculator(
                $app->make(HolidayService::class),
                $app->make(EmployeeStorageService::class),
                $app->make(ShiftStorageService::class)
            );
        });

        $this->app->singleton(AttendanceService::class, function ($app) {
            return new AttendanceService(
                $app->make(ParserFactory::class),
                $app->make(AttendanceCalculator::class),
                $app->make(HolidayService::class)
            );
        });
    }

    public function boot(): void
    {
        //
    }
}
